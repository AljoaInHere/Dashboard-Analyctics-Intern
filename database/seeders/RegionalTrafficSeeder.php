<?php

namespace Database\Seeders;

use App\Models\SmsTraffic;
use Illuminate\Database\Seeder;

class RegionalTrafficSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            ['Jawa & Bali', 'DKI Jakarta'],
            ['Jawa & Bali', 'Jawa Barat'],
            ['Jawa & Bali', 'Jawa Tengah'],
            ['Jawa & Bali', 'Jawa Timur'],
            ['Jawa & Bali', 'Bali'],
            ['Sumatera', 'Sumatera Utara'],
            ['Sumatera', 'Riau'],
            ['Kalimantan', 'Kalimantan Timur'],
            ['Sulawesi', 'Sulawesi Selatan'],
        ];

        $senders = ['TOKOPEDIA', 'SHOPEE', 'GOJEK', 'BCA-OTP', 'BRI-INFO', 'DANA-ID'];

        SmsTraffic::query()->each(function (SmsTraffic $row, int $index) use ($locations, $senders) {
            $loc = $locations[$index % count($locations)];
            $row->update([
                'region'     => $loc[0],
                'province'   => $loc[1],
                'sender'     => $senders[$index % count($senders)],
                'latency_ms' => rand(85, 950),
            ]);
        });
    }
}