<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DeliveryZip;

class DeliveryZipSeeder extends Seeder
{
    public function run(): void
    {
        $zips = [
            '67591', // Shop PLZ
            '67547','67549','67550','67551', // Worms
            '55232', // Alzey
            '67227', // Frankenthal
        ];

        foreach ($zips as $zip) {
            DeliveryZip::firstOrCreate(['postal_code' => $zip], ['is_active' => true]);
        }
    }
}
