<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProduksiLokasi;
use App\Models\Produk;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProduksiLokasiController extends Controller
{
    /**
     * Display a listing of produksi lokasi
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        
        $produksiLokasis = ProduksiLokasi::with(['produk', 'lokasi'])
            ->when($request->produk_id, function($query, $produkId) {
                return $query->where('produk_id', $produkId);
            })
            ->when($request->lokasi_id, function($query, $lokasiId) {
                return $query->where('lokasi_id', $lokasiId);
            })
            ->when($request->has('low_stock'), function($query) use ($request) {
                if ($request->low_stock) {
                    return $query->whereHas('produk', function($q) {
                        $q->whereRaw('produksi_lokasis.stok < produks.stok_minimum');
                    });
                }
            })
            ->latest()
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Produksi Lokasi retrieved successfully',
            'data' => $produksiLokasis
        ]);
    }

    /**
     * Store a newly created produksi lokasi
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'produk_id' => 'required|exists:produks,id',
            'lokasi_id' => 'required|exists:lokasis,id',
            'stok' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if combination already exists
        $exists = ProduksiLokasi::where('produk_id', $request->produk_id)
            ->where('lokasi_id', $request->lokasi_id)
            ->first();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Produk sudah terdaftar di lokasi ini. Gunakan endpoint update untuk mengubah stok.'
            ], 422);
        }

        $produksiLokasi = ProduksiLokasi::create($request->all());
        $produksiLokasi->load(['produk', 'lokasi']);

        return response()->json([
            'success' => true,
            'message' => 'Produksi Lokasi created successfully',
            'data' => $produksiLokasi
        ], 201);
    }

    /**
     * Display the specified produksi lokasi
     */
    public function show($id)
    {
        $produksiLokasi = ProduksiLokasi::with(['produk', 'lokasi', 'mutasis'])->find($id);

        if (!$produksiLokasi) {
            return response()->json([
                'success' => false,
                'message' => 'Produksi Lokasi not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Produksi Lokasi retrieved successfully',
            'data' => $produksiLokasi
        ]);
    }

    /**
     * Update the specified produksi lokasi
     */
    public function update(Request $request, $id)
    {
        $produksiLokasi = ProduksiLokasi::find($id);

        if (!$produksiLokasi) {
            return response()->json([
                'success' => false,
                'message' => 'Produksi Lokasi not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'stok' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $produksiLokasi->update(['stok' => $request->stok]);
        $produksiLokasi->load(['produk', 'lokasi']);

        return response()->json([
            'success' => true,
            'message' => 'Produksi Lokasi updated successfully',
            'data' => $produksiLokasi
        ]);
    }

    /**
     * Remove the specified produksi lokasi
     */
    public function destroy($id)
    {
        $produksiLokasi = ProduksiLokasi::find($id);

        if (!$produksiLokasi) {
            return response()->json([
                'success' => false,
                'message' => 'Produksi Lokasi not found'
            ], 404);
        }

        // Check if there are mutations
        if ($produksiLokasi->mutasis()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete Produksi Lokasi with existing mutations. Delete mutations first.'
            ], 422);
        }

        $produksiLokasi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produksi Lokasi deleted successfully'
        ]);
    }

    /**
     * Transfer stock between locations
     */
    public function transferStock(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'produk_id' => 'required|exists:produks,id',
            'from_lokasi_id' => 'required|exists:lokasis,id',
            'to_lokasi_id' => 'required|exists:lokasis,id|different:from_lokasi_id',
            'jumlah' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Get source location stock
        $sourceProduksiLokasi = ProduksiLokasi::where('produk_id', $request->produk_id)
            ->where('lokasi_id', $request->from_lokasi_id)
            ->first();

        if (!$sourceProduksiLokasi) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan di lokasi asal'
            ], 404);
        }

        if ($sourceProduksiLokasi->stok < $request->jumlah) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi di lokasi asal. Stok tersedia: ' . $sourceProduksiLokasi->stok
            ], 422);
        }

        // Get or create destination location stock
        $destProduksiLokasi = ProduksiLokasi::firstOrCreate(
            [
                'produk_id' => $request->produk_id,
                'lokasi_id' => $request->to_lokasi_id,
            ],
            ['stok' => 0]
        );

        // Update stocks
        $sourceProduksiLokasi->decrement('stok', $request->jumlah);
        $destProduksiLokasi->increment('stok', $request->jumlah);

        return response()->json([
            'success' => true,
            'message' => 'Stock transferred successfully',
            'data' => [
                'from' => $sourceProduksiLokasi->fresh()->load(['produk', 'lokasi']),
                'to' => $destProduksiLokasi->fresh()->load(['produk', 'lokasi']),
                'jumlah_transfer' => $request->jumlah
            ]
        ]);
    }
}