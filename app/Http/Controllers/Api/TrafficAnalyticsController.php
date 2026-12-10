<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SmsTraffic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrafficAnalyticsController extends Controller
{
    public function summary(Request $request): JsonResponse
    {
        $query = $this->applyFilters($request);

        $agg = $query->selectRaw("
            COUNT(*) as total_traffic,
            SUM(CASE WHEN sms_status = 'DELIVRD' THEN 1 ELSE 0 END) as delivered,
            SUM(CASE WHEN sms_status <> 'DELIVRD' THEN 1 ELSE 0 END) as failed,
            COUNT(DISTINCT TRIM(msisdn)) as unique_msisdn
        ")->first();

        $total = (int) ($agg->total_traffic ?? 0);
        $delivered = (int) ($agg->delivered ?? 0);
        $failed = (int) ($agg->failed ?? 0);

        return response()->json([
            'status' => 'success',
            'filters' => [
                'region' => $request->query('region'),
                'supplier' => $request->query('supplier'),
            ],
            'data' => [
                'total_traffic' => $total,
                'delivered' => $delivered,
                'failed' => $failed,
                'unique_msisdn' => (int) ($agg->unique_msisdn ?? 0),
                'delivery_rate' => $total > 0 ? round(($delivered / $total) * 100, 2) : 0,
                'failure_rate' => $total > 0 ? round(($failed / $total) * 100, 2) : 0,
            ],
        ]);
    }

    public function regional(Request $request): JsonResponse
    {
        $rows = $this->applyFilters($request)
            ->selectRaw("
                COALESCE(NULLIF(TRIM(region_area), ''), 'Lainnya / Unmapped') as region,
                COUNT(*) as total,
                SUM(CASE WHEN sms_status = 'DELIVRD' THEN 1 ELSE 0 END) as delivered,
                SUM(CASE WHEN sms_status <> 'DELIVRD' THEN 1 ELSE 0 END) as failed
            ")
            ->groupByRaw("COALESCE(NULLIF(TRIM(region_area), ''), 'Lainnya / Unmapped')")
            ->orderByDesc('total')
            ->get();

        return response()->json(['status' => 'success', 'data' => $rows]);
    }

    public function suppliers(Request $request): JsonResponse
    {
        $rows = $this->applyFilters($request)
            ->selectRaw("
                COALESCE(NULLIF(TRIM(supplier), ''), NULLIF(TRIM(supplier_systemid), ''), 'Direct-Gateway') as supplier,
                COUNT(*) as total,
                SUM(CASE WHEN sms_status = 'DELIVRD' THEN 1 ELSE 0 END) as delivered,
                SUM(CASE WHEN sms_status <> 'DELIVRD' THEN 1 ELSE 0 END) as failed
            ")
            ->groupByRaw("COALESCE(NULLIF(TRIM(supplier), ''), NULLIF(TRIM(supplier_systemid), ''), 'Direct-Gateway')")
            ->orderByDesc('total')
            ->get();

        return response()->json(['status' => 'success', 'data' => $rows]);
    }

    public function senders(Request $request): JsonResponse
    {
        $rows = $this->applyFilters($request)
            ->selectRaw("
                COALESCE(NULLIF(TRIM(senderid), ''), 'UNKNOWN-SENDER') as sender,
                COUNT(*) as total,
                SUM(CASE WHEN sms_status = 'DELIVRD' THEN 1 ELSE 0 END) as delivered
            ")
            ->groupByRaw("COALESCE(NULLIF(TRIM(senderid), ''), 'UNKNOWN-SENDER')")
            ->orderByDesc('total')
            ->limit(20)
            ->get();

        return response()->json(['status' => 'success', 'data' => $rows]);
    }

    public function hourly(Request $request): JsonResponse
    {
        $rows = $this->applyFilters($request)
            ->selectRaw("
                EXTRACT(HOUR FROM created_at)::int as hour,
                COUNT(*) as total,
                SUM(CASE WHEN sms_status <> 'DELIVRD' THEN 1 ELSE 0 END) as failed
            ")
            ->groupByRaw('EXTRACT(HOUR FROM created_at)::int')
            ->orderBy('hour')
            ->get();

        return response()->json(['status' => 'success', 'data' => $rows]);
    }

    private function applyFilters(Request $request)
    {
        $q = SmsTraffic::query();

        if ($region = $request->query('region')) {
            $q->whereRaw("COALESCE(NULLIF(TRIM(region_area), ''), 'Lainnya / Unmapped') = ?", [$region]);
        }

        if ($supplier = $request->query('supplier')) {
            $q->whereRaw("COALESCE(NULLIF(TRIM(supplier), ''), NULLIF(TRIM(supplier_systemid), ''), 'Direct-Gateway') = ?", [$supplier]);
        }

        return $q;
    }
}