@extends('layouts.dalfin')

@section('title', 'Pembimbing & Penguji')

@section('content')
<div class="page-header">
    <h1 class="page-title">Pembimbing & Penguji</h1>
    <p class="page-subtitle">Tentukan dosen pembimbing dan penguji untuk mahasiswa</p>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-tie"></i> Daftar Penugasan</h3>
        <button onclick="openModal('addModal')" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah
        </button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>Pembimbing 1</th>
                    <th>Pembimbing 2</th>
                    <th>Penguji 1</th>
                    <th>Penguji 2</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $d)
                <tr>
                    <td>
                        <div style="font-weight: 500;">{{ $d->mahasiswa->name ?? '-' }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-secondary);">{{ $d->mahasiswa->nim_nip ?? '-' }}</div>
                    </td>
                    <td>{{ $d->pembimbing1->name ?? '-' }}</td>
                    <td>{{ $d->pembimbing2->name ?? '-' }}</td>
                    <td>{{ $d->penguji1->name ?? '-' }}</td>
                    <td>{{ $d->penguji2->name ?? '-' }}</td>
                    <td>
                        <button onclick="editData({{ json_encode($d) }})" class="action-btn action-btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="fas fa-user-tie"></i>
                            <p>Belum ada penugasan</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $data->links() }}
    </div>
</div>

<!-- Add Modal -->
<div class="modal-backdrop" id="addModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Tentukan Pembimbing & Penguji</h3>
            <button class="modal-close" onclick="closeModal('addModal')">&times;</button>
        </div>
        <form action="{{ route('admin.pembimbing-penguji.store') }}" method="POST">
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
                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label">Pembimbing 1 *</label>
                        <select name="pembimbing1_id" class="form-control" required>
                            <option value="">Pilih Dosen</option>
                            @foreach($dosen as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pembimbing 2</label>
                        <select name="pembimbing2_id" class="form-control">
                            <option value="">Pilih Dosen</option>
                            @foreach($dosen as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label">Penguji 1</label>
                        <select name="penguji1_id" class="form-control">
                            <option value="">Pilih Dosen</option>
                            @foreach($dosen as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Penguji 2</label>
                        <select name="penguji2_id" class="form-control">
                            <option value="">Pilih Dosen</option>
                            @foreach($dosen as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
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
            <h3 class="modal-title">Edit Pembimbing & Penguji</h3>
            <button class="modal-close" onclick="closeModal('editModal')">&times;</button>
        </div>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <p style="margin-bottom: 1rem;">Mahasiswa: <strong id="editMahasiswa"></strong></p>
                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label">Pembimbing 1 *</label>
                        <select name="pembimbing1_id" id="editPembimbing1" class="form-control" required>
                            <option value="">Pilih Dosen</option>
                            @foreach($dosen as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pembimbing 2</label>
                        <select name="pembimbing2_id" id="editPembimbing2" class="form-control">
                            <option value="">Pilih Dosen</option>
                            @foreach($dosen as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label">Penguji 1</label>
                        <select name="penguji1_id" id="editPenguji1" class="form-control">
                            <option value="">Pilih Dosen</option>
                            @foreach($dosen as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Penguji 2</label>
                        <select name="penguji2_id" id="editPenguji2" class="form-control">
                            <option value="">Pilih Dosen</option>
                            @foreach($dosen as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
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
function editData(data) {
    document.getElementById('editForm').action = '/admin/pembimbing-penguji/' + data.id;
    document.getElementById('editMahasiswa').textContent = data.mahasiswa ? data.mahasiswa.name : '-';
    document.getElementById('editPembimbing1').value = data.pembimbing1_id || '';
    document.getElementById('editPembimbing2').value = data.pembimbing2_id || '';
    document.getElementById('editPenguji1').value = data.penguji1_id || '';
    document.getElementById('editPenguji2').value = data.penguji2_id || '';
    openModal('editModal');
}
</script>
@endsection
