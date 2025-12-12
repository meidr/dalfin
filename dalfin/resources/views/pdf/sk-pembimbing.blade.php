<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>SK Pembimbing</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', serif; font-size: 12pt; line-height: 1.6; padding: 30px 50px; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { font-size: 14pt; margin-bottom: 5px; }
        .header h2 { font-size: 16pt; text-decoration: underline; margin: 10px 0; }
        .header p { font-size: 11pt; }
        .content { text-align: justify; margin: 25px 0; }
        .content p { margin-bottom: 15px; text-indent: 40px; }
        table.info { width: 100%; margin: 20px 0; }
        table.info td { padding: 4px 0; vertical-align: top; }
        table.info td:first-child { width: 180px; }
        .box { border: 1px solid #000; padding: 15px; margin: 20px 0; }
        .signature-section { margin-top: 50px; text-align: right; padding-right: 50px; }
        .signature-line { border-top: 1px solid #000; width: 200px; margin: 80px 0 5px auto; }
        .footer { margin-top: 40px; font-size: 10pt; text-align: center; color: #666; }
        .tembusan { margin-top: 30px; font-size: 11pt; }
        .tembusan ul { margin-left: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <p>YAYASAN PENDIDIKAN ISLAM DALWA</p>
        <h1>INSTITUT TEKNOLOGI DALWA</h1>
        <p style="font-size: 10pt;">Jl. Raya Dalwa No. 123, Kota Pendidikan</p>
        <hr style="border: 1px solid #000; margin: 10px 0;">
        
        <h2>SURAT KEPUTUSAN</h2>
        <p>Nomor: {{ sprintf('%03d', $assignment->id) }}/SK-PB/ITD/{{ date('m') }}/{{ date('Y') }}</p>
        <p style="margin-top: 5px;">TENTANG</p>
        <p><strong>PENUNJUKAN DOSEN PEMBIMBING SKRIPSI</strong></p>
    </div>

    <div class="content">
        <p>Dekan Fakultas, berdasarkan pertimbangan bahwa mahasiswa yang bersangkutan telah memenuhi syarat untuk melaksanakan penelitian skripsi, maka dengan ini menunjuk:</p>

        <div class="box">
            <table class="info">
                <tr>
                    <td><strong>Nama Dosen</strong></td>
                    <td>: {{ $dosen->name }}</td>
                </tr>
                <tr>
                    <td><strong>NIP</strong></td>
                    <td>: {{ $dosen->nim_nip ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Jabatan</strong></td>
                    <td>: Dosen Pembimbing {{ $isPembimbing1 ? 'I (Satu)' : 'II (Dua)' }}</td>
                </tr>
            </table>
        </div>

        <p>Untuk membimbing mahasiswa:</p>

        <div class="box">
            <table class="info">
                <tr>
                    <td><strong>Nama Mahasiswa</strong></td>
                    <td>: {{ $assignment->mahasiswa->name }}</td>
                </tr>
                <tr>
                    <td><strong>NIM</strong></td>
                    <td>: {{ $assignment->mahasiswa->nim_nip }}</td>
                </tr>
                <tr>
                    <td><strong>Program Studi</strong></td>
                    <td>: {{ $assignment->mahasiswa->prodi->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Judul Skripsi</strong></td>
                    <td>: {{ $pengajuan->judul_terpilih ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <p>Demikian Surat Keputusan ini dibuat untuk dilaksanakan dengan penuh tanggung jawab.</p>
    </div>

    <div class="signature-section">
        <p>Ditetapkan di: Kota Pendidikan</p>
        <p>Pada tanggal: {{ now()->translatedFormat('d F Y') }}</p>
        <p style="margin-top: 10px;">Dekan,</p>
        <div class="signature-line"></div>
        <p><strong>Dr. H. Ahmad Faizal, M.Pd</strong></p>
        <p>NIP. 197001011995031001</p>
    </div>

    <div class="tembusan">
        <p><strong>Tembusan:</strong></p>
        <ul>
            <li>Rektor Institut Teknologi Dalwa</li>
            <li>Ketua Program Studi</li>
            <li>Dosen Pembimbing yang bersangkutan</li>
            <li>Mahasiswa yang bersangkutan</li>
            <li>Arsip</li>
        </ul>
    </div>

    <div class="footer">
        <p>DALFIN - Dalwa Finalization System</p>
    </div>
</body>
</html>
