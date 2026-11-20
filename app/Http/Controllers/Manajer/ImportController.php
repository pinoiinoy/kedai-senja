<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class ImportController extends Controller
{
   
    public function index()
    {
        return view('manajer.import.index');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'jenis_import' => ['required', 'in:bahan_baku,menu,resep'],
            'file_csv' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

       
        if ($request->jenis_import !== 'menu') {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Preview Bahan Baku dan Resep akan dibuat pada tahap berikutnya. Silakan pilih Menu terlebih dahulu.'
                );
        }

        $handle = fopen(
            $request->file('file_csv')->getRealPath(),
            'r'
        );

        if ($handle === false) {
            return back()->with(
                'error',
                'File CSV tidak dapat dibaca.'
            );
        }

        
        $header = fgetcsv($handle, 0, ',', '"', '\\');

        if ($header === false) {
            fclose($handle);

            return back()->with(
                'error',
                'File CSV kosong.'
            );
        }

      
        $header = array_map(function ($column) {
            return trim((string) $column);
        }, $header);

       
        if (isset($header[0])) {
            $header[0] = preg_replace(
                '/^\xEF\xBB\xBF/',
                '',
                $header[0]
            );
        }

        $header = array_map('strtolower', $header);

        $expectedHeader = [
            'kode',
            'nama_menu',
            'kategori',
            'harga_jual',
        ];

        // Memeriksa kesesuaian header.
        if ($header !== $expectedHeader) {
            fclose($handle);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Header CSV tidak sesuai. Gunakan: kode,nama_menu,kategori,harga_jual'
                );
        }

        $rows = [];
        $seenCodes = [];
        $seenNames = [];
        $lineNumber = 1;


        $kategoriValid = [
            'Minuman',
            'Makanan',
        ];

        
        while (($columns = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {

            $lineNumber++;

            if (count(array_filter(
                $columns,
                fn ($value) => trim((string) $value) !== ''
            )) === 0) {
                continue;
            }

            $errors = [];

            
            $isDuplicateDatabase = false;

            
            if (count($columns) !== 4) {
                $errors[] = 'Jumlah kolom harus tepat 4.';
            }

            $columns = array_pad(
                array_slice($columns, 0, 4),
                4,
                ''
            );

            $kode = trim((string) $columns[0]);
            $nama = trim((string) $columns[1]);
            $kategori = trim((string) $columns[2]);
            $harga = trim((string) $columns[3]);

            

            if ($kode === '') {
                $errors[] = 'Kode menu wajib diisi.';
            } elseif (!preg_match('/^MNU-\d{3}$/', $kode)) {
                $errors[] = 'Format kode harus seperti MNU-001.';
            } elseif (isset($seenCodes[$kode])) {
                $errors[] = 'Kode menu duplikat dalam file CSV.';
            }

            if ($kode !== '') {
                $seenCodes[$kode] = true;
            }

          

            if ($nama === '') {
                $errors[] = 'Nama menu wajib diisi.';
            } else {
                $namaKey = strtolower($nama);

               
                if (isset($seenNames[$namaKey])) {
                    $errors[] = 'Nama menu duplikat dalam file CSV.';
                }

                $seenNames[$namaKey] = true;

              
                $isDuplicateDatabase = Menu::whereRaw(
                    'LOWER(nama_menu) = ?',
                    [$namaKey]
                )->exists();
            }

           

            if (!in_array($kategori, $kategoriValid, true)) {
                $errors[] = 'Kategori harus Makanan atau Minuman.';
            }

            

            if (
                $harga === ''
                || !is_numeric($harga)
                || (float) $harga < 0
            ) {
                $errors[] = 'Harga jual harus berupa angka dan tidak boleh negatif.';
            }

           

            if (!empty($errors)) {
                $status = 'Bermasalah';
            } elseif ($isDuplicateDatabase) {
                $status = 'Dilewati';
            } else {
                $status = 'Siap Import';
            }

            
            $rows[] = [
                'nomor' => $lineNumber,
                'kode' => $kode,
                'nama_menu' => $nama,
                'kategori' => $kategori,
                'harga_jual' => $harga,
                'errors' => $errors,
                'duplicate' => $isDuplicateDatabase,
                'valid' => $status === 'Siap Import',
                'status' => $status,
            ];
        }

        fclose($handle);

     
        if (empty($rows)) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'CSV tidak memiliki data untuk diperiksa.'
                );
        }

       

        $validCount = collect($rows)
            ->where('status', 'Siap Import')
            ->count();

        $skippedCount = collect($rows)
            ->where('status', 'Dilewati')
            ->count();

        $invalidCount = collect($rows)
            ->where('status', 'Bermasalah')
            ->count();

        
        return view('manajer.import.preview', compact(
            'rows',
            'validCount',
            'skippedCount',
            'invalidCount'
        ));
    }
}
