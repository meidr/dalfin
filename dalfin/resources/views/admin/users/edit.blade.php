@extends('layouts.dalfin')

@section('title', 'Edit User')

@section('content')
<div class="page-header">
    <h1 class="page-title">Edit User</h1>
    <p class="page-subtitle">Perbarui data pengguna</p>
</div>

<div class="card" style="max-width: 600px;">
    <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Profile Picture -->
        <div class="form-group" style="text-align: center;">
            <div class="user-avatar" style="width: 80px; height: 80px; font-size: 1.5rem; margin: 0 auto 1rem;">
                @if($user->foto)
                    <img src="{{ Storage::url($user->foto) }}" alt="Avatar" id="avatarPreview">
                @else
                    <span id="avatarInitials">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                @endif
            </div>
            <label class="btn btn-sm btn-secondary" style="cursor: pointer;">
                <i class="fas fa-camera"></i> Ganti Foto
                <input type="file" name="foto" accept="image/*" style="display: none;" onchange="previewAvatar(this)">
            </label>
        </div>

        <div class="form-group">
            <label class="form-label">Nama *</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">Email *</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Role *</label>
                <select name="role" class="form-control" required>
                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="dosen" {{ $user->role === 'dosen' ? 'selected' : '' }}>Dosen</option>
                    <option value="mahasiswa" {{ $user->role === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">NIM/NIP</label>
                <input type="text" name="nim_nip" class="form-control" value="{{ old('nim_nip', $user->nim_nip) }}">
            </div>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Program Studi</label>
                <select name="prodi_id" class="form-control">
                    <option value="">Pilih Prodi</option>
                    @foreach($prodi as $p)
                    <option value="{{ $p->id }}" {{ $user->prodi_id == $p->id ? 'selected' : '' }}>{{ $p->nama }} ({{ $p->jenjang }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">No. HP</label>
                <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $user->no_hp) }}">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Password Baru (kosongkan jika tidak diubah)</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••">
        </div>

        <div class="form-group">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••">
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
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
            const avatar = document.querySelector('.user-avatar');
            avatar.innerHTML = '<img src="' + e.target.result + '" alt="Preview" style="width:100%;height:100%;object-fit:cover;">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
