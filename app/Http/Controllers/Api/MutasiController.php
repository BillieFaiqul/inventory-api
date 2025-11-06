<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mutasi;
use App\Models\ProduksiLokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class MutasiController extends Controller
{
    /**
     * Display a listing of mutations
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        
        $mutasis = Mutasi::with(['produksiLokasi.produk', 'produksiLokasi.lokasi', 'user'])
            ->when($request->jenis_mutasi, function($query, $jenis) {
                return $query->where('jenis_mutasi', $jenis);
            })
            ->when($request->user_id, function($query, $userId) {
                return $query->where('user_id', $userId);
            })
            ->when($request->produk_id, function($query, $produkId) {
                return $query->whereHas('produksiLokasi', function($q) use ($produkId) {
                    $q->where('produk_id', $produkId);
                });
            })
            ->when($request->lokasi_id, function($query, $lokasiId) {
                return $query->whereHas('produksiLokasi', function($q) use ($lokasiId) {
                    $q->where('lokasi_id', $lokasiId);
                });
            })
            ->when($request->tanggal_dari, function($query, $tanggal) {
                return $query->whereDate('tanggal', '>=', $tanggal);
            })
            ->when($request->tanggal_sampai, function($query, $tanggal) {
                return $query->whereDate('tanggal', '<=', $tanggal);
            })
            ->latest('tanggal')
            ->latest('id')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Mutations retrieved successfully',
            'data' => $mutasis
        ]);
    }

    /**
     * Store a newly created mutation
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal' => 'required|date',
            'jenis_mutasi' => 'required|in:masuk,keluar',
            'produksi_lokasi_id' => 'required|exists:produksi_lokasis,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
            'referensi' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Get ProduksiLokasi
            $produksiLokasi = ProduksiLokasi::find($request->produksi_lokasi_id);

            // Check stock for 'keluar'
            if ($request->jenis_mutasi === 'keluar' && $produksiLokasi->stok < $request->jumlah) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi. Stok tersedia: ' . $produksiLokasi->stok
                ], 422);
            }

            // Generate nomor mutasi
            $tanggal = Carbon::parse($request->tanggal)->format('Ymd');
            $lastMutasi = Mutasi::whereDate('tanggal', $request->tanggal)
                ->orderBy('id', 'desc')
                ->first();
            
            $sequence = $lastMutasi ? (int)substr($lastMutasi->nomor_mutasi, -3) + 1 : 1;
            $nomorMutasi = 'MUT-' . $tanggal . '-' . str_pad($sequence, 3, '0', STR_PAD_LEFT);

            // Create mutation
            $mutasi = Mutasi::create([
                'nomor_mutasi' => $nomorMutasi,
                'tanggal' => $request->tanggal,
                'jenis_mutasi' => $request->jenis_mutasi,
                'produksi_lokasi_id' => $request->produksi_lokasi_id,
                'user_id' => Auth::guard('api')->id(),
                'jumlah' => $request->jumlah,
                'keterangan' => $request->keterangan,
                'referensi' => $request->referensi,
            ]);

            // Update stock
            if ($request->jenis_mutasi === 'masuk') {
                $produksiLokasi->increment('stok', $request->jumlah);
            } else {
                $produksiLokasi->decrement('stok', $request->jumlah);
            }

            DB::commit();

            $mutasi->load(['produksiLokasi.produk', 'produksiLokasi.lokasi', 'user']);

            return response()->json([
                'success' => true,
                'message' => 'Mutation created successfully',
                'data' => $mutasi
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create mutation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified mutation
     */
    public function show($id)
    {
        $mutasi = Mutasi::with(['produksiLokasi.produk', 'produksiLokasi.lokasi', 'user'])->find($id);

        if (!$mutasi) {
            return response()->json([
                'success' => false,
                'message' => 'Mutation not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Mutation retrieved successfully',
            'data' => $mutasi
        ]);
    }

    /**
     * Update the specified mutation
     */
    public function update(Request $request, $id)
    {
        $mutasi = Mutasi::find($id);

        if (!$mutasi) {
            return response()->json([
                'success' => false,
                'message' => 'Mutation not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'tanggal' => 'sometimes|required|date',
            'keterangan' => 'nullable|string',
            'referensi' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Only allow updating non-critical fields
        $mutasi->update($request->only(['tanggal', 'keterangan', 'referensi']));
        $mutasi->load(['produksiLokasi.produk', 'produksiLokasi.lokasi', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Mutation updated successfully',
            'data' => $mutasi
        ]);
    }

    /**
     * Remove the specified mutation
     */
    public function destroy($id)
    {
        $mutasi = Mutasi::find($id);

        if (!$mutasi) {
            return response()->json([
                'success' => false,
                'message' => 'Mutation not found'
            ], 404);
        }

        try {
            DB::beginTransaction();

            // Reverse stock changes
            $produksiLokasi = $mutasi->produksiLokasi;
            
            if ($mutasi->jenis_mutasi === 'masuk') {
                // Check if we can reverse
                if ($produksiLokasi->stok < $mutasi->jumlah) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Cannot delete mutation. Would result in negative stock.'
                    ], 422);
                }
                $produksiLokasi->decrement('stok', $mutasi->jumlah);
            } else {
                $produksiLokasi->increment('stok', $mutasi->jumlah);
            }

            $mutasi->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Mutation deleted successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete mutation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get mutation summary/report
     */
    public function summary(Request $request)
    {
        $query = Mutasi::with(['produksiLokasi.produk', 'produksiLokasi.lokasi']);

        if ($request->tanggal_dari) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->tanggal_sampai) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $totalMasuk = (clone $query)->where('jenis_mutasi', 'masuk')->sum('jumlah');
        $totalKeluar = (clone $query)->where('jenis_mutasi', 'keluar')->sum('jumlah');
        $countMasuk = (clone $query)->where('jenis_mutasi', 'masuk')->count();
        $countKeluar = (clone $query)->where('jenis_mutasi', 'keluar')->count();

        return response()->json([
            'success' => true,
            'message' => 'Mutation summary retrieved successfully',
            'data' => [
                'period' => [
                    'dari' => $request->tanggal_dari ?? 'all',
                    'sampai' => $request->tanggal_sampai ?? 'all',
                ],
                'summary' => [
                    'total_mutasi_masuk' => $countMasuk,
                    'total_jumlah_masuk' => $totalMasuk,
                    'total_mutasi_keluar' => $countKeluar,
                    'total_jumlah_keluar' => $totalKeluar,
                    'net_movement' => $totalMasuk - $totalKeluar,
                ]
            ]
        ]);
    }
}