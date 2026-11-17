<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use Database\Seeders\Concerns\MembacaCsv;
use Illuminate\Database\Seeder;
use RuntimeException;

class BahanBakuSeeder extends Seeder
{
    use MembacaCsv;

    public function run(): void
    {
        $dataBahan = $this->bacaCsv('bahan.csv');

        foreach ($dataBahan as $bahan) {

            if (
                empty($bahan['nama_bahan']) ||
                empty($bahan['stok_awal']) ||
                empty($bahan['satuan'])
            ) {
                throw new RuntimeException(
                    'Data bahan baku tidak lengkap: ' .
                    json_encode($bahan)
                );
            }

            if (!is_numeric($bahan['stok_awal'])) {
                throw new RuntimeException(
                    "Stok awal {$bahan['nama_bahan']} harus berupa angka."
                );
            }

            // Membuat bahan hanya jika belum tersedia.
            // Stok yang sudah berjalan tidak ditimpa.
            BahanBaku::firstOrCreate(
                [
                    'nama_bahan' => $bahan['nama_bahan'],
                ],
                [
                    'stok'   => $bahan['stok_awal'],
                    'satuan' => $bahan['satuan'],
                ]
            );
        }

        $this->command?->info(
            count($dataBahan) . ' data bahan baku berhasil diproses.'
        );
    }
}
