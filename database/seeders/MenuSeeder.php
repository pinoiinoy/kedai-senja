<?php

namespace Database\Seeders;

use App\Models\Menu;
use Database\Seeders\Concerns\MembacaCsv;
use Illuminate\Database\Seeder;
use RuntimeException;

class MenuSeeder extends Seeder
{
    use MembacaCsv;

    public function run(): void
    {
        // Membaca master kategori
        $dataKategori = $this->bacaCsv(
            'master_kategori_menu.csv'
        );

        $kategoriValid = array_column(
            $dataKategori,
            'nama_kategori'
        );

        // Membaca data menu
        $dataMenu = $this->bacaCsv('menu.csv');

        foreach ($dataMenu as $menu) {

            if (
                empty($menu['kode']) ||
                empty($menu['nama_menu']) ||
                empty($menu['kategori']) ||
                !is_numeric($menu['harga_jual'])
            ) {
                throw new RuntimeException(
                    'Data menu tidak valid: ' . json_encode($menu)
                );
            }

            // Memastikan kategori tersedia di master
            if (!in_array($menu['kategori'], $kategoriValid, true)) {
                throw new RuntimeException(
                    "Kategori {$menu['kategori']} tidak ditemukan " .
                    "di master_kategori_menu.csv."
                );
            }

            Menu::updateOrCreate(
                [
                    'nama_menu' => $menu['nama_menu'],
                ],
                [
                    'kategori'    => $menu['kategori'],
                    'harga'       => $menu['harga_jual'],
                    'status_menu' => 'Tersedia',
                ]
            );
        }

        $this->command?->info(
            count($dataMenu) . ' data menu berhasil diproses.'
        );
    }
}
