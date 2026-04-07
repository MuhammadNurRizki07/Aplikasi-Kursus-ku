@extends('layouts.app')

@section('title', 'Manajemen Pendaftaran')

@section('content')
<div class="alert alert-info border-0 mb-4">
    <i class="fas fa-info-circle me-2"></i>
    <strong>Informasi:</strong> Jurusan di halaman ini adalah jurusan yang dipilih untuk pendaftaran kursus. 
    Jurusan peserta (preferensi) dapat dilihat dan diubah di halaman <a href="{{ route('peserta.index') }}" class="alert-link">Data Peserta</a>.
</div>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <h5 class="mb-0 fw-bold">Daftar Pendaftaran Kursus</h5>
        <div class="d-flex gap-2">
            <form action="{{ route('pendaftaran.index') }}" method="GET" class="d-flex gap-2">
                <select name="status" class="form-select form-select-sm rounded-pill" onchange="this.form.submit()">
                    <option value="">-- Semua Status --</option>
                    <option value="Aktif" {{ $status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Selesai" {{ $status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Batal" {{ $status == 'Batal' ? 'selected' : '' }}>Batal</option>
                </select>
            </form>
            <button type="button" class="btn btn-primary btn-rounded shadow-sm btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fas fa-plus me-2"></i> Tambah Pendaftaran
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
                        <th>Jurusan</th>
                        <th>Durasi</th>
                        <th>Harga</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftarans as $item)
                    <tr>
                        <td>{{ $loop->iteration + ($pendaftarans->currentPage() - 1) * $pendaftarans->perPage() }}</td>
                        <td class="fw-semibold">{{ $item->peserta->nama }}</td>
                        <td><span class="badge bg-light text-primary">{{ $item->jurusan->nama_jurusan }}</span></td>
                        <td>{{ $item->durasi ?? '-' }}</td>
                        <td>{{ isset($item->biaya) ? 'Rp ' . number_format($item->biaya, 0, ',', '.') : '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_daftar)->format('d M Y') }}</td>

                        <td>
                            @php
                                $badgeClass = 'secondary';
                                if($item->status == 'Aktif') $badgeClass = 'primary';
                                if($item->status == 'Selesai') $badgeClass = 'success';
                                if($item->status == 'Batal') $badgeClass = 'danger';
                            @endphp
                            <div class="position-relative d-flex align-items-center">
                                <span class="badge bg-{{ $badgeClass }} badge-status me-1" style="min-width: 70px; cursor: pointer;" onclick="toggleStatusDropdown({{ $item->id }})">{{ $item->status }}</span>
                                <span class="text-muted fw-bold ms-1" style="cursor: pointer;" onclick="toggleStatusDropdown({{ $item->id }})">></span>
                                <div id="statusDropdown{{ $item->id }}" class="status-dropdown position-absolute" style="display: none; left: 100%; top: 50%; transform: translateY(-50%); z-index: 1000; margin-left: 10px;">
                                    <div class="status-options bg-white border rounded shadow-sm d-flex">
                                        <form action="{{ route('pendaftaran.updateStatus', $item->id) }}" method="POST" class="me-1">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="Aktif">
                                            <button type="submit" class="btn btn-sm btn-outline-primary {{ $item->status == 'Aktif' ? 'active fw-bold' : '' }}" title="Aktif">
                                                Aktif
                                            </button>
                                        </form>
                                        <form action="{{ route('pendaftaran.updateStatus', $item->id) }}" method="POST" class="me-1">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="Selesai">
                                            <button type="submit" class="btn btn-sm btn-outline-success {{ $item->status == 'Selesai' ? 'active fw-bold' : '' }}" title="Selesai">
                                                Selesai
                                            </button>
                                        </form>
                                        <form action="{{ route('pendaftaran.updateStatus', $item->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="Batal">
                                            <button type="submit" class="btn btn-sm btn-outline-danger {{ $item->status == 'Batal' ? 'active fw-bold' : '' }}" title="Batal">
                                                Batal
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td class="text-center">
                            <button class="btn btn-sm btn-info text-white rounded-circle me-1" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editModal{{ $item->id }}"
                                    title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('pendaftaran.destroy', $item->id) }}" method="POST" class="d-inline">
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
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fas fa-info-circle mb-2 d-block fs-3"></i>
                            Tidak ada data pendaftaran ditemukan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $pendaftarans->appends(['status' => $status])->links() }}
        </div>
    </div>
</div>

<!-- Edit Modals -->
@foreach($pendaftarans as $item)
<div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 bg-light">
                <h5 class="modal-title fw-bold">Edit Pendaftaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('pendaftaran.update', $item->id) }}" method="POST" class="edit-pendaftaran-form">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Peserta</label>
                        <select name="peserta_id" class="form-select peserta-select" required>
                            @foreach($pesertas as $p)
                                <option value="{{ $p->id }}" data-jurusan="{{ $p->jurusan_id }}" {{ $item->peserta_id == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Jurusan <small class="text-muted">(untuk pendaftaran ini)</small></label>
                        <select name="jurusan_id" class="form-select jurusan-select" required>
                            @foreach($jurusans as $j)
                                <option value="{{ $j->id }}" {{ $item->jurusan_id == $j->id ? 'selected' : '' }}>{{ $j->nama_jurusan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Durasi</label>
                        <input type="text" class="form-control durasi-display" value="{{ $item->jurusan->durasi }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga</label>
                        <input type="text" class="form-control biaya-display" value="Rp {{ number_format($item->jurusan->biaya, 0, ',', '.') }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Daftar</label>
                        <input type="date" name="tanggal_daftar" class="form-control" value="{{ $item->tanggal_daftar }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Aktif" {{ $item->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Selesai" {{ $item->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="Batal" {{ $item->status == 'Batal' ? 'selected' : '' }}>Batal</option>
                        </select>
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
                <h5 class="modal-title fw-bold">Tambah Pendaftaran Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('pendaftaran.store') }}" method="POST" class="add-pendaftaran-form">
                @csrf
                <!-- Hidden input untuk mengirimkan jurusan_id ketika field disabled -->
                <input type="hidden" name="jurusan_id" class="hidden-jurusan-id" value="">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Peserta</label>
                        <select id="addPesertaSelect" name="peserta_id" class="form-select peserta-select" required>
                            <option value="">-- Pilih Peserta --</option>
                            @foreach($pesertas as $p)
                                <option value="{{ $p->id }}" data-jurusan="{{ $p->jurusan_id }}">{{ $p->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Jurusan <small class="text-muted">(akan diisi otomatis dari jurusan peserta)</small></label>
                        <select id="addJurusanSelect" class="form-select jurusan-select" required disabled>
                            <option value="">-- Pilih Jurusan --</option>
                            @foreach($jurusans as $j)
                                <option value="{{ $j->id }}">{{ $j->nama_jurusan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Daftar</label>
                        <input type="date" name="tanggal_daftar" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Durasi</label>
                        <input type="text" id="addDurasiInput" class="form-control" value="" readonly placeholder="Akan terisi otomatis">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga</label>
                        <input type="text" id="addBiayaInput" class="form-control" value="" readonly placeholder="Akan terisi otomatis">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Aktif" selected>Aktif</option>
                            <option value="Selesai">Selesai</option>
                            <option value="Batal">Batal</option>
                        </select>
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

@push('css')
<style>
.status-dropdown {
    animation: slideInRight 0.3s ease-out;
}

.status-options {
    padding: 8px 12px;
}

.status-options .btn {
    border-radius: 6px !important;
    font-size: 0.85rem;
    padding: 4px 12px;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.status-options .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.status-options .btn.active {
    background-color: var(--bs-primary);
    border-color: var(--bs-primary);
    color: white;
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(-20px) translateY(-50%);
    }
    to {
        opacity: 1;
        transform: translateX(0) translateY(-50%);
    }
}
</style>
@endpush

@push('js')
<script>
// Mapping peserta ke jurusan
const pesertaJurusanMap = {!! $pesertaJurusanMap !!};
const jurusanDurasiMap = {!! $jurusans->pluck('durasi', 'id')->toJson() !!};
const jurusanBiayaMap = {!! $jurusans->pluck('biaya', 'id')->toJson() !!};

function updateJurusanFields(form, jurusanId) {
    const durasiInput = form.querySelector('.durasi-display');
    const addDurasiInput = form.querySelector('#addDurasiInput');
    const biayaInput = form.querySelector('.biaya-display');
    const addBiayaInput = form.querySelector('#addBiayaInput');
    const durasiValue = jurusanDurasiMap[jurusanId] || '';
    const biayaValue = jurusanBiayaMap[jurusanId] ? 'Rp ' + Number(jurusanBiayaMap[jurusanId]).toLocaleString('id-ID') : '';

    if (durasiInput) {
        durasiInput.value = durasiValue;
    }
    if (addDurasiInput) {
        addDurasiInput.value = durasiValue;
    }
    if (biayaInput) {
        biayaInput.value = biayaValue;
    }
    if (addBiayaInput) {
        addBiayaInput.value = biayaValue;
    }
}

// Auto-fill jurusan ketika peserta dipilih (modal tambah)
document.querySelectorAll('.peserta-select').forEach(select => {
    select.addEventListener('change', function() {
        const form = this.closest('form');
        const isAddModal = form.classList.contains('add-pendaftaran-form');
        const jurusanSelect = form.querySelector('.jurusan-select');
        const hiddenJurusanInput = form.querySelector('.hidden-jurusan-id');

        if (isAddModal) {
            const pesertaId = this.value;
            if (pesertaId && pesertaJurusanMap[pesertaId]) {
                const jurusanId = pesertaJurusanMap[pesertaId];
                jurusanSelect.value = jurusanId;
                hiddenJurusanInput.value = jurusanId;
                jurusanSelect.disabled = true;
                updateJurusanFields(form, jurusanId);
                jurusanSelect.style.backgroundColor = '#e9ecef';
                jurusanSelect.style.cursor = 'not-allowed';
                jurusanSelect.style.opacity = '0.7';
                jurusanSelect.style.transition = 'all 0.3s ease';
                setTimeout(() => {
                    jurusanSelect.style.backgroundColor = '#d4edda';
                }, 100);
                setTimeout(() => {
                    jurusanSelect.style.backgroundColor = '#e9ecef';
                }, 1000);
            } else {
                jurusanSelect.disabled = false;
                jurusanSelect.value = '';
                hiddenJurusanInput.value = '';
                updateJurusanFields(form, '');
                jurusanSelect.style.backgroundColor = '';
                jurusanSelect.style.cursor = 'pointer';
                jurusanSelect.style.opacity = '1';
            }
        } else {
            // Edit modal: if peserta berubah, auto-set jurusan dan durasi sesuai peserta baru
            const pesertaId = this.value;
            if (pesertaId && pesertaJurusanMap[pesertaId]) {
                const jurusanId = pesertaJurusanMap[pesertaId];
                jurusanSelect.value = jurusanId;
                updateJurusanFields(form, jurusanId);
            }
        }
    });
});

// Update durasi dan harga ketika jurusan diubah di modal edit
document.querySelectorAll('.jurusan-select').forEach(select => {
    select.addEventListener('change', function() {
        const form = this.closest('form');
        updateJurusanFields(form, this.value);
    });
});

// Handle form submission untuk pastikan hidden input terisi
document.querySelectorAll('.add-pendaftaran-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        const hiddenJurusanInput = this.querySelector('.hidden-jurusan-id');
        if (!hiddenJurusanInput.value) {
            const jurusanSelect = this.querySelector('.jurusan-select');
            hiddenJurusanInput.value = jurusanSelect.value;
        }
        if (!hiddenJurusanInput.value) {
            e.preventDefault();
            alert('Mohon pilih Peserta untuk auto-fill Jurusan!');
            return false;
        }
    });
});

function toggleStatusDropdown(id) {
    const dropdown = document.getElementById('statusDropdown' + id);

    // Close all other dropdowns first
    document.querySelectorAll('.status-dropdown').forEach(d => {
        if (d !== dropdown) {
            d.style.display = 'none';
        }
    });

    // Toggle current dropdown
    if (dropdown.style.display === 'none' || dropdown.style.display === '') {
        dropdown.style.display = 'block';
    } else {
        dropdown.style.display = 'none';
    }
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('.position-relative')) {
        document.querySelectorAll('.status-dropdown').forEach(dropdown => {
            dropdown.style.display = 'none';
        });
    }
});
</script>
@endpush
