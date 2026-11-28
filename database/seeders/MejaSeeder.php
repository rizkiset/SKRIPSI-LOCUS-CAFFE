<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Area;
use App\Models\Meja;

class MejaSeeder extends Seeder
{
    public function run(): void
    {
        // Daftar meja sesuai denah di Step 1: kode_area => nomor meja
        $denah = [
            'IN34' => [1, 2, 3, 5, 6, 7],
            'IN2'  => [1, 2, 3],
            'OUT2' => [1, 2],
            'IN1'  => [1, 2, 3, 4, 5, 6, 7],
            'SI3'  => [1, 2, 3, 4, 5, 6, 7, 8],
            'OUT3' => [1, 2],
            'OUT1' => [1, 2, 3, 5, 6, 7, 8, 9],
            'SI2'  => [1, 2, 3, 4],
            'SI1'  => [1, 2, 3],
        ];

        $kapasitasDefault = 4; // ubah per meja lewat halaman admin bila perlu

        foreach ($denah as $kodeArea => $nomorList) {
            $area = Area::where('kode_area', $kodeArea)->first();

            if (!$area) {
                $this->command->warn("Area {$kodeArea} tidak ditemukan, dilewati.");
                continue;
            }

            foreach ($nomorList as $no) {
                $kodeMeja = sprintf('%s-%02d', $kodeArea, $no);

                // Lewati jika meja sudah ada (tidak mengubah data lama)
                if (Meja::where('kode_meja', $kodeMeja)->exists()) {
                    continue;
                }

                $meja = new Meja();
                $meja->area_id   = $area->id;
                $meja->nama_meja = 'MEJA ' . $no;
                $meja->kode_meja = $kodeMeja;
                $meja->kapasitas = $kapasitasDefault;
                $meja->save();

                $this->command->info("Ditambahkan: {$kodeMeja}");
            }
        }
    }
}