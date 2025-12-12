@extends('layouts.dalfin')

@section('title', 'Pengajuan Judul - Pembimbing')

@section('content')
<div class="page-header">
    <h1 class="page-title">Pengajuan Judul</h1>
    <p class="page-subtitle">Review dan ACC pengajuan judul mahasiswa bimbingan</p>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-signature"></i> Daftar Pengajuan</h3>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengajuan as $p)
                <tr>
                    <td>
                        <div style="font-weight: 500;">{{ $p->mahasiswa->name ?? '-' }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-secondary);">{{ $p->mahasiswa->nim_nip ?? '-' }}</div>
                    </td>
                    <td>{{ Str::limit($p->judul_1, 50) }}</td>
                    <td>{{ $p->tanggal_pengajuan->format('d M Y') }}</td>
                    <td><span class="badge badge-{{ $p->status_badge }}">{{ ucfirst($p->status) }}</span></td>
                    <td>
                        <a href="{{ route('dosen.pengajuan-judul.review', $p) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i> Review
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="fas fa-file-alt"></i>
                            <p>Belum ada pengajuan judul</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $pengajuan->links() }}
    </div>
</div>
@endsection
