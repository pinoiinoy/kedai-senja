<?php

namespace Database\Seeders\Concerns;

use App\Models\BahanBaku;

trait NormalisasiBahanCsv
{
    private const AMBANG_KEMIRIPAN_BAHAN = 80;

    protected function normalisasiNamaBahan(string $nama): string
    {
        return mb_strtolower(
            preg_replace('/\s+/', ' ', trim($nama)) ?? ''
        );
    }

    protected function konversiSatuan(string $satuan): ?array
    {
        $konversi = [
            'kg' => ['g', 1000],
            'liter' => ['ml', 1000],
            'g' => ['g', 1],
            'ml' => ['ml', 1],
            'pcs' => ['pcs', 1],
        ];

        return $konversi[mb_strtolower(trim($satuan))] ?? null;
    }

    protected function cariBahanTerdekat(string $nama, iterable $bahan): ?BahanBaku
    {
        $namaNormal = $this->normalisasiNamaBahan($nama);
        $terbaik = null;
        $kemiripanTerbaik = 0.0;

        foreach ($bahan as $item) {
            $namaKandidat = $this->normalisasiNamaBahan($item->nama_bahan);

            if ($namaNormal === $namaKandidat) {
                return $item;
            }

            similar_text($namaNormal, $namaKandidat, $persentase);

            if ($persentase > $kemiripanTerbaik) {
                $terbaik = $item;
                $kemiripanTerbaik = $persentase;
            }
        }

        return $kemiripanTerbaik >= self::AMBANG_KEMIRIPAN_BAHAN
            ? $terbaik
            : null;
    }
}
