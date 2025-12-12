@extends('layouts.dalfin')

@section('title', 'Jadwal Bimbingan')

@section('content')
<div class="page-header">
    <h1 class="page-title">Jadwal Bimbingan</h1>
    <p class="page-subtitle">Kelola jadwal bimbingan dengan mahasiswa</p>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-calendar"></i> Daftar Jadwal</h3>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>Tanggal</th>
                    <th>Pertemuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bimbingan as $b)
                <tr>
                    <td>
                        <div style="font-weight: 500;">{{ $b->mahasiswa->name ?? '-' }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-secondary);">{{ $b->mahasiswa->nim_nip ?? '-' }}</div>
                    </td>
                    <td>
                        {{ $b->tanggal->format('d M Y') }}
                        @if($b->jam) <br><small style="color: var(--text-secondary);">{{ $b->jam }}</small> @endif
                    </td>
                    <td>Pertemuan ke-{{ $b->pertemuan_ke }}</td>
                    <td><span class="badge badge-{{ $b->status_badge }}">{{ ucfirst($b->status) }}</span></td>
                    <td>
                        <button onclick="openBimbinganModal({{ $b->id }}, '{{ $b->mahasiswa->name ?? '' }}', '{{ $b->catatan_dosen ?? '' }}', '{{ $b->status }}')" 
                                class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i> Update
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="fas fa-calendar-times"></i>
                            <p>Belum ada jadwal bimbingan</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $bimbingan->links() }}
    </div>
</div>

<!-- Update Modal -->
<div class="modal-backdrop" id="bimbinganModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Update Bimbingan</h3>
            <button class="modal-close" onclick="closeModal('bimbinganModal')">&times;</button>
        </div>
        <form id="bimbinganForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <p style="margin-bottom: 1rem;">Mahasiswa: <strong id="bimbinganMahasiswa"></strong></p>
                
                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" id="bimbinganStatus" class="form-control" required>
                        <option value="dijadwalkan">Dijadwalkan</option>
                        <option value="selesai">Selesai</option>
                        <option value="dibatalkan">Dibatalkan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Catatan Pembimbing</label>
                    <textarea name="catatan_dosen" id="bimbinganCatatan" class="form-control" rows="4" 
                              placeholder="Berikan catatan atau arahan..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('bimbinganModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
function openBimbinganModal(id, nama, catatan, status) {
    document.getElementById('bimbinganForm').action = '/dosen/bimbingan/' + id;
    document.getElementById('bimbinganMahasiswa').textContent = nama;
    document.getElementById('bimbinganCatatan').value = catatan;
    document.getElementById('bimbinganStatus').value = status;
    openModal('bimbinganModal');
}
</script>
@endsection
