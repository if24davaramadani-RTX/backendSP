<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BarangController extends Controller
{
    /**
     * Display a listing of the barangs with optional search and filter.
     */
    public function index(Request $request)
    {
        $query = Barang::query();

        // Search feature
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('merk', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        // Filter feature by kondisi
        if ($request->has('kondisi') && !empty($request->kondisi) && $request->kondisi !== 'semua') {
            $query->where('kondisi', $request->kondisi);
        }

        // Filter feature by kategori
        if ($request->has('kategori') && !empty($request->kategori) && $request->kategori !== 'semua') {
            $query->where('kategori', $request->kategori);
        }

        $barangs = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Data barang berhasil diambil',
            'data' => $barangs
        ], 200);
    }

    /**
     * Display dashboard summary statistics.
     */
    public function dashboard()
    {
        $totalBarang = Barang::sum('jumlah');
        $barangBaik = Barang::where('kondisi', 'Baik')->sum('jumlah');
        $barangRusak = Barang::where('kondisi', '!=', 'Baik')->sum('jumlah');
        $totalLokasi = Barang::select('lokasi')->distinct()->count('lokasi');
        
        $recentActivities = Barang::orderBy('updated_at', 'desc')->take(5)->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_barang' => (int) $totalBarang,
                'barang_baik' => (int) $barangBaik,
                'barang_rusak' => (int) $barangRusak,
                'total_lokasi' => (int) $totalLokasi,
                'recent_activities' => $recentActivities
            ]
        ], 200);
    }

    /**
     * Store a newly created barang in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_barang'   => 'required|string|max:255',
            'kategori'      => 'required|string|max:255',
            'merk'          => 'required|string|max:255',
            'jumlah'        => 'required|integer|min:1',
            'kondisi'       => 'required|string|max:255',
            'lokasi'        => 'required|string|max:255',
            'tanggal_masuk' => 'required|date',
            'keterangan'    => 'nullable|string',
            'foto_barang'   => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $barang = Barang::create($request->all());

        return response()->json([
            'status'  => 'success',
            'message' => 'Barang berhasil ditambahkan',
            'data'    => $barang
        ], 201);
    }

    /**
     * Display the specified barang.
     */
    public function show(int|string $id)
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data barang tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $barang
        ], 200);
    }

    /**
     * Update the specified barang in storage.
     */
    public function update(Request $request, int|string $id)
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data barang tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_barang'   => 'sometimes|required|string|max:255',
            'kategori'      => 'sometimes|required|string|max:255',
            'merk'          => 'sometimes|required|string|max:255',
            'jumlah'        => 'sometimes|required|integer|min:1',
            'kondisi'       => 'sometimes|required|string|max:255',
            'lokasi'        => 'sometimes|required|string|max:255',
            'tanggal_masuk' => 'sometimes|required|date',
            'keterangan'    => 'nullable|string',
            'foto_barang'   => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $barang->update($request->all());

        return response()->json([
            'status'  => 'success',
            'message' => 'Barang berhasil diperbarui',
            'data'    => $barang
        ], 200);
    }

    /**
     * Remove the specified barang from storage.
     */
    public function destroy(int|string $id)
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data barang tidak ditemukan'
            ], 404);
        }

        $barang->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Barang berhasil dihapus'
        ], 200);
    }
}
