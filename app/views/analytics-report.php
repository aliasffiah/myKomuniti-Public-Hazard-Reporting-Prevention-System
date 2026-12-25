<?php
if (!defined('MK_APP') || $page !== 'analytics') { http_response_code(404); exit; }
requireUser('ADMIN');
// The screen and PDF share this file. "an-screen" is web only, "an-pdf" is PDF/print only.

// Turns seconds into short text (4.1 d) or long text (4.1 days).
$duration = function ($seconds, $long = false) {
    if ($seconds === null) return 'N/A';
    if ($seconds >= 86400) { $value = round($seconds / 86400, 1); $unit = $long ? 'days' : 'd'; }
    elseif ($seconds >= 3600) { $value = round($seconds / 3600, 1); $unit = $long ? 'hours' : 'h'; }
    else { $value = round($seconds / 60); $unit = $long ? 'minutes' : 'm'; }
    if ($long && $value == 1) $unit = rtrim($unit, 's');
    return $value.' '.$unit;
};

// Bar charts: always list the five categories, even with zero reports.
$colors = ['Flood'=>'#1d5cf0', 'Drainage'=>'#0e93b0', 'Road damage'=>'#e07b08', 'Fallen tree'=>'#1faf4b', 'Others'=>'#64748b'];
$charts = $data['groups'];
$charts['Category'] = array_merge(array_fill_keys(array_keys($colors), 0), $charts['Category']);

// Resolution chart: by week for one month, by month for "All months".
$byWeek = $month !== '';
$periods = $byWeek ? [1=>[], 2=>[], 3=>[], 4=>[]] : [];
$resolved = [];
$processed = [];
foreach ($data['reports'] as $item) {
    $date = strtotime($item['created_at']);
    // Week 1 = days 1-7, Week 2 = 8-14, Week 3 = 15-21, Week 4 = 22 onwards.
    $key = $byWeek ? min(4, (int)ceil(date('j', $date) / 7)) : date('Y-m', $date);
    if (!isset($periods[$key])) $periods[$key] = [];
    if ($item['Resolution'] !== null) { $periods[$key][] = $item['Resolution']; $resolved[] = $item['Resolution']; }
    if ($item['Processing'] !== null) $processed[] = $item['Processing'];
}
ksort($periods);
$weekly = [];
foreach ($periods as $key => $times) {
    $label = $byWeek ? 'Week '.$key : date('M Y', strtotime($key.'-01'));
    $weekly[$label] = $times ? array_sum($times) / count($times) : null;
}
$longest = max(array_merge([0], array_values($weekly)));
$average = $resolved ? array_sum($resolved) / count($resolved) : null;
$processing = $processed ? array_sum($processed) / count($processed) : null;

// Month dropdown: the last 12 months, plus the selected one if it is older.
$months = ['' => 'All months'];
for ($i = 0; $i < 12; $i++) {
    $time = strtotime(date('Y-m-01')." -$i months");
    $months[date('Y-m', $time)] = date('F Y', $time);
}
if ($month !== '') $months[$month] = $period;
?>
<style>
.an {color:#1b2540;margin:20px 0}
.an [hidden] {display:none}
.an table {width:100%;border-collapse:collapse}
.an-two {table-layout:fixed}
.an-two > tbody > tr > td {width:50%;vertical-align:top;padding:0}
.an-two > tbody > tr > td + td {padding-left:24px}
.an-card {background:#fff;border:1px solid #e3eaf3;border-radius:16px;padding:24px;margin-bottom:24px;box-shadow:0 3px 10px rgba(32,44,64,.05)}
.an-two .an-card {height:260px}
.an h3 {margin:0 0 18px;font-size:18px}
.an-right {float:right}
.admin-container .an select {padding:7px 14px;border-radius:20px}
.an-scroll {max-height:195px;overflow-y:auto}
.an-bars td {padding:7px 4px;font-size:14px;border:0;overflow-wrap:anywhere}
.an-track {background:#eef2f7;height:12px;border-radius:12px}
.an-fill {height:12px;border-radius:12px}
.an-badge {float:right;background:#e8efff;color:#1d4ed8;border-radius:14px;padding:4px 12px;font-size:12px}
.an-columns {table-layout:fixed}
.an-columns td {text-align:center;vertical-align:bottom;font-size:13px;border:0;padding:0 2px}
.an-column {background:#1d5cf0;width:56px;max-width:80%;margin:6px auto 8px;border-radius:9px}
.an-muted {color:#64748b;font-weight:normal}
.admin-container .an .an-btn {background:#1d5cf0;color:#fff;border:1px solid #1d5cf0;border-radius:24px;padding:11px 24px;margin-left:10px;cursor:pointer;font-weight:bold}
.admin-container .an .an-outline {background:#fff;color:#1d5cf0}
.an-tools {display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin:12px 0 18px}
.an-summary {background:#f5f8fc;border:1px solid #e3eaf3;border-radius:14px;padding:14px}
.an-summary td {vertical-align:top;padding:6px 10px;font-size:13px;color:#64748b;border:0}
.an-summary strong {display:block;font-size:22px;color:#1b2540;margin-bottom:4px}
.an dialog {width:92%;max-width:1100px;max-height:80vh;border:0;border-radius:14px;padding:22px}
.an dialog::backdrop {background:rgba(15,23,42,.5)}
.an-pdf {display:none}
.download .an-pdf {display:block}
.download .an-screen, .download .an dialog {display:none}
.download .an-two .an-card {height:240px}
.download .an-summary strong {font-size:13pt}
@media screen and (max-width:768px) {
    .an-two > tbody > tr > td {display:block;width:100%}
    .an-two > tbody > tr > td + td {padding-left:0}
    .an-summary td {display:inline-block;width:45%}
}
@media print {
    .an-pdf {display:block}
    .an-screen, .an dialog {display:none}
    .an * {-webkit-print-color-adjust:exact;print-color-adjust:exact}
}
</style>

<div class="an">
<?php if ($data['total']): ?>
<table class="an-two"><tr>
<td>
    <div class="an-card">
        <select id="breakdownType" class="an-right an-screen" aria-label="Break down by">
            <?php foreach (array_keys($charts) as $group): ?>
            <option><?= $group ?></option>
            <?php endforeach; ?>
        </select>
        <h3>Hazard breakdown</h3>
        <div class="an-scroll">
        <?php foreach ($charts as $group => $counts): ?>
        <table class="an-bars" data-group="<?= $group ?>"<?= $group === 'Category' ? '' : ' hidden' ?>>
            <?php foreach ($counts as $name => $count): ?>
            <tr>
                <td style="width:30%"><?= escape((string)$name) ?></td>
                <td><div class="an-track"><div class="an-fill" style="width:<?= round(100 * $count / max($counts)) ?>%;background:<?= $group === 'Category' ? ($colors[$name] ?? '#64748b') : '#1d5cf0' ?>"></div></div></td>
                <td style="width:10%;text-align:right"><strong><?= $count ?></strong></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endforeach; ?>
        </div>
    </div>
</td>
<td>
    <div class="an-card">
        <span class="an-badge">Avg. <?= $duration($average, true) ?></span>
        <h3>Average resolution time</h3>
        <table class="an-columns">
            <tr>
            <?php foreach ($weekly as $seconds): ?>
                <td><strong><?= $seconds === null ? '-' : $duration($seconds) ?></strong>
                    <div class="an-column" style="height:<?= $longest ? round(140 * $seconds / $longest) : 0 ?>px"></div></td>
            <?php endforeach; ?>
            </tr>
            <tr>
            <?php foreach (array_keys($weekly) as $label): ?>
                <td class="an-muted"><?= $label ?></td>
            <?php endforeach; ?>
            </tr>
        </table>
    </div>
</td>
</tr></table>
<?php endif; ?>

<div class="an-card">
    <div class="an-right an-screen">
        <button type="submit" form="monthForm" class="an-btn">Generate monthly report</button>
        <?php if ($data['total'] && function_exists('tokenInput')): ?>
        <button type="submit" form="exportForm" class="an-btn an-outline">Export PDF</button>
        <?php endif; ?>
    </div>
    <h3>Monthly Report</h3>
    <div class="an-muted">Generate a summary of <?= escape($period) ?> and export it for your records.</div>

    <div class="an-tools an-screen">
        <form method="get" action="analytics.php" id="monthForm">
            <select name="month" aria-label="Report month">
                <?php foreach ($months as $value => $label): ?>
                <option value="<?= escape((string)$value) ?>"<?= (string)$value === $month ? ' selected' : '' ?>><?= escape($label) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
        <?php if ($data['total']): ?>
        <button type="button" id="viewDetails" class="an-btn an-outline">View Details</button>
        <?php endif; ?>
        <?php if (function_exists('tokenInput')): ?>
        <form method="post" action="analytics.php?month=<?= escape($month) ?>" id="exportForm"><?= tokenInput() ?></form>
        <?php endif; ?>
    </div>

    <?php if (!$data['total']): ?>
        <p role="status">No reports were submitted in this period. Try another month or choose All months.</p>
    <?php else: ?>
    <div class="an-summary">
        <table><tr>
            <td><strong><?= $data['total'] ?></strong>Reports received</td>
            <td><strong><?= count($resolved) ?></strong>Resolved (<?= round(100 * count($resolved) / $data['total']) ?>%)</td>
            <td><strong><?= $duration($average, true) ?></strong>Avg. resolution time</td>
            <td><strong><?= $duration($processing, true) ?></strong>Avg. processing time</td>
            <td><strong><?= escape((string)array_keys($data['groups']['Category'])[0]) ?></strong>Most reported hazard</td>
        </tr></table>
    </div>
    <?php endif; ?>
</div>

<?php if ($data['total']):
// Build the monitoring table once, then use it in both the popup and the PDF.
ob_start(); ?>
<table class="monitor-details">
<thead><tr><th>ID</th><th>Submitted (MYT)</th><th>Category</th><th>Location</th><th>Severity</th><th>Status</th><th>Processing</th><th>Resolution</th></tr></thead>
<tbody>
<?php foreach ($data['reports'] as $item): ?>
<tr><td>R-<?= (int)$item['report_id'] ?></td>
<td><?= escape($item['created_at']) ?></td>
<td><?= escape($item['category_name']) ?></td>
<td><?= escape($item['location']) ?></td>
<td><?= escape($item['severity']) ?></td>
<td><?= escape($item['status_name']) ?></td>
<td><?= durationLabel($item['Processing']) ?></td>
<td><?= durationLabel($item['Resolution']) ?></td></tr>
<?php endforeach; ?>
</tbody></table>
<?php $detailsTable = ob_get_clean(); ?>

<dialog id="detailsDialog" aria-label="Report monitoring">
    <form method="dialog"><button class="an-right">Close</button></form>
    <h3>Report monitoring · <?= escape($period) ?></h3>
    <div class="monitor monitor-scroll"><?= $detailsTable ?></div>
</dialog>

<div class="an-pdf monitor">
    <p>myKomuniti · <?= escape($period) ?> · Generated <?= escape($generated) ?></p>
    <?php foreach ($data['groups'] as $group => $counts): ?>
    <h2>Reports by <?= strtolower($group) ?></h2>
    <table>
        <thead><tr><th><?= $group ?></th><th>Reports</th><th>Share</th></tr></thead>
        <tbody>
        <?php foreach ($counts as $label => $count): ?>
        <tr><td><?= escape((string)$label) ?></td><td><?= $count ?></td><td><?= round(100 * $count / $data['total'], 1) ?>%</td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endforeach; ?>
    <h2>Report monitoring</h2>
    <?= $detailsTable ?>
    <p>Processing ends at first Under Review. Resolution ends at Resolved. N/A times are excluded from averages.</p>
</div>
<?php endif; ?>
</div>
