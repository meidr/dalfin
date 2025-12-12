@extends('layouts.dalfin')

@section('title', 'Edit Profil')

@section('content')
<div class="page-header">
    <h1 class="page-title">Edit Profil</h1>
    <p class="page-subtitle">Perbarui data profil Anda. Anda hanya dapat melakukan update 2 kali.</p>
</div>

@if(!$canUpdate)
<div class="alert alert-danger" style="margin-bottom: 1.5rem;">
    <i class="fas fa-exclamation-triangle"></i>
    <div>
        <strong>Batas Update Tercapai!</strong><br>
        Anda sudah menggunakan 2 kesempatan update profil. Hubungi admin jika perlu perubahan lebih lanjut.
    </div>
</div>
@else
<div class="alert alert-warning" style="margin-bottom: 1.5rem;">
    <i class="fas fa-info-circle"></i>
    <div>
        <strong>Perhatian:</strong> Anda hanya memiliki <strong>{{ $remainingUpdates }} kesempatan update</strong> tersisa untuk mengubah data profil.
    </div>
</div>
@endif

<div class="card" style="max-width: 650px;">
    <form action="{{ route('mahasiswa.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Avatar Preview -->
        <div class="form-group" style="text-align: center; margin-bottom: 1.5rem;">
            <div class="user-avatar" style="width: 100px; height: 100px; font-size: 2rem; margin: 0 auto 1rem;" id="avatarPreview">
                @if($user->foto)
                    <img src="{{ Storage::url($user->foto) }}" alt="Avatar">
                @else
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                @endif
            </div>
            @if($canUpdate)
            <label class="btn btn-sm btn-secondary" style="cursor: pointer;">
                <i class="fas fa-camera"></i> Ganti Foto
                <input type="file" name="foto" accept="image/*" style="display: none;" onchange="previewAvatar(this)">
            </label>
            <small style="display: block; margin-top: 0.5rem; color: var(--text-secondary);">Max 2MB, format JPG/PNG</small>
            @endif
        </div>

        <div class="form-group">
            <label class="form-label">Nama Lengkap *</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" 
                   {{ !$canUpdate ? 'disabled' : '' }} required>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">NIM</label>
                <input type="text" name="nim_nip" class="form-control" value="{{ old('nim_nip', $user->nim_nip) }}"
                       {{ !$canUpdate ? 'disabled' : '' }}>
            </div>
            <div class="form-group">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $user->no_hp) }}"
                       {{ !$canUpdate ? 'disabled' : '' }} placeholder="081234567890">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" value="{{ $user->email }}" disabled>
            <small style="color: var(--text-secondary);">Email tidak dapat diubah</small>
        </div>

        <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3" 
                      {{ !$canUpdate ? 'disabled' : '' }} placeholder="Alamat lengkap...">{{ old('alamat', $user->alamat) }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Program Studi</label>
            <input type="text" class="form-control" value="{{ $user->prodi->nama ?? '-' }} ({{ $user->prodi->jenjang ?? '-' }})" disabled>
            <small style="color: var(--text-secondary);">Prodi tidak dapat diubah</small>
        </div>

        @if($canUpdate)
        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
        @else
        <div style="margin-top: 1.5rem;">
            <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
        @endif
    </form>
</div>

<div class="card" style="max-width: 650px; margin-top: 1.5rem;">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-history"></i> Riwayat Update</h3>
    </div>
    <div style="padding: 0.5rem 0;">
        <div class="progress-bar" style="margin-bottom: 1rem;">
            <div class="progress-fill" style="width: {{ ($user->profile_update_count / 2) * 100 }}%;"></div>
        </div>
        <p style="text-align: center; color: var(--text-secondary);">
            Update digunakan: <strong>{{ $user->profile_update_count }}</strong> / 2
        </p>
    </div>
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
