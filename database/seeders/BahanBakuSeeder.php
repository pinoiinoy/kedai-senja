<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use Database\Seeders\Concerns\MembacaCsv;
use Database\Seeders\Concerns\NormalisasiBahanCsv;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class BahanBakuSeeder extends Seeder
{
    use MembacaCsv;
    use NormalisasiBahanCsv;

    public function run(): void
    {
        $dataBahan = $this->bacaCsv('bahan.csv');
        $bahanTersimpan = BahanBaku::query()
            ->get()
            ->keyBy(fn (BahanBaku $bahan) => $this->normalisasiNamaBahan($bahan->nama_bahan));

        foreach ($dataBahan as $bahan) {
            if (
                empty($bahan['nama_bahan']) ||
                $bahan['stok_awal'] === '' ||
                empty($bahan['satuan'])
            ) {
                throw new RuntimeException(
                    'Data bahan baku tidak lengkap: ' .
                    json_encode($bahan)
                );
            }

            if (!is_numeric($bahan['stok_awal']) || (float) $bahan['stok_awal'] < 0) {
                throw new RuntimeException(
                    "Stok awal {$bahan['nama_bahan']} harus berupa angka."
                );
            }

            $konversi = $this->konversiSatuan($bahan['satuan']);

            if ($konversi === null) {
                Log::warning('Satuan bahan tidak dikenal; baris CSV dilewati.', [
                    'file' => 'bahan.csv',
                    'nama_bahan' => $bahan['nama_bahan'],
                    'satuan' => $bahan['satuan'],
                ]);
                continue;
            }

            $namaNormal = $this->normalisasiNamaBahan($bahan['nama_bahan']);

            if ($bahanTersimpan->has($namaNormal)) {
                continue;
            }

            $faktor = $konversi[1];
            $harga = $bahan['harga_per_satuan'] ?? '';

            if ($harga !== '' && !is_numeric($harga)) {
                throw new RuntimeException(
                    "Harga bahan {$bahan['nama_bahan']} harus berupa angka."
                );
            }

            $bahanBaru = BahanBaku::firstOrCreate(
                ['nama_bahan' => trim($bahan['nama_bahan'])],
                [
                    'stok' => (float) $bahan['stok_awal'] * $faktor,
                    'satuan' => $konversi[0],
                    'harga_per_satuan' => $harga === '' ? 0 : (float) $harga / $faktor,
                    'harga_diperbarui_pada' => $harga === '' ? null : now(),
                ]
            );

            $bahanTersimpan->put($namaNormal, $bahanBaru);
        }

        $this->command?->info(
            count($dataBahan) . ' data bahan baku berhasil diproses.'
        );
    }
}
