<?php

namespace Database\Seeders;

use App\Models\Services;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'Konsultasi Dokter', 'description' => 'Pemeriksaan umum oleh dokter hewan', 'price' => 75000,  'duration' => 30],
            ['name' => 'Vaksinasi',         'description' => 'Vaksin dasar kucing/anjing',          'price' => 150000, 'duration' => 20],
            ['name' => 'Grooming',          'description' => 'Mandi, potong kuku, dan sisir bulu',  'price' => 100000, 'duration' => 60],
            ['name' => 'Steril',            'description' => 'Operasi sterilisasi hewan',           'price' => 500000, 'duration' => 120],
            ['name' => 'Penitipan Harian',  'description' => 'Penitipan hewan per hari',            'price' => 60000,  'duration' => 1440],
        ];

        foreach ($services as $service) {
            Services::firstOrCreate(['name' => $service['name']], $service);
        }
    }
}