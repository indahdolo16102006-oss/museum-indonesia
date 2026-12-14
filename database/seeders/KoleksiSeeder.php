<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Koleksi;
use Illuminate\Support\Facades\File;

class KoleksiSeeder extends Seeder
{
    public function run(): void
    {
        $folder = storage_path('app/public/koleksi');

        if (!File::exists($folder)) {
            $this->command->error('Folder gambar koleksi tidak ditemukan!');
            return;
        }

        $files = File::files($folder);

        foreach ($files as $file) {
            $namaFile = $file->getFilename();

            $namaKoleksi = pathinfo($namaFile, PATHINFO_FILENAME);
            $namaKoleksi = ucwords(str_replace(['-', '_'], ' ', $namaKoleksi));

            Koleksi::updateOrCreate(
                ['gambar' => 'koleksi/' . $namaFile],
                [
                    'nama_koleksi' => $namaKoleksi,
                    'tahun' => 2000,
                    'kategori' => 'Koleksi Umum',
                    'lokasi_penyimpanan' => 'Museum Indonesia',
                    'asal_koleksi' => 'Indonesia',
                ]
            );
        }

        $this->command->info('Data koleksi berhasil dimasukkan!');
    }
}
