<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\DetailResep;
use App\Models\Menu;
use Database\Seeders\Concerns\MembacaCsv;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ResepSeeder extends Seeder
{
    use MembacaCsv;

    public function run(): void
    {
        // Menghubungkan kode menu dengan nama menu
        $namaMenuPerKode = array_column(
            $this->bacaCsv('menu.csv'),
            'nama_menu',
            'kode'
        );

        // Menghubungkan nama bahan dengan satuannya
        $satuanBahanCsv = array_column(
            $this->bacaCsv('bahan.csv'),
            'satuan',
            'nama_bahan'
        );

        // Mengambil ID bahan dari database
        $idBahan = BahanBaku::pluck(
            'id_bahan',
            'nama_bahan'
        )->all();

        // Mengelompokkan resep berdasarkan kode menu
        $resepPerMenu = [];

        foreach ($this->bacaCsv('resep.csv') as $baris) {
            $resepPerMenu[$baris['kode_menu']][] = $baris;
        }

        DB::transaction(function () use (
            $resepPerMenu,
            $namaMenuPerKode,
            $satuanBahanCsv,
            $idBahan
        ) {

            foreach ($resepPerMenu as $kodeMenu => $daftarBahan) {

                // Memastikan kode menu tersedia
                if (!isset($namaMenuPerKode[$kodeMenu])) {
                    throw new RuntimeException(
                        "Kode menu {$kodeMenu} tidak ditemukan."
                    );
                }

                $menu = Menu::where(
                    'nama_menu',
                    $namaMenuPerKode[$kodeMenu]
                )->firstOrFail();

                // Satu menu memiliki satu resep
                $idResep = DB::table('resep')
                    ->where('id_menu', $menu->id_menu)
                    ->value('id_resep');

                if (!$idResep) {
                    $idResep = DB::table('resep')->insertGetId([
                        'id_menu'    => $menu->id_menu,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // Menghapus detail lama agar tidak duplikat
                DetailResep::where(
                    'id_resep',
                    $idResep
                )->delete();

                foreach ($daftarBahan as $bahan) {

                    $nama = $bahan['nama_bahan'];

                    // Memastikan bahan tersedia
                    if (!isset($idBahan[$nama])) {
                        throw new RuntimeException(
                            "Bahan {$nama} tidak ditemukan di database."
                        );
                    }

                    // Memastikan satuan sesuai
                    if (
                        ($satuanBahanCsv[$nama] ?? null)
                        !== $bahan['satuan']
                    ) {
                        throw new RuntimeException(
                            "Satuan {$bahan['satuan']} untuk {$nama} " .
                            "tidak sesuai dengan data bahan baku."
                        );
                    }

                    if (!is_numeric($bahan['takaran'])) {
                        throw new RuntimeException(
                            "Takaran bahan {$nama} harus berupa angka."
                        );
                    }

                    DetailResep::create([
                        'id_resep'         => $idResep,
                        'id_bahan'         => $idBahan[$nama],
                        'jumlah_kebutuhan' => $bahan['takaran'],
                        'satuan'           => $bahan['satuan'],
                    ]);
                }
            }
        });

        $this->command?->info(
            'Data resep berhasil diproses.'
        );
    }
}
