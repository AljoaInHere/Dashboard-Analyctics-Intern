<?php

namespace App\Livewire;

use App\Models\SmsTraffic;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class DashboardAnalytics extends Component
{
    public string $activeTab = 'overview'; // overview | regional | traffic | supplier | sender | anomaly | audit
    public string $dateRange = '7d';
    public ?string $selectedRegion = null;
    public int $whatIfGrowth = 25;

    private function isAdmin(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['anomaly', 'audit'], true) && ! $this->isAdmin()) {
            abort(403, 'Akses ditolak. Fitur ini khusus Administrator.');
        }

        $this->activeTab = $tab;
        $this->dispatch('tab-changed', tab: $tab);
    }

    public function drilldownRegion(?string $region): void
    {
        $this->selectedRegion = ($this->selectedRegion === $region) ? null : $region;
    }

    public function updateUserRole(int $userId, string $roleName): void
    {
        abort_unless($this->isAdmin(), 403);
        abort_unless(in_array($roleName, ['admin', 'user'], true), 422);

        $target = User::findOrFail($userId);
        Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        $target->syncRoles([$roleName]);
    }

    public function exportCsv()
    {
        abort_unless($this->isAdmin(), 403);

        $rows = $this->baseQuery()
            ->select('tanggal', 'region', 'province', 'operator', 'sender', 'total_dikirim', 'total_sukses', 'total_gagal', 'latency_ms')
            ->orderByDesc('tanggal')
            ->get();

        $filename = 'laporan-sms-a2p-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tanggal', 'Region', 'Provinsi', 'Operator', 'Sender', 'Total Dikirim', 'Sukses', 'Gagal', 'Latency (ms)']);

            foreach ($rows as $r) {
                fputcsv($handle, [
                    $r->tanggal?->format('Y-m-d'),
                    $r->region,
                    $r->province,
                    $r->operator,
                    $r->sender,
                    $r->total_dikirim,
                    $r->total_sukses,
                    $r->total_gagal,
                    $r->latency_ms,
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function baseQuery()
    {
        $days = match ($this->dateRange) {
            '24h' => 1,
            '30d' => 30,
            default => 7,
        };

        return SmsTraffic::query()->where('tanggal', '>=', now()->subDays($days)->toDateString());
    }

    public function render()
    {
        $isAdmin = $this->isAdmin();

        if (in_array($this->activeTab, ['anomaly', 'audit'], true) && ! $isAdmin) {
            $this->activeTab = 'overview';
        }

        $base = $this->baseQuery();

        // 1. OVERVIEW METRICS
        $totalTraffic = (int) (clone $base)->sum('total_dikirim');
        $deliveredCount = (int) (clone $base)->sum('total_sukses');
        $failedCount = (int) (clone $base)->sum('total_gagal');
        $deliveryRate = $totalTraffic > 0 ? round(($deliveredCount / $totalTraffic) * 100, 2) : 0;
        $avgLatency = round((clone $base)->avg('latency_ms') ?? 120);

        // 2. REGIONAL ANALYSIS & HEATMAP PROVINSI + DRILLDOWN
        $regionalSummary = (clone $base)
            ->select(
                DB::raw("COALESCE(region, 'Jawa & Bali') as region"),
                DB::raw('SUM(total_dikirim) as total'),
                DB::raw('SUM(total_sukses) as delivered'),
                DB::raw('ROUND(AVG(latency_ms), 0) as avg_latency')
            )
            ->groupBy('region')
            ->orderByDesc('total')
            ->get();

        $provinceHeatmap = (clone $base)
            ->when($this->selectedRegion, fn ($q) => $q->where('region', $this->selectedRegion))
            ->select(
                DB::raw("COALESCE(province, 'DKI Jakarta') as province"),
                DB::raw("COALESCE(region, 'Jawa & Bali') as region"),
                DB::raw('SUM(total_dikirim) as volume'),
                DB::raw('ROUND(SUM(total_sukses) * 100.0 / NULLIF(SUM(total_dikirim), 0), 1) as success_rate')
            )
            ->groupBy('province', 'region')
            ->orderByDesc('volume')
            ->get();

        // 3. TRAFFIC ANALYSIS (TEMPORAL QUERY PEAK HOUR 00-23)
        $driver = DB::getDriverName();
        $hourExpr = $driver === 'sqlite'
            ? "CAST(strftime('%H', created_at) AS INTEGER)"
            : 'HOUR(created_at)';

        $hourlyTraffic = (clone $base)
            ->select(
                DB::raw("{$hourExpr} as hour"),
                DB::raw('SUM(total_dikirim) as total'),
                DB::raw('SUM(total_gagal) as failed')
            )
            ->groupBy('hour')
            ->orderBy('hour')
            ->get()
            ->keyBy('hour');

        $peakHourRow = $hourlyTraffic->sortByDesc('total')->first();
        $peakHour = $peakHourRow ? sprintf('%02d:00 - %02d:59', $peakHourRow->hour, $peakHourRow->hour) : '-';

        // 4. SUPPLIER ANALYSIS
        $supplierStats = (clone $base)
            ->select(
                DB::raw('COALESCE(supplier, operator) as supplier'),
                DB::raw('SUM(total_dikirim) as total'),
                DB::raw('SUM(total_sukses) as delivered'),
                DB::raw('SUM(total_gagal) as failed'),
                DB::raw('ROUND(AVG(latency_ms), 0) as avg_latency')
            )
            ->groupBy(DB::raw('COALESCE(supplier, operator)'))
            ->orderByDesc('total')
            ->get()
            ->map(function ($row) {
                $row->delivery_rate = $row->total > 0 ? round(($row->delivered / $row->total) * 100, 2) : 0;
                $row->projected_volume = (int) round($row->total * (1 + ($this->whatIfGrowth / 100)));
                $row->capacity_limit = 50000;
                $row->is_overloaded = $row->projected_volume > $row->capacity_limit;
                return $row;
            });

        // 5. SENDER ANALYSIS
        $senderStats = (clone $base)
            ->select(
                DB::raw("COALESCE(sender, 'OTP-SYSTEM') as sender"),
                DB::raw('SUM(total_dikirim) as total'),
                DB::raw('SUM(total_sukses) as delivered'),
                DB::raw('SUM(total_gagal) as failed')
            )
            ->groupBy('sender')
            ->orderByDesc('total')
            ->limit(15)
            ->get()
            ->map(function ($row) use ($totalTraffic) {
                $row->share = $totalTraffic > 0 ? round(($row->total / $totalTraffic) * 100, 1) : 0;
                $row->delivery_rate = $row->total > 0 ? round(($row->delivered / $row->total) * 100, 2) : 0;
                return $row;
            });

        // 6. ANOMALY & AUDIT LOG (KHUSUS ADMIN)
        $anomalies = $isAdmin
            ? (clone $base)
                ->select(
                    DB::raw("COALESCE(region, 'Jawa & Bali') as region"),
                    DB::raw('COALESCE(supplier, operator) as supplier'),
                    DB::raw("COALESCE(sender, 'OTP-SYSTEM') as sender"),
                    DB::raw('SUM(total_dikirim) as total'),
                    DB::raw('SUM(total_gagal) as failed'),
                    DB::raw('ROUND(AVG(latency_ms), 0) as avg_latency')
                )
                ->groupBy('region', DB::raw('COALESCE(supplier, operator)'), 'sender')
                ->havingRaw('(SUM(total_gagal) * 100.0 / NULLIF(SUM(total_dikirim), 0)) > 10 OR AVG(latency_ms) > 800')
                ->orderByDesc('failed')
                ->limit(10)
                ->get()
                ->map(function ($item) {
                    $item->failure_rate = $item->total > 0 ? round(($item->failed / $item->total) * 100, 1) : 0;
                    $item->severity = $item->failure_rate >= 25 ? 'CRITICAL' : 'WARNING';
                    return $item;
                })
            : collect();

        $loginLogs = ($isAdmin && \Illuminate\Support\Facades\Schema::hasTable('login_logs')) ? \Illuminate\Support\Facades\DB::table('login_logs')->latest('logged_in_at')->limit(25)->get() : collect();
        $usersList = $isAdmin ? User::with('roles')->orderBy('id')->get() : collect();

        return view('livewire.dashboard-analytics', compact(
            'totalTraffic', 'deliveredCount', 'failedCount', 'deliveryRate', 'avgLatency',
            'regionalSummary', 'provinceHeatmap',
            'hourlyTraffic', 'peakHour',
            'supplierStats', 'senderStats',
            'anomalies', 'loginLogs', 'usersList'
        ));
    }
}