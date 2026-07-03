<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        $products->each(function ($product) {
            $product->gambar_url = $product->gambar
                ? 'http://localhost:8000/storage/' . $product->gambar
                : null;
        });

        return response()->json([
            'success' => true,
            'data' => $products,
            'message' => 'Data wisata berhasil diperbarui'
        ], Response::HTTP_OK);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_wisata' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'lokasi' => 'required|string|max:255',
            'tanggal_kunjungan' => 'required|date',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $product = new Product();
        $product->nama_wisata = $request->nama_wisata;
        $product->kategori = $request->kategori;
        $product->lokasi = $request->lokasi;
        $product->tanggal_kunjungan = $request->tanggal_kunjungan;
        $product->deskripsi = $request->deskripsi;

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('wisata', 'public');
            $product->gambar = $path;
        }

        $product->save();

        $product->gambar_url = $product->gambar
            ? 'http://localhost:8000/storage/' . $product->gambar
            : null;

        return response()->json([
            'success' => true,
            'data' => $product,
            'message' => 'Data wisata berhasil ditambahkan'
        ], Response::HTTP_CREATED);
    }

    public function show(string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], Response::HTTP_NOT_FOUND);
        }

        $product->gambar_url = $product->gambar
            ? 'http://localhost:8000/storage/' . $product->gambar
            : null;

        return response()->json([
            'success' => true,
            'data' => $product,
            'message' => 'Product retrieved successfully'
        ], Response::HTTP_OK);
    }

    public function update(Request $request, string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], Response::HTTP_NOT_FOUND);
        }

        $validator = Validator::make($request->all(), [
            'nama_wisata' => 'sometimes|required|string|max:255',
            'kategori' => 'sometimes|required|string|max:100',
            'lokasi' => 'sometimes|required|string|max:255',
            'tanggal_kunjungan' => 'sometimes|required|date',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        if ($request->has('nama_wisata')) $product->nama_wisata = $request->nama_wisata;
        if ($request->has('kategori')) $product->kategori = $request->kategori;
        if ($request->has('lokasi')) $product->lokasi = $request->lokasi;
        if ($request->has('tanggal_kunjungan')) $product->tanggal_kunjungan = $request->tanggal_kunjungan;
        if ($request->has('deskripsi')) $product->deskripsi = $request->deskripsi;

        if ($request->hasFile('gambar')) {

            if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
                Storage::disk('public')->delete($product->gambar);
            }

            $path = $request->file('gambar')->store('wisata', 'public');
            $product->gambar = $path;
        }

        $product->save();

        $product->gambar_url = $product->gambar
            ? 'http://localhost:8000/storage/' . $product->gambar
            : null;

        return response()->json([
            'success' => true,
            'data' => $product,
            'message' => 'Product updated successfully'
        ], Response::HTTP_OK);
    }

   public function destroy(string $id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ], 404);
    }

    if (
        $product->gambar &&
        Storage::disk('public')->exists($product->gambar)
    ) {
        Storage::disk('public')->delete($product->gambar);
    }

    $product->delete();

    return response()->json([
        'success' => true,
        'message' => 'Data wisata berhasil dihapus'
    ], 200);
}

    public function uploadImage(Request $request, $id)
    {
        // ...

        return response()->json([
            'success' => true,
            'gambar_url' => 'http://localhost:8000/storage/wisata/' . $filename
        ], 200);
    }
}