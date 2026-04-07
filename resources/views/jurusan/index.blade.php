@extends('layouts.app')

@section('title', 'Data Jurusan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Daftar Jurusan Kursus</h5>
        <button type="button" class="btn btn-primary btn-rounded shadow-sm" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i> Tambah Jurusan
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">#</th>
                        <th>Kode</th>
                        <th>Nama Jurusan</th>
                        <th>Durasi</th>
                        <th>Biaya</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jurusans as $item)
                    <tr>
                        <td>{{ $loop->iteration + ($jurusans->currentPage() - 1) * $jurusans->perPage() }}</td>
                        <td><span class="badge bg-light text-primary fw-bold">{{ $item->kode_jurusan }}</span></td>
                        <td class="fw-semibold">{{ $item->nama_jurusan }}</td>
                        <td>{{ $item->durasi }}</td>
                        <td class="fw-bold text-success">Rp {{ number_format($item->biaya, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-info text-white rounded-circle me-1" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editModal{{ $item->id }}"
                                    title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('jurusan.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger rounded-circle" 
                                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                                        title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fas fa-info-circle mb-2 d-block fs-3"></i>
                            Tidak ada data jurusan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $jurusans->links() }}
        </div>
    </div>
</div>

<!-- Edit Modals -->
@foreach($jurusans as $item)
<div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 bg-light">
                <h5 class="modal-title fw-bold">Edit Jurusan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('jurusan.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Jurusan</label>
                        <input type="text" name="kode_jurusan" class="form-control" value="{{ $item->kode_jurusan }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Jurusan</label>
                        <input type="text" name="nama_jurusan" class="form-control" value="{{ $item->nama_jurusan }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Durasi</label>
                        <input type="text" name="durasi" class="form-control" value="{{ $item->durasi }}" placeholder="Contoh: 3 Bulan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Biaya (Rp)</label>
                        <input type="number" name="biaya" class="form-control" value="{{ $item->biaya }}" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light btn-rounded" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-rounded shadow-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 bg-light">
                <h5 class="modal-title fw-bold">Tambah Jurusan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('jurusan.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Jurusan</label>
                        <input type="text" name="kode_jurusan" class="form-control" placeholder="Contoh: JRS-001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Jurusan</label>
                        <input type="text" name="nama_jurusan" class="form-control" placeholder="Contoh: Operator Komputer" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Durasi</label>
                        <input type="text" name="durasi" class="form-control" placeholder="Contoh: 3 Bulan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Biaya (Rp)</label>
                        <input type="number" name="biaya" class="form-control" placeholder="Contoh: 1500000" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light btn-rounded" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-rounded shadow-sm">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
