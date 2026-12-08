<div class="space-y-6">
    <!-- Top Filter & Navigation Tabs -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 bg-white dark:bg-zinc-900 p-4 rounded-2xl border border-zinc-200 dark:border-zinc-800">
        <div class="flex flex-wrap gap-1.5">
            <?php
                $tabs = [
                    'overview' => 'Overview',
                    'regional' => 'Regional Analysis',
                    'traffic'  => 'Traffic Analysis',
                    'supplier' => 'Supplier Analysis',
                    'sender'   => 'Sender Analysis',
                ];
            ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <button
                    wire:click="setTab('<?php echo e($key); ?>')"
                    class="px-3.5 py-2 rounded-xl text-xs font-semibold transition cursor-pointer flex items-center gap-1.5
                    <?php echo e($activeTab === $key
                        ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/25'
                        : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>"
                >
                    <span><?php echo e($label); ?></span>
                </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
                <button
                    wire:click="setTab('anomaly')"
                    class="px-3.5 py-2 rounded-xl text-xs font-semibold transition cursor-pointer flex items-center gap-1.5
                    <?php echo e($activeTab === 'anomaly'
                        ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/25'
                        : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>"
                >
                    <span>Anomaly Dashboard</span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($anomalies->count() > 0): ?>
                        <span class="px-1.5 py-0.5 text-[10px] rounded-full bg-rose-500 text-white">
                            <?php echo e($anomalies->count()); ?>

                        </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </button>

                <button
                    wire:click="setTab('audit')"
                    class="px-3.5 py-2 rounded-xl text-xs font-semibold transition cursor-pointer flex items-center gap-1.5
                    <?php echo e($activeTab === 'audit'
                        ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/25'
                        : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800'); ?>"
                >
                    <span>Manajemen & Audit Login</span>
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- Filter Rentang Waktu & Aksi Khusus Admin -->
        <div class="flex flex-wrap items-center gap-2">
            <select wire:model.live="dateRange" class="px-3 py-2 rounded-xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 text-xs font-medium text-zinc-700 dark:text-zinc-200">
                <option value="24h">24 Jam Terakhir</option>
                <option value="7d">7 Hari Terakhir</option>
                <option value="30d">30 Hari Terakhir</option>
            </select>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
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
            <?php else: ?>
                <span class="px-3 py-1.5 rounded-xl bg-zinc-100 dark:bg-zinc-800 text-[11px] font-medium text-zinc-500">
                    Mode User (Read-Only)
                </span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 1. TAB OVERVIEW                                                       -->
    <!-- ===================================================================== -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'overview'): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-5 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <div class="text-xs font-medium text-zinc-500">Total SMS Traffic</div>
                <div class="mt-2 text-2xl font-bold text-zinc-900 dark:text-white"><?php echo e(number_format($totalTraffic)); ?></div>
                <div class="mt-1 text-xs text-indigo-500">Semua operator & region</div>
            </div>
            <div class="p-5 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <div class="text-xs font-medium text-zinc-500">Delivery Rate</div>
                <div class="mt-2 text-2xl font-bold text-emerald-500"><?php echo e($deliveryRate); ?>%</div>
                <div class="mt-1 text-xs text-zinc-400"><?php echo e(number_format($deliveredCount)); ?> terkirim</div>
            </div>
            <div class="p-5 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <div class="text-xs font-medium text-zinc-500">Peak Hour Window</div>
                <div class="mt-2 text-2xl font-bold text-zinc-900 dark:text-white"><?php echo e($peakHour); ?></div>
                <div class="mt-1 text-xs text-amber-500">Beban trafik tertinggi</div>
            </div>
            <div class="p-5 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <div class="text-xs font-medium text-zinc-500">Rata-Rata Latensi</div>
                <div class="mt-2 text-2xl font-bold text-zinc-900 dark:text-white"><?php echo e($avgLatency); ?> ms</div>
                <div class="mt-1 text-xs text-zinc-400">Waktu respons gateway</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <h3 class="text-sm font-bold text-zinc-900 dark:text-white mb-4">Top Region Berdasarkan Volume</h3>
                <div class="space-y-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $regionalSummary->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php $pct = $totalTraffic > 0 ? round(($reg->total / $totalTraffic) * 100) : 0; ?>
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="font-medium text-zinc-700 dark:text-zinc-300"><?php echo e($reg->region); ?></span>
                                <span class="text-zinc-500"><?php echo e(number_format($reg->total)); ?> (<?php echo e($pct); ?>%)</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-zinc-100 dark:bg-zinc-800 overflow-hidden">
                                <div class="h-full bg-indigo-600 rounded-full" style="width: <?php echo e($pct); ?>%"></div>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>

            <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <h3 class="text-sm font-bold text-zinc-900 dark:text-white mb-4">Top 5 Sender ID Aktif</h3>
                <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $senderStats->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $snd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="py-2.5 flex items-center justify-between text-xs">
                            <span class="font-semibold text-zinc-800 dark:text-zinc-200"><?php echo e($snd->sender); ?></span>
                            <div class="flex items-center gap-4">
                                <span class="text-zinc-500"><?php echo e(number_format($snd->total)); ?> SMS</span>
                                <span class="px-2 py-0.5 rounded-md bg-emerald-500/10 text-emerald-500 font-semibold"><?php echo e($snd->delivery_rate); ?>%</span>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- ===================================================================== -->
    <!-- 2. TAB REGIONAL ANALYSIS (PETA LEAFLET & DRILLDOWN REAKTIF)           -->
    <!-- ===================================================================== -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'regional'): ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-zinc-900 dark:text-white">Heatmap Sebaran Trafik Provinsi</h3>
                        <p class="text-xs text-zinc-500">Intensitas warna menunjukkan kepadatan volume pengiriman SMS A2P.</p>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedRegion): ?>
                        <button wire:click="drilldownRegion(null)" class="text-xs px-3 py-1 rounded-lg bg-indigo-500/10 text-indigo-400 hover:bg-indigo-500/20 cursor-pointer">
                            Reset Filter: <?php echo e($selectedRegion); ?> ×
                        </button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div>
                    <!-- Pembawa data JSON reaktif yang selalu diperbarui Livewire -->
                    <div id="province-heatmap-data" data-provinces='<?php echo json_encode($provinceHeatmap, 15, 512) ?>' class="hidden"></div>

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
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $provinceHeatmap->take(9); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $heatClass = $prov->volume > 10000
                                ? 'bg-rose-500/15 border-rose-500/40 text-rose-500'
                                : ($prov->volume > 3000
                                    ? 'bg-amber-500/15 border-amber-500/40 text-amber-500'
                                    : 'bg-emerald-500/15 border-emerald-500/40 text-emerald-500');
                        ?>
                        <div class="p-3 rounded-xl border <?php echo e($heatClass); ?>">
                            <div class="text-xs font-bold truncate"><?php echo e($prov->province ?? 'Tidak Terpetakan'); ?></div>
                            <div class="mt-1 flex justify-between text-[11px] opacity-90">
                                <span><?php echo e(number_format($prov->volume)); ?></span>
                                <span>SR: <?php echo e($prov->success_rate); ?>%</span>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>

            <div class="lg:col-span-5 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <h3 class="text-sm font-bold text-zinc-900 dark:text-white mb-1">Drilldown Wilayah (Region)</h3>
                <p class="text-xs text-zinc-500 mb-4">Klik baris region untuk menyaring detail provinsi di sebelah kiri.</p>

                <div class="space-y-2.5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $regionalSummary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php $sr = $reg->total > 0 ? round(($reg->delivered / $reg->total) * 100, 1) : 0; ?>
                        <button
                            wire:click="drilldownRegion('<?php echo e($reg->region); ?>')"
                            class="w-full text-left p-3.5 rounded-xl border transition cursor-pointer flex items-center justify-between
                            <?php echo e($selectedRegion === $reg->region
                                ? 'bg-indigo-600/15 border-indigo-500 text-indigo-400'
                                : 'bg-zinc-50 dark:bg-zinc-950 border-zinc-200 dark:border-zinc-800 hover:border-indigo-500/50'); ?>"
                        >
                            <div>
                                <div class="text-xs font-bold text-zinc-900 dark:text-white"><?php echo e($reg->region); ?></div>
                                <div class="text-[11px] text-zinc-500 mt-0.5">Latensi: <?php echo e($reg->avg_latency); ?> ms</div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs font-bold text-indigo-500"><?php echo e(number_format($reg->total)); ?> SMS</div>
                                <div class="text-[11px] text-emerald-500">Delivery <?php echo e($sr); ?>%</div>
                            </div>
                        </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- ===================================================================== -->
    <!-- 3. TAB TRAFFIC ANALYSIS                                               -->
    <!-- ===================================================================== -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'traffic'): ?>
        <div class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
                <div>
                    <h3 class="text-sm font-bold text-zinc-900 dark:text-white">Distribusi Trafik Per Jam & Analisis Peak Hour</h3>
                    <p class="text-xs text-zinc-500">Identifikasi jam sibuk pengiriman OTP/Notifikasi A2P sepanjang 24 jam.</p>
                </div>
                <div class="px-3.5 py-2 rounded-xl bg-amber-500/10 border border-amber-500/30 text-xs font-semibold text-amber-500">
                    Peak Hour Terdeteksi: <?php echo e($peakHour); ?>

                </div>
            </div>

            <?php $maxHourVol = max(1, $hourlyTraffic->max('total') ?? 1); ?>
            <div class="grid grid-cols-12 sm:grid-cols-24 gap-1.5 items-end h-56 pt-6 border-b border-zinc-200 dark:border-zinc-800 pb-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($h = 0; $h < 24; $h++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $row = $hourlyTraffic->get($h);
                        $vol = $row ? $row->total : 0;
                        $heightPct = max(4, round(($vol / $maxHourVol) * 100));
                        $isPeak = ($vol === $maxHourVol && $vol > 0);
                    ?>
                    <div class="flex flex-col items-center justify-end h-full group relative">
                        <div class="opacity-0 group-hover:opacity-100 absolute -top-7 px-2 py-0.5 rounded bg-zinc-800 text-white text-[10px] whitespace-nowrap pointer-events-none z-10">
                            <?php echo e(sprintf('%02d:00', $h)); ?> • <?php echo e(number_format($vol)); ?>

                        </div>
                        <div
                            class="w-full rounded-t transition-all <?php echo e($isPeak ? 'bg-amber-500' : 'bg-indigo-600/80 hover:bg-indigo-500'); ?>"
                            style="height: <?php echo e($heightPct); ?>%"
                        ></div>
                        <span class="mt-2 text-[10px] text-zinc-500"><?php echo e(sprintf('%02d', $h)); ?></span>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- ===================================================================== -->
    <!-- 4. TAB SUPPLIER ANALYSIS                                              -->
    <!-- ===================================================================== -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'supplier'): ?>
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
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $supplierStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-950/60">
                            <td class="py-3.5 px-4 font-bold text-zinc-900 dark:text-white"><?php echo e($sup->supplier); ?></td>
                            <td class="py-3.5 px-4"><?php echo e(number_format($sup->total)); ?></td>
                            <td class="py-3.5 px-4 text-emerald-500"><?php echo e(number_format($sup->delivered)); ?></td>
                            <td class="py-3.5 px-4 text-rose-500"><?php echo e(number_format($sup->failed)); ?></td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full font-semibold <?php echo e($sup->delivery_rate >= 95 ? 'bg-emerald-500/10 text-emerald-500' : 'bg-amber-500/10 text-amber-500'); ?>">
                                    <?php echo e($sup->delivery_rate); ?>%
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-mono"><?php echo e($sup->avg_latency); ?> ms</td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- ===================================================================== -->
    <!-- 5. TAB SENDER ANALYSIS                                                -->
    <!-- ===================================================================== -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'sender'): ?>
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
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $senderStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $snd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-950/60">
                            <td class="py-3.5 px-4 font-bold text-zinc-400">#<?php echo e($index + 1); ?></td>
                            <td class="py-3.5 px-4 font-bold text-indigo-500"><?php echo e($snd->sender); ?></td>
                            <td class="py-3.5 px-4"><?php echo e(number_format($snd->total)); ?></td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-24 h-1.5 rounded-full bg-zinc-200 dark:bg-zinc-800 overflow-hidden">
                                        <div class="h-full bg-indigo-500" style="width: <?php echo e(min(100, $snd->share)); ?>%"></div>
                                    </div>
                                    <span><?php echo e($snd->share); ?>%</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-emerald-500"><?php echo e($snd->delivery_rate); ?>%</td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- ===================================================================== -->
    <!-- 6 & 7. TAB KHUSUS ROLE ADMIN (ANOMALY DASHBOARD + AUDIT & USER MGMT)  -->
    <!-- ===================================================================== -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'anomaly'): ?>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                    <h3 class="text-sm font-bold text-zinc-900 dark:text-white mb-1">Deteksi Anomali Trafik & Kegagalan</h3>
                    <p class="text-xs text-zinc-500 mb-4">Rute dengan tingkat kegagalan > 10% atau latensi gateway > 800 ms.</p>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($anomalies->isEmpty()): ?>
                        <div class="p-6 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-xs text-emerald-500 text-center">
                            Tidak ada anomali terdeteksi pada rentang waktu ini. Seluruh jalur normal.
                        </div>
                    <?php else: ?>
                        <div class="space-y-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $anomalies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div class="p-4 rounded-xl bg-rose-500/5 border border-rose-500/25 flex items-center justify-between">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-rose-500 text-white"><?php echo e($item->severity); ?></span>
                                            <span class="text-xs font-bold text-zinc-900 dark:text-white"><?php echo e($item->supplier); ?> → <?php echo e($item->region); ?></span>
                                        </div>
                                        <div class="text-xs text-zinc-500 mt-1">Sender: <strong class="text-zinc-700 dark:text-zinc-300"><?php echo e($item->sender); ?></strong> • Latensi: <?php echo e($item->avg_latency); ?> ms</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm font-bold text-rose-500"><?php echo e($item->failure_rate); ?>% Fail</div>
                                        <div class="text-[11px] text-zinc-500"><?php echo e(number_format($item->failed)); ?> / <?php echo e(number_format($item->total)); ?></div>
                                    </div>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="lg:col-span-5 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                    <span class="px-2.5 py-1 rounded-full bg-indigo-500/10 text-indigo-500 text-[10px] font-bold uppercase">Executive Decision Support</span>
                    <h3 class="mt-3 text-sm font-bold text-zinc-900 dark:text-white">Simulasi What-If Lonjakan Trafik</h3>
                    <p class="text-xs text-zinc-500 mt-1">Simulasikan kenaikan volume kampanye/OTP untuk menguji ketahanan kapasitas tiap supplier.</p>

                    <div class="mt-5 p-4 rounded-xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800">
                        <div class="flex justify-between text-xs font-semibold mb-2">
                            <span>Proyeksi Lonjakan Trafik</span>
                            <span class="text-indigo-500">+<?php echo e($whatIfGrowth); ?>%</span>
                        </div>
                        <input type="range" min="5" max="150" step="5" wire:model.live="whatIfGrowth" class="w-full accent-indigo-600 cursor-pointer">
                    </div>

                    <div class="mt-4 space-y-2.5">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $supplierStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="p-3 rounded-xl border <?php echo e($sup->is_overloaded ? 'bg-rose-500/10 border-rose-500/30' : 'bg-zinc-50 dark:bg-zinc-950 border-zinc-200 dark:border-zinc-800'); ?> text-xs flex justify-between items-center">
                                <div>
                                    <div class="font-bold"><?php echo e($sup->supplier); ?></div>
                                    <div class="text-[11px] text-zinc-500">Proyeksi: <?php echo e(number_format($sup->projected_volume)); ?> SMS</div>
                                </div>
                                <span class="font-bold <?php echo e($sup->is_overloaded ? 'text-rose-500' : 'text-emerald-500'); ?>">
                                    <?php echo e($sup->is_overloaded ? 'OVERLOAD SLA' : 'KAPASITAS AMAN'); ?>

                                </span>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'audit'): ?>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Panel Manajemen Pengguna & Role -->
                <div class="lg:col-span-5 p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                    <h3 class="text-sm font-bold text-zinc-900 dark:text-white mb-1">Manajemen Pengguna & Role RBAC</h3>
                    <p class="text-xs text-zinc-500 mb-4">Atur hak akses akun antara Admin (penuh) dan User (hanya grafik).</p>

                    <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $usersList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php $currentRole = $usr->roles->first()?->name ?? 'user'; ?>
                            <div class="py-3 flex items-center justify-between gap-2 text-xs">
                                <div class="min-w-0">
                                    <div class="font-bold text-zinc-900 dark:text-white truncate"><?php echo e($usr->name); ?></div>
                                    <div class="text-[11px] text-zinc-500 truncate"><?php echo e($usr->email); ?></div>
                                </div>
                                <select
                                    wire:change="updateUserRole(<?php echo e($usr->id); ?>, $event.target.value)"
                                    class="px-2.5 py-1.5 rounded-lg bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 text-xs font-semibold"
                                >
                                    <option value="admin" <?php if($currentRole === 'admin'): echo 'selected'; endif; ?>>Admin</option>
                                    <option value="user" <?php if($currentRole === 'user'): echo 'selected'; endif; ?>>User</option>
                                </select>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $loginLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <tr>
                                    <td class="py-2.5 px-3 font-mono text-[11px] text-zinc-500">
                                        <?php echo e($log->logged_in_at->format('d M Y H:i:s')); ?>

                                    </td>
                                    <td class="py-2.5 px-3 font-semibold text-zinc-800 dark:text-zinc-200"><?php echo e($log->email); ?></td>
                                    <td class="py-2.5 px-3 font-mono text-[11px]"><?php echo e($log->ip_address); ?></td>
                                    <td class="py-2.5 px-3">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->status === 'success'): ?>
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-500 font-semibold text-[11px]">Berhasil</span>
                                        <?php else: ?>
                                            <span class="px-2 py-0.5 rounded-full bg-rose-500/10 text-rose-500 font-semibold text-[11px]">Gagal</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>
                                </tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-zinc-500">Belum ada riwayat login tercatat.</td>
                                </tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div><?php /**PATH C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\resources\views/livewire/dashboard-analytics.blade.php ENDPATH**/ ?>