@extends('layouts.dalfin')

@section('title', 'Dokumen')

@section('content')
<div class="page-header">
    <h1 class="page-title">Dokumen Skripsi</h1>
    <p class="page-subtitle">Kelola dokumen proposal, draft, dan naskah final Anda</p>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-folder-open"></i> Daftar Dokumen</h3>
        <a href="{{ route('mahasiswa.dokumen.upload') }}" class="btn btn-primary">
            <i class="fas fa-upload"></i> Upload Dokumen
        </a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Tipe</th>
                    <th>Nama File</th>
                    <th>Tanggal Upload</th>
                    <th>Status</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dokumen as $d)
                <tr>
                    <td><span class="badge badge-primary">{{ $d->tipe_label }}</span></td>
                    <td>
                        <a href="{{ Storage::url($d->path) }}" target="_blank" style="color: var(--accent);">
                            <i class="fas fa-file-pdf"></i> {{ $d->nama_file }}
                        </a>
                    </td>
                    <td>{{ $d->created_at->format('d M Y, H:i') }}</td>
                    <td><span class="badge badge-{{ $d->status_badge }}">{{ ucfirst($d->status) }}</span></td>
                    <td>{{ $d->catatan ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="fas fa-folder-open"></i>
                            <p>Belum ada dokumen yang diupload</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $dokumen->links() }}
    </div>
</div>
@endsection
