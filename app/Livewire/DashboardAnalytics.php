<?php

namespace App\Livewire;

use App\Models\SmsTraffic;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Url;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class DashboardAnalytics extends Component
{
    #[Url(as: 'tab', history: true)]
    public string $activeTab = 'overview'; // overview | regional | traffic | supplier | sender | anomaly | audit

    #[Url(as: 'range', history: true)]
    public string $dateRange = 'all';

    #[Url(as: 'region', history: true)]
    public ?string $selectedRegion = null;

    #[Url(as: 'supplier', history: true)]
    public ?string $selectedSupplier = null;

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
        $val = ($region === '' || $region === 'all') ? null : $region;
        $this->selectedRegion = ($this->selectedRegion === $val) ? null : $val;
    }

    public function resetAllFilters(): void
    {
        $this->dateRange = 'all';
        $this->selectedRegion = null;
        $this->selectedSupplier = null;
    }

    public function updateUserRole(int $userId, string $roleName): void
    {
        abort_unless($this->isAdmin(), 403);
        abort_unless(in_array($roleName, ['admin', 'user'], true), 422);

        $target = User::findOrFail($userId);
        Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        $target->syncRoles([$roleName]);
    }

    private function getLatestDataTimestamp(): Carbon
    {
        $maxDateStr = Cache::remember('a2p_latest_created_at_str', 600, function () {
            $maxDate = SmsTraffic::query()->max('created_at');
            return $maxDate ? (string) $maxDate : now()->toDateTimeString();
        });

        return Carbon::parse($maxDateStr);
    }

    private function regionExpr(): string
    {
        return "COALESCE(NULLIF(TRIM(region_area), ''), 'Lainnya / Unmapped')";
    }

    private function supplierExpr(): string
    {
        return "COALESCE(NULLIF(TRIM(supplier), ''), NULLIF(TRIM(supplier_systemid), ''), 'Direct-Gateway')";
    }

    private function baseQuery(bool $applyRegion = true, bool $applySupplier = true)
    {
        $q = SmsTraffic::query();

        if ($this->dateRange !== 'all') {
            $days = match ($this->dateRange) {
                '24h' => 1,
                '7d'  => 7,
                default => 30,
            };

            $anchor = $this->getLatestDataTimestamp();
            $start = $anchor->copy()->subDays($days)->toDateTimeString();
            $q->where('created_at', '>=', $start);
        }

        if ($applyRegion && filled($this->selectedRegion)) {
            $q->whereRaw($this->regionExpr() . ' = ?', [$this->selectedRegion]);
        }

        if ($applySupplier && filled($this->selectedSupplier)) {
            $q->whereRaw($this->supplierExpr() . ' = ?', [$this->selectedSupplier]);
        }

        return $q;
    }

    public function exportCsv()
    {
        abort_unless($this->isAdmin(), 403);

        $rows = $this->baseQuery()
            ->select(
                'created_at',
                DB::raw($this->regionExpr() . ' as region'),
                DB::raw("COALESCE(NULLIF(TRIM(province_area), ''), 'Lainnya / Unmapped') as province"),
                DB::raw("COALESCE(NULLIF(TRIM(customer), ''), customer_systemid, '-') as customer"),
                DB::raw($this->supplierExpr() . ' as supplier'),
                DB::raw("COALESCE(NULLIF(TRIM(senderid), ''), '-') as sender"),
                'msisdn',
                'sms_status'
            )
            ->orderByDesc('created_at')
            ->limit(15000)
            ->get();

        $filename = 'laporan-sms-a2p-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Waktu (UTC)', 'Region', 'Provinsi', 'Customer', 'Supplier', 'Sender ID', 'MSISDN', 'Status SMS']);

            foreach ($rows as $r) {
                fputcsv($handle, [
                    $r->created_at?->format('Y-m-d H:i:s'),
                    $r->region,
                    $r->province,
                    $r->customer,
                    $r->supplier,
                    $r->sender,
                    trim((string) $r->msisdn),
                    $r->sms_status,
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
    public function deleteUser(int $userId): void
    {
        if (! $this->isAdmin()) {
            abort(403, 'Akses ditolak. Hanya Administrator yang dapat menghapus akun.');
        }

        if (auth()->id() === $userId) {
            session()->flash('rbac_error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');
            return;
        }

        $user = User::find($userId);
        if ($user) {
            $deletedEmail = $user->email;
            $user->roles()->detach();
            \Illuminate\Support\Facades\DB::table('sessions')->where('user_id', $userId)->delete();
            $user->delete();
            session()->flash('rbac_status', "Akun {$deletedEmail} berhasil dihapus permanen dan harus mendaftar ulang.");
        }
    }


    public function render()
    {
        @set_time_limit(120);

        $isAdmin = $this->isAdmin();

        if (in_array($this->activeTab, ['anomaly', 'audit'], true) && ! $isAdmin) {
            $this->activeTab = 'overview';
        }

        // Daftar opsi dropdown filter multi-dimensi
        $filterOptions = Cache::remember('a2p_filter_options_v1', 600, function () {
            $regions = SmsTraffic::query()
                ->selectRaw($this->regionExpr() . ' as name')
                ->groupByRaw($this->regionExpr())
                ->orderBy('name')
                ->pluck('name')
                ->all();

            $suppliers = SmsTraffic::query()
                ->selectRaw($this->supplierExpr() . ' as name')
                ->groupByRaw($this->supplierExpr())
                ->orderBy('name')
                ->pluck('name')
                ->all();

            return compact('regions', 'suppliers');
        });

        $cacheKey = sprintf(
            'a2p_analytics_v5_multidim_%s_%s_%s_%s',
            $this->dateRange,
            md5((string) ($this->selectedRegion ?? 'all')),
            md5((string) ($this->selectedSupplier ?? 'all')),
            $isAdmin ? 'admin' : 'user'
        );

        $metrics = Cache::remember($cacheKey, 300, function () use ($isAdmin) {
            $base = $this->baseQuery();
            $regionExpr = $this->regionExpr();
            $provinceExpr = "COALESCE(NULLIF(TRIM(province_area), ''), 'Lainnya / Unmapped')";
            $supplierExpr = $this->supplierExpr();
            $senderExpr = "COALESCE(NULLIF(TRIM(senderid), ''), 'UNKNOWN-SENDER')";
            $customerExpr = "COALESCE(NULLIF(TRIM(customer), ''), NULLIF(TRIM(customer_systemid), ''), 'Unknown')";

            // 1. OVERVIEW METRICS
            $overviewAgg = (clone $base)
                ->selectRaw("
                    COUNT(*) as total_traffic,
                    SUM(CASE WHEN sms_status = 'DELIVRD' THEN 1 ELSE 0 END) as delivered_count,
                    SUM(CASE WHEN sms_status <> 'DELIVRD' THEN 1 ELSE 0 END) as failed_count,
                    COUNT(DISTINCT TRIM(msisdn)) as unique_msisdn
                ")
                ->first();

            $totalTraffic = (int) ($overviewAgg->total_traffic ?? 0);
            $deliveredCount = (int) ($overviewAgg->delivered_count ?? 0);
            $failedCount = (int) ($overviewAgg->failed_count ?? 0);
            $uniqueMsisdn = (int) ($overviewAgg->unique_msisdn ?? 0);
            $deliveryRate = $totalTraffic > 0 ? round(($deliveredCount / $totalTraffic) * 100, 2) : 0;
            $failureRate = $totalTraffic > 0 ? round(($failedCount / $totalTraffic) * 100, 2) : 0;

            // Tren Trafik Periodik
            $bucketExpr = $this->dateRange === 'all'
                ? "TO_CHAR(DATE_TRUNC('month', created_at), 'YYYY-MM')"
                : ($this->dateRange === '24h'
                    ? "TO_CHAR(DATE_TRUNC('hour', created_at), 'HH24:00')"
                    : "TO_CHAR(DATE_TRUNC('day', created_at), 'DD Mon')");

            $orderExpr = $this->dateRange === 'all'
                ? "DATE_TRUNC('month', created_at)"
                : ($this->dateRange === '24h'
                    ? "DATE_TRUNC('hour', created_at)"
                    : "DATE_TRUNC('day', created_at)");

            $trafficTrend = (clone $base)
                ->selectRaw("
                    {$bucketExpr} as label,
                    {$orderExpr} as sort_key,
                    COUNT(*) as total,
                    SUM(CASE WHEN sms_status = 'DELIVRD' THEN 1 ELSE 0 END) as delivered,
                    SUM(CASE WHEN sms_status <> 'DELIVRD' THEN 1 ELSE 0 END) as failed
                ")
                ->groupByRaw("{$bucketExpr}, {$orderExpr}")
                ->orderByRaw("{$orderExpr} ASC")
                ->get()
                ->map(fn ($r) => $r->getAttributes())
                ->all();

            // 2. REGIONAL SUMMARY (Tetap menampilkan daftar region agar bisa di-drilldown)
            $regionalSummary = $this->baseQuery(applyRegion: false, applySupplier: true)
                ->selectRaw("
                    {$regionExpr} as region,
                    COUNT(*) as total,
                    SUM(CASE WHEN sms_status = 'DELIVRD' THEN 1 ELSE 0 END) as delivered,
                    SUM(CASE WHEN sms_status <> 'DELIVRD' THEN 1 ELSE 0 END) as failed,
                    ROUND(SUM(CASE WHEN sms_status <> 'DELIVRD' THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(*), 0), 2) as failure_rate,
                    COUNT(DISTINCT TRIM(msisdn)) as unique_msisdn
                ")
                ->groupByRaw($regionExpr)
                ->orderByDesc('total')
                ->get()
                ->map(fn ($r) => $r->getAttributes())
                ->all();

            $provinceHeatmap = (clone $base)
                ->selectRaw("
                    {$provinceExpr} as province,
                    {$regionExpr} as region,
                    COUNT(*) as volume,
                    ROUND(SUM(CASE WHEN sms_status = 'DELIVRD' THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(*), 0), 1) as success_rate
                ")
                ->groupByRaw("{$provinceExpr}, {$regionExpr}")
                ->orderByDesc('volume')
                ->get()
                ->map(fn ($r) => $r->getAttributes())
                ->all();

            // 3. TRAFFIC ANALYSIS (PEAK HOUR 00-23)
            $hourlyTraffic = (clone $base)
                ->selectRaw("
                    EXTRACT(HOUR FROM created_at)::int as hour,
                    COUNT(*) as total,
                    SUM(CASE WHEN sms_status <> 'DELIVRD' THEN 1 ELSE 0 END) as failed
                ")
                ->groupByRaw('EXTRACT(HOUR FROM created_at)::int')
                ->orderBy('hour')
                ->get()
                ->map(fn ($r) => $r->getAttributes())
                ->all();

            // 4. SUPPLIER ANALYSIS
            $supplierRaw = (clone $base)
                ->selectRaw("
                    {$supplierExpr} as supplier,
                    COUNT(*) as total,
                    SUM(CASE WHEN sms_status = 'DELIVRD' THEN 1 ELSE 0 END) as delivered,
                    SUM(CASE WHEN sms_status <> 'DELIVRD' THEN 1 ELSE 0 END) as failed,
                    COUNT(DISTINCT NULLIF(TRIM(senderid), '')) as unique_senders
                ")
                ->groupByRaw($supplierExpr)
                ->orderByDesc('total')
                ->get()
                ->map(fn ($r) => $r->getAttributes())
                ->all();

            // 5. SENDER ANALYSIS & TOP CUSTOMERS (Tersaring oleh Region & Supplier yang dipilih)
            $senderRaw = (clone $base)
                ->selectRaw("
                    {$senderExpr} as sender,
                    COUNT(*) as total,
                    SUM(CASE WHEN sms_status = 'DELIVRD' THEN 1 ELSE 0 END) as delivered,
                    SUM(CASE WHEN sms_status <> 'DELIVRD' THEN 1 ELSE 0 END) as failed
                ")
                ->groupByRaw($senderExpr)
                ->orderByDesc('total')
                ->limit(15)
                ->get()
                ->map(fn ($r) => $r->getAttributes())
                ->all();

            $customerRaw = (clone $base)
                ->selectRaw("
                    {$customerExpr} as customer,
                    COUNT(*) as total,
                    SUM(CASE WHEN sms_status = 'DELIVRD' THEN 1 ELSE 0 END) as delivered,
                    SUM(CASE WHEN sms_status <> 'DELIVRD' THEN 1 ELSE 0 END) as failed
                ")
                ->groupByRaw($customerExpr)
                ->orderByDesc('total')
                ->limit(10)
                ->get()
                ->map(fn ($r) => $r->getAttributes())
                ->all();

            $statusBreakdown = (clone $base)
                ->selectRaw("COALESCE(NULLIF(TRIM(sms_status), ''), 'UNKNOWN') as status, COUNT(*) as total")
                ->groupByRaw("COALESCE(NULLIF(TRIM(sms_status), ''), 'UNKNOWN')")
                ->orderByDesc('total')
                ->get()
                ->map(fn ($r) => $r->getAttributes())
                ->all();

            // 6. ANOMALY DETECTION
            $anomaliesRaw = $isAdmin
                ? (clone $base)
                    ->selectRaw("
                        {$regionExpr} as region,
                        {$supplierExpr} as supplier,
                        {$senderExpr} as sender,
                        COUNT(*) as total,
                        SUM(CASE WHEN sms_status <> 'DELIVRD' THEN 1 ELSE 0 END) as failed,
                        MAX(sms_status) FILTER (WHERE sms_status <> 'DELIVRD') as dominant_error
                    ")
                    ->groupByRaw("{$regionExpr}, {$supplierExpr}, {$senderExpr}")
                    ->havingRaw("COUNT(*) >= 5 AND (SUM(CASE WHEN sms_status <> 'DELIVRD' THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(*), 0)) > 10")
                    ->orderByDesc('failed')
                    ->limit(10)
                    ->get()
                    ->map(fn ($r) => $r->getAttributes())
                    ->all()
                : [];

            return compact(
                'totalTraffic', 'deliveredCount', 'failedCount', 'uniqueMsisdn', 'deliveryRate', 'failureRate',
                'trafficTrend', 'regionalSummary', 'provinceHeatmap', 'hourlyTraffic',
                'supplierRaw', 'senderRaw', 'customerRaw', 'statusBreakdown', 'anomaliesRaw'
            );
        });

        $totalTraffic = $metrics['totalTraffic'];
        $deliveredCount = $metrics['deliveredCount'];
        $failedCount = $metrics['failedCount'];
        $uniqueMsisdn = $metrics['uniqueMsisdn'];
        $deliveryRate = $metrics['deliveryRate'];
        $failureRate = $metrics['failureRate'];

        $trafficTrend = collect($metrics['trafficTrend'])->map(fn ($r) => (object) $r);
        $regionalSummary = collect($metrics['regionalSummary'])->map(fn ($r) => (object) $r);
        $provinceHeatmap = collect($metrics['provinceHeatmap'])->map(fn ($r) => (object) $r);
        $hourlyTraffic = collect($metrics['hourlyTraffic'])->map(fn ($r) => (object) $r)->keyBy('hour');

        $peakHourRow = $hourlyTraffic->sortByDesc('total')->first();
        $peakHourVal = data_get($peakHourRow, 'hour');
        $peakHour = $peakHourVal !== null ? sprintf('%02d:00 - %02d:59', (int) $peakHourVal, (int) $peakHourVal) : '-';

        $supplierStats = collect($metrics['supplierRaw'])->map(function ($r) {
            $row = (object) $r;
            $row->delivery_rate = $row->total > 0 ? round(($row->delivered / $row->total) * 100, 2) : 0;
            $row->failure_rate = $row->total > 0 ? round(($row->failed / $row->total) * 100, 2) : 0;
            $row->projected_volume = (int) round($row->total * (1 + ($this->whatIfGrowth / 100)));
            $row->capacity_limit = max(1000, (int) round($row->total * 1.15));
            $row->is_overloaded = $row->projected_volume > $row->capacity_limit;
            return $row;
        });

        $senderStats = collect($metrics['senderRaw'])->map(function ($r) use ($totalTraffic) {
            $row = (object) $r;
            $row->share = $totalTraffic > 0 ? round(($row->total / $totalTraffic) * 100, 1) : 0;
            $row->delivery_rate = $row->total > 0 ? round(($row->delivered / $row->total) * 100, 2) : 0;
            return $row;
        });

        $customerStats = collect($metrics['customerRaw'])->map(function ($r) use ($totalTraffic) {
            $row = (object) $r;
            $row->share = $totalTraffic > 0 ? round(($row->total / $totalTraffic) * 100, 1) : 0;
            $row->delivery_rate = $row->total > 0 ? round(($row->delivered / $row->total) * 100, 2) : 0;
            return $row;
        });

        $statusBreakdown = collect($metrics['statusBreakdown'])->map(function ($r) use ($totalTraffic) {
            $row = (object) $r;
            $row->percentage = $totalTraffic > 0 ? round(($row->total / $totalTraffic) * 100, 2) : 0;
            return $row;
        });

        $anomalies = collect($metrics['anomaliesRaw'])->map(function ($r) {
            $item = (object) $r;
            $item->failure_rate = $item->total > 0 ? round(($item->failed / $item->total) * 100, 1) : 0;
            $item->severity = $item->failure_rate >= 25 ? 'CRITICAL' : 'WARNING';
            return $item;
        });

        $loginLogs = ($isAdmin && Schema::hasTable('login_logs'))
            ? DB::table('login_logs')->latest('logged_in_at')->limit(25)->get()
            : collect();

        $usersList = $isAdmin ? User::with('roles')->orderBy('id')->get() : collect();

        $availableRegions = $filterOptions['regions'];
        $availableSuppliers = $filterOptions['suppliers'];

        return view('livewire.dashboard-analytics', compact(
            'totalTraffic', 'deliveredCount', 'failedCount', 'uniqueMsisdn', 'deliveryRate', 'failureRate',
            'trafficTrend', 'regionalSummary', 'provinceHeatmap',
            'hourlyTraffic', 'peakHour',
            'supplierStats', 'senderStats', 'customerStats', 'statusBreakdown',
            'anomalies', 'loginLogs', 'usersList',
            'availableRegions', 'availableSuppliers'
        ));
    }
}