<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class AdminBarangController extends Controller
{
    /**
     * Dashboard admin & daftar barang.
     */
    public function index(Request $request)
    {
        $query = Barang::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('merk', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kondisi') && $request->kondisi !== 'semua') {
            $query->where('kondisi', $request->kondisi);
        }

        if ($request->filled('kategori') && $request->kategori !== 'semua') {
            $query->where('kategori', $request->kategori);
        }

        $barangs = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        // Stats
        $totalBarang = Barang::sum('jumlah');
        $barangBaik = Barang::where('kondisi', 'Baik')->sum('jumlah');
        $barangRusak = Barang::where('kondisi', '!=', 'Baik')->sum('jumlah');
        $totalLokasi = Barang::select('lokasi')->distinct()->count('lokasi');

        return view('admin.dashboard', compact(
            'barangs',
            'totalBarang',
            'barangBaik',
            'barangRusak',
            'totalLokasi'
        ));
    }

    /**
     * Simpan barang baru dari Form Admin.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang'   => 'required|string|max:255',
            'kategori'      => 'required|string|max:255',
            'merk'          => 'required|string|max:255',
            'jumlah'        => 'required|integer|min:1',
            'kondisi'       => 'required|string|max:255',
            'lokasi'        => 'required|string|max:255',
            'tanggal_masuk' => 'required|date',
            'keterangan'    => 'nullable|string',
            'foto_barang'   => 'nullable|url'
        ]);

        Barang::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Data barang berhasil ditambahkan!');
    }

    /**
     * Update data barang dari Form Admin.
     */
    public function update(Request $request, int|string $id)
    {
        $barang = Barang::findOrFail($id);

        $validated = $request->validate([
            'nama_barang'   => 'required|string|max:255',
            'kategori'      => 'required|string|max:255',
            'merk'          => 'required|string|max:255',
            'jumlah'        => 'required|integer|min:1',
            'kondisi'       => 'required|string|max:255',
            'lokasi'        => 'required|string|max:255',
            'tanggal_masuk' => 'required|date',
            'keterangan'    => 'nullable|string',
            'foto_barang'   => 'nullable|url'
        ]);

        $barang->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Data barang berhasil diperbarui!');
    }

    /**
     * Hapus barang.
     */
    public function destroy(int|string $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Data barang berhasil dihapus!');
    }
}
