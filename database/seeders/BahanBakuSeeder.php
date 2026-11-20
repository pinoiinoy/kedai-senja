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
            $faktor = $konversi[1];

            // Batas minimum bersifat opsional di CSV; kosong dianggap 0.
            $batasCsv = $bahan['batas_minimum'] ?? '';

            if ($batasCsv !== '' && (!is_numeric($batasCsv) || (float) $batasCsv < 0)) {
                throw new RuntimeException(
                    "Batas minimum {$bahan['nama_bahan']} harus berupa angka >= 0."
                );
            }

            $batasMinimum = $batasCsv === '' ? 0 : (float) $batasCsv * $faktor;

            if ($bahanTersimpan->has($namaNormal)) {
                // Data lama: isi batas minimum hanya jika masih 0,
                // supaya nilai yang sudah diatur manajer tidak tertimpa.
                $lama = $bahanTersimpan->get($namaNormal);

                if ((float) $lama->batas_minimum === 0.0 && $batasMinimum > 0) {
                    $lama->update(['batas_minimum' => $batasMinimum]);
                }

                continue;
            }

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
                    'batas_minimum' => $batasMinimum,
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