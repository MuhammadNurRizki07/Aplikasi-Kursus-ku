@extends('layouts.app')

@section('title', 'Data Peserta')

@section('content')
<div class="alert alert-info border-0 mb-4">
    <i class="fas fa-info-circle me-2"></i>
    <strong>Informasi:</strong> Jurusan di halaman ini adalah preferensi jurusan peserta. 
    Untuk mendaftarkan peserta ke kursus dengan jurusan tertentu, gunakan halaman <a href="{{ route('pendaftaran.index') }}" class="alert-link">Pendaftaran Kursus</a>.
</div>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <h5 class="mb-0 fw-bold">Daftar Peserta Kursus</h5>
        <div class="d-flex gap-2">
            <form action="{{ route('peserta.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control form-control-sm rounded-pill" placeholder="Cari nama peserta..." value="{{ $search }}">
                <button type="submit" class="btn btn-sm btn-light border rounded-pill"><i class="fas fa-search"></i></button>
            </form>
            <button type="button" class="btn btn-primary btn-rounded shadow-sm btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fas fa-plus me-2"></i> Tambah Peserta
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">#</th>
                        <th>Nama Peserta</th>
                        <th>Jenis Kelamin</th>
                        <th>Jurusan</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesertas as $item)
                    <tr>
                        <td>{{ $loop->iteration + ($pesertas->currentPage() - 1) * $pesertas->perPage() }}</td>
                        <td class="fw-semibold">{{ $item->nama }}</td>
                        <td>{{ $item->jenis_kelamin }}</td>
                        <td><span class="badge bg-light text-secondary">{{ $item->jurusan->nama_jurusan }}</span></td>
                        <td>{{ $item->no_hp }}</td>
                        <td class="small text-muted">{{ \Illuminate\Support\Str::limit($item->alamat, 30) }}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-info text-white rounded-circle me-1" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editModal{{ $item->id }}"
                                    title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('peserta.destroy', ['peserta' => $item->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus peserta ini secara permanen?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger rounded-circle" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fas fa-info-circle mb-2 d-block fs-3"></i>
                            Tidak ada data peserta ditemukan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $pesertas->appends(['search' => $search])->links() }}
        </div>
    </div>
</div>

<!-- Edit Modals -->
@foreach($pesertas as $item)
<div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 bg-light">
                <h5 class="modal-title fw-bold">Edit Peserta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            @php
                $isEditingThisItem = old('form_type') === 'edit' && old('edit_id') == $item->id;
            @endphp
            <form action="{{ route('peserta.update', ['peserta' => $item->id]) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="form_type" value="edit">
                <input type="hidden" name="edit_id" value="{{ $item->id }}">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="{{ $isEditingThisItem ? old('nama', $item->nama) : $item->nama }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="Laki-laki" {{ ($isEditingThisItem ? old('jenis_kelamin', $item->jenis_kelamin) : $item->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ ($isEditingThisItem ? old('jenis_kelamin', $item->jenis_kelamin) : $item->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Jurusan <small class="text-muted">(preferensi peserta)</small></label>
                        <select name="jurusan_id" class="form-select" required>
                            @foreach($jurusans as $j)
                                <option value="{{ $j->id }}" {{ ($isEditingThisItem ? old('jurusan_id', $item->jurusan_id) : $item->jurusan_id) == $j->id ? 'selected' : '' }}>{{ $j->nama_jurusan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">No. HP</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ $isEditingThisItem ? old('no_hp', $item->no_hp) : $item->no_hp }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required>{{ $isEditingThisItem ? old('alamat', $item->alamat) : $item->alamat }}</textarea>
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
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 bg-light">
                <h5 class="modal-title fw-bold">Tambah Peserta Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('peserta.store') }}" method="POST">
                @csrf
                <input type="hidden" name="form_type" value="add">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama lengkap peserta" value="{{ old('nama') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Jurusan <small class="text-muted">(preferensi peserta)</small></label>
                        <select name="jurusan_id" class="form-select" required>
                            <option value="">-- Pilih Jurusan --</option>
                            @foreach($jurusans as $j)
                                <option value="{{ $j->id }}" {{ old('jurusan_id') == $j->id ? 'selected' : '' }}>{{ $j->nama_jurusan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">No. HP</label>
                        <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 08123456789" value="{{ old('no_hp') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap" required>{{ old('alamat') }}</textarea>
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

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if($errors->any() && old('form_type') === 'edit' && old('edit_id'))
            var editModalId = 'editModal' + @json(old('edit_id'));
            var editModalElement = document.getElementById(editModalId);
            if (editModalElement) {
                var editModal = new bootstrap.Modal(editModalElement);
                editModal.show();
            }
        @elseif($errors->any() && old('form_type') === 'add')
            var addModalElement = document.getElementById('addModal');
            if (addModalElement) {
                var addModal = new bootstrap.Modal(addModalElement);
                addModal.show();
            }
        @endif
    });
</script>
@endpush
@endsection
