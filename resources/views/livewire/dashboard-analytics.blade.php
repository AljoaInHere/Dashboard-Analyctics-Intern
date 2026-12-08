<div class="space-y-6">
    <!-- Top Filter & Navigation Tabs -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 bg-white dark:bg-zinc-900 p-4 rounded-2xl border border-zinc-200 dark:border-zinc-800">
        <div class="flex flex-wrap gap-1.5">
            @php
                $tabs = [
                    'overview' => 'Overview',
                    'regional' => 'Regional Analysis',
                    'traffic'  => 'Traffic Analysis',
                    'supplier' => 'Supplier Analysis',
                    'sender'   => 'Sender Analysis',
                ];
            @endphp

            @foreach ($tabs as $key => $label)
                <button
                    wire:click="setTab('{{ $key }}')"
                    class="px-3.5 py-2 rounded-xl text-xs font-semibold transition cursor-pointer flex items-center gap-1.5
                    {{ $activeTab === $key
                        ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/25'
                        : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800' }}"
                >
                    <span>{{ $label }}</span>
                </button>
            @endforeach

            @role('admin')
                <button
                    wire:click="setTab('anomaly')"
                    class="px-3.5 py-2 rounded-xl text-xs font-semibold transition cursor-pointer flex items-center gap-1.5
                    {{ $activeTab === 'anomaly'
                        ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/25'
                        : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800' }}"
                >
                    <span>Anomaly Dashboard</span>
                    @if ($anomalies->count() > 0)
                        <span class="px-1.5 py-0.5 text-[10px] rounded-full bg-rose-500 text-white">
                            {{ $anomalies->count() }}
                        </span>
                    @endif
                </button>

                <button
                    wire:click="setTab('audit')"
                    class="px-3.5 py-2 rounded-xl text-xs font-semibold transition cursor-pointer flex items-center gap-1.5
                    {{ $activeTab === 'audit'
                        ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/25'
                        : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800' }}"
                >
                    <span>Manajemen & Audit Login</span>
                </button>
            @endrole
        </div>

        <!-- Filter Rentang Waktu & Aksi Khusus Admin -->
        <div class="flex flex-wrap items-center gap-2">
            <select wire:model.live="dateRange" class="px-3 py-2 rounded-xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 text-xs font-medium text-zinc-700 dark:text-zinc-200">
                <option value="24h">24 Jam Terakhir</option>
                <option value="7d">7 Hari Terakhir</option>
                <option value="30d">30 Hari Terakhir</option>
            </select>

            @role('admin')
                <button
                    wire:click="exportCsv"
                    class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold transition cursor-pointer"
                >
                    Ekspor CSV
                </button>
                <button
                    type="button"
                    onclick="window.print()"
                    class="px-3 py-2 rounded-xl bg-zinc-800 hover:bg-zinc-700 text-white text-xs font-semibold transition cursor-pointer"
                >
                    Cetak PDF
                </button>
            @else
                <span class="px-3 py-1.5 rounded-xl bg-zinc-100 dark:bg-zinc-800 text-[11px] font-medium text-zinc-500">
                    Mode User (Read-Only)
                </span>
            @endrole
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 1. TAB OVERVIEW                                                       -->
    <!-- ===================================================================== -->
    @if ($activeTab === 'overview')
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-5 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <div class="text-xs font-medium text-zinc-500">Total SMS Traffic</div>
                <div class="mt-2 text-2xl font-bold text-zinc-900 dark:text-white">{{ number_format($totalTraffic) }}</div>
                <div class="mt-1 text-xs text-indigo-500">Semua operator & region</div>
            </div>
            <div class="p-5 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <div class="text-xs font-medium text-zinc-500">Delivery Rate</div>
                <div class="mt-2 text-2xl font-bold text-emerald-500">{{ $deliveryRate }}%</div>
                <div class="mt-1 text-xs text-zinc-400">{{ number_format($deliveredCount) }} terkirim</div>
            </div>
            <div class="p-5 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <div class="text-xs font-medium text-zinc-500">Peak Hour Window</div>
                <div class="mt-2 text-2xl font-bold text-zinc-900 dark:text-white">{{ $peakHour }}</div>
                <div class="mt-1 text-xs text-amber-500">Beban trafik tertinggi</div>
            </div>
            <div class="p-5 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <div class="text-xs font-medium text-zinc-500">Rata-Rata Latensi</div>
                <div class="mt-2 text-2xl font-bold text-zinc-900 dark:text-white">{{ $avgLatency }} ms</div>
                <div class="mt-1 text-xs text-zinc-400">Waktu respons gateway</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <h3 class="text-sm font-bold text-zinc-900 dark:text-white mb-4">Top Region Berdasarkan Volume</h3>
                <div class="space-y-3">
                    @foreach ($regionalSummary->take(5) as $reg)
                        @php $pct = $totalTraffic > 0 ? round(($reg->total / $totalTraffic) * 100) : 0; @endphp
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="font-medium text-zinc-700 dark:text-zinc-300">{{ $reg->region }}</span>
                                <span class="text-zinc-500">{{ number_format($reg->total) }} ({{ $pct }}%)</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-zinc-100 dark:bg-zinc-800 overflow-hidden">
                                <div class="h-full bg-indigo-600 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <h3 class="text-sm font-bold text-zinc-900 dark:text-white mb-4">Top 5 Sender ID Aktif</h3>
                <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach ($senderStats->take(5) as $snd)
                        <div class="py-2.5 flex items-center justify-between text-xs">
                            <span class="font-semibold text-zinc-800 dark:text-zinc-200">{{ $snd->sender }}</span>
                            <div class="flex items-center gap-4">
                                <span class="text-zinc-500">{{ number_format($snd->total) }} SMS</span>
                                <span class="px-2 py-0.5 rounded-md bg-emerald-500/10 text-emerald-500 font-semibold">{{ $snd->delivery_rate }}%</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- ===================================================================== -->
    <!-- 2. TAB REGIONAL ANALYSIS (PETA LEAFLET & DRILLDOWN REAKTIF)           -->
    <!-- ===================================================================== -->
    @if ($activeTab === 'regional')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-zinc-900 dark:text-white">Heatmap Sebaran Trafik Provinsi</h3>
                        <p class="text-xs text-zinc-500">Intensitas warna menunjukkan kepadatan volume pengiriman SMS A2P.</p>
                    </div>
                    @if ($selectedRegion)
                        <button wire:click="drilldownRegion(null)" class="text-xs px-3 py-1 rounded-lg bg-indigo-500/10 text-indigo-400 hover:bg-indigo-500/20 cursor-pointer">
                            Reset Filter: {{ $selectedRegion }} ×
                        </button>
                    @endif
                </div>

                <div>
                    <!-- Pembawa data JSON reaktif yang selalu diperbarui Livewire -->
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
                        <div x-ref="mapContainer" class="w-full h-80 rounded-xl overflow-hidden border border-zinc-200 dark:border-zinc-800 z-0"></div>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                    @foreach ($provinceHeatmap->take(9) as $prov)
                        @php
                            $heatClass = $prov->volume > 10000
                                ? 'bg-rose-500/15 border-rose-500/40 text-rose-500'
                                : ($prov->volume > 3000
                                    ? 'bg-amber-500/15 border-amber-500/40 text-amber-500'
                                    : 'bg-emerald-500/15 border-emerald-500/40 text-emerald-500');
                        @endphp
                        <div class="p-3 rounded-xl border {{ $heatClass }}">
                            <div class="text-xs font-bold truncate">{{ $prov->province ?? 'Tidak Terpetakan' }}</div>
                            <div class="mt-1 flex justify-between text-[11px] opacity-90">
                                <span>{{ number_format($prov->volume) }}</span>
                                <span>SR: {{ $prov->success_rate }}%</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <h3 class="text-sm font-bold text-zinc-900 dark:text-white mb-1">Drilldown Wilayah (Region)</h3>
                <p class="text-xs text-zinc-500 mb-4">Klik baris region untuk menyaring detail provinsi di sebelah kiri.</p>

                <div class="space-y-2.5">
                    @foreach ($regionalSummary as $reg)
                        @php $sr = $reg->total > 0 ? round(($reg->delivered / $reg->total) * 100, 1) : 0; @endphp
                        <button
                            wire:click="drilldownRegion('{{ $reg->region }}')"
                            class="w-full text-left p-3.5 rounded-xl border transition cursor-pointer flex items-center justify-between
                            {{ $selectedRegion === $reg->region
                                ? 'bg-indigo-600/15 border-indigo-500 text-indigo-400'
                                : 'bg-zinc-50 dark:bg-zinc-950 border-zinc-200 dark:border-zinc-800 hover:border-indigo-500/50' }}"
                        >
                            <div>
                                <div class="text-xs font-bold text-zinc-900 dark:text-white">{{ $reg->region }}</div>
                                <div class="text-[11px] text-zinc-500 mt-0.5">Latensi: {{ $reg->avg_latency }} ms</div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs font-bold text-indigo-500">{{ number_format($reg->total) }} SMS</div>
                                <div class="text-[11px] text-emerald-500">Delivery {{ $sr }}%</div>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- ===================================================================== -->
    <!-- 3. TAB TRAFFIC ANALYSIS                                               -->
    <!-- ===================================================================== -->
    @if ($activeTab === 'traffic')
        <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
                <div>
                    <h3 class="text-sm font-bold text-zinc-900 dark:text-white">Distribusi Trafik Per Jam & Analisis Peak Hour</h3>
                    <p class="text-xs text-zinc-500">Identifikasi jam sibuk pengiriman OTP/Notifikasi A2P sepanjang 24 jam.</p>
                </div>
                <div class="px-3.5 py-2 rounded-xl bg-amber-500/10 border border-amber-500/30 text-xs font-semibold text-amber-500">
                    Peak Hour Terdeteksi: {{ $peakHour }}
                </div>
            </div>

            @php $maxHourVol = max(1, $hourlyTraffic->max('total') ?? 1); @endphp
            <div class="grid grid-cols-12 sm:grid-cols-24 gap-1.5 items-end h-56 pt-6 border-b border-zinc-200 dark:border-zinc-800 pb-2">
                @for ($h = 0; $h < 24; $h++)
                    @php
                        $row = $hourlyTraffic->get($h);
                        $vol = $row ? $row->total : 0;
                        $heightPct = max(4, round(($vol / $maxHourVol) * 100));
                        $isPeak = ($vol === $maxHourVol && $vol > 0);
                    @endphp
                    <div class="flex flex-col items-center justify-end h-full group relative">
                        <div class="opacity-0 group-hover:opacity-100 absolute -top-7 px-2 py-0.5 rounded bg-zinc-800 text-white text-[10px] whitespace-nowrap pointer-events-none z-10">
                            {{ sprintf('%02d:00', $h) }} • {{ number_format($vol) }}
                        </div>
                        <div
                            class="w-full rounded-t transition-all {{ $isPeak ? 'bg-amber-500' : 'bg-indigo-600/80 hover:bg-indigo-500' }}"
                            style="height: {{ $heightPct }}%"
                        ></div>
                        <span class="mt-2 text-[10px] text-zinc-500">{{ sprintf('%02d', $h) }}</span>
                    </div>
                @endfor
            </div>
        </div>
    @endif

    <!-- ===================================================================== -->
    <!-- 4. TAB SUPPLIER ANALYSIS                                              -->
    <!-- ===================================================================== -->
    @if ($activeTab === 'supplier')
        <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 overflow-x-auto">
            <h3 class="text-sm font-bold text-zinc-900 dark:text-white mb-1">Performa & SLA Gateway Supplier</h3>
            <p class="text-xs text-zinc-500 mb-5">Perbandingan rasio keberhasilan kirim dan kecepatan latensi tiap vendor telko.</p>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-zinc-200 dark:border-zinc-800 text-zinc-500 uppercase">
                        <th class="py-3 px-4">Supplier / Vendor</th>
                        <th class="py-3 px-4">Total Trafik</th>
                        <th class="py-3 px-4">Delivered</th>
                        <th class="py-3 px-4">Failed</th>
                        <th class="py-3 px-4">Delivery Rate</th>
                        <th class="py-3 px-4">Avg Latency</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach ($supplierStats as $sup)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-950/60">
                            <td class="py-3.5 px-4 font-bold text-zinc-900 dark:text-white">{{ $sup->supplier }}</td>
                            <td class="py-3.5 px-4">{{ number_format($sup->total) }}</td>
                            <td class="py-3.5 px-4 text-emerald-500">{{ number_format($sup->delivered) }}</td>
                            <td class="py-3.5 px-4 text-rose-500">{{ number_format($sup->failed) }}</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full font-semibold {{ $sup->delivery_rate >= 95 ? 'bg-emerald-500/10 text-emerald-500' : 'bg-amber-500/10 text-amber-500' }}">
                                    {{ $sup->delivery_rate }}%
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-mono">{{ $sup->avg_latency }} ms</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- ===================================================================== -->
    <!-- 5. TAB SENDER ANALYSIS                                                -->
    <!-- ===================================================================== -->
    @if ($activeTab === 'sender')
        <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 overflow-x-auto">
            <h3 class="text-sm font-bold text-zinc-900 dark:text-white mb-1">Ranking & Distribusi Sender ID (Masking Brand)</h3>
            <p class="text-xs text-zinc-500 mb-5">Analisis pangsa trafik dan tingkat keberhasilan pengiriman per identitas pengirim.</p>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-zinc-200 dark:border-zinc-800 text-zinc-500 uppercase">
                        <th class="py-3 px-4">Rank</th>
                        <th class="py-3 px-4">Sender ID</th>
                        <th class="py-3 px-4">Volume SMS</th>
                        <th class="py-3 px-4">Traffic Share</th>
                        <th class="py-3 px-4">Delivery Rate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach ($senderStats as $index => $snd)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-950/60">
                            <td class="py-3.5 px-4 font-bold text-zinc-400">#{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4 font-bold text-indigo-500">{{ $snd->sender }}</td>
                            <td class="py-3.5 px-4">{{ number_format($snd->total) }}</td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-24 h-1.5 rounded-full bg-zinc-200 dark:bg-zinc-800 overflow-hidden">
                                        <div class="h-full bg-indigo-500" style="width: {{ min(100, $snd->share) }}%"></div>
                                    </div>
                                    <span>{{ $snd->share }}%</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-emerald-500">{{ $snd->delivery_rate }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- ===================================================================== -->
    <!-- 6 & 7. TAB KHUSUS ROLE ADMIN (ANOMALY DASHBOARD + AUDIT & USER MGMT)  -->
    <!-- ===================================================================== -->
    @role('admin')
        @if ($activeTab === 'anomaly')
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                    <h3 class="text-sm font-bold text-zinc-900 dark:text-white mb-1">Deteksi Anomali Trafik & Kegagalan</h3>
                    <p class="text-xs text-zinc-500 mb-4">Rute dengan tingkat kegagalan > 10% atau latensi gateway > 800 ms.</p>

                    @if ($anomalies->isEmpty())
                        <div class="p-6 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-xs text-emerald-500 text-center">
                            Tidak ada anomali terdeteksi pada rentang waktu ini. Seluruh jalur normal.
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach ($anomalies as $item)
                                <div class="p-4 rounded-xl bg-rose-500/5 border border-rose-500/25 flex items-center justify-between">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-rose-500 text-white">{{ $item->severity }}</span>
                                            <span class="text-xs font-bold text-zinc-900 dark:text-white">{{ $item->supplier }} → {{ $item->region }}</span>
                                        </div>
                                        <div class="text-xs text-zinc-500 mt-1">Sender: <strong class="text-zinc-700 dark:text-zinc-300">{{ $item->sender }}</strong> • Latensi: {{ $item->avg_latency }} ms</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm font-bold text-rose-500">{{ $item->failure_rate }}% Fail</div>
                                        <div class="text-[11px] text-zinc-500">{{ number_format($item->failed) }} / {{ number_format($item->total) }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-5 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                    <span class="px-2.5 py-1 rounded-full bg-indigo-500/10 text-indigo-500 text-[10px] font-bold uppercase">Executive Decision Support</span>
                    <h3 class="mt-3 text-sm font-bold text-zinc-900 dark:text-white">Simulasi What-If Lonjakan Trafik</h3>
                    <p class="text-xs text-zinc-500 mt-1">Simulasikan kenaikan volume kampanye/OTP untuk menguji ketahanan kapasitas tiap supplier.</p>

                    <div class="mt-5 p-4 rounded-xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800">
                        <div class="flex justify-between text-xs font-semibold mb-2">
                            <span>Proyeksi Lonjakan Trafik</span>
                            <span class="text-indigo-500">+{{ $whatIfGrowth }}%</span>
                        </div>
                        <input type="range" min="5" max="150" step="5" wire:model.live="whatIfGrowth" class="w-full accent-indigo-600 cursor-pointer">
                    </div>

                    <div class="mt-4 space-y-2.5">
                        @foreach ($supplierStats as $sup)
                            <div class="p-3 rounded-xl border {{ $sup->is_overloaded ? 'bg-rose-500/10 border-rose-500/30' : 'bg-zinc-50 dark:bg-zinc-950 border-zinc-200 dark:border-zinc-800' }} text-xs flex justify-between items-center">
                                <div>
                                    <div class="font-bold">{{ $sup->supplier }}</div>
                                    <div class="text-[11px] text-zinc-500">Proyeksi: {{ number_format($sup->projected_volume) }} SMS</div>
                                </div>
                                <span class="font-bold {{ $sup->is_overloaded ? 'text-rose-500' : 'text-emerald-500' }}">
                                    {{ $sup->is_overloaded ? 'OVERLOAD SLA' : 'KAPASITAS AMAN' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        @if ($activeTab === 'audit')
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Panel Manajemen Pengguna & Role -->
                <div class="lg:col-span-5 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                    <h3 class="text-sm font-bold text-zinc-900 dark:text-white mb-1">Manajemen Pengguna & Role RBAC</h3>
                    <p class="text-xs text-zinc-500 mb-4">Atur hak akses akun antara Admin (penuh) dan User (hanya grafik).</p>

                    <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($usersList as $usr)
                            @php $currentRole = $usr->roles->first()?->name ?? 'user'; @endphp
                            <div class="py-3 flex items-center justify-between gap-2 text-xs">
                                <div class="min-w-0">
                                    <div class="font-bold text-zinc-900 dark:text-white truncate">{{ $usr->name }}</div>
                                    <div class="text-[11px] text-zinc-500 truncate">{{ $usr->email }}</div>
                                </div>
                                <select
                                    wire:change="updateUserRole({{ $usr->id }}, $event.target.value)"
                                    class="px-2.5 py-1.5 rounded-lg bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 text-xs font-semibold"
                                >
                                    <option value="admin" @selected($currentRole === 'admin')>Admin</option>
                                    <option value="user" @selected($currentRole === 'user')>User</option>
                                </select>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Tabel Audit Log Aktivitas Login -->
                <div class="lg:col-span-7 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 overflow-x-auto">
                    <h3 class="text-sm font-bold text-zinc-900 dark:text-white mb-1">Audit Log Aktivitas Login</h3>
                    <p class="text-xs text-zinc-500 mb-4">Rekaman percobaan masuk (berhasil maupun gagal) secara real-time.</p>

                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-zinc-200 dark:border-zinc-800 text-zinc-500 uppercase">
                                <th class="py-2.5 px-3">Waktu</th>
                                <th class="py-2.5 px-3">Email</th>
                                <th class="py-2.5 px-3">Alamat IP</th>
                                <th class="py-2.5 px-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @forelse ($loginLogs as $log)
                                <tr>
                                    <td class="py-2.5 px-3 font-mono text-[11px] text-zinc-500">
                                        {{ $log->logged_in_at->format('d M Y H:i:s') }}
                                    </td>
                                    <td class="py-2.5 px-3 font-semibold text-zinc-800 dark:text-zinc-200">{{ $log->email }}</td>
                                    <td class="py-2.5 px-3 font-mono text-[11px]">{{ $log->ip_address }}</td>
                                    <td class="py-2.5 px-3">
                                        @if ($log->status === 'success')
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-500 font-semibold text-[11px]">Berhasil</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full bg-rose-500/10 text-rose-500 font-semibold text-[11px]">Gagal</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-zinc-500">Belum ada riwayat login tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endrole
</div>