<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Support\Facades\Validator;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index( Request $request)
    {
        $perPage = $request->get('per_page', 10);
        
        $produks = Produk::when($request->search, function($query, $search) {
            return $query->where('nama_produk', 'like', "%{$search}%")
                        ->orWhere('kode_produk', 'like', "%{$search}%");
        })
        ->when($request->kategori, function($query, $kategori) {
            return $query->where('kategori', $kategori);
        })
        ->when($request->has('is_active'), function($query) use ($request) {
            return $query->where('is_active', $request->is_active);
        })
        ->with(['produksiLokasis.lokasi'])
        ->latest()
        ->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully',
            'data' => $produks
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_produk' => 'required|string|max:255',
            'kode_produk' => 'required|string|max:100|unique:produks,kode_produk',
            'kategori' => 'required|string|max:100',
            'satuan' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $produk =Produk:: create($request->all());
        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => $produk
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $produk = Produk::with(['produksiLokasis.lokasi'])->find($id);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product retrieved successfully',
            'data' => $produk
        ]);;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_produk' => 'sometimes|required|string|max:255',
            'kode_produk' => 'sometimes|required|string|max:100|unique:produks,kode_produk,' . $id,
            'kategori' => 'sometimes|required|string|max:100',
            'satuan' => 'sometimes|required|string|max:50',
            'deskripsi' => 'nullable|string',
            'harga' => 'sometimes|required|numeric|min:0',
            'stok_minimum' => 'sometimes|required|integer|min:0',
            'is_active' => 'sometimes|required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $produk->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => $produk
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        $produk->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully',
        ]);
    }

     public function mutasiHistory($id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $mutasis = $produk->mutasis()
            ->with(['user', 'produksiLokasi.lokasi'])
            ->latest()
            ->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Product mutation history retrieved successfully',
            'data' => [
                'produk' => $produk,
                'mutasis' => $mutasis
            ]
        ]);
    }
}
