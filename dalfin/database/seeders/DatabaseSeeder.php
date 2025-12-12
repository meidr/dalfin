<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Prodi;
use App\Models\TahunAkademik;
use App\Models\PengajuanJudul;
use App\Models\PembimbingPenguji;
use App\Models\ProgressSkripsi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Program Studi
        $prodi1 = Prodi::create([
            'nama' => 'Teknik Informatika',
            'jenjang' => 'S1',
            'kode' => 'TIF',
        ]);

        $prodi2 = Prodi::create([
            'nama' => 'Sistem Informasi',
            'jenjang' => 'S1',
            'kode' => 'SI',
        ]);

        $prodi3 = Prodi::create([
            'nama' => 'Magister Teknologi Informasi',
            'jenjang' => 'S2',
            'kode' => 'MTI',
        ]);

        // Seed Tahun Akademik
        TahunAkademik::create([
            'tahun' => '2023/2024',
            'semester' => 'Genap',
            'aktif' => false,
        ]);

        TahunAkademik::create([
            'tahun' => '2024/2025',
            'semester' => 'Ganjil',
            'aktif' => true,
        ]);

        // Seed Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@dalwa.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'nim_nip' => '198501012010011001',
        ]);

        // Seed Dosen
        $dosen1 = User::create([
            'name' => 'Dr. Ahmad Fauzi, M.Kom.',
            'email' => 'dosen@dalwa.ac.id',
            'password' => Hash::make('password'),
            'role' => 'dosen',
            'nim_nip' => '197503152001121001',
            'prodi_id' => $prodi1->id,
        ]);

        $dosen2 = User::create([
            'name' => 'Dr. Siti Aminah, M.T.',
            'email' => 'siti.aminah@dalwa.ac.id',
            'password' => Hash::make('password'),
            'role' => 'dosen',
            'nim_nip' => '198006252005012002',
            'prodi_id' => $prodi1->id,
        ]);

        $dosen3 = User::create([
            'name' => 'Prof. Dr. Budi Santoso, M.Sc.',
            'email' => 'budi.santoso@dalwa.ac.id',
            'password' => Hash::make('password'),
            'role' => 'dosen',
            'nim_nip' => '196712101990031001',
            'prodi_id' => $prodi2->id,
        ]);

        // Seed Mahasiswa
        $mhs1 = User::create([
            'name' => 'Andi Pratama',
            'email' => 'mahasiswa@dalwa.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'nim_nip' => '2021103001',
            'prodi_id' => $prodi1->id,
            'no_hp' => '081234567890',
        ]);

        $mhs2 = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi.lestari@dalwa.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'nim_nip' => '2021103002',
            'prodi_id' => $prodi1->id,
            'no_hp' => '081234567891',
        ]);

        $mhs3 = User::create([
            'name' => 'Rizky Ramadhan',
            'email' => 'rizky.ramadhan@dalwa.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'nim_nip' => '2021203001',
            'prodi_id' => $prodi2->id,
        ]);

        // Seed Progress untuk Mahasiswa
        ProgressSkripsi::create([
            'mahasiswa_id' => $mhs1->id,
            'status' => 'bab_1_3',
            'persentase' => 50,
        ]);

        ProgressSkripsi::create([
            'mahasiswa_id' => $mhs2->id,
            'status' => 'pengajuan_judul',
            'persentase' => 5,
        ]);

        ProgressSkripsi::create([
            'mahasiswa_id' => $mhs3->id,
            'status' => 'judul_disetujui',
            'persentase' => 10,
        ]);

        // Seed Pengajuan Judul
        PengajuanJudul::create([
            'mahasiswa_id' => $mhs1->id,
            'judul_1' => 'Implementasi Machine Learning untuk Prediksi Kelulusan Mahasiswa',
            'judul_2' => 'Sistem Rekomendasi Buku Perpustakaan Berbasis Collaborative Filtering',
            'judul_terpilih' => 'Implementasi Machine Learning untuk Prediksi Kelulusan Mahasiswa',
            'status' => 'disetujui',
            'catatan' => 'Judul sangat relevan dan dapat dilanjutkan.',
            'disetujui_oleh' => $dosen1->id,
            'tanggal_disetujui' => now(),
        ]);

        PengajuanJudul::create([
            'mahasiswa_id' => $mhs2->id,
            'judul_1' => 'Pengembangan Aplikasi Mobile untuk Manajemen Keuangan Pribadi',
            'judul_2' => 'Sistem Informasi Penjualan Berbasis Web dengan Laravel',
            'status' => 'pending',
        ]);

        PengajuanJudul::create([
            'mahasiswa_id' => $mhs3->id,
            'judul_1' => 'Analisis Keamanan Jaringan Menggunakan Metode Penetration Testing',
            'judul_terpilih' => 'Analisis Keamanan Jaringan Menggunakan Metode Penetration Testing',
            'status' => 'disetujui',
            'catatan' => 'Judul disetujui. Silakan pastikan mendapat izin akses sistem.',
            'disetujui_oleh' => $dosen3->id,
            'tanggal_disetujui' => now()->subDays(7),
        ]);

        // Seed Pembimbing Penguji
        PembimbingPenguji::create([
            'mahasiswa_id' => $mhs1->id,
            'pembimbing1_id' => $dosen1->id,
            'pembimbing2_id' => $dosen2->id,
            'penguji1_id' => $dosen3->id,
        ]);

        PembimbingPenguji::create([
            'mahasiswa_id' => $mhs3->id,
            'pembimbing1_id' => $dosen3->id,
            'pembimbing2_id' => $dosen1->id,
        ]);

        // Output success message
        $this->command->info('');
        $this->command->info('========================================');
        $this->command->info('  DALFIN Demo Data Berhasil Dibuat!');
        $this->command->info('========================================');
        $this->command->info('');
        $this->command->info('Akun Demo:');
        $this->command->info('------------------------------------------');
        $this->command->info('Admin     : admin@dalwa.ac.id     | password');
        $this->command->info('Dosen     : dosen@dalwa.ac.id     | password');
        $this->command->info('Mahasiswa : mahasiswa@dalwa.ac.id | password');
        $this->command->info('------------------------------------------');
        $this->command->info('');
    }
}
