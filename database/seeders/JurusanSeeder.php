<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Jurusan::create([
            'kode_jurusan' => 'JRS-001',
            'nama_jurusan' => 'Operator Komputer',
            'durasi' => '3 Bulan',
            'biaya' => 1500000
        ]);

        \App\Models\Jurusan::create([
            'kode_jurusan' => 'JRS-002',
            'nama_jurusan' => 'Desain Grafis',
            'durasi' => '4 Bulan',
            'biaya' => 2000000
        ]);

        \App\Models\Jurusan::create([
            'kode_jurusan' => 'JRS-003',
            'nama_jurusan' => 'Digital Marketing',
            'durasi' => '6 Bulan',
            'biaya' => 3500000
        ]);
    }
}
