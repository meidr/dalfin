@extends('layouts.dalfin')

@section('title', 'Detail Mahasiswa')

@section('content')
<div class="page-header">
    <h1 class="page-title">Detail Mahasiswa</h1>
    <p class="page-subtitle">Informasi lengkap mahasiswa bimbingan</p>
</div>

<div class="grid grid-2">
    <!-- Info Mahasiswa -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-user-graduate"></i> Data Mahasiswa</h3>
        </div>
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
            <div class="user-avatar" style="width: 60px; height: 60px; font-size: 1.25rem;">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div>
                <div style="font-weight: 600; font-size: 1.25rem;">{{ $user->name }}</div>
                <div style="color: var(--text-secondary);">{{ $user->nim_nip }}</div>
                <div style="color: var(--text-secondary); font-size: 0.9rem;">{{ $user->prodi->nama ?? '-' }}</div>
            </div>
        </div>
        <div style="border-top: 1px solid var(--border-color); padding-top: 1rem;">
            <div style="display: grid; gap: 0.5rem;">
                <div><i class="fas fa-envelope" style="width: 20px; color: var(--text-secondary);"></i> {{ $user->email }}</div>
                @if($user->no_hp)
                <div><i class="fas fa-phone" style="width: 20px; color: var(--text-secondary);"></i> {{ $user->no_hp }}</div>
                @endif
            </div>
        </div>
    </div>

    <!-- Progress -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-tasks"></i> Progress</h3>
        </div>
        @if($user->progressSkripsi)
        <div class="progress-container">
            <div class="progress-header">
                <span>{{ $user->progressSkripsi->status_label }}</span>
                <span><strong>{{ $user->progressSkripsi->persentase }}%</strong></span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ $user->progressSkripsi->persentase }}%;"></div>
            </div>
        </div>
        <div style="margin-top: 1rem;">
            <span class="badge badge-{{ $user->progressSkripsi->status_kelulusan_badge }}">
                {{ $user->progressSkripsi->status_kelulusan === 'lulus' ? 'LULUS' : ($user->progressSkripsi->status_kelulusan === 'tidak_lulus' ? 'TIDAK LULUS' : 'Belum Lulus') }}
            </span>
        </div>
        @else
        <p style="color: var(--text-secondary);">Belum ada data progress</p>
        @endif
    </div>
</div>

<!-- Judul -->
@if($user->pengajuanJudul->where('status', 'disetujui')->first())
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-book"></i> Judul Skripsi/Thesis</h3>
    </div>
    <p style="font-size: 1.1rem;">{{ $user->pengajuanJudul->where('status', 'disetujui')->first()->judul_terpilih }}</p>
</div>
@endif

<!-- Dokumen -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-folder-open"></i> Dokumen yang Diupload</h3>
    </div>
    @if($user->dokumen->count() > 0)
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Tipe</th>
                    <th>File</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($user->dokumen as $d)
                <tr>
                    <td><span class="badge badge-primary">{{ $d->tipe_label }}</span></td>
                    <td>{{ $d->nama_file }}</td>
                    <td>{{ $d->created_at->format('d M Y') }}</td>
                    <td><span class="badge badge-{{ $d->status_badge }}">{{ ucfirst($d->status) }}</span></td>
                    <td>
                        <a href="{{ route('dosen.dokumen.review', $d) }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-eye"></i> Review
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="empty-state">
        <i class="fas fa-folder-open"></i>
        <p>Belum ada dokumen</p>
    </div>
    @endif
</div>

<!-- Riwayat Bimbingan -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-comments"></i> Riwayat Bimbingan</h3>
    </div>
    @if($user->bimbinganSebagaiMahasiswa->count() > 0)
    <div class="timeline">
        @foreach($user->bimbinganSebagaiMahasiswa as $b)
        <div class="timeline-item {{ $b->status === 'selesai' ? 'completed' : '' }}">
            <div style="display: flex; justify-content: space-between;">
                <strong>Pertemuan ke-{{ $b->pertemuan_ke }}</strong>
                <span class="badge badge-{{ $b->status_badge }}">{{ ucfirst($b->status) }}</span>
            </div>
            <div style="font-size: 0.85rem; color: var(--text-secondary);">{{ $b->tanggal->format('d M Y') }}</div>
            @if($b->catatan_dosen)
            <div style="margin-top: 0.5rem; padding: 0.5rem; background: var(--dark); border-radius: 6px; font-size: 0.9rem;">
                {{ $b->catatan_dosen }}
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-state">
        <i class="fas fa-comments"></i>
        <p>Belum ada riwayat bimbingan</p>
    </div>
    @endif
</div>

<div style="margin-top: 1rem;">
    <a href="{{ route('dosen.mahasiswa-bimbingan') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    @if($user->progressSkripsi && in_array($user->progressSkripsi->status, ['draft_lengkap', 'bab_4_5']))
    <form action="{{ route('dosen.mahasiswa.layak-ujian', $user) }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit" class="btn btn-success" onclick="return confirm('Yakin mahasiswa ini layak ujian?')">
            <i class="fas fa-check"></i> Nyatakan Layak Ujian
        </button>
    </form>
    @endif
</div>
@endsection
