@extends('layouts.dalfin')

@section('title', 'Jadwal Ujian')

@section('content')
<div class="page-header">
    <h1 class="page-title">Jadwal Ujian</h1>
    <p class="page-subtitle">Kelola jadwal seminar dan sidang mahasiswa</p>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-calendar"></i> Daftar Jadwal Ujian</h3>
        <button onclick="openModal('addModal')" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Jadwal
        </button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>Jenis</th>
                    <th>Tanggal & Waktu</th>
                    <th>Ruang</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwal as $j)
                <tr>
                    <td>
                        <div style="font-weight: 500;">{{ $j->mahasiswa->name ?? '-' }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-secondary);">{{ $j->mahasiswa->nim_nip ?? '-' }}</div>
                    </td>
                    <td><span class="badge badge-{{ $j->jenis === 'seminar_proposal' ? 'info' : 'warning' }}">{{ $j->jenis_label }}</span></td>
                    <td>{{ $j->tanggal_waktu->format('d M Y, H:i') }}</td>
                    <td>{{ $j->ruang ?? '-' }}</td>
                    <td><span class="badge badge-{{ $j->status_badge }}">{{ ucfirst($j->status) }}</span></td>
                    <td>
                        <button onclick="editJadwal({{ json_encode($j) }})" class="action-btn action-btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="fas fa-calendar-times"></i>
                            <p>Belum ada jadwal ujian</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $jadwal->links() }}
    </div>
</div>

<!-- Add Modal -->
<div class="modal-backdrop" id="addModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Jadwal Ujian</h3>
            <button class="modal-close" onclick="closeModal('addModal')">&times;</button>
        </div>
        <form action="{{ route('admin.jadwal-ujian.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Mahasiswa *</label>
                    <select name="mahasiswa_id" class="form-control" required>
                        <option value="">Pilih Mahasiswa</option>
                        @foreach($mahasiswa as $m)
                        <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->nim_nip }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jenis Ujian *</label>
                    <select name="jenis" class="form-control" required>
                        <option value="seminar_proposal">Seminar Proposal</option>
                        <option value="sidang_skripsi">Sidang Skripsi</option>
                        <option value="sidang_thesis">Sidang Thesis</option>
                    </select>
                </div>
                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label">Tanggal & Waktu *</label>
                        <input type="datetime-local" name="tanggal_waktu" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ruang</label>
                        <input type="text" name="ruang" class="form-control" placeholder="Contoh: Ruang A.301">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal-backdrop" id="editModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Edit Jadwal Ujian</h3>
            <button class="modal-close" onclick="closeModal('editModal')">&times;</button>
        </div>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <p style="margin-bottom: 1rem;">Mahasiswa: <strong id="editMahasiswa"></strong></p>
                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label">Tanggal & Waktu *</label>
                        <input type="datetime-local" name="tanggal_waktu" id="editTanggal" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ruang</label>
                        <input type="text" name="ruang" id="editRuang" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" id="editStatus" class="form-control" required>
                        <option value="dijadwalkan">Dijadwalkan</option>
                        <option value="selesai">Selesai</option>
                        <option value="ditunda">Ditunda</option>
                        <option value="dibatalkan">Dibatalkan</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
function editJadwal(data) {
    document.getElementById('editForm').action = '/admin/jadwal-ujian/' + data.id;
    document.getElementById('editMahasiswa').textContent = data.mahasiswa ? data.mahasiswa.name : '-';
    document.getElementById('editTanggal').value = data.tanggal_waktu.substring(0, 16);
    document.getElementById('editRuang').value = data.ruang || '';
    document.getElementById('editStatus').value = data.status;
    openModal('editModal');
}
</script>
@endsection
