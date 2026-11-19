<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\DetailResep;
use App\Models\Menu;
use Database\Seeders\BahanBakuSeeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\ResepSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class DatabaseCsvSeederTest extends TestCase
{
    use RefreshDatabase;

    private string $csvDirectory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->csvDirectory = sys_get_temp_dir()
            . DIRECTORY_SEPARATOR
            . 'kedai-senja-csv-'
            . bin2hex(random_bytes(6));

        mkdir($this->csvDirectory);

        foreach (['bahan.csv', 'resep.csv', 'menu.csv', 'master_kategori_menu.csv'] as $namaFile) {
            copy(
                database_path('seeders/data/' . $namaFile),
                $this->csvDirectory . DIRECTORY_SEPARATOR . $namaFile
            );
        }

        $this->buatCsvKotor();
    }

    protected function tearDown(): void
    {
        foreach (['bahan.csv', 'resep.csv', 'menu.csv', 'master_kategori_menu.csv'] as $namaFile) {
            $path = $this->csvDirectory . DIRECTORY_SEPARATOR . $namaFile;

            if (is_file($path)) {
                unlink($path);
            }
        }

        if (is_dir($this->csvDirectory)) {
            rmdir($this->csvDirectory);
        }

        parent::tearDown();
    }

    public function test_dirty_csv_units_and_typos_import_idempotently_without_losing_menu_ingredients(): void
    {
        Log::spy();

        $this->seederDenganCsv(BahanBakuSeeder::class)->run();
        $this->seederDenganCsv(MenuSeeder::class)->run();
        $this->seederDenganCsv(ResepSeeder::class)->run();

        $kopi = BahanBaku::where('nama_bahan', 'Biji kopi arabika')->firstOrFail();
        $susu = BahanBaku::where('nama_bahan', 'Susu UHT')->firstOrFail();

        $this->assertSame('g', $kopi->satuan);
        $this->assertEquals(5000, $kopi->stok);
        $this->assertEquals(180, $kopi->harga_per_satuan);
        $this->assertSame('ml', $susu->satuan);
        $this->assertEquals(20000, $susu->stok);
        $this->assertEquals(18, $susu->harga_per_satuan);

        $espresso = Menu::where('nama_menu', 'Espresso')->firstOrFail();
        $detailKopi = DetailResep::where('id_resep', $espresso->resep->id_resep)
            ->where('id_bahan', $kopi->id_bahan)
            ->firstOrFail();

        $this->assertEquals(19, $detailKopi->jumlah_kebutuhan);
        $this->assertSame('g', $detailKopi->satuan);
        $this->assertSame(3, DetailResep::where('id_resep', $espresso->resep->id_resep)->count());

        $latte = Menu::where('nama_menu', 'Latte')->firstOrFail();
        $detailSusu = DetailResep::where('id_resep', $latte->resep->id_resep)
            ->where('id_bahan', $susu->id_bahan)
            ->firstOrFail();

        $this->assertEquals(150, $detailSusu->jumlah_kebutuhan);
        $this->assertSame('ml', $detailSusu->satuan);

        $kopi->update(['stok' => 42]);
        $this->seederDenganCsv(BahanBakuSeeder::class)->run();
        $this->seederDenganCsv(ResepSeeder::class)->run();

        $this->assertEquals(42, $kopi->fresh()->stok);
        $this->assertSame(3, DetailResep::where('id_resep', $espresso->resep->id_resep)->count());
        Log::shouldHaveReceived('warning')->twice()->withArgs(
            fn (string $message) => str_contains($message, 'Bahan resep tidak dikenal')
        );
    }

    private function buatCsvKotor(): void
    {
        $pathBahan = $this->csvDirectory . DIRECTORY_SEPARATOR . 'bahan.csv';
        $csvBahan = file_get_contents($pathBahan);
        $csvBahan = str_replace(
            'BHN-001,Biji kopi arabika,5000,g,180',
            'BHN-001,Biji kopi arabika,5,kg,180000',
            $csvBahan
        );
        $csvBahan = str_replace(
            'BHN-003,Susu UHT,20000,ml,18',
            'BHN-003,Susu UHT,20,liter,18000',
            $csvBahan
        );
        file_put_contents($pathBahan, $csvBahan);

        $pathResep = $this->csvDirectory . DIRECTORY_SEPARATOR . 'resep.csv';
        $csvResep = file_get_contents($pathResep);
        $csvResep = str_replace(
            'MNU-001,Biji kopi arabika,18,g',
            'MNU-001,Biji kopi arabik,0.018,kg',
            $csvResep
        );
        $csvResep = str_replace(
            'MNU-003,Susu UHT,150,ml',
            'MNU-003,Susu UHTT,0.15,liter',
            $csvResep
        );
        file_put_contents(
            $pathResep,
            $csvResep
                . PHP_EOL . 'MNU-001,  BIJI   KOPI ARABIKA ,1,g'
                . PHP_EOL . 'MNU-001,Bahan tak dikenal,4,pcs'
        );
    }

    private function seederDenganCsv(string $seederClass): \Illuminate\Database\Seeder
    {
        return match ($seederClass) {
            BahanBakuSeeder::class => new CsvBahanBakuSeeder($this->csvDirectory),
            MenuSeeder::class => new CsvMenuSeeder($this->csvDirectory),
            ResepSeeder::class => new CsvResepSeeder($this->csvDirectory),
            default => throw new \InvalidArgumentException("Seeder tidak didukung: {$seederClass}"),
        };
    }
}

class CsvBahanBakuSeeder extends BahanBakuSeeder
{
    public function __construct(private string $csvDirectory)
    {
    }

    protected function direktoriCsv(): string
    {
        return $this->csvDirectory;
    }
}

class CsvMenuSeeder extends MenuSeeder
{
    public function __construct(private string $csvDirectory)
    {
    }

    protected function direktoriCsv(): string
    {
        return $this->csvDirectory;
    }
}

class CsvResepSeeder extends ResepSeeder
{
    public function __construct(private string $csvDirectory)
    {
    }

    protected function direktoriCsv(): string
    {
        return $this->csvDirectory;
    }
}
