<?php

namespace Database\Seeders\Concerns;

use RuntimeException;

trait MembacaCsv
{
    protected function bacaCsv(string $namaFile): array
    {
        $path = $this->direktoriCsv() . DIRECTORY_SEPARATOR . $namaFile;

        if (!is_readable($path)) {
            throw new RuntimeException(
                "File CSV tidak ditemukan atau tidak bisa dibaca: {$path}"
            );
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException(
                "Gagal membuka file CSV: {$path}"
            );
        }

        try {
            $header = fgetcsv($handle, 0, ',', '"', '\\');

            if ($header === false) {
                throw new RuntimeException(
                    "File CSV kosong: {$namaFile}"
                );
            }

            // Membersihkan header dan BOM UTF-8
            $header = array_map(
                fn ($kolom) => trim(
                    preg_replace('/^\xEF\xBB\xBF/', '', (string) $kolom)
                ),
                $header
            );

            $data = [];
            $nomorBaris = 1;

            while (($kolom = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
                $nomorBaris++;

                // Melewati baris kosong
                if ($kolom === [null] || $kolom === []) {
                    continue;
                }

                if (count($kolom) !== count($header)) {
                    throw new RuntimeException(
                        "Jumlah kolom tidak sesuai pada {$namaFile}, baris {$nomorBaris}."
                    );
                }

                $kolom = array_map(
                    fn ($nilai) => trim((string) ($nilai ?? '')),
                    $kolom
                );

                $data[] = array_combine($header, $kolom);
            }

            return $data;

        } finally {
            fclose($handle);
        }
    }

    protected function direktoriCsv(): string
    {
        return database_path('seeders/data');
    }
}
