<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    public function index()
    {
        $product = Product::all();
        return view('product.index', compact('product'));
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'nama_wisata' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'lokasi' => 'required|string|max:255',
            'tanggal_kunjungan' => 'required|date',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png',
            'deskripsi' => 'required|string',
        ]);

        if ($request->hasFile('gambar')) {
            $validate['gambar'] = $request->file('gambar')->store('wisata', 'public');
        }

        Product::create($validate);

        return redirect()->route('product.index')
            ->with('success', 'Data wisata berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('product.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validate = $request->validate([
            'nama_wisata' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'lokasi' => 'required|string|max:255',
            'tanggal_kunjungan' => 'required|date',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png',
            'deskripsi' => 'required|string',
        ]);

        if ($request->hasFile('gambar')) {

            if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
                Storage::disk('public')->delete($product->gambar);
            }

            $validate['gambar'] = $request->file('gambar')->store('wisata', 'public');
        } else {
            $validate['gambar'] = $product->gambar;
        }

        $product->update($validate);

        return redirect()->route('product.index')
            ->with('success', 'Data wisata berhasil diperbarui!');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('product.show', compact('product'));
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return redirect()->route('product.index')
            ->with('success', 'Data wisata berhasil dihapus!');
    }

    public function cetakPdf()
    {
        $product = Product::all();

        $pdf = Pdf::loadView('product.cetak', [
            'product' => $product
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data-wisata.pdf');
    }
}