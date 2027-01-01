<?php
if (!defined('MK_APP') || $page !== 'analytics') { http_response_code(404); exit; }
requireUser('ADMIN');

// Use the first review to measure processing time.
// Count each report once, even with several photos or notes.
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
        // Group reports by submission month.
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
    $startTime = new DateTimeImmutable($start, $zone);
    $endTime = new DateTimeImmutable($end, $zone);
    $seconds = $endTime->getTimestamp() - $startTime->getTimestamp();
    if ($seconds < 0) {
        return null;
    }
    return $seconds;
}

// Show the full time, even past 24 hours.
function durationLabel($seconds): string {
    if ($seconds === null) return 'N/A';
    $hours = intdiv($seconds, 3600);
    $minutes = intdiv($seconds % 3600, 60);
    $remainingSeconds = $seconds % 60;
    return sprintf('%dh %02dm %02ds', $hours, $minutes, $remainingSeconds);
}

// Count zero times but skip missing ones.
function meanSeconds(array $times) {
    $count = count($times);
    if ($count === 0) {
        return null;
    }
    return array_sum($times) / $count;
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
            if (!isset($groups[$group][$label])) {
                $groups[$group][$label] = 0;
            }
            $groups[$group][$label]++;
        }
        $row['Processing'] = elapsedSeconds($row['created_at'], $row['reviewed_at']);
        $row['Resolution'] = null;
        if ($row['status_name'] === 'Resolved') {
            $row['Resolution'] = elapsedSeconds($row['created_at'], $row['resolved_at']);
        }
        if ($row['Processing'] !== null) {
            $times['Processing'][] = $row['Processing'];
        }
        if ($row['Resolution'] !== null) {
            $times['Resolution'][] = $row['Resolution'];
        }
        $details[] = $row;
    }
    // Sort counts from highest to lowest and keep their labels.
    foreach (array_keys($groups) as $group) {
        arsort($groups[$group]);
    }
    $means = [];
    $averages = [];
    foreach ($times as $name => $samples) {
        $seconds = meanSeconds($samples);
        $means[$name] = $seconds;
        $time = 'N/A';
        if ($seconds !== null) {
            $time = durationLabel((int) round($seconds));
        }
        $averages[$name] = ['time'=>$time, 'count'=>count($samples)];
    }
    return ['meanSeconds'=>$means, 'groups'=>$groups, 'averages'=>$averages, 'reports'=>$details, 'total'=>count($rows)];
}

// Week 4 runs from day 22 to the end of the month.
function resolutionChart(array $reports, bool $byWeek) {
    $periods = [];
    if ($byWeek) {
        $periods = [1=>[], 2=>[], 3=>[], 4=>[]];
    }
    foreach ($reports as $item) {
        $date = strtotime($item['created_at']);
        if ($byWeek) {
            $day = (int) date('j', $date);
            $key = min(4, (int) ceil($day / 7));
        } else {
            $key = date('Y-m', $date);
        }
        if (!isset($periods[$key])) {
            $periods[$key] = [];
        }
        if ($item['Resolution'] !== null) {
            $periods[$key][] = $item['Resolution'];
        }
    }
    ksort($periods);
    $chart = [];
    foreach ($periods as $key => $times) {
        if ($byWeek) {
            $label = 'Week '.$key;
        } else {
            $label = date('M Y', strtotime($key.'-01'));
        }
        $chart[$label] = meanSeconds($times);
    }
    return $chart;
}

// Use short labels on charts and full labels in summaries.
function analyticsDuration($seconds, $long = false) {
    if ($seconds === null) return 'N/A';
    if ($seconds >= 86400) {
        $value = round($seconds / 86400, 1);
        $unit = 'day';
        $short = 'd';
    } elseif ($seconds >= 3600) {
        $value = round($seconds / 3600, 1);
        $unit = 'hour';
        $short = 'h';
    } else {
        $total = (int) round($seconds);
        if ($total === 0 && $seconds > 0) {
            return $long ? '<1 second' : '<1 s';
        }
        if ($total === 3600) {
            return $long ? '1 hour' : '1 h';
        }
        $minutes = intdiv($total, 60);
        $rest = $total % 60;
        if ($minutes && $rest) {
            if ($long) return "$minutes min $rest sec";
            return $minutes.'m '.$rest.'s';
        }
        if ($minutes) {
            $value = $minutes;
            $unit = 'minute';
            $short = 'm';
        } else {
            $value = $rest;
            $unit = 'second';
            $short = 's';
        }
    }
    if (!$long) return "$value $short";
    if ($value != 1) $unit .= 's';
    return "$value $unit";
}
