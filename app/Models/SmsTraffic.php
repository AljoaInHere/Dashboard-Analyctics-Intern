<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property Carbon $tanggal
 * @property string $operator
 * @property string|null $region
 * @property string|null $province
 * @property string|null $supplier
 * @property string|null $sender
 * @property int $total_dikirim
 * @property int $total_sukses
 * @property int $total_gagal
 * @property int $latency_ms
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read float $delivery_rate
 */
class SmsTraffic extends Model
{
    use HasFactory;

    protected $table = 'sms_traffics';

    protected $fillable = [
        'tanggal',
        'operator',
        'region',
        'province',
        'supplier',
        'sender',
        'total_dikirim',
        'total_sukses',
        'total_gagal',
        'latency_ms',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'total_dikirim' => 'integer',
            'total_sukses' => 'integer',
            'total_gagal' => 'integer',
            'latency_ms' => 'integer',
        ];
    }

    protected function deliveryRate(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->total_dikirim > 0
                ? round(($this->total_sukses / $this->total_dikirim) * 100, 2)
                : 0.0
        );
    }

    public function scopeForOperator(Builder $query, ?string $operator): Builder
    {
        if ($operator && $operator !== 'all') {
            return $query->where('operator', $operator);
        }

        return $query;
    }

    public function scopeBetweenDates(Builder $query, ?string $startDate, ?string $endDate): Builder
    {
        if ($startDate && $endDate) {
            return $query->whereBetween('tanggal', [$startDate, $endDate]);
        }

        if ($startDate) {
            return $query->where('tanggal', '>=', $startDate);
        }

        if ($endDate) {
            return $query->where('tanggal', '<=', $endDate);
        }

        return $query;
    }

    public function scopeForMonth(Builder $query, ?int $month = null, ?int $year = null): Builder
    {
        $month = $month ?? Carbon::now()->month;
        $year = $year ?? Carbon::now()->year;

        return $query->whereMonth('tanggal', $month)->whereYear('tanggal', $year);
    }

    public function scopeRecentDays(Builder $query, int $days = 7): Builder
    {
        return $query->where('tanggal', '>=', Carbon::now()->subDays($days));
    }
}