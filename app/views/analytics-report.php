<?php
if (!defined('MK_APP') || $page !== 'analytics') { http_response_code(404); exit; }
requireUser('ADMIN');
// The screen and PDF share this template and the same data.
?>
<div class="monitor">
<h2>myKomuniti · <?= escape($period) ?></h2>
<p><?= $data['total'] ?> reports · Generated <?= escape($generated) ?></p>
<?php if (!$data['total']): ?>
<p role="status">No reports were submitted in this period. Try another month or choose All months.</p>
<?php else: ?>
<div class="analytics-grid">
<?php foreach ($data['averages'] as $name => $metric): ?>
<section class="admin-card analytics-card">
    <h2>Average <?= strtolower($name) ?> time</h2>
    <strong><?= $metric['time'] ?></strong> · <?= $metric['count'] ?> measured
</section>
<?php endforeach; ?>
</div>
<p>Time starts at submission. Processing ends at first Under Review. Resolution ends at Resolved.
Missing or inconsistent times appear as N/A and are excluded from averages.</p>
<div class="analytics-grid">
<?php foreach ($data['groups'] as $group => $counts): ?>
<section class="admin-card analytics-card">
<h2>Reports by <?= strtolower($group) ?></h2>
<table>
<thead><tr><th><?= $group ?></th><th>Reports</th><th>Share</th></tr></thead>
<tbody>
<?php foreach ($counts as $label => $count):
    $percent = round(100 * $count / $data['total'], 1); ?>
<tr>
    <td><?= escape((string)$label) ?></td>
    <td><?= $count ?></td>
    <td><?= $percent ?>%<div class="bar" style="width:<?= $percent ?>%"></div></td>
</tr>
<?php endforeach; ?>
</tbody></table>
</section>
<?php endforeach; ?>
</div>
<section class="admin-card monthly-card">
<h2>Report monitoring</h2>
<div class="monitor-scroll">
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
</tbody></table></div>
</section>
<?php endif; ?>
</div>
