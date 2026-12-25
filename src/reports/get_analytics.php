<?php
if (!defined('MK_APP') || $page !== 'analytics') { http_response_code(404); exit; }
requireUser('ADMIN');

// One result per report. The earliest review is the processing milestone.
// Later actions and photos must never increase the number of reports.
function analyticsRows(PDO $db, string $month): array {
    $sql = "SELECT r.report_id, r.location, r.severity, r.created_at, r.resolved_at,
                   c.category_name, s.status_name,
                   (SELECT MIN(h.changed_at)
                    FROM report_status_history h
                    JOIN report_statuses hs ON hs.status_id = h.status_id
                    WHERE h.report_id = r.report_id AND hs.status_name = 'Under Review'
                   ) AS reviewed_at
            FROM hazard_reports r
            JOIN hazard_categories c ON c.category_id = r.category_id
            JOIN report_statuses s ON s.status_id = r.status_id";
    $params = [];
    if ($month !== '') {
        // A report submitted in May and resolved in June belongs to May.
        $start = new DateTimeImmutable($month.'-01');
        $sql .= ' WHERE r.created_at >= ? AND r.created_at < ?';
        $params = [$start->format('Y-m-d'), $start->modify('+1 month')->format('Y-m-d')];
    }
    $statement = $db->prepare($sql.' ORDER BY r.created_at DESC, r.report_id DESC');
    $statement->execute($params);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function elapsedSeconds($start, $end) {
    if (!$start || !$end) return null;
    $zone = new DateTimeZone('Asia/Kuala_Lumpur');
    $seconds = (new DateTimeImmutable($end, $zone))->getTimestamp()
             - (new DateTimeImmutable($start, $zone))->getTimestamp();
    return $seconds >= 0 ? $seconds : null;
}

function durationLabel($seconds): string {
    if ($seconds === null) return 'N/A';
    return sprintf('%dh %02dm %02ds', intdiv($seconds,3600), intdiv($seconds % 3600,60), $seconds % 60);
}

function buildAnalytics(array $rows): array {
    $groups = ['Category'=>[], 'Location'=>[], 'Severity'=>[], 'Status'=>[]];
    $columns = ['Category'=>'category_name','Location'=>'location','Severity'=>'severity','Status'=>'status_name'];
    $times = ['Processing'=>[], 'Resolution'=>[]];
    $details = [];
    foreach ($rows as $row) {
        foreach ($columns as $group => $column) {
            $label = trim($row[$column]);
            if ($label === '') $label = 'Unspecified';
            $groups[$group][$label] = ($groups[$group][$label] ?? 0) + 1;
        }
        $row['Processing'] = elapsedSeconds($row['created_at'], $row['reviewed_at']);
        $row['Resolution'] = elapsedSeconds($row['created_at'], $row['resolved_at']);
        foreach (['Processing','Resolution'] as $metric) {
            // A missing timestamp is different from a genuine zero-second result.
            if ($row[$metric] !== null) $times[$metric][] = $row[$metric];
        }
        $details[] = $row;
    }
    foreach ($columns as $group => $column) arsort($groups[$group]);
    $averages = [];
    foreach ($times as $name => $samples) {
        $count = count($samples);
        $average = $count ? (int)round(array_sum($samples) / $count) : null;
        $averages[$name] = ['time'=>durationLabel($average), 'count'=>$count];
    }
    return ['groups'=>$groups, 'averages'=>$averages, 'reports'=>$details, 'total'=>count($rows)];
}

// Use seconds for short intervals, including a genuine zero.
function analyticsDuration($seconds, $long = false) {
    if ($seconds === null) return 'N/A';
    if ($seconds >= 3600) {
        $days = $seconds >= 86400;
        $value = round($seconds / ($days ? 86400 : 3600), 1);
        $unit = $days ? 'day' : 'hour';
        if (!$long) return $value.($days ? ' d' : ' h');
        return $value.' '.$unit.($value == 1 ? '' : 's');
    }
    $total = (int) round($seconds);
    if ($total === 0 && $seconds > 0) return $long ? '<1 second' : '<1 s';
    if ($total === 3600) return $long ? '1 hour' : '1 h';
    $minutes = intdiv($total, 60);
    $rest = $total % 60;
    if (!$minutes) return $rest.($long ? ($rest === 1 ? ' second' : ' seconds') : ' s');
    if (!$rest) return $minutes.($long ? ($minutes === 1 ? ' minute' : ' minutes') : ' m');
    return $long ? "$minutes min $rest sec" : $minutes.'m '.$rest.'s';
}
