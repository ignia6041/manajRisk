<?php

namespace Database\Seeders;

use App\Models\SatuanKerja;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SatuanKerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    use WithoutModelEvents;
    public function run(): void
    {
        //
        SatuanKerja::create(
            [
                // 'name' => 'Jane Doe',
                'kode_satker' => '1300',
                'nama_satker' => 'BPS Provinsi Sumatera Barat'
            ],
            [
                'kode_satker' => '1301',
                'nama_satker' => 'BPS Kabupaten Kepulauan Mentawai'
            ],
            [
                'kode_satker' => '1302',
                'nama_satker' => 'BPS Kabupaten Pesisir Selatan'
            ],
            [
                'kode_satker' => '1303',
                'nama_satker' => 'BPS Kabupaten Solok'
            ],
            [
                'kode_satker' => '1304',
                'nama_satker' => 'BPS Kabupaten Sijunjung'
            ],
            [
                'kode_satker' => '1305',
                'nama_satker' => 'BPS Kabupaten Tanah Datar'
            ],
            [
                'kode_satker' => '1306',
                'nama_satker' => 'BPS Kabupaten Padang Pariaman'
            ],
        );
    }
}
