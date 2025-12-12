<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Berita Acara Sidang</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', serif; font-size: 12pt; line-height: 1.6; padding: 25px; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { font-size: 16pt; margin-bottom: 5px; text-decoration: underline; }
        .header h2 { font-size: 14pt; font-weight: normal; }
        .content { margin: 20px 0; }
        .info-row { margin-bottom: 8px; display: table; width: 100%; }
        .info-label { display: table-cell; width: 180px; }
        .info-value { display: table-cell; }
        .box { border: 1px solid #000; padding: 15px; margin: 20px 0; }
        .box-title { font-weight: bold; margin-bottom: 10px; }
        table.hasil { width: 100%; border-collapse: collapse; margin: 15px 0; }
        table.hasil th, table.hasil td { border: 1px solid #000; padding: 8px; }
        table.hasil th { background: #f0f0f0; }
        .signature-section { margin-top: 40px; page-break-inside: avoid; }
        .signature-row { display: table; width: 100%; margin-top: 30px; }
        .signature-cell { display: table-cell; width: 50%; text-align: center; padding: 10px; }
        .signature-line { border-top: 1px solid #000; width: 180px; margin: 60px auto 5px; }
        .footer { margin-top: 30px; font-size: 10pt; text-align: center; color: #666; border-top: 1px solid #ccc; padding-top: 15px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>BERITA ACARA SIDANG SKRIPSI</h1>
        <h2>Tahun Akademik {{ date('Y') }}/{{ date('Y') + 1 }}</h2>
    </div>

    <div class="content">
        <p>Pada hari ini, <strong>{{ $jadwalUjian->tanggal_waktu->translatedFormat('l, d F Y') }}</strong>, telah dilaksanakan sidang skripsi dengan data sebagai berikut:</p>

        <div style="margin: 20px 0;">
            <div class="info-row">
                <span class="info-label">Nama Mahasiswa</span>
                <span class="info-value">: {{ $user->name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">NIM</span>
                <span class="info-value">: {{ $user->nim_nip }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Program Studi</span>
                <span class="info-value">: {{ $user->prodi->nama ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Judul Skripsi</span>
                <span class="info-value">: {{ $pengajuan->judul_terpilih ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Waktu Pelaksanaan</span>
                <span class="info-value">: {{ $jadwalUjian->tanggal_waktu->format('H:i') }} WIB</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tempat</span>
                <span class="info-value">: {{ $jadwalUjian->ruang ?? 'Ruang Sidang' }}</span>
            </div>
        </div>

        <div class="box">
            <div class="box-title">TIM PENGUJI</div>
            <table class="hasil">
                <tr>
                    <th style="width: 150px;">Jabatan</th>
                    <th>Nama</th>
                    <th style="width: 150px;">NIP</th>
                </tr>
                @if($pembimbingPenguji->pembimbing1)
                <tr>
                    <td>Pembimbing 1</td>
                    <td>{{ $pembimbingPenguji->pembimbing1->name }}</td>
                    <td>{{ $pembimbingPenguji->pembimbing1->nim_nip ?? '-' }}</td>
                </tr>
                @endif
                @if($pembimbingPenguji->pembimbing2)
                <tr>
                    <td>Pembimbing 2</td>
                    <td>{{ $pembimbingPenguji->pembimbing2->name }}</td>
                    <td>{{ $pembimbingPenguji->pembimbing2->nim_nip ?? '-' }}</td>
                </tr>
                @endif
                @if($pembimbingPenguji->penguji1)
                <tr>
                    <td>Penguji 1</td>
                    <td>{{ $pembimbingPenguji->penguji1->name }}</td>
                    <td>{{ $pembimbingPenguji->penguji1->nim_nip ?? '-' }}</td>
                </tr>
                @endif
                @if($pembimbingPenguji->penguji2)
                <tr>
                    <td>Penguji 2</td>
                    <td>{{ $pembimbingPenguji->penguji2->name }}</td>
                    <td>{{ $pembimbingPenguji->penguji2->nim_nip ?? '-' }}</td>
                </tr>
                @endif
            </table>
        </div>

        <div class="box">
            <div class="box-title">HASIL SIDANG</div>
            @if($beritaAcara)
            <p><strong>Keputusan:</strong> {{ ucfirst($beritaAcara->rekomendasi ?? 'Belum ditentukan') }}</p>
            @if($beritaAcara->catatan_revisi)
            <p style="margin-top: 10px;"><strong>Catatan Revisi:</strong></p>
            <p>{{ $beritaAcara->catatan_revisi }}</p>
            @endif
            @else
            <p>Hasil sidang akan diumumkan kemudian.</p>
            @endif
        </div>

        @if($jadwalUjian->nilai->count() > 0)
        <div class="box">
            <div class="box-title">NILAI</div>
            <table class="hasil">
                <tr>
                    <th>Penilai</th>
                    <th>Nilai</th>
                </tr>
                @foreach($jadwalUjian->nilai as $nilai)
                <tr>
                    <td>{{ ucfirst(str_replace('_', ' ', $nilai->jenis_penilai)) }}</td>
                    <td>{{ $nilai->nilai_total }}</td>
                </tr>
                @endforeach
            </table>
        </div>
        @endif
    </div>

    <div class="signature-section">
        <p>Demikian berita acara ini dibuat dengan sebenarnya.</p>
        
        <div class="signature-row">
            <div class="signature-cell">
                <p>Penguji 1</p>
                <div class="signature-line"></div>
                <p><strong>{{ $pembimbingPenguji->penguji1->name ?? '........................' }}</strong></p>
            </div>
            <div class="signature-cell">
                <p>Penguji 2</p>
                <div class="signature-line"></div>
                <p><strong>{{ $pembimbingPenguji->penguji2->name ?? '........................' }}</strong></p>
            </div>
        </div>

        <div class="signature-row">
            <div class="signature-cell">
                <p>Pembimbing 1</p>
                <div class="signature-line"></div>
                <p><strong>{{ $pembimbingPenguji->pembimbing1->name ?? '........................' }}</strong></p>
            </div>
            <div class="signature-cell">
                <p>Pembimbing 2</p>
                <div class="signature-line"></div>
                <p><strong>{{ $pembimbingPenguji->pembimbing2->name ?? '........................' }}</strong></p>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d F Y, H:i') }} WIB</p>
        <p>DALFIN - Dalwa Finalization System</p>
    </div>
</body>
</html>
