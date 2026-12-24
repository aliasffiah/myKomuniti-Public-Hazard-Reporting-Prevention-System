// The browser print dialog also supports Save as PDF.
const printAnalyticsButton = document.getElementById('printAnalytics');
if (printAnalyticsButton) {
    printAnalyticsButton.addEventListener('click', () => window.print());
}
