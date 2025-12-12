@extends('layouts.dalfin')

@section('title', 'Program Studi')

@section('content')
<div class="page-header">
    <h1 class="page-title">Program Studi</h1>
    <p class="page-subtitle">Kelola program studi yang tersedia</p>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-building"></i> Daftar Program Studi</h3>
        <button onclick="openModal('addProdiModal')" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Prodi
        </button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Program Studi</th>
                    <th>Jenjang</th>
                    <th>Mahasiswa</th>
                    <th>Dosen</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($prodi as $p)
                <tr>
                    <td><span class="badge badge-primary">{{ $p->kode }}</span></td>
                    <td>{{ $p->nama }}</td>
                    <td><span class="badge badge-{{ $p->jenjang === 'S2' ? 'warning' : 'info' }}">{{ $p->jenjang }}</span></td>
                    <td>{{ $p->mahasiswa_count }}</td>
                    <td>{{ $p->dosen_count }}</td>
                    <td>
                        <div class="action-buttons">
                            <button onclick="editProdi({{ $p->id }}, '{{ $p->nama }}', '{{ $p->jenjang }}', '{{ $p->kode }}')" 
                                    class="action-btn action-btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.prodi.delete', $p) }}" method="POST" style="display: inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus prodi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn action-btn-delete" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="fas fa-building"></i>
                            <p>Belum ada program studi</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $prodi->links() }}
    </div>
</div>

<!-- Add Prodi Modal -->
<div class="modal-backdrop" id="addProdiModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Program Studi</h3>
            <button class="modal-close" onclick="closeModal('addProdiModal')">&times;</button>
        </div>
        <form action="{{ route('admin.prodi.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Kode Prodi *</label>
                    <input type="text" name="kode" class="form-control" placeholder="Contoh: INF" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Program Studi *</label>
                    <input type="text" name="nama" class="form-control" placeholder="Contoh: Teknik Informatika" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Jenjang *</label>
                    <select name="jenjang" class="form-control" required>
                        <option value="S1">S1 (Sarjana)</option>
                        <option value="S2">S2 (Magister)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addProdiModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Prodi Modal -->
<div class="modal-backdrop" id="editProdiModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Edit Program Studi</h3>
            <button class="modal-close" onclick="closeModal('editProdiModal')">&times;</button>
        </div>
        <form id="editProdiForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Kode Prodi *</label>
                    <input type="text" name="kode" id="editKode" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Program Studi *</label>
                    <input type="text" name="nama" id="editNama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Jenjang *</label>
                    <select name="jenjang" id="editJenjang" class="form-control" required>
                        <option value="S1">S1 (Sarjana)</option>
                        <option value="S2">S2 (Magister)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editProdiModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
function editProdi(id, nama, jenjang, kode) {
    document.getElementById('editProdiForm').action = '/admin/prodi/' + id;
    document.getElementById('editNama').value = nama;
    document.getElementById('editJenjang').value = jenjang;
    document.getElementById('editKode').value = kode;
    openModal('editProdiModal');
}
</script>
@endsection
