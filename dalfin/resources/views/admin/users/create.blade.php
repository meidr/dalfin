@extends('layouts.dalfin')

@section('title', 'Tambah User')

@section('content')
<div class="page-header">
    <h1 class="page-title">Tambah User Baru</h1>
    <p class="page-subtitle">Buat akun pengguna baru</p>
</div>

<div class="card" style="max-width: 600px;">
    <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Profile Picture -->
        <div class="form-group" style="text-align: center;">
            <div class="user-avatar" style="width: 80px; height: 80px; font-size: 1.5rem; margin: 0 auto 1rem;" id="avatarPreview">
                <i class="fas fa-user"></i>
            </div>
            <label class="btn btn-sm btn-secondary" style="cursor: pointer;">
                <i class="fas fa-camera"></i> Pilih Foto
                <input type="file" name="foto" accept="image/*" style="display: none;" onchange="previewAvatar(this)">
            </label>
            <small style="display: block; margin-top: 0.5rem; color: var(--text-secondary);">Opsional, max 2MB</small>
        </div>

        <div class="form-group">
            <label class="form-label">Nama *</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Nama lengkap">
        </div>

        <div class="form-group">
            <label class="form-label">Email *</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="email@contoh.com">
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Role *</label>
                <select name="role" class="form-control" required>
                    <option value="mahasiswa" {{ old('role') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                    <option value="dosen" {{ old('role') === 'dosen' ? 'selected' : '' }}>Dosen</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">NIM/NIP</label>
                <input type="text" name="nim_nip" class="form-control" value="{{ old('nim_nip') }}" placeholder="2024103001">
            </div>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Program Studi</label>
                <select name="prodi_id" class="form-control">
                    <option value="">Pilih Prodi</option>
                    @foreach($prodi as $p)
                    <option value="{{ $p->id }}" {{ old('prodi_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }} ({{ $p->jenjang }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">No. HP</label>
                <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" placeholder="081234567890">
            </div>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Password *</label>
                <input type="password" name="password" class="form-control" required placeholder="Minimal 8 karakter">
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi Password *</label>
                <input type="password" name="password_confirmation" class="form-control" required placeholder="Ulangi password">
            </div>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('admin.users') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const avatar = document.getElementById('avatarPreview');
            avatar.innerHTML = '<img src="' + e.target.result + '" alt="Preview" style="width:100%;height:100%;object-fit:cover;border-radius:inherit;">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
