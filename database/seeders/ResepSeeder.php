<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\DetailResep;
use App\Models\Menu;
use App\Models\Resep;
use Database\Seeders\Concerns\MembacaCsv;
use Database\Seeders\Concerns\NormalisasiBahanCsv;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ResepSeeder extends Seeder
{
    use MembacaCsv;
    use NormalisasiBahanCsv;

    public function run(): void
    {
        // Menghubungkan kode menu dengan nama menu
        $namaMenuPerKode = array_column(
            $this->bacaCsv('menu.csv'),
            'nama_menu',
            'kode'
        );

        $bahanTersimpan = BahanBaku::query()
            ->orderBy('id_bahan')
            ->get();

        // Mengelompokkan resep berdasarkan kode menu
        $resepPerMenu = [];

        foreach ($this->bacaCsv('resep.csv') as $baris) {
            $resepPerMenu[$baris['kode_menu']][] = $baris;
        }

        DB::transaction(function () use (
            $resepPerMenu,
            $namaMenuPerKode,
            $bahanTersimpan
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
                $resep = Resep::firstOrCreate([
                    'id_menu' => $menu->id_menu,
                ]);
                $idResep = $resep->id_resep;
                $detailResep = [];

                foreach ($daftarBahan as $bahan) {
                    $nama = trim($bahan['nama_bahan']);
                    $bahanCocok = $this->cariBahanTerdekat($nama, $bahanTersimpan);

                    if ($bahanCocok === null) {
                        Log::warning('Bahan resep tidak dikenal; baris CSV dilewati.', [
                            'file' => 'resep.csv',
                            'kode_menu' => $kodeMenu,
                            'nama_bahan' => $nama,
                        ]);
                        continue;
                    }

                    if (!is_numeric($bahan['takaran']) || (float) $bahan['takaran'] < 0) {
                        throw new RuntimeException(
                            "Takaran bahan {$nama} harus berupa angka."
                        );
                    }

                    $konversiTakaran = $this->konversiSatuan($bahan['satuan']);
                    $konversiBahan = $this->konversiSatuan($bahanCocok->satuan);

                    if (
                        $konversiTakaran === null ||
                        $konversiBahan === null ||
                        $konversiTakaran[0] !== $konversiBahan[0]
                    ) {
                        throw new RuntimeException(
                            "Satuan {$bahan['satuan']} untuk {$nama} " .
                            "tidak sesuai dengan satuan stok."
                        );
                    }

                    $jumlahDasar = (float) $bahan['takaran'] * $konversiTakaran[1];
                    $idBahan = $bahanCocok->id_bahan;

                    if (isset($detailResep[$idBahan])) {
                        $detailResep[$idBahan]['jumlah_kebutuhan'] += $jumlahDasar;
                    } else {
                        $detailResep[$idBahan] = [
                            'jumlah_kebutuhan' => $jumlahDasar,
                            'satuan' => $konversiBahan[0],
                        ];
                    }
                }

                foreach ($detailResep as $idBahan => $detail) {
                    DetailResep::updateOrCreate(
                        [
                            'id_resep' => $idResep,
                            'id_bahan' => $idBahan,
                        ],
                        $detail
                    );
                }

                $queryDetailLama = DetailResep::where('id_resep', $idResep);

                if ($detailResep !== []) {
                    $queryDetailLama->whereNotIn('id_bahan', array_keys($detailResep));
                }

                $queryDetailLama->delete();
            }
        });

        $this->command?->info(
            'Data resep berhasil diproses.'
        );
    }
}
