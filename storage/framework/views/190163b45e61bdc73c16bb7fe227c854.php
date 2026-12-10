<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>
    <?php echo e(filled($title ?? null) ? $title.' - '.config('app.name', 'Laravel') : config('app.name', 'Laravel')); ?>

</title>

<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<style>
    html, body, button, input, select, textarea, table, th, td {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
        font-feature-settings: "cv02", "cv03", "cv04", "cv11";
    }
    .num-tabular {
        font-variant-numeric: tabular-nums;
    }
    /* Cegah SVG tanpa dimensi eksplisit membesar */
    button svg:not([width]):not([class*="size-"]) {
        width: 15px !important;
        height: 15px !important;
        flex-shrink: 0;
    }
    /* Grid Responsif Presisi */
    .sie-kpi-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1.25rem;
    }
    @media (min-width: 640px) {
        .sie-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (min-width: 1280px) {
        .sie-kpi-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    }
    .sie-charts-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1.5rem;
    }
    @media (min-width: 1024px) {
        .sie-charts-grid { grid-template-columns: 2fr 1fr; }
    }
    .sie-triple-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1.5rem;
    }
    @media (min-width: 1024px) {
        .sie-triple-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }

    /* Paksa kontras tinggi pada semua teks ApexCharts (Donut Center Label, Legend, Axis) */
    .apexcharts-datalabel-label {
        fill: #64748b !important;
        font-weight: 600 !important;
    }
    .apexcharts-datalabel-value {
        fill: #0f172a !important;
        font-weight: 800 !important;
    }
    .apexcharts-legend-text {
        color: #334155 !important;
        font-weight: 600 !important;
    }
    .apexcharts-xaxis-label, .apexcharts-yaxis-label {
        fill: #64748b !important;
    }

    /* Override otomatis saat Dark Mode aktif */
    html.dark .apexcharts-datalabel-label {
        fill: #a1a1aa !important;
    }
    html.dark .apexcharts-datalabel-value {
        fill: #ffffff !important;
    }
    html.dark .apexcharts-legend-text {
        color: #e4e4e7 !important;
    }
    html.dark .apexcharts-xaxis-label, html.dark .apexcharts-yaxis-label {
        fill: #a1a1aa !important;
    }
</style>

<?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
<?php echo app('flux')->fluxAppearance(); ?><?php /**PATH C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\resources\views/partials/head.blade.php ENDPATH**/ ?>