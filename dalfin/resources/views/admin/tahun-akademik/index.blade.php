@extends('layouts.dalfin')

@section('title', 'Tahun Akademik')

@section('content')
<div class="page-header">
    <h1 class="page-title">Tahun Akademik</h1>
    <p class="page-subtitle">Kelola tahun akademik yang aktif</p>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-calendar-alt"></i> Daftar Tahun Akademik</h3>
        <button onclick="openModal('addTahunModal')" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah
        </button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Tahun</th>
                    <th>Semester</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tahunAkademik as $ta)
                <tr>
                    <td style="font-weight: 600;">{{ $ta->tahun }}</td>
                    <td>{{ $ta->semester }}</td>
                    <td>
                        @if($ta->aktif)
                        <span class="badge badge-success"><i class="fas fa-check"></i> Aktif</span>
                        @else
                        <span class="badge badge-secondary">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>
                        @if(!$ta->aktif)
                        <form action="{{ route('admin.tahun-akademik.set-aktif', $ta) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Set tahun akademik ini sebagai aktif?')">
                                <i class="fas fa-check"></i> Set Aktif
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <i class="fas fa-calendar-alt"></i>
                            <p>Belum ada tahun akademik</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $tahunAkademik->links() }}
    </div>
</div>

<!-- Add Modal -->
<div class="modal-backdrop" id="addTahunModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Tahun Akademik</h3>
            <button class="modal-close" onclick="closeModal('addTahunModal')">&times;</button>
        </div>
        <form action="{{ route('admin.tahun-akademik.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Tahun *</label>
                    <input type="text" name="tahun" class="form-control" placeholder="Contoh: 2024/2025" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Semester *</label>
                    <select name="semester" class="form-control" required>
                        <option value="Ganjil">Ganjil</option>
                        <option value="Genap">Genap</option>
                    </select>
                </div>
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="aktif" value="1">
                        <span>Set sebagai tahun akademik aktif</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addTahunModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
