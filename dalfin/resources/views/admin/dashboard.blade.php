@extends('layouts.dalfin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard Admin</h1>
    <p class="page-subtitle">Selamat datang, {{ auth()->user()->name }}! Berikut ringkasan sistem DALFIN.</p>
</div>

<!-- User Stats by Role -->
<div class="section-title"><i class="fas fa-users"></i> Statistik Pengguna</div>
<div class="stats-grid" style="margin-bottom: 1.5rem;">
    <div class="stat-card" style="border-left: 4px solid var(--danger);">
        <div class="stat-icon danger">
            <i class="fas fa-user-shield"></i>
        </div>
        <div class="stat-value">{{ $stats['total_admin'] ?? 0 }}</div>
        <div class="stat-label">Administrator</div>
    </div>
    <div class="stat-card" style="border-left: 4px solid var(--primary);">
        <div class="stat-icon primary">
            <i class="fas fa-chalkboard-teacher"></i>
        </div>
        <div class="stat-value">{{ $stats['total_dosen'] }}</div>
        <div class="stat-label">Dosen</div>
    </div>
    <div class="stat-card" style="border-left: 4px solid var(--success);">
        <div class="stat-icon success">
            <i class="fas fa-user-graduate"></i>
        </div>
        <div class="stat-value">{{ $stats['total_mahasiswa'] }}</div>
        <div class="stat-label">Mahasiswa</div>
    </div>
</div>

<!-- Skripsi Stats -->
<div class="section-title"><i class="fas fa-book"></i> Statistik Skripsi/Thesis</div>
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-file-alt"></i>
        </div>
        <div class="stat-value">{{ $stats['pengajuan_pending'] }}</div>
        <div class="stat-label">Pengajuan Pending</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon accent">
            <i class="fas fa-calendar-check"></i>
        </div>
        <div class="stat-value">{{ $stats['ujian_terjadwal'] }}</div>
        <div class="stat-label">Ujian Terjadwal</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <div class="stat-value">{{ $stats['mahasiswa_lulus'] }}</div>
        <div class="stat-label">Mahasiswa Lulus</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-building"></i>
        </div>
        <div class="stat-value">{{ $stats['total_prodi'] }}</div>
        <div class="stat-label">Program Studi</div>
    </div>
</div>

<div class="grid grid-2">
    <!-- Recent Pengajuan -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-file-signature"></i> Pengajuan Judul Terbaru</h3>
            <a href="{{ route('admin.monitoring') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        <div class="table-container">
            @if($recentPengajuan->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Judul</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentPengajuan as $pengajuan)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <div class="user-avatar" style="width: 30px; height: 30px; font-size: 0.65rem;">
                                    @if($pengajuan->mahasiswa->foto ?? false)
                                        <img src="{{ Storage::url($pengajuan->mahasiswa->foto) }}" alt="">
                                    @else
                                        {{ strtoupper(substr($pengajuan->mahasiswa->name ?? 'X', 0, 2)) }}
                                    @endif
                                </div>
                                {{ $pengajuan->mahasiswa->name ?? '-' }}
                            </div>
                        </td>
                        <td>{{ Str::limit($pengajuan->judul_1, 35) }}</td>
                        <td>
                            <span class="badge badge-{{ $pengajuan->status_badge }}">
                                {{ ucfirst($pengajuan->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>Belum ada pengajuan judul</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Upcoming Ujian -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-calendar"></i> Jadwal Ujian Mendatang</h3>
            <a href="{{ route('admin.jadwal-ujian') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        <div class="table-container">
            @if($upcomingUjian->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($upcomingUjian as $ujian)
                    <tr>
                        <td>{{ $ujian->mahasiswa->name ?? '-' }}</td>
                        <td>{{ $ujian->jenis_label }}</td>
                        <td>{{ $ujian->tanggal_waktu->format('d M Y, H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-state">
                <i class="fas fa-calendar-times"></i>
                <p>Belum ada jadwal ujian</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-bolt"></i> Aksi Cepat</h3>
    </div>
    <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Tambah User
        </a>
        <button onclick="openModal('importModal')" class="btn btn-success">
            <i class="fas fa-file-csv"></i> Import Mahasiswa
        </button>
        <a href="{{ route('admin.pembimbing-penguji') }}" class="btn btn-secondary">
            <i class="fas fa-user-tie"></i> Atur Pembimbing
        </a>
        <a href="{{ route('admin.jadwal-ujian') }}" class="btn btn-secondary">
            <i class="fas fa-calendar-plus"></i> Buat Jadwal Ujian
        </a>
        <a href="{{ route('admin.monitoring') }}" class="btn btn-secondary">
            <i class="fas fa-chart-line"></i> Monitoring
        </a>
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
                        <strong>Format CSV:</strong><br>
                        name, email, nim_nip, prodi_id, no_hp
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Pilih File CSV *</label>
                    <div class="file-input-wrapper">
                        <div class="file-input-label" id="fileLabel">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span>Klik atau drag file CSV (.csv)</span>
                        </div>
                        <input type="file" name="file" accept=".csv,.txt" required onchange="updateFileName(this)">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Program Studi Default</label>
                    <select name="prodi_id" class="form-control">
                        <option value="">Gunakan dari CSV</option>
                        @foreach(\App\Models\Prodi::all() as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->jenjang }})</option>
                        @endforeach
                    </select>
                    <small style="color: var(--text-secondary);">Digunakan jika prodi_id kosong di CSV</small>
                </div>

                <a href="{{ route('admin.users.template') }}" class="btn btn-sm btn-secondary" style="margin-top: 0.5rem;">
                    <i class="fas fa-download"></i> Download Template CSV
                </a>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('importModal')">Batal</button>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-upload"></i> Import
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function updateFileName(input) {
    const label = document.getElementById('fileLabel');
    if (input.files.length > 0) {
        label.innerHTML = '<i class="fas fa-file-csv"></i> <span>' + input.files[0].name + '</span>';
    }
}
</script>
@endsection
