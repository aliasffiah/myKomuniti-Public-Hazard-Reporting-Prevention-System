<?php
// Command line test only. SQLite runs in memory and never touches project records.
if (PHP_SAPI !== 'cli') exit;
define('MK_APP',true);
$page = 'analytics';
function requireUser($role) { if ($role !== 'ADMIN') throw new Exception('Wrong role'); }
function escape($text) { return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }
function checkResult($ok, $label) {
    if (!$ok) throw new Exception('Failed: '.$label);
    fwrite(STDERR, "OK: $label\n");
}
require dirname(__DIR__).'/src/reports/get_analytics.php';
$db = new PDO('sqlite::memory:');
$db->exec("CREATE TABLE hazard_reports(report_id,location,severity,created_at,resolved_at,category_id,status_id);
CREATE TABLE report_status_history(report_id,status_id,changed_at);
CREATE TABLE report_statuses(status_id,status_name);
CREATE TABLE hazard_categories(category_id,category_name);
INSERT INTO hazard_categories VALUES (1,'Flood'),(2,'Road damage');
INSERT INTO report_statuses VALUES (1,'Submitted (Pending)'),(2,'Under Review'),(3,'Resolved');
INSERT INTO hazard_reports VALUES
(1,'Jalan A','High','2026-05-31 23:00:00','2026-06-01 02:00:00',1,3),
(2,'Jalan A','Medium','2026-05-01 00:00:00',NULL,2,1),
(3,'Jalan B','High','2026-06-01 00:00:00',NULL,1,2);
INSERT INTO report_status_history VALUES (1,2,'2026-05-31 23:45:00'),(1,2,'2026-05-31 23:15:00');");
$data = buildAnalytics(analyticsRows($db,'2026-05'));
checkResult($data['total']===2 && $data['groups']['Location']['Jalan A']===2, 'Month boundaries and grouping');
checkResult($data['averages']['Processing']['time']==='0h 15m 00s', 'First review');
checkResult($data['averages']['Resolution']===['time'=>'3h 00m 00s','count'=>1], 'Cross-month resolution and pending exclusion');
checkResult(count(analyticsRows($db,''))===3 && !analyticsRows($db,'2025-01'), 'All and empty month');
checkResult(elapsedSeconds('2026-01-02','2026-01-01')===null && elapsedSeconds('2026-01-02','2026-01-02')===0, 'Invalid and zero durations');
checkResult(analyticsDuration(20,true)==='20 seconds' && analyticsDuration(90,true)==='1 min 30 sec', 'Short durations');
checkResult(analyticsDuration(null)==='N/A' && analyticsDuration(0,true)==='0 seconds' && analyticsDuration(7200,true)==='2 hours', 'Missing, zero and long durations');
checkResult(($data['groups']['Status']['Resolved'] ?? 0) === 1, 'One resolved report');
$view=dirname(__DIR__).'/app/views/analytics-report.php';
$period='May 2026';
$generated='Sample data';
$month='2026-05';
if (in_array('--pdf',$argv,true)) {
    $_SERVER['REQUEST_METHOD']='POST';
    require dirname(__DIR__).'/src/reports/export_analytics.php';
    throw new Exception($pdfError);
}
