@extends('layouts.dalfin')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="page-header">
    <h1 class="page-title">Manajemen Pengguna</h1>
    <p class="page-subtitle">Kelola akun mahasiswa, dosen, dan admin</p>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users"></i> Daftar Pengguna</h3>
        <div class="card-actions">
            <button onclick="openModal('importModal')" class="btn btn-sm btn-success">
                <i class="fas fa-file-csv"></i> Import CSV
            </button>
            <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus"></i> Tambah User
            </a>
        </div>
    </div>

    <!-- Search Box -->
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" placeholder="Cari nama, email, NIM/NIP..." autocomplete="off">
    </div>

    <div class="table-container">
        <table id="dataTable">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Email</th>
                    <th>NIM/NIP</th>
                    <th>Role</th>
                    <th>Prodi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <div class="user-avatar" style="width: 40px; height: 40px; font-size: 0.8rem;">
                                @if($user->foto)
                                    <img src="{{ Storage::url($user->foto) }}" alt="Avatar">
                                @else
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                @endif
                            </div>
                            <span>{{ $user->name }}</span>
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->nim_nip ?? '-' }}</td>
                    <td>
                        <span class="badge badge-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'dosen' ? 'primary' : 'success') }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td>{{ $user->prodi->nama ?? '-' }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('admin.users.edit', $user) }}" class="action-btn action-btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.users.delete', $user) }}" method="POST" style="display: inline;" 
                                  onsubmit="return confirm('Yakin ingin menghapus user ini?')">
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
                            <i class="fas fa-users"></i>
                            <p>Belum ada pengguna</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $users->links() }}
    </div>
</div>

<!-- Import Modal -->
<div class="modal-backdrop" id="importModal">
    <div class="modal" style="max-width: 550px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-file-csv"></i> Import Mahasiswa dari CSV</h3>
            <button class="modal-close" onclick="closeModal('importModal')">&times;</button>
        </div>
        <form action="{{ route('admin.users.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="alert alert-warning" style="margin-bottom: 1rem;">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>Format CSV:</strong> name, email, nim_nip, prodi_id, no_hp
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Pilih File CSV *</label>
                    <div class="file-input-wrapper">
                        <div class="file-input-label" id="fileLabelUsers">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span>Klik atau drag file CSV</span>
                        </div>
                        <input type="file" name="file" accept=".csv,.txt" required onchange="document.getElementById('fileLabelUsers').innerHTML = '<i class=\'fas fa-file-csv\'></i> ' + this.files[0].name">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Program Studi Default</label>
                    <select name="prodi_id" class="form-control">
                        <option value="">Gunakan dari CSV</option>
                        @foreach($prodi as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->jenjang }})</option>
                        @endforeach
                    </select>
                </div>

                <a href="{{ route('admin.users.template') }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-download"></i> Download Template
                </a>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('importModal')">Batal</button>
                <button type="submit" class="btn btn-success"><i class="fas fa-upload"></i> Import</button>
            </div>
        </form>
    </div>
</div>
@endsection
