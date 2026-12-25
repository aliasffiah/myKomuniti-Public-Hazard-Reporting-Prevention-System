<?php
if (!defined('MK_APP') || $page !== 'analytics' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(404);
    exit;
}
requireUser('ADMIN');
$loader = dirname(__DIR__, 2).'/app/analytics/vendor/autoload.php';
if (!is_file($loader)) {
    $pdfError = 'PDF library missing. Ask the project maintainer to install Dompdf or use Print / Save as PDF.';
    return;
}
$level = ob_get_level();
try {
    require $loader;
    // Save the HTML for the PDF before sending it.
    ob_start();
    require $view;
    $reportHtml = ob_get_clean();
    // Block remote files and scripts in the PDF.
    $options = new Dompdf\Options();
    $options->set('isRemoteEnabled', false);
    $options->set('isPhpEnabled', false);
    $options->set('isJavascriptEnabled', false);
    $pdf = new Dompdf\Dompdf($options);
    $css = file_get_contents(dirname(__DIR__).'/css/analytics.css');
    $pdf->loadHtml('<!doctype html><html><head><meta charset="utf-8"><style>'.$css.
        '</style></head><body class="download">'.$reportHtml.'</body></html>', 'UTF-8');
    $pdf->setPaper('A4', 'landscape');
    $pdf->render();
    $bytes = $pdf->output();
    if (!$bytes) throw new RuntimeException('Empty report');
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="myKomuniti-'.($month ?: 'all').'.pdf"');
    echo $bytes;
    exit;
} catch (Throwable $error) {
    // Clear unfinished HTML before showing the error.
    while (ob_get_level() > $level) ob_end_clean();
    error_log('M04 export failed at '.$error->getFile().':'.$error->getLine());
    $pdfError = 'PDF generation failed. Try a smaller period or use Print / Save as PDF.';
}
