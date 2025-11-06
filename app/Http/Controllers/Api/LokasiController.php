<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LokasiController extends Controller
{
    /**
     * Display a listing of locations
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        
        $lokasis = Lokasi::when($request->search, function($query, $search) {
            return $query->where('nama_lokasi', 'like', "%{$search}%")
                        ->orWhere('kode_lokasi', 'like', "%{$search}%");
        })
        ->when($request->tipe_lokasi, function($query, $tipe) {
            return $query->where('tipe_lokasi', $tipe);
        })
        ->when($request->has('is_active'), function($query) use ($request) {
            return $query->where('is_active', $request->is_active);
        })
        ->with(['produksiLokasis.produk'])
        ->latest()
        ->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Locations retrieved successfully',
            'data' => $lokasis
        ]);
    }

    /**
     * Store a newly created location
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_lokasi' => 'required|string|unique:lokasis,kode_lokasi|max:50',
            'nama_lokasi' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'penanggung_jawab' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'tipe_lokasi' => 'required|in:gudang,toko,cabang,pusat',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $lokasi = Lokasi::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Location created successfully',
            'data' => $lokasi
        ], 201);
    }

    /**
     * Display the specified location
     */
    public function show($id)
    {
        $lokasi = Lokasi::with(['produksiLokasis.produk'])->find($id);

        if (!$lokasi) {
            return response()->json([
                'success' => false,
                'message' => 'Location not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Location retrieved successfully',
            'data' => $lokasi
        ]);
    }

    /**
     * Update the specified location
     */
    public function update(Request $request, $id)
    {
        $lokasi = Lokasi::find($id);

        if (!$lokasi) {
            return response()->json([
                'success' => false,
                'message' => 'Location not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kode_lokasi' => 'sometimes|required|string|max:50|unique:lokasis,kode_lokasi,' . $id,
            'nama_lokasi' => 'sometimes|required|string|max:255',
            'alamat' => 'nullable|string',
            'penanggung_jawab' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'tipe_lokasi' => 'sometimes|required|in:gudang,toko,cabang,pusat',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $lokasi->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Location updated successfully',
            'data' => $lokasi
        ]);
    }

    /**
     * Remove the specified location
     */
    public function destroy($id)
    {
        $lokasi = Lokasi::find($id);

        if (!$lokasi) {
            return response()->json([
                'success' => false,
                'message' => 'Location not found'
            ], 404);
        }

        $lokasi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Location deleted successfully'
        ]);
    }

    /**
     * Get stock summary for specific location
     */
    public function stockSummary($id)
    {
        $lokasi = Lokasi::with(['produksiLokasis.produk'])->find($id);

        if (!$lokasi) {
            return response()->json([
                'success' => false,
                'message' => 'Location not found'
            ], 404);
        }

        $stockSummary = $lokasi->produksiLokasis->map(function($produksiLokasi) {
            return [
                'produk_id' => $produksiLokasi->produk->id,
                'kode_produk' => $produksiLokasi->produk->kode_produk,
                'nama_produk' => $produksiLokasi->produk->nama_produk,
                'kategori' => $produksiLokasi->produk->kategori,
                'satuan' => $produksiLokasi->produk->satuan,
                'stok' => $produksiLokasi->stok,
                'stok_minimum' => $produksiLokasi->produk->stok_minimum,
                'status' => $produksiLokasi->stok < $produksiLokasi->produk->stok_minimum ? 'low_stock' : 'normal',
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Location stock summary retrieved successfully',
            'data' => [
                'lokasi' => $lokasi,
                'stock_summary' => $stockSummary
            ]
        ]);
    }
}