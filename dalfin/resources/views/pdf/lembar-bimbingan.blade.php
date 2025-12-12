<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lembar Bimbingan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', serif; font-size: 12pt; line-height: 1.5; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 15px; }
        .header h1 { font-size: 16pt; margin-bottom: 5px; }
        .header h2 { font-size: 14pt; font-weight: normal; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 3px 0; vertical-align: top; }
        .info-table td:first-child { width: 150px; }
        table.bimbingan { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table.bimbingan th, table.bimbingan td { border: 1px solid #000; padding: 8px; text-align: left; vertical-align: top; }
        table.bimbingan th { background: #f0f0f0; font-weight: bold; }
        .signature-section { margin-top: 40px; }
        .signature-box { display: inline-block; width: 45%; text-align: center; margin-top: 20px; }
        .signature-line { border-top: 1px solid #000; width: 200px; margin: 60px auto 5px; }
        .footer { margin-top: 30px; font-size: 10pt; text-align: center; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LEMBAR KONSULTASI BIMBINGAN</h1>
        <h2>SKRIPSI / THESIS</h2>
    </div>

    <table class="info-table">
        <tr>
            <td><strong>Nama Mahasiswa</strong></td>
            <td>: {{ $user->name }}</td>
        </tr>
        <tr>
            <td><strong>NIM</strong></td>
            <td>: {{ $user->nim_nip }}</td>
        </tr>
        <tr>
            <td><strong>Program Studi</strong></td>
            <td>: {{ $user->prodi->nama ?? '-' }} ({{ $user->prodi->jenjang ?? '-' }})</td>
        </tr>
        <tr>
            <td><strong>Judul</strong></td>
            <td>: {{ $pengajuan->judul_terpilih ?? '-' }}</td>
        </tr>
        @if($pembimbingPenguji)
        <tr>
            <td><strong>Pembimbing 1</strong></td>
            <td>: {{ $pembimbingPenguji->pembimbing1->name ?? '-' }}</td>
        </tr>
        @if($pembimbingPenguji->pembimbing2)
        <tr>
            <td><strong>Pembimbing 2</strong></td>
            <td>: {{ $pembimbingPenguji->pembimbing2->name ?? '-' }}</td>
        </tr>
        @endif
        @endif
    </table>

    <h3 style="margin-top: 20px;">Riwayat Bimbingan</h3>
    
    @if($bimbingan->count() > 0)
    <table class="bimbingan">
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th style="width: 100px;">Tanggal</th>
                <th>Topik Pembahasan</th>
                <th>Catatan/Arahan Dosen</th>
                <th style="width: 100px;">Paraf Dosen</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bimbingan as $index => $b)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $b->tanggal->format('d/m/Y') }}</td>
                <td>{{ $b->topik ?? '-' }}</td>
                <td>{{ $b->catatan_dosen ?? '-' }}</td>
                <td style="text-align: center;">
                    @if($b->status === 'selesai')
                    <span style="font-style: italic;">✓</span>
                    @else
                    -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p style="margin-top: 10px; font-style: italic;">Belum ada riwayat bimbingan.</p>
    @endif

    <div class="signature-section">
        <p style="margin-bottom: 10px;">Mengetahui,</p>
        <div style="display: table; width: 100%;">
            <div style="display: table-cell; width: 50%; text-align: center;">
                <p>Pembimbing 1</p>
                <div class="signature-line"></div>
                <p><strong>{{ $pembimbingPenguji->pembimbing1->name ?? '........................' }}</strong></p>
                <p>NIP. {{ $pembimbingPenguji->pembimbing1->nim_nip ?? '........................' }}</p>
            </div>
            @if($pembimbingPenguji && $pembimbingPenguji->pembimbing2)
            <div style="display: table-cell; width: 50%; text-align: center;">
                <p>Pembimbing 2</p>
                <div class="signature-line"></div>
                <p><strong>{{ $pembimbingPenguji->pembimbing2->name ?? '........................' }}</strong></p>
                <p>NIP. {{ $pembimbingPenguji->pembimbing2->nim_nip ?? '........................' }}</p>
            </div>
            @endif
        </div>
    </div>

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d F Y, H:i') }} WIB</p>
        <p>DALFIN - Dalwa Finalization System</p>
    </div>
</body>
</html>
