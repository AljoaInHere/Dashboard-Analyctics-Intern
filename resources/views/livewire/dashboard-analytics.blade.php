<div class="space-y-6">
    <!-- Bar Kontrol Filter Multi-Dimensi (Waktu + Region + Supplier) & Ekspor Laporan -->
    <div class="bg-white dark:bg-zinc-900 px-5 py-4 rounded-2xl border border-slate-200/90 dark:border-zinc-800 shadow-xs space-y-3">
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 text-xs">
                <span style="width: 10px; height: 10px; border-radius: 9999px; background-color: #4f46e5; flex-shrink: 0;"></span>
                <span class="font-bold text-slate-800 dark:text-zinc-100 text-sm">
                    @php
                        $pageTitles = [
                            'overview' => 'Ringkasan Eksekutif & Tren Trafik',
                            'regional' => 'Sebaran Geografis & Drilldown Wilayah',
                            'traffic'  => 'Distribusi Beban Per Jam & Analisis Shift',
                            'supplier' => 'Evaluasi SLA & Performa Vendor Supplier',
                            'sender'   => 'Peringkat Sender ID & Distribusi Akun Klien',
                            'anomaly'  => 'Deteksi Anomali Rute & Simulasi Kapasitas',
                            'audit'    => 'Manajemen Hak Akses RBAC & Audit Log',
                        ];
                    @endphp
                    {{ $pageTitles[$activeTab] ?? 'Dashboard Analitik' }}
                </span>
                <span wire:loading class="text-indigo-600 dark:text-indigo-400 font-semibold animate-pulse">• Memfilter data...</span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <!-- Filter Multi-Dimensi: Region -->
                <select
                    wire:model.live="selectedRegion"
                    aria-label="Filter Region"
                    class="px-3 py-1.5 rounded-xl bg-slate-50 dark:bg-zinc-950 border border-slate-200 dark:border-zinc-800 text-xs font-semibold text-slate-700 dark:text-zinc-200 cursor-pointer"
                >
                    <option value="">Semua Region</option>
                    @foreach ($availableRegions as $regOpt)
                        <option value="{{ $regOpt }}">{{ $regOpt }}</option>
                    @endforeach
                </select>

                <!-- Filter Multi-Dimensi: Supplier -->
                <select
                    wire:model.live="selectedSupplier"
                    aria-label="Filter Supplier"
                    class="px-3 py-1.5 rounded-xl bg-slate-50 dark:bg-zinc-950 border border-slate-200 dark:border-zinc-800 text-xs font-semibold text-slate-700 dark:text-zinc-200 cursor-pointer"
                >
                    <option value="">Semua Supplier</option>
                    @foreach ($availableSuppliers as $supOpt)
                        <option value="{{ $supOpt }}">{{ $supOpt }}</option>
                    @endforeach
                </select>

                <!-- Filter Multi-Dimensi: Rentang Waktu -->
                <div class="inline-flex rounded-xl bg-slate-100 dark:bg-zinc-950 p-1 border border-slate-200 dark:border-zinc-800 text-xs">
                    @foreach (['24h' => '24 Jam', '7d' => '7 Hari', '30d' => '30 Hari', 'all' => 'Semua (627rb)'] as $val => $lbl)
                        <button
                            type="button"
                            wire:click="$set('dateRange', '{{ $val }}')"
                            class="px-2.5 py-1 rounded-lg font-semibold transition cursor-pointer
                            {{ $dateRange === $val
                                ? 'bg-indigo-600 text-white shadow-xs'
                                : 'text-slate-600 dark:text-zinc-400 hover:text-slate-900 dark:hover:text-zinc-200' }}"
                        >
                            {{ $lbl }}
                        </button>
                    @endforeach
                </div>

                @if ($selectedRegion || $selectedSupplier || $dateRange !== 'all')
                    <button
                        type="button"
                        wire:click="resetAllFilters"
                        class="px-2.5 py-1.5 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 hover:bg-rose-500/20 text-xs font-semibold cursor-pointer"
                    >
                        Reset Filter ×
                    </button>
                @endif

                @role('admin')
                    <button
                        wire:click="exportCsv"
                        style="background-color: #059669; color: #ffffff;"
                        class="px-3 py-1.5 rounded-xl hover:opacity-90 text-xs font-semibold transition cursor-pointer inline-flex items-center gap-1.5 shadow-xs whitespace-nowrap"
                    >
                        <svg width="15" height="15" style="width: 15px; height: 15px; flex-shrink: 0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                        <span>Ekspor CSV</span>
                    </button>
                    <button
                        type="button"
                        onclick="window.print()"
                        style="background-color: #18181b; color: #ffffff;"
                        class="px-3 py-1.5 rounded-xl hover:opacity-90 text-xs font-semibold transition cursor-pointer inline-flex items-center gap-1.5 shadow-xs whitespace-nowrap"
                    >
                        <svg width="15" height="15" style="width: 15px; height: 15px; flex-shrink: 0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/></svg>
                        <span>Cetak PDF</span>
                    </button>
                @endrole
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 1. RINGKASAN EKSEKUTIF (KPI + AREA CHART + DONUT + 3 RANKING CARDS)   -->
    <!-- ===================================================================== -->
    @if ($activeTab === 'overview')
        <!-- 4 Kartu KPI Utama -->
        <div class="sie-kpi-grid">
            <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 dark:text-zinc-400">Total Trafik SMS A2P</span>
                    <span class="px-2 py-0.5 rounded-md bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 text-[11px] font-bold">Volume</span>
                </div>
                <div class="mt-3 text-3xl font-extrabold num-tabular text-slate-900 dark:text-white">{{ number_format($totalTraffic) }}</div>
                <div class="mt-2 text-xs text-slate-500 dark:text-zinc-400">
                    <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ $regionalSummary->count() }} region</span> • {{ $supplierStats->count() }} supplier aktif
                </div>
            </div>

            <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 dark:text-zinc-400">Delivery Rate (Keberhasilan)</span>
                    <span class="px-2 py-0.5 rounded-md bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-[11px] font-bold">SLA</span>
                </div>
                <div class="mt-3 text-3xl font-extrabold num-tabular text-emerald-600 dark:text-emerald-400">{{ $deliveryRate }}%</div>
                <div class="mt-2.5 w-full h-2 rounded-full bg-slate-100 dark:bg-zinc-800 overflow-hidden">
                    <div class="h-full rounded-full" style="width: {{ min(100, $deliveryRate) }}%; background-color: #10b981;"></div>
                </div>
                <div class="mt-1.5 text-xs text-slate-500 dark:text-zinc-400 num-tabular">{{ number_format($deliveredCount) }} pesan terkirim (DELIVRD)</div>
            </div>

            <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 dark:text-zinc-400">Jam Sibuk (Peak Hour)</span>
                    <span class="px-2 py-0.5 rounded-md bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400 text-[11px] font-bold">UTC</span>
                </div>
                <div class="mt-3 text-3xl font-extrabold num-tabular text-slate-900 dark:text-white">{{ $peakHour }}</div>
                <div class="mt-2 text-xs text-amber-600 dark:text-amber-400 font-medium">Waktu beban puncak pengiriman</div>
            </div>

            <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 dark:text-zinc-400">Nomor Penerima Unik</span>
                    <span class="px-2 py-0.5 rounded-md bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 text-[11px] font-bold">MSISDN</span>
                </div>
                <div class="mt-3 text-3xl font-extrabold num-tabular text-slate-900 dark:text-white">{{ number_format($uniqueMsisdn) }}</div>
                <div class="mt-2 text-xs text-slate-500 dark:text-zinc-400 num-tabular">
                    Gagal kirim: <span class="text-rose-600 dark:text-rose-400 font-bold">{{ $failureRate }}% ({{ number_format($failedCount) }})</span>
                </div>
            </div>
        </div>

        <!-- Baris Grafik Utama: Area Spline Chart (65% Lebar) + Donut Chart (35% Lebar) -->
        <div class="sie-triple-grid">
            <!-- Area Spline Chart Tren Volume Trafik (2 Kolom) -->
            <div class="lg:col-span-2 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs min-w-0">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Tren Pertumbuhan Trafik SMS A2P</h3>
                        <p class="text-xs text-slate-500 dark:text-zinc-400">Perbandingan kurva pesan terkirim (DELIVRD) vs gagal berdasarkan periode waktu.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 text-xs font-semibold self-start">
                        Kurva Historis
                    </span>
                </div>

                @php
                    $trendLabels = $trafficTrend->pluck('label')->values();
                    $trendDelivered = $trafficTrend->pluck('delivered')->map(fn ($v) => (int) $v)->values();
                    $trendFailed = $trafficTrend->pluck('failed')->map(fn ($v) => (int) $v)->values();
                @endphp
                <div
                    wire:key="area-trend-{{ $dateRange }}-{{ $totalTraffic }}"
                    x-data="{
                        init() {
                            if (!window.ApexCharts) return;
                            const isDark = document.documentElement.classList.contains('dark');
                            const chart = new ApexCharts(this.$refs.chart, {
                                chart: { type: 'area', height: 310, width: '100%', toolbar: { show: false }, fontFamily: 'Plus Jakarta Sans, sans-serif', background: 'transparent' },
                                theme: { mode: isDark ? 'dark' : 'light' },
                                colors: ['#4f46e5', '#f43f5e'],
                                stroke: { curve: 'smooth', width: 2.5 },
                                fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.32, opacityTo: 0.04 } },
                                dataLabels: { enabled: false },
                                series: [
                                    { name: 'Terkirim (DELIVRD)', data: @js($trendDelivered) },
                                    { name: 'Gagal Kirim', data: @js($trendFailed) }
                                ],
                                xaxis: { categories: @js($trendLabels), labels: { style: { fontSize: '11px' } } },
                                yaxis: { labels: { formatter: (val) => val >= 1000 ? (val/1000).toFixed(0) + 'k' : val } },
                                grid: { borderColor: isDark ? '#27272a' : '#f1f5f9', strokeDashArray: 4 },
                                legend: { position: 'top', horizontalAlign: 'right' }
                            });
                            chart.render();
                        }
                    }"
                    class="w-full"
                >
                    <div x-ref="chart" style="width: 100%; min-height: 310px;"></div>
                </div>
            </div>

            <!-- Donut Chart Proporsi Status Pengiriman (1 Kolom) -->
            <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs flex flex-col justify-between min-w-0">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Proporsi Status Pengiriman</h3>
                    <p class="text-xs text-slate-500 dark:text-zinc-400">Komposisi status transaksi SMS aktual.</p>
                </div>

                @php
                    $statusLabels = $statusBreakdown->pluck('status')->values();
                    $statusSeries = $statusBreakdown->pluck('total')->map(fn ($v) => (int) $v)->values();
                @endphp
                <div
                    wire:key="donut-status-{{ $dateRange }}-{{ $totalTraffic }}"
                    x-data="{
                        init() {
                            if (!window.ApexCharts) return;
                            const isDark = document.documentElement.classList.contains('dark');
                            const chart = new ApexCharts(this.$refs.donut, {
                                chart: { type: 'donut', height: 290, width: '100%', fontFamily: 'Plus Jakarta Sans, sans-serif', background: 'transparent' },
                                theme: { mode: isDark ? 'dark' : 'light' },
                                colors: ['#10b981', '#f43f5e', '#f59e0b', '#8b5cf6', '#64748b'],
                                labels: @js($statusLabels),
                                series: @js($statusSeries),
                                plotOptions: {
                                    pie: {
                                        donut: {
                                            size: '68%',
                                            labels: {
                                                show: true,
                                                total: {
                                                    show: true,
                                                    label: 'Total SMS',
                                                    formatter: () => '{{ number_format($totalTraffic) }}'
                                                }
                                            }
                                        }
                                    }
                                },
                                dataLabels: { enabled: false },
                                legend: { position: 'bottom', fontSize: '12px' }
                            });
                            chart.render();
                        }
                    }"
                    class="w-full my-auto"
                >
                    <div x-ref="donut" style="width: 100%; min-height: 290px;"></div>
                </div>
            </div>
        </div>

        <!-- 3 Kolom Ringkasan Eksekutif -->
        <div class="sie-triple-grid">
            <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Top 5 Klien (Customer)</h3>
                    <a href="{{ route('dashboard', ['tab' => 'sender']) }}" wire:navigate class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">Detail →</a>
                </div>
                <div class="space-y-3.5">
                    @foreach ($customerStats->take(5) as $cust)
                        <div>
                            <div class="flex justify-between text-xs mb-1.5">
                                <span class="font-semibold text-slate-800 dark:text-zinc-200 truncate max-w-[55%]">{{ $cust->customer }}</span>
                                <span class="text-slate-500 dark:text-zinc-400 num-tabular">
                                    {{ number_format($cust->total) }} <span class="text-emerald-600 dark:text-emerald-400 font-bold">({{ $cust->delivery_rate }}%)</span>
                                </span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-zinc-800 overflow-hidden">
                                <div class="h-full rounded-full" style="width: {{ min(100, max(4, $cust->share)) }}%; background-color: #4f46e5;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Sebaran Wilayah (Region)</h3>
                    <a href="{{ route('dashboard', ['tab' => 'regional']) }}" wire:navigate class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">Peta →</a>
                </div>
                <div class="space-y-3.5">
                    @foreach ($regionalSummary->take(5) as $reg)
                        @php $pct = $totalTraffic > 0 ? round(($reg->total / $totalTraffic) * 100, 1) : 0; @endphp
                        <div>
                            <div class="flex justify-between text-xs mb-1.5">
                                <span class="font-semibold text-slate-800 dark:text-zinc-200">{{ $reg->region }}</span>
                                <span class="text-slate-500 dark:text-zinc-400 num-tabular">{{ number_format($reg->total) }} ({{ $pct }}%)</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-zinc-800 overflow-hidden">
                                <div class="h-full rounded-full" style="width: {{ min(100, max(4, $pct)) }}%; background-color: #06b6d4;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Top 5 Sender ID</h3>
                    <a href="{{ route('dashboard', ['tab' => 'sender']) }}" wire:navigate class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">Semua →</a>
                </div>
                <div class="divide-y divide-slate-100 dark:divide-zinc-800">
                    @foreach ($senderStats->take(5) as $idx => $snd)
                        <div class="py-2.5 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-5 h-5 rounded-md bg-slate-100 dark:bg-zinc-800 text-[11px] font-bold text-slate-500 flex items-center justify-center shrink-0">
                                    {{ $idx + 1 }}
                                </span>
                                <span class="font-semibold text-slate-800 dark:text-zinc-200 truncate">{{ $snd->sender }}</span>
                            </div>
                            <div class="flex items-center gap-3 shrink-0 num-tabular">
                                <span class="text-slate-500 dark:text-zinc-400">{{ number_format($snd->total) }}</span>
                                <span class="px-2 py-0.5 rounded-md bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-bold">{{ $snd->delivery_rate }}%</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- ===================================================================== -->
    <!-- 2. ANALISIS REGIONAL (PETA LEAFLET & DRILLDOWN REAKTIF)               -->
    <!-- ===================================================================== -->
    @if ($activeTab === 'regional')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Heatmap Sebaran Trafik Provinsi</h3>
                        <p class="text-xs text-slate-500 dark:text-zinc-400">Klik marker pada peta atau pilih wilayah di panel kanan untuk melihat detail.</p>
                    </div>
                    @if ($selectedRegion)
                        <button wire:click="drilldownRegion(null)" class="text-xs px-3 py-1.5 rounded-xl bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-500/20 font-semibold cursor-pointer">
                            Reset Filter: {{ $selectedRegion }} ×
                        </button>
                    @endif
                </div>

                <div>
                    <div id="province-heatmap-data" data-provinces='@json($provinceHeatmap)' class="hidden"></div>

                    <div
                        wire:ignore
                        x-data="{
                            map: null,
                            markerLayer: null,
                            coords: {
                                'DKI Jakarta': [-6.2088, 106.8456],
                                'Jawa Barat': [-6.9175, 107.6191],
                                'Jawa Tengah': [-7.1509, 110.1403],
                                'Jawa Timur': [-7.5361, 112.2384],
                                'Banten': [-6.4058, 106.0640],
                                'DI Yogyakarta': [-7.7956, 110.3695],
                                'Bali': [-8.4095, 115.1889],
                                'Sumatera Utara': [2.1154, 99.5451],
                                'Sumatera Selatan': [-3.3194, 103.9144],
                                'Riau': [0.2933, 101.7068],
                                'Kalimantan Timur': [0.5387, 116.4194],
                                'Kalimantan Selatan': [-3.0926, 115.2838],
                                'Sulawesi Selatan': [-3.6687, 119.9740],
                                'Sulawesi Utara': [0.6247, 123.9750],
                                'Papua': [-4.2699, 138.0804]
                            },
                            updateMarkers() {
                                if (!this.map || !this.markerLayer) return;
                                const dataEl = document.getElementById('province-heatmap-data');
                                if (!dataEl) return;

                                const data = JSON.parse(dataEl.getAttribute('data-provinces') || '[]');
                                this.markerLayer.clearLayers();

                                const bounds = [];
                                data.forEach(item => {
                                    const latlng = this.coords[item.province];
                                    if (!latlng) return;

                                    bounds.push(latlng);
                                    const color = item.volume > 10000 ? '#f43f5e' : (item.volume > 3000 ? '#f59e0b' : '#10b981');
                                    L.circleMarker(latlng, {
                                        radius: Math.min(26, Math.max(9, Math.sqrt(item.volume) / 8)),
                                        fillColor: color,
                                        color: color,
                                        weight: 1.5,
                                        opacity: 0.9,
                                        fillOpacity: 0.45
                                    })
                                    .addTo(this.markerLayer)
                                    .bindPopup(`<b>${item.province}</b><br>Volume: ${Number(item.volume).toLocaleString()} SMS<br>Success Rate: ${item.success_rate}%`);
                                });

                                if (bounds.length > 0 && bounds.length < 7) {
                                    this.map.fitBounds(bounds, { padding: [55, 55], maxZoom: 7 });
                                } else {
                                    this.map.setView([-2.5489, 118.0149], 4);
                                }
                            },
                            init() {
                                const renderMap = () => {
                                    const el = this.$refs.mapContainer;
                                    if (!el || el._leaflet_id) return;

                                    const isDark = document.documentElement.classList.contains('dark');
                                    const tileUrl = isDark
                                        ? 'https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}'
                                        : 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';

                                    this.map = L.map(el).setView([-2.5489, 118.0149], 4);
                                    L.tileLayer(tileUrl, {
                                        maxZoom: 18,
                                        attribution: '© OpenStreetMap & Esri'
                                    }).addTo(this.map);

                                    this.markerLayer = L.layerGroup().addTo(this.map);
                                    this.updateMarkers();

                                    const dataEl = document.getElementById('province-heatmap-data');
                                    if (dataEl) {
                                        const observer = new MutationObserver(() => this.updateMarkers());
                                        observer.observe(dataEl, { attributes: true, attributeFilter: ['data-provinces'] });
                                    }

                                    setTimeout(() => this.map.invalidateSize(), 150);
                                };

                                if (!document.getElementById('leaflet-css')) {
                                    const link = document.createElement('link');
                                    link.id = 'leaflet-css';
                                    link.rel = 'stylesheet';
                                    link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                                    document.head.appendChild(link);
                                }

                                if (window.L) {
                                    renderMap();
                                } else {
                                    const script = document.createElement('script');
                                    script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                                    script.onload = renderMap;
                                    document.head.appendChild(script);
                                }
                            }
                        }"
                    >
                        <div x-ref="mapContainer" style="height: 360px;" class="w-full rounded-xl overflow-hidden border border-slate-200 dark:border-zinc-800 z-0"></div>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach ($provinceHeatmap->take(9) as $prov)
                        @php
                            $heatClass = $prov->volume > 10000
                                ? 'bg-rose-500/10 border-rose-500/30 text-rose-600 dark:text-rose-400'
                                : ($prov->volume > 3000
                                    ? 'bg-amber-500/10 border-amber-500/30 text-amber-600 dark:text-amber-400'
                                    : 'bg-emerald-500/10 border-emerald-500/30 text-emerald-600 dark:text-emerald-400');
                        @endphp
                        <div class="p-3 rounded-xl border {{ $heatClass }}">
                            <div class="text-xs font-bold truncate">{{ $prov->province ?? 'Tidak Terpetakan' }}</div>
                            <div class="mt-1 flex justify-between text-[11px] num-tabular opacity-90">
                                <span>{{ number_format($prov->volume) }}</span>
                                <span>SR: {{ $prov->success_rate }}%</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs">
                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-1">Drilldown Wilayah (Region)</h3>
                <p class="text-xs text-slate-500 dark:text-zinc-400 mb-4">Klik baris wilayah untuk menyaring detail provinsi di sebelah kiri.</p>

                <div class="space-y-2.5">
                    @foreach ($regionalSummary as $reg)
                        @php $sr = $reg->total > 0 ? round(($reg->delivered / $reg->total) * 100, 1) : 0; @endphp
                        <button
                            wire:click="drilldownRegion('{{ $reg->region }}')"
                            class="w-full text-left p-4 rounded-xl border transition cursor-pointer flex items-center justify-between
                            {{ $selectedRegion === $reg->region
                                ? 'bg-indigo-600/10 border-indigo-500 ring-1 ring-indigo-500/30'
                                : 'bg-slate-50/70 dark:bg-zinc-950/70 border-slate-200 dark:border-zinc-800 hover:border-indigo-500/50' }}"
                        >
                            <div>
                                <div class="text-xs font-bold text-slate-900 dark:text-white">{{ $reg->region }}</div>
                                <div class="text-[11px] text-slate-500 dark:text-zinc-400 mt-1 num-tabular">
                                    Gagal: {{ $reg->failure_rate }}% • {{ number_format($reg->unique_msisdn) }} MSISDN
                                </div>
                            </div>
                            <div class="text-right num-tabular">
                                <div class="text-xs font-bold text-indigo-600 dark:text-indigo-400">{{ number_format($reg->total) }} SMS</div>
                                <div class="text-[11px] text-emerald-600 dark:text-emerald-400 font-semibold mt-0.5">Delivery {{ $sr }}%</div>
                            </div>
                        </button>
                    @endforeach
                </div>

                <!-- Drilldown Top Sender ID pada Wilayah Terpilih -->
                <div class="mt-6 pt-5 border-t border-slate-200 dark:border-zinc-800">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-zinc-300">
                            Top Sender ID {{ $selectedRegion ? "di {$selectedRegion}" : '(Semua Wilayah)' }}
                        </h4>
                        <span class="text-[11px] text-indigo-600 dark:text-indigo-400 font-semibold">Drilldown Sender</span>
                    </div>
                    <div class="divide-y divide-slate-100 dark:divide-zinc-800 text-xs num-tabular">
                        @foreach ($senderStats->take(5) as $snd)
                            <div class="py-2 flex items-center justify-between">
                                <span class="font-semibold text-slate-800 dark:text-zinc-200 truncate max-w-[55%]">{{ $snd->sender }}</span>
                                <div class="flex items-center gap-2.5">
                                    <span class="text-slate-500">{{ number_format($snd->total) }}</span>
                                    <span class="px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-bold">{{ $snd->delivery_rate }}%</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ===================================================================== -->
    <!-- 3. TRAFIK & JAM SIBUK (APEXCHARTS STACKED COLUMN CHART 24 JAM)        -->
    <!-- ===================================================================== -->
    @if ($activeTab === 'traffic')
        @php
            $shiftMorning = $hourlyTraffic->filter(fn ($r, $h) => $h >= 6 && $h <= 13)->sum('total');
            $shiftEvening = $hourlyTraffic->filter(fn ($r, $h) => $h >= 14 && $h <= 21)->sum('total');
            $shiftNight   = $hourlyTraffic->filter(fn ($r, $h) => $h >= 22 || $h <= 5)->sum('total');

            $hourCategories = [];
            $hourSuccessSeries = [];
            $hourFailedSeries = [];
            for ($h = 0; $h < 24; $h++) {
                $row = $hourlyTraffic->get($h);
                $vol = $row ? (int) $row->total : 0;
                $fail = $row ? (int) $row->failed : 0;
                $hourCategories[] = sprintf('%02d:00', $h);
                $hourSuccessSeries[] = max(0, $vol - $fail);
                $hourFailedSeries[] = $fail;
            }
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="p-5 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold text-slate-500 dark:text-zinc-400">Shift Pagi – Siang (06:00 – 13:59)</div>
                    <div class="mt-1.5 text-2xl font-extrabold num-tabular text-slate-900 dark:text-white">{{ number_format($shiftMorning) }} SMS</div>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 num-tabular text-xs font-bold">
                    {{ $totalTraffic > 0 ? round(($shiftMorning / $totalTraffic) * 100, 1) : 0 }}%
                </span>
            </div>

            <div class="p-5 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold text-slate-500 dark:text-zinc-400">Shift Sore – Malam (14:00 – 21:59)</div>
                    <div class="mt-1.5 text-2xl font-extrabold num-tabular text-slate-900 dark:text-white">{{ number_format($shiftEvening) }} SMS</div>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400 num-tabular text-xs font-bold">
                    {{ $totalTraffic > 0 ? round(($shiftEvening / $totalTraffic) * 100, 1) : 0 }}%
                </span>
            </div>

            <div class="p-5 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold text-slate-500 dark:text-zinc-400">Shift Dini Hari (22:00 – 05:59)</div>
                    <div class="mt-1.5 text-2xl font-extrabold num-tabular text-slate-900 dark:text-white">{{ number_format($shiftNight) }} SMS</div>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-cyan-50 dark:bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 num-tabular text-xs font-bold">
                    {{ $totalTraffic > 0 ? round(($shiftNight / $totalTraffic) * 100, 1) : 0 }}%
                </span>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Distribusi Trafik Per Jam (Sukses vs Gagal)</h3>
                    <p class="text-xs text-slate-500 dark:text-zinc-400">Grafik kolom interaktif 24 jam (UTC) untuk mengidentifikasi pola lonjakan SMS.</p>
                </div>
                <span class="px-3.5 py-1.5 rounded-xl bg-amber-500/10 border border-amber-500/30 text-xs font-bold text-amber-600 dark:text-amber-400">
                    Peak Hour: {{ $peakHour }}
                </span>
            </div>

            <div
                wire:key="hourly-col-{{ $dateRange }}-{{ $totalTraffic }}"
                x-data="{
                    init() {
                        if (!window.ApexCharts) return;
                        const isDark = document.documentElement.classList.contains('dark');
                        const chart = new ApexCharts(this.$refs.hourlyChart, {
                            chart: { type: 'bar', stacked: true, height: 350, width: '100%', toolbar: { show: false }, fontFamily: 'Plus Jakarta Sans, sans-serif', background: 'transparent' },
                            theme: { mode: isDark ? 'dark' : 'light' },
                            colors: ['#4f46e5', '#f43f5e'],
                            plotOptions: { bar: { borderRadius: 4, columnWidth: '58%' } },
                            dataLabels: { enabled: false },
                            series: [
                                { name: 'Sukses (DELIVRD)', data: @js($hourSuccessSeries) },
                                { name: 'Gagal Kirim', data: @js($hourFailedSeries) }
                            ],
                            xaxis: { categories: @js($hourCategories), labels: { style: { fontSize: '11px' } } },
                            yaxis: { labels: { formatter: (val) => val >= 1000 ? (val/1000).toFixed(0) + 'k' : val } },
                            grid: { borderColor: isDark ? '#27272a' : '#f1f5f9', strokeDashArray: 4 },
                            legend: { position: 'top', horizontalAlign: 'right' }
                        });
                        chart.render();
                    }
                }"
                class="w-full"
            >
                <div x-ref="hourlyChart" style="width: 100%; min-height: 350px;"></div>
            </div>
        </div>
    @endif

    <!-- ===================================================================== -->
    <!-- 4. PERFORMA SUPPLIER (MIXED CHART + INTERACTIVE SLA TABLE)            -->
    <!-- ===================================================================== -->
    @if ($activeTab === 'supplier')
        <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs">
            <div class="mb-4">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Perbandingan Volume & Delivery Rate Supplier</h3>
                <p class="text-xs text-slate-500 dark:text-zinc-400">Visualisasi beban trafik (batang) dan rasio keberhasilan SLA (garis) per vendor.</p>
            </div>

            @php
                $supNames = $supplierStats->pluck('supplier')->values();
                $supTotals = $supplierStats->pluck('total')->map(fn ($v) => (int) $v)->values();
                $supRates = $supplierStats->pluck('delivery_rate')->map(fn ($v) => (float) $v)->values();
            @endphp
            <div
                wire:key="supplier-mixed-{{ $dateRange }}-{{ $totalTraffic }}"
                x-data="{
                    init() {
                        if (!window.ApexCharts) return;
                        const isDark = document.documentElement.classList.contains('dark');
                        const chart = new ApexCharts(this.$refs.supChart, {
                            chart: { type: 'line', height: 300, width: '100%', toolbar: { show: false }, fontFamily: 'Plus Jakarta Sans, sans-serif', background: 'transparent' },
                            theme: { mode: isDark ? 'dark' : 'light' },
                            colors: ['#4f46e5', '#10b981'],
                            stroke: { width: [0, 3], curve: 'smooth' },
                            plotOptions: { bar: { borderRadius: 6, columnWidth: '42%' } },
                            series: [
                                { name: 'Total Trafik SMS', type: 'column', data: @js($supTotals) },
                                { name: 'Delivery Rate (%)', type: 'line', data: @js($supRates) }
                            ],
                            xaxis: { categories: @js($supNames) },
                            yaxis: [
                                { title: { text: 'Volume SMS' }, labels: { formatter: (v) => v >= 1000 ? (v/1000).toFixed(0) + 'k' : v } },
                                { opposite: true, min: 0, max: 100, title: { text: 'Delivery Rate (%)' } }
                            ],
                            grid: { borderColor: isDark ? '#27272a' : '#f1f5f9', strokeDashArray: 4 }
                        });
                        chart.render();
                    }
                }"
                class="w-full"
            >
                <div x-ref="supChart" style="width: 100%; min-height: 300px;"></div>
            </div>
        </div>

        <div
            x-data="{ search: '', onlyDegraded: false }"
            class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs"
        >
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Rincian Metrik SLA Gateway Supplier</h3>
                    <p class="text-xs text-slate-500 dark:text-zinc-400">Gunakan pencarian atau filter untuk mengevaluasi performa tiap vendor.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <input
                        type="text"
                        x-model="search"
                        placeholder="Cari nama supplier..."
                        class="px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-zinc-950 border border-slate-200 dark:border-zinc-800 text-xs focus:outline-none focus:border-indigo-500"
                    >
                    <button
                        type="button"
                        @click="onlyDegraded = !onlyDegraded"
                        :class="onlyDegraded ? 'bg-rose-500 text-white border-rose-500' : 'bg-slate-50 dark:bg-zinc-950 text-slate-600 dark:text-zinc-400 border-slate-200 dark:border-zinc-800'"
                        class="px-3.5 py-2 rounded-xl border text-xs font-semibold transition cursor-pointer"
                    >
                        Filter SLA < 95%
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 dark:border-zinc-800 text-slate-500 uppercase bg-slate-50/70 dark:bg-zinc-950/60">
                            <th class="py-3.5 px-4">Supplier / Vendor</th>
                            <th class="py-3.5 px-4">Sender Aktif</th>
                            <th class="py-3.5 px-4">Total Trafik</th>
                            <th class="py-3.5 px-4">Delivered</th>
                            <th class="py-3.5 px-4">Failed</th>
                            <th class="py-3.5 px-4">Delivery Rate</th>
                            <th class="py-3.5 px-4">Failure Rate</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-zinc-800 num-tabular">
                        @foreach ($supplierStats as $sup)
                            <tr
                                x-show="('{{ strtolower($sup->supplier) }}'.includes(search.toLowerCase())) && (!onlyDegraded || {{ $sup->delivery_rate }} < 95)"
                                class="hover:bg-slate-50 dark:hover:bg-zinc-950/60 transition-colors"
                            >
                                <td class="py-4 px-4 font-bold text-slate-900 dark:text-white">{{ $sup->supplier }}</td>
                                <td class="py-4 px-4 text-slate-500">{{ number_format($sup->unique_senders ?? 0) }} ID</td>
                                <td class="py-4 px-4 font-semibold">{{ number_format($sup->total) }}</td>
                                <td class="py-4 px-4 text-emerald-600 dark:text-emerald-400 font-medium">{{ number_format($sup->delivered) }}</td>
                                <td class="py-4 px-4 text-rose-600 dark:text-rose-400 font-medium">{{ number_format($sup->failed) }}</td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-20 h-2 rounded-full bg-slate-200 dark:bg-zinc-800 overflow-hidden">
                                            <div class="h-full" style="width: {{ min(100, $sup->delivery_rate) }}%; background-color: {{ $sup->delivery_rate >= 95 ? '#10b981' : '#f59e0b' }};"></div>
                                        </div>
                                        <span class="px-2.5 py-0.5 rounded-full font-bold {{ $sup->delivery_rate >= 95 ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' : 'bg-amber-500/10 text-amber-600 dark:text-amber-400' }}">
                                            {{ $sup->delivery_rate }}%
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4 {{ $sup->failure_rate > 5 ? 'text-rose-600 dark:text-rose-400 font-bold' : 'text-slate-500' }}">
                                    {{ $sup->failure_rate }}%
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- ===================================================================== -->
    <!-- 5. SENDER & KLIEN (HORIZONTAL BAR CHART + RANKING TABLE)              -->
    <!-- ===================================================================== -->
    @if ($activeTab === 'sender')
        <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs">
            <div class="mb-4">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Grafik Top 10 Sender ID Berdasarkan Volume</h3>
                <p class="text-xs text-slate-500 dark:text-zinc-400">Perbandingan volume pengiriman antar brand/masking pengirim utama.</p>
            </div>

            @php
                $topSenders = $senderStats->take(10);
                $sndLabels = $topSenders->pluck('sender')->values();
                $sndVolumes = $topSenders->pluck('total')->map(fn ($v) => (int) $v)->values();
            @endphp
            <div
                wire:key="sender-hbar-{{ $dateRange }}-{{ $totalTraffic }}"
                x-data="{
                    init() {
                        if (!window.ApexCharts) return;
                        const isDark = document.documentElement.classList.contains('dark');
                        const chart = new ApexCharts(this.$refs.sndChart, {
                            chart: { type: 'bar', height: 310, width: '100%', toolbar: { show: false }, fontFamily: 'Plus Jakarta Sans, sans-serif', background: 'transparent' },
                            theme: { mode: isDark ? 'dark' : 'light' },
                            colors: ['#6366f1'],
                            plotOptions: { bar: { horizontal: true, borderRadius: 5, barHeight: '62%' } },
                            dataLabels: { enabled: true, formatter: (v) => Number(v).toLocaleString(), style: { fontSize: '11px' } },
                            series: [{ name: 'Total SMS', data: @js($sndVolumes) }],
                            xaxis: { categories: @js($sndLabels), labels: { formatter: (v) => v >= 1000 ? (v/1000).toFixed(0) + 'k' : v } },
                            grid: { borderColor: isDark ? '#27272a' : '#f1f5f9', strokeDashArray: 4 }
                        });
                        chart.render();
                    }
                }"
                class="w-full"
            >
                <div x-ref="sndChart" style="width: 100%; min-height: 310px;"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div
                x-data="{ senderQuery: '' }"
                class="lg:col-span-7 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs"
            >
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Tabel Ranking Sender ID</h3>
                        <p class="text-xs text-slate-500 dark:text-zinc-400">Top 15 identitas pengirim berdasarkan pangsa trafik.</p>
                    </div>
                    <input
                        type="text"
                        x-model="senderQuery"
                        placeholder="Cari Sender ID..."
                        class="px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-zinc-950 border border-slate-200 dark:border-zinc-800 text-xs focus:outline-none focus:border-indigo-500"
                    >
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 dark:border-zinc-800 text-slate-500 uppercase bg-slate-50/70 dark:bg-zinc-950/60">
                                <th class="py-3 px-4">Rank</th>
                                <th class="py-3 px-4">Sender ID</th>
                                <th class="py-3 px-4">Volume SMS</th>
                                <th class="py-3 px-4">Traffic Share</th>
                                <th class="py-3 px-4">Delivery Rate</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-zinc-800 num-tabular">
                            @foreach ($senderStats as $index => $snd)
                                <tr
                                    x-show="'{{ strtolower($snd->sender) }}'.includes(senderQuery.toLowerCase())"
                                    class="hover:bg-slate-50 dark:hover:bg-zinc-950/60"
                                >
                                    <td class="py-3.5 px-4 font-bold text-slate-400">#{{ $index + 1 }}</td>
                                    <td class="py-3.5 px-4 font-bold text-indigo-600 dark:text-indigo-400">{{ $snd->sender }}</td>
                                    <td class="py-3.5 px-4">{{ number_format($snd->total) }}</td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-24 h-2 rounded-full bg-slate-200 dark:bg-zinc-800 overflow-hidden">
                                                <div class="h-full" style="width: {{ min(100, $snd->share) }}%; background-color: #4f46e5;"></div>
                                            </div>
                                            <span>{{ $snd->share }}%</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 font-bold text-emerald-600 dark:text-emerald-400">{{ $snd->delivery_rate }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="lg:col-span-5 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs">
                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-1">Distribusi Akun Klien (Customer)</h3>
                <p class="text-xs text-slate-500 dark:text-zinc-400 mb-4">Perbandingan volume dan tingkat keberhasilan per akun pelanggan A2P.</p>

                <div class="space-y-3 num-tabular">
                    @foreach ($customerStats as $cust)
                        <div class="p-4 rounded-xl bg-slate-50/80 dark:bg-zinc-950/80 border border-slate-200/80 dark:border-zinc-800">
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="font-bold text-slate-900 dark:text-white">{{ $cust->customer }}</span>
                                <span class="px-2 py-0.5 rounded-md bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-bold">
                                    Delivery {{ $cust->delivery_rate }}%
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-slate-500 dark:text-zinc-400 mb-2">
                                <span>Total: {{ number_format($cust->total) }} ({{ $cust->share }}%)</span>
                                <span class="text-rose-600 dark:text-rose-400 font-medium">Gagal: {{ number_format($cust->failed) }}</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-slate-200 dark:bg-zinc-800 overflow-hidden">
                                <div class="h-full rounded-full" style="width: {{ min(100, max(3, $cust->share)) }}%; background-color: #4f46e5;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- ===================================================================== -->
    <!-- 6 & 7. TAB KHUSUS ADMIN (ANOMALI & SIMULASI + RBAC & AUDIT LOGIN)     -->
    <!-- ===================================================================== -->
    @role('admin')
        @if ($activeTab === 'anomaly')
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white">Deteksi Anomali Trafik & Kegagalan</h3>
                            <p class="text-xs text-slate-500 dark:text-zinc-400">Rute dengan tingkat kegagalan (UNDELIV, REJECTD, EXPIRED, BAD) > 10%.</p>
                        </div>
                        <span class="px-3 py-1 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 text-xs font-bold">
                            {{ $anomalies->count() }} Alert
                        </span>
                    </div>

                    @if ($anomalies->isEmpty())
                        <div class="p-6 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-xs text-emerald-600 dark:text-emerald-400 text-center font-medium">
                            Tidak ada anomali terdeteksi pada rentang waktu ini. Seluruh jalur normal.
                        </div>
                    @else
                        <div class="space-y-3 num-tabular">
                            @foreach ($anomalies as $item)
                                <div class="p-4 rounded-xl bg-rose-500/5 border border-rose-500/25 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-rose-500 text-white">{{ $item->severity }}</span>
                                            <span class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ $item->supplier }} → {{ $item->region }}</span>
                                        </div>
                                        <div class="text-xs text-slate-500 dark:text-zinc-400 mt-1">
                                            Sender: <strong class="text-slate-700 dark:text-zinc-300">{{ $item->sender }}</strong>
                                            • Status Error Dominan: <span class="font-bold text-rose-600 dark:text-rose-400">{{ $item->dominant_error ?? 'UNDELIV' }}</span>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <div class="text-sm font-extrabold text-rose-600 dark:text-rose-400">{{ $item->failure_rate }}% Gagal</div>
                                        <div class="text-xs text-slate-500 dark:text-zinc-400">{{ number_format($item->failed) }} / {{ number_format($item->total) }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-5 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs">
                    <span class="px-2.5 py-1 rounded-full bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 text-[10px] font-bold uppercase">Executive Decision Support</span>
                    <h3 class="mt-3 text-base font-bold text-slate-900 dark:text-white">Simulasi What-If Lonjakan Trafik</h3>
                    <p class="text-xs text-slate-500 dark:text-zinc-400 mt-1">Simulasikan kenaikan volume kampanye/OTP untuk menguji ketahanan kapasitas tiap supplier.</p>

                    <div class="mt-4 p-4 rounded-xl bg-slate-50 dark:bg-zinc-950 border border-slate-200 dark:border-zinc-800">
                        <div class="flex justify-between text-xs font-semibold mb-2">
                            <span>Proyeksi Lonjakan Trafik</span>
                            <span class="text-indigo-600 dark:text-indigo-400 font-bold">+{{ $whatIfGrowth }}%</span>
                        </div>
                        <input type="range" min="5" max="150" step="5" wire:model.live="whatIfGrowth" class="w-full accent-indigo-600 cursor-pointer">
                    </div>

                    <div class="mt-4 space-y-3 num-tabular">
                        @foreach ($supplierStats as $sup)
                            @php
                                $utilPct = $sup->capacity_limit > 0 ? min(100, round(($sup->projected_volume / $sup->capacity_limit) * 100)) : 0;
                            @endphp
                            <div class="p-3.5 rounded-xl border {{ $sup->is_overloaded ? 'bg-rose-500/10 border-rose-500/30' : 'bg-slate-50 dark:bg-zinc-950 border-slate-200 dark:border-zinc-800' }} text-xs">
                                <div class="flex justify-between items-center mb-1.5">
                                    <span class="font-bold text-slate-900 dark:text-white">{{ $sup->supplier }}</span>
                                    <span class="font-bold {{ $sup->is_overloaded ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                                        {{ $sup->is_overloaded ? 'OVERLOAD SLA' : 'KAPASITAS AMAN' }}
                                    </span>
                                </div>
                                <div class="flex justify-between text-[11px] text-slate-500 dark:text-zinc-400 mb-1.5">
                                    <span>Proyeksi: {{ number_format($sup->projected_volume) }}</span>
                                    <span>Batas: {{ number_format($sup->capacity_limit) }}</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-slate-200 dark:bg-zinc-800 overflow-hidden">
                                    <div class="h-full" style="width: {{ $utilPct }}%; background-color: {{ $sup->is_overloaded ? '#f43f5e' : '#10b981' }};"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        @if ($activeTab === 'audit')
        <div wire:poll.3s class="contents">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-5 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white mb-1">Manajemen Pengguna & Role RBAC</h3>
                                        <p class="text-xs text-slate-500 dark:text-zinc-400 mt-1">Atur hak akses akun antara Admin (penuh) dan User (hanya grafik).</p>

                    @if (session('rbac_status'))
                        <div class="mt-3 px-3 py-2 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-700 dark:text-emerald-300 text-xs font-semibold">
                            {{ session('rbac_status') }}
                        </div>
                    @endif
                    @if (session('rbac_error'))
                        <div class="mt-3 px-3 py-2 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-700 dark:text-rose-300 text-xs font-semibold">
                            {{ session('rbac_error') }}
                        </div>
                    @endif

                    <div class="divide-y divide-slate-100 dark:divide-zinc-800">
                        @foreach ($usersList as $usr)
                            @php $currentRole = $usr->roles->first()?->name ?? 'user'; @endphp
                            <div class="py-3 flex items-center justify-between gap-2 text-xs">
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-900 dark:text-white truncate">{{ $usr->name }}</div>
                                    <div class="text-[11px] text-slate-500 dark:text-zinc-400 truncate">{{ $usr->email }}</div>
                                </div>
                                <select
                                    wire:change="updateUserRole({{ $usr->id }}, $event.target.value)"
                                    class="px-3 py-1.5 rounded-lg bg-slate-50 dark:bg-zinc-950 border border-slate-200 dark:border-zinc-800 text-xs font-semibold cursor-pointer"
                                >
                                    <option value="admin" @selected($currentRole === 'admin')>Admin</option>
                                    <option value="user" @selected($currentRole === 'user')>User</option>
                                </select>
                                @if (auth()->id() !== $usr->id)
                                    <button
                                        type="button"
                                        wire:click="deleteUser({{ $usr->id }})"
                                        wire:confirm="Yakin ingin menghapus akun {{ $usr->email }} secara permanen? Akun ini harus mendaftar ulang jika ingin masuk kembali."
                                        title="Hapus Akun Pengguna"
                                        class="p-2 rounded-xl bg-rose-50 hover:bg-rose-500 text-rose-600 hover:text-white dark:bg-rose-500/15 dark:hover:bg-rose-600 dark:text-rose-400 dark:hover:text-white border border-rose-200 dark:border-rose-500/30 transition-colors cursor-pointer shrink-0"
                                    >
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                @else
                                    <span class="px-2 py-1 rounded-lg bg-indigo-500/10 text-indigo-600 dark:text-indigo-300 text-[10px] font-bold shrink-0">Aktif</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-7 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 shadow-xs overflow-x-auto">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white mb-1">Audit Log Aktivitas Login</h3>
                    <p class="text-xs text-slate-500 dark:text-zinc-400 mb-4">Rekaman percobaan masuk (berhasil maupun gagal) secara real-time.</p>

                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 dark:border-zinc-800 text-slate-500 uppercase bg-slate-50/70 dark:bg-zinc-950/60">
                                <th class="py-3 px-4">Waktu</th>
                                <th class="py-3 px-4">Email</th>
                                <th class="py-3 px-4">Alamat IP</th>
                                <th class="py-3 px-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-zinc-800 num-tabular">
                            @forelse ($loginLogs as $log)
                                <tr>
                                    <td class="py-3 px-4 text-slate-500 dark:text-zinc-400">
                                        {{ \Carbon\Carbon::parse($log->logged_in_at)->format('d M Y H:i:s') }}
                                    </td>
                                    <td class="py-3 px-4 font-semibold text-slate-800 dark:text-zinc-200">{{ $log->email }}</td>
                                    <td class="py-3 px-4">{{ $log->ip_address }}</td>
                                    <td class="py-3 px-4">
                                        @if ($log->status === 'success')
                                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-semibold text-[11px]">Berhasil</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full bg-rose-500/10 text-rose-600 dark:text-rose-400 font-semibold text-[11px]">Gagal</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-slate-500">Belum ada riwayat login tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    @endrole
</div>