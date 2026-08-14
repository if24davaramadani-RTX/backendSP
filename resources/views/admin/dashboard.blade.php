@extends('layouts.app')

@section('title', 'Admin Dashboard - Kelola Inventaris Barang')

@section('content')
<div class="container py-3">

    <!-- Header & Greetings -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h2 class="fw-bold text-dark mb-1">Dashboard Admin Inventaris</h2>
            <p class="text-muted mb-0">Kelola dan pantau seluruh aset serta barang inventaris secara real-time.</p>
        </div>
        <div>
            <button type="button" class="btn btn-indigo shadow-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Barang Baru</span>
            </button>
        </div>
    </div>

    <!-- Alert Success Notification -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Alert Errors -->
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Summary Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card card-custom p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted fw-semibold small">TOTAL UNIT BARANG</span>
                    <span class="badge bg-indigo-subtle text-indigo p-2 rounded-3"><i class="fa-solid fa-cubes fs-5 text-primary"></i></span>
                </div>
                <h3 class="fw-bold mb-0 text-dark">{{ number_format($totalBarang) }}</h3>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card card-custom p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted fw-semibold small">KONDISI BAIK</span>
                    <span class="badge bg-success-subtle text-success p-2 rounded-3"><i class="fa-solid fa-circle-check fs-5 text-success"></i></span>
                </div>
                <h3 class="fw-bold mb-0 text-success">{{ number_format($barangBaik) }}</h3>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card card-custom p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted fw-semibold small">KONDISI RUSAK</span>
                    <span class="badge bg-danger-subtle text-danger p-2 rounded-3"><i class="fa-solid fa-circle-xmark fs-5 text-danger"></i></span>
                </div>
                <h3 class="fw-bold mb-0 text-danger">{{ number_format($barangRusak) }}</h3>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card card-custom p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted fw-semibold small">TOTAL LOKASI</span>
                    <span class="badge bg-warning-subtle text-warning p-2 rounded-3"><i class="fa-solid fa-location-dot fs-5 text-warning"></i></span>
                </div>
                <h3 class="fw-bold mb-0 text-dark">{{ number_format($totalLokasi) }}</h3>
            </div>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="card card-custom p-3 mb-4">
        <form action="{{ route('admin.dashboard') }}" method="GET" class="row g-3 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="search" class="form-control bg-light border-start-0 ps-0" placeholder="Cari nama barang, merk, kategori, lokasi..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="kondisi" class="form-select bg-light" onchange="this.form.submit()">
                    <option value="semua" {{ request('kondisi') == 'semua' ? 'selected' : '' }}>-- Semua Kondisi --</option>
                    <option value="Baik" {{ request('kondisi') == 'Baik' ? 'selected' : '' }}>Baik</option>
                    <option value="Rusak Ringan" {{ request('kondisi') == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="Rusak" {{ request('kondisi') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <select name="kategori" class="form-select bg-light" onchange="this.form.submit()">
                    <option value="semua" {{ request('kategori') == 'semua' ? 'selected' : '' }}>-- Semua Kategori --</option>
                    <option value="Elektronik" {{ request('kategori') == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                    <option value="Furniture" {{ request('kategori') == 'Furniture' ? 'selected' : '' }}>Furniture</option>
                    <option value="Fasilitas" {{ request('kategori') == 'Fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                </select>
            </div>
            <div class="col-md-1 text-end">
                @if(request()->hasAny(['search', 'kondisi', 'kategori']))
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary w-100" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @else
                    <button type="submit" class="btn btn-dark w-100"><i class="fa-solid fa-filter"></i></button>
                @endif
            </div>
        </form>
    </div>

    <!-- Data Table Card -->
    <div class="card card-custom overflow-hidden">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-list me-2 text-primary"></i> Daftar Inventaris Barang</h5>
            <span class="badge bg-light text-dark fw-normal border">Total: {{ $barangs->total() }} barang</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">FOTO</th>
                        <th>NAMA BARANG</th>
                        <th>KATEGORI</th>
                        <th>JUMLAH</th>
                        <th>KONDISI</th>
                        <th>LOKASI</th>
                        <th>TANGGAL MASUK</th>
                        <th class="text-center" style="width: 120px;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $item)
                        <tr>
                            <td>
                                @if($item->foto_barang)
                                    <img src="{{ $item->foto_barang }}" alt="{{ $item->nama_barang }}" class="rounded-3 object-fit-cover shadow-sm" style="width: 48px; height: 48px;" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400&q=80';">
                                @else
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted" style="width: 48px; height: 48px;">
                                        <i class="fa-solid fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $item->nama_barang }}</div>
                                <small class="text-muted">Merk: {{ $item->merk }}</small>
                            </td>
                            <td><span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded-2">{{ $item->kategori }}</span></td>
                            <td><span class="fw-bold text-dark">{{ $item->jumlah }}</span> unit</td>
                            <td>
                                @if($item->kondisi === 'Baik')
                                    <span class="badge-kondisi-baik"><i class="fa-solid fa-check me-1"></i> Baik</span>
                                @elseif($item->kondisi === 'Rusak Ringan')
                                    <span class="badge-kondisi-ringan"><i class="fa-solid fa-triangle-exclamation me-1"></i> Rusak Ringan</span>
                                @else
                                    <span class="badge-kondisi-rusak"><i class="fa-solid fa-xmark me-1"></i> Rusak</span>
                                @endif
                            </td>
                            <td><i class="fa-solid fa-location-dot text-danger me-1 small"></i> {{ $item->lokasi }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d M Y') }}</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-primary rounded-2 me-1 btn-edit" 
                                            data-id="{{ $item->id_barang }}"
                                            data-nama="{{ $item->nama_barang }}"
                                            data-kategori="{{ $item->kategori }}"
                                            data-merk="{{ $item->merk }}"
                                            data-jumlah="{{ $item->jumlah }}"
                                            data-kondisi="{{ $item->kondisi }}"
                                            data-lokasi="{{ $item->lokasi }}"
                                            data-tanggal="{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('Y-m-d') }}"
                                            data-keterangan="{{ $item->keterangan }}"
                                            data-foto="{{ $item->foto_barang }}"
                                            title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    
                                    <form action="{{ route('admin.barang.destroy', $item->id_barang) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger rounded-2" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-box-open fs-1 mb-2 text-secondary d-block"></i>
                                <span>Tidak ada data barang inventaris yang ditemukan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($barangs->hasPages())
            <div class="card-footer bg-white py-3 border-top">
                {{ $barangs->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Tambah Barang -->
<div class="modal fade" id="modalTambahBarang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-indigo text-white py-3" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-plus-circle text-warning me-2"></i> Tambah Barang Inventaris Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.barang.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">NAMA BARANG</label>
                            <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Laptop ThinkPad X1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">MERK / BRAND</label>
                            <input type="text" name="merk" class="form-control" placeholder="Contoh: Lenovo" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">KATEGORI</label>
                            <select name="kategori" class="form-select" required>
                                <option value="Elektronik">Elektronik</option>
                                <option value="Furniture">Furniture</option>
                                <option value="Fasilitas">Fasilitas</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">JUMLAH (UNIT)</label>
                            <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">KONDISI</label>
                            <select name="kondisi" class="form-select" required>
                                <option value="Baik">Baik</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Rusak">Rusak</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">LOKASI PENYIMPANAN</label>
                            <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Lab Komputer 1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">TANGGAL MASUK</label>
                            <input type="date" name="tanggal_masuk" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">URL FOTO BARANG (OPSIONAL)</label>
                            <input type="url" name="foto_barang" class="form-control" placeholder="https://images.unsplash.com/...">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">KETERANGAN / CATATAN</label>
                            <textarea name="keterangan" class="form-control" rows="3" placeholder="Catatan spesifikasi atau kondisi barang..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-indigo rounded-3"><i class="fa-solid fa-save me-1"></i> Simpan Barang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Barang -->
<div class="modal fade" id="modalEditBarang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Data Barang</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditBarang" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">NAMA BARANG</label>
                            <input type="text" id="edit_nama" name="nama_barang" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">MERK / BRAND</label>
                            <input type="text" id="edit_merk" name="merk" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">KATEGORI</label>
                            <select id="edit_kategori" name="kategori" class="form-select" required>
                                <option value="Elektronik">Elektronik</option>
                                <option value="Furniture">Furniture</option>
                                <option value="Fasilitas">Fasilitas</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">JUMLAH (UNIT)</label>
                            <input type="number" id="edit_jumlah" name="jumlah" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">KONDISI</label>
                            <select id="edit_kondisi" name="kondisi" class="form-select" required>
                                <option value="Baik">Baik</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Rusak">Rusak</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">LOKASI PENYIMPANAN</label>
                            <input type="text" id="edit_lokasi" name="lokasi" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">TANGGAL MASUK</label>
                            <input type="date" id="edit_tanggal" name="tanggal_masuk" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">URL FOTO BARANG</label>
                            <input type="url" id="edit_foto" name="foto_barang" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">KETERANGAN / CATATAN</label>
                            <textarea id="edit_keterangan" name="keterangan" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-3"><i class="fa-solid fa-check me-1"></i> Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const editButtons = document.querySelectorAll('.btn-edit');
    const modalEdit = new bootstrap.Modal(document.getElementById('modalEditBarang'));
    const formEdit = document.getElementById('formEditBarang');

    editButtons.forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            formEdit.action = `/admin/barang/${id}`;

            document.getElementById('edit_nama').value = this.dataset.nama || '';
            document.getElementById('edit_merk').value = this.dataset.merk || '';
            document.getElementById('edit_kategori').value = this.dataset.kategori || 'Elektronik';
            document.getElementById('edit_jumlah').value = this.dataset.jumlah || 1;
            document.getElementById('edit_kondisi').value = this.dataset.kondisi || 'Baik';
            document.getElementById('edit_lokasi').value = this.dataset.lokasi || '';
            document.getElementById('edit_tanggal').value = this.dataset.tanggal || '';
            document.getElementById('edit_foto').value = this.dataset.foto || '';
            document.getElementById('edit_keterangan').value = this.dataset.keterangan || '';

            modalEdit.show();
        });
    });
});
</script>
@endsection
