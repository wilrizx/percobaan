<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Karyawan;
use Illuminate\Support\Str;

class KaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('SG1A3263')->insert([
            'uuid' => Str::uuid(),
            'id_karyawan' => 123456,
            'nama_karyawan' => 'Wildan Habibi',
            'jabatan' => 'internship',
            'status' => 'Hadir',
            'masuk' => '08:00:00',
            'keluar' => '16:00:00'
        ]);
        //
    }
}
