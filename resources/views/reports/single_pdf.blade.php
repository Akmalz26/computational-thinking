<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Asesmen Computational Thinking - {{ $classification->student->nama }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 10px;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px double #2563EB;
            padding-bottom: 12px;
        }
        .header h1 {
            margin: 0 0 5px 0;
            font-size: 20px;
            color: #1E3A8A;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #666;
        }
        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #1E3A8A;
            border-bottom: 1px solid #CBD5E1;
            padding-bottom: 4px;
            margin-top: 20px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .info-table {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 4px 0;
            vertical-align: top;
        }
        .score-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .score-table th, .score-table td {
            border: 1px solid #CBD5E1;
            padding: 8px 10px;
            text-align: left;
        }
        .score-table th {
            background-color: #F1F5F9;
            color: #1E293B;
            font-weight: bold;
        }
        .score-table td {
            font-size: 11px;
        }
        .result-box {
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-left: 6px solid #2563EB;
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .result-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .badge-tinggi {
            background-color: #D1FAE5;
            color: #065F46;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: bold;
        }
        .badge-sedang {
            background-color: #FEF3C7;
            color: #92400E;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: bold;
        }
        .badge-rendah {
            background-color: #FEE2E2;
            color: #B91C1C;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: bold;
        }
        .item-list {
            margin: 0;
            padding-left: 20px;
        }
        .item-list li {
            margin-bottom: 8px;
            text-align: justify;
        }
        .signature-table {
            width: 100%;
            margin-top: 50px;
        }
        .signature-table td {
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .font-bold {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Hasil Asesmen Computational Thinking</h1>
        <p>CT Learning Recommendation System (CT-LRS)</p>
    </div>

    <!-- Section 1: Student Profile -->
    <div class="section-title">Profil Siswa</div>
    <table class="info-table">
        <tr>
            <td style="width: 20%;"><strong>Nama Siswa</strong></td>
            <td style="width: 3%;">:</td>
            <td style="width: 37%; font-weight: bold;">{{ $classification->student->nama }}</td>
            <td style="width: 20%;"><strong>Tanggal Asesmen</strong></td>
            <td style="width: 3%;">:</td>
            <td style="width: 17%;">{{ $classification->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td><strong>NIS</strong></td>
            <td>:</td>
            <td>{{ $classification->student->nis }}</td>
            <td><strong>Kelas / Jurusan</strong></td>
            <td>:</td>
            <td>{{ $classification->student->kelas }} / {{ $classification->student->jurusan }}</td>
        </tr>
        <tr>
            <td><strong>Guru Penilai</strong></td>
            <td>:</td>
            <td>{{ $classification->teacher->name ?? 'Sistem' }}</td>
            <td><strong>Metode Klasifikasi</strong></td>
            <td>:</td>
            <td>Gaussian Naive Bayes</td>
        </tr>
    </table>

    <!-- Section 2: CT Scores -->
    <div class="section-title">Nilai Aspek Computational Thinking</div>
    <table class="score-table">
        <thead>
            <tr>
                <th style="width: 40%;">Aspek Kemampuan CT</th>
                <th style="width: 20%;" class="text-center">Skor Individu</th>
                <th style="width: 40%;">Deskripsi Singkat</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Decomposition (Dekomposisi)</strong></td>
                <td class="text-center" style="font-size: 14px; font-weight: bold;">{{ $classification->ctScore->decomposition ?? 0 }} / 100</td>
                <td>Kemampuan memecah masalah kompleks menjadi sub-masalah yang lebih kecil.</td>
            </tr>
            <tr>
                <td><strong>Pattern Recognition (Pengenalan Pola)</strong></td>
                <td class="text-center" style="font-size: 14px; font-weight: bold;">{{ $classification->ctScore->pattern_recognition ?? 0 }} / 100</td>
                <td>Kemampuan mencari persamaan pola di dalam masalah yang dihadapi.</td>
            </tr>
            <tr>
                <td><strong>Abstraction (Abstraksi)</strong></td>
                <td class="text-center" style="font-size: 14px; font-weight: bold;">{{ $classification->ctScore->abstraction ?? 0 }} / 100</td>
                <td>Fokus pada informasi utama dan membuang detail yang tidak penting.</td>
            </tr>
            <tr>
                <td><strong>Algorithmic Thinking (Berpikir Algoritmis)</strong></td>
                <td class="text-center" style="font-size: 14px; font-weight: bold;">{{ $classification->ctScore->algorithmic_thinking ?? 0 }} / 100</td>
                <td>Menyusun instruksi penyelesaian masalah langkah-demi-langkah.</td>
            </tr>
            @php
                $avg = (($classification->ctScore->decomposition ?? 0) + 
                        ($classification->ctScore->pattern_recognition ?? 0) + 
                        ($classification->ctScore->abstraction ?? 0) + 
                        ($classification->ctScore->algorithmic_thinking ?? 0)) / 4;
            @endphp
            <tr style="background-color: #F8FAFC;">
                <td><strong>Rata-rata Skor Asesmen</strong></td>
                <td class="text-center" style="font-size: 14px; font-weight: bold; color: #1E3A8A;">{{ number_format($avg, 1) }} / 100</td>
                <td class="font-bold">Rerata kemampuan computational thinking secara keseluruhan.</td>
            </tr>
        </tbody>
    </table>

    <!-- Section 3: Classification Result -->
    <div class="section-title">Hasil Klasifikasi Kemampuan CT</div>
    <div class="result-box">
        <div class="result-title">
            Kategori Kemampuan: 
            @if(strtolower($classification->kategori) === 'tinggi')
                <span class="badge-tinggi">Tinggi</span>
            @elseif(strtolower($classification->kategori) === 'sedang')
                <span class="badge-sedang">Sedang</span>
            @else
                <span class="badge-rendah">Rendah</span>
            @endif
        </div>
        <p style="margin: 8px 0 0 0;">
            Siswa diklasifikasikan memiliki tingkat berpikir komputasional <strong>{{ strtoupper($classification->kategori) }}</strong> dengan tingkat keyakinan (Confidence) sebesar <strong>{{ number_format($classification->confidence * 100, 2) }}%</strong> berdasarkan model prediksi Gaussian Naive Bayes yang telah diuji.
        </p>
    </div>

    <!-- Section 4: Recommendations -->
    <div class="section-title">Rekomendasi Strategi Pembelajaran</div>
    @if($strategies->count() > 0)
        <ul class="item-list">
            @foreach($strategies as $strat)
                <li><strong>{{ $strat->nama }}:</strong> {{ $strat->deskripsi }}</li>
            @endforeach
        </ul>
    @else
        <p class="text-muted">Tidak ada rekomendasi strategi khusus.</p>
    @endif

    <div class="section-title" style="margin-top: 15px;">Rekomendasi Aktivitas & Materi Pengayaan</div>
    @if($materials->count() > 0)
        <ul class="item-list">
            @foreach($materials as $mat)
                <li><strong>{{ $mat->nama }}:</strong> {{ $mat->deskripsi }}</li>
            @endforeach
        </ul>
    @else
        <p class="text-muted">Tidak ada rekomendasi aktivitas pengayaan khusus.</p>
    @endif

    <!-- Section 5: Signature Signatures -->
    <table class="signature-table">
        <tr>
            <td style="width: 50%;">
                Mengetahui,<br>
                Kepala Sekolah / Wali Kelas
                <br><br><br><br>
                ( ________________________ )
            </td>
            <td style="width: 50%;">
                Kota Cetak, {{ now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y') }}<br>
                Guru Pengampu / Penilai
                <br><br><br><br>
                <strong>{{ $classification->teacher->name ?? 'Sistem' }}</strong>
            </td>
        </tr>
    </table>
</body>
</html>
