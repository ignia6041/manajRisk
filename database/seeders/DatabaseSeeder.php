<?php

namespace Database\Seeders;

use App\Models\DataPegawai;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // Ambil data dari tabel sumber
        // $sources = DataPegawai::with('satuanKerja')->get();

        // foreach ($sources as $source) {
        //     DB::table('users')->insert([
        //         'id_datapegawai' => $source->id,
        //         'email' => $source->username_pegawai . "@bps.go.id",
        //         'password' => Hash::make($source->username_pegawai . "_" . $source->satuanKerja->kode_satker),
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        // }

        $pegawais = DataPegawai::with('satuanKerja')->get();

        foreach ($pegawais as $pegawai) {
            // $exists = User::where('id_datapegawai', $pegawai->id)->exists();

            // if (!$exists) {
            // User::create([
            //     'id_datapegawai' => $pegawai->id,
            //     'email' => $pegawai->username_pegawai . "@bps.go.id",
            //     'password' => Hash::make($pegawai->username_pegawai . "_" . $pegawai->satuanKerja->kode_satker),
            //     'created_at' => now(),
            //     'updated_at' => now(),
            // ]);
            User::where('id_datapegawai', $pegawai->id)->update([
                'name' => $pegawai->nama_pegawai
            ]);
            // }
        }
    }
}
