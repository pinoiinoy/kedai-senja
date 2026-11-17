<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use Database\Seeders\Concerns\MembacaCsv;
use Illuminate\Database\Seeder;
use RuntimeException;

class DemoStokSeeder extends Seeder
{
    use MembacaCsv;

    public function run(): void
    {
        foreach ($this->bacaCsv('seed_stok_demo.csv') as $baris) {

            $bahan = BahanBaku::where(
                'nama_bahan',
                $baris['nama_bahan']
            )->first();

            if (!$bahan) {
                throw new RuntimeException(
                    "Bahan {$baris['nama_bahan']} tidak ditemukan."
                );
            }

            if ($bahan->satuan !== $baris['satuan']) {
                throw new RuntimeException(
                    "Satuan bahan tidak sesuai."
                );
            }

            $bahan->update([
                'stok' => $baris['jumlah'],
            ]);
        }

        $this->command?->info(
            'Data stok demo berhasil diproses.'
        );
    }
}
