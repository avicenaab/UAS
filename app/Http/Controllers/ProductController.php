<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory; // <-- Tambahkan ini di bagian atas bersama use lainnya

class ProductController extends Controller
{
            public function index(Request $request)
    {
        $query = Product::query();

        // 1. Filter Search & Kategori (dari langkah sebelumnya)
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // 2. Sorting (Urutkan berdasarkan Tanggal, Harga, Stok, atau Nama)
        switch ($request->sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc'); // Tanggal Terlama
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc'); // Harga Termurah
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc'); // Harga Termahal
                break;
            case 'stock_asc':
                $query->orderBy('stock', 'asc'); // Stok Paling Sedikit
                break;
            case 'stock_desc':
                $query->orderBy('stock', 'desc'); // Stok Paling Banyak
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc'); // Nama A - Z
                break;
            default:
                $query->orderBy('created_at', 'desc'); // Default: Tanggal Terbaru
                break;
        }

        $products = $query->get();
        $categories = Product::select('category')->distinct()->pluck('category');

        $chartData = Product::select('category', DB::raw('SUM(stock) as total_stock'))
            ->groupBy('category')
            ->get();

        $labels = $chartData->pluck('category');
        $values = $chartData->pluck('total_stock');

        return view('products.index', compact('products', 'categories', 'labels', 'values'));
    }   

    // CREATE: Tambah Data Baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'stock' => 'required|integer|min:0',
            'price' => 'required|integer|min:0',
        ]);

        Product::create($validated);
        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    // UPDATE: Ubah Data
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'stock' => 'required|integer|min:0',
            'price' => 'required|integer|min:0',
        ]);

        $product->update($validated);
        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    // DELETE: Hapus Data
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }

    public function exportPdf()
    {
        $products = Product::all();
        $pdf = Pdf::loadView('products.pdf', compact('products'));
        return $pdf->download('laporan-produk.pdf');
    }

    public function exportExcel()
    {
        $products = Product::all();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Nama Produk');
        $sheet->setCellValue('C1', 'Kategori');
        $sheet->setCellValue('D1', 'Stok');
        $sheet->setCellValue('E1', 'Harga');

        $row = 2;
        foreach ($products as $index => $item) {
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $item->name);
            $sheet->setCellValue('C' . $row, $item->category);
            $sheet->setCellValue('D' . $row, $item->stock);
            $sheet->setCellValue('E' . $row, $item->price);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="laporan-produk.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
        // IMPORT EXCEL: Baca file .xlsx dan simpan ke database
    public function importExcel(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:2048'
        ]);

        // Load file Excel yang diunggah
        $file = $request->file('file_excel');
        $spreadsheet = IOFactory::load($file->getPathname());
        $rows = $spreadsheet->getActiveSheet()->toArray();

        // Loop mulai dari index 1 (karena index 0 adalah baris Header/Judul kolom)
        foreach ($rows as $index => $row) {
            if ($index === 0) continue; // Lewati baris judul (A1:E1)

            // Pastikan kolom Nama Produk tidak kosong
            if (!empty($row[1])) {
                Product::create([
                    'name'     => $row[1], // Kolom B
                    'category' => $row[2], // Kolom C
                    'stock'    => (int) $row[3], // Kolom D
                    'price'    => (int) $row[4], // Kolom E
                ]);
            }
        }

        return redirect()->route('products.index')->with('success', 'Data Excel berhasil diimpor!');
    }
}
