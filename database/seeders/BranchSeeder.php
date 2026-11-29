<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $defaultWhatsapp = (string) (config('fotokita.whatsapp') ?: '6287855473436');

        $branches = [
            [
                'name' => 'FotoKita Studio Ponorogo',
                'city' => 'Ponorogo',
                'type' => 'permanent',
                'address' => 'Jl. Soekarno Hatta No. 10, Banyudono, Kec. Ponorogo, Kab. Ponorogo, Jawa Timur',
                'open_time' => '10.00 WIB',
                'close_time' => '21.00 WIB',
                'open_days' => 'Senin – Minggu',
                'closed_days' => 'Tidak ada (Tutup Hari Raya)',
                'operating_hours' => 'Setiap Hari, 10.00 – 21.00 WIB',
                'whatsapp_number' => $defaultWhatsapp,
                'latitude' => -7.86850000,
                'longitude' => 111.46200000,
                'is_active' => true,
            ],
            [
                'name' => 'FotoKita Studio Jember',
                'city' => 'Jember',
                'type' => 'popup',
                'address' => 'Jl. Kalimantan No. 25, Sumbersari, Kec. Sumbersari, Kab. Jember, Jawa Timur',
                'open_time' => '10.00 WIB',
                'close_time' => '21.00 WIB',
                'open_days' => 'Selasa – Minggu',
                'closed_days' => 'Senin',
                'operating_hours' => 'Selasa – Minggu, 10.00 – 21.00 WIB',
                'whatsapp_number' => $defaultWhatsapp,
                'latitude' => -8.17240000,
                'longitude' => 113.70070000,
                'is_active' => true,
            ],
        ];

        foreach ($branches as $branch) {
            Branch::updateOrCreate(
                ['name' => $branch['name']],
                $branch
            );
        }
    }
}
