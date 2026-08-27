<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Klasifikasi Computational Thinking</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #2563EB;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0 0 5px 0;
            font-size: 18px;
            text-transform: uppercase;
            color: #1E3A8A;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #555;
        }
        .meta-info {
            width: 100%;
            margin-bottom: 15px;
        }
        .meta-info td {
            padding: 2px 0;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .report-table th, .report-table td {
            border: 1px solid #CBD5E1;
            padding: 6px 8px;
            text-align: left;
        }
        .report-table th {
            background-color: #F1F5F9;
            color: #1E293B;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        .report-table tr:nth-child(even) {
            background-color: #F8FAFC;
        }
        .badge-tinggi {
            background-color: #D1FAE5;
            color: #065F46;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: bold;
        }
        .badge-sedang {
            background-color: #FEF3C7;
            color: #92400E;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: bold;
        }
        .badge-rendah {
            background-color: #FEE2E2;
            color: #B91C1C;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: bold;
        }
        .footer {
            position: fixed;
            bottom: -30px;
            left: 0;
            right: 0;
            height: 30px;
            text-align: center;
            font-size: 9px;
            color: #94A3B8;
            border-top: 1px solid #E2E8F0;
            padding-top: 5px;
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
        <h2>Laporan Hasil Klasifikasi Computational Thinking</h2>
        <p>Sistem Rekomendasi Strategi Pembelajaran Berdasarkan Klasifikasi Computational Thinking</p>
    </div>

    <table class="meta-info">
        <tr>
            <td style="width: 15%;"><strong>Tanggal Cetak</strong></td>
            <td style="width: 2%;">:</td>
            <td style="width: 33%;">{{ now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }} WIB</td>
            <td style="width: 15%;"><strong>Filter Kelas</strong></td>
            <td style="width: 2%;">:</td>
            <td style="width: 33%;">{{ $kelas ?: 'Semua Kelas' }}</td>
        </tr>
        <tr>
            <td><strong>Dicetak Oleh</strong></td>
            <td>:</td>
            <td>{{ Auth::user()->name ?? 'Sistem' }} ({{ ucfirst(Auth::user()->role ?? '') }})</td>
            <td><strong>Filter Jurusan</strong></td>
            <td>:</td>
            <td>{{ $jurusan ?: 'Semua Jurusan' }}</td>
        </tr>
        <tr>
            <td><strong>Total Data</strong></td>
            <td>:</td>
            <td>{{ $classifications->count() }} Data Klasifikasi</td>
            <td><strong>Filter Kategori</strong></td>
            <td>:</td>
            <td>{{ !empty($kategori) ? ucfirst($kategori) : 'Semua Kategori' }}</td>
        </tr>
    </table>

    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 4%;" class="text-center">No</th>
                <th style="width: 8%;">NIS</th>
                <th style="width: 15%;">Nama Siswa</th>
                <th style="width: 8%;">Kelas</th>
                <th style="width: 15%;">Jurusan</th>
                <th style="width: 5%;" class="text-center">DEC</th>
                <th style="width: 5%;" class="text-center">PAT</th>
                <th style="width: 5%;" class="text-center">ABS</th>
                <th style="width: 5%;" class="text-center">ALG</th>
                <th style="width: 10%;" class="text-center">Kategori CT</th>
                <th style="width: 8%;" class="text-center">Confidence</th>
                <th style="width: 12%;">Rekomendasi Utama</th>
            </tr>
        </thead>
        <tbody>
            @forelse($classifications as $index => $cls)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $cls->student->nis ?? '-' }}</td>
                    <td class="font-bold">{{ $cls->student->nama ?? 'N/A' }}</td>
                    <td>{{ $cls->student->kelas ?? '-' }}</td>
                    <td>{{ $cls->student->jurusan ?? '-' }}</td>
                    <td class="text-center">{{ $cls->ctScore->decomposition ?? 0 }}</td>
                    <td class="text-center">{{ $cls->ctScore->pattern_recognition ?? 0 }}</td>
                    <td class="text-center">{{ $cls->ctScore->abstraction ?? 0 }}</td>
                    <td class="text-center">{{ $cls->ctScore->algorithmic_thinking ?? 0 }}</td>
                    <td class="text-center">
                        @if(strtolower($cls->kategori) === 'tinggi')
                            <span class="badge-tinggi">Tinggi</span>
                        @elseif(strtolower($cls->kategori) === 'sedang')
                            <span class="badge-sedang">Sedang</span>
                        @else
                            <span class="badge-rendah">Rendah</span>
                        @endif
                    </td>
                    <td class="text-center">{{ number_format($cls->confidence * 100, 2) }}%</td>
                    <td>
                        @php
                            $mainStrat = $cls->strategies->first();
                        @endphp
                        {{ $mainStrat ? $mainStrat->nama : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" class="text-center" style="padding: 20px;">Tidak ada data hasil klasifikasi yang sesuai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Laporan Hasil Klasifikasi CT-LRS — Hal. 1 &copy; {{ date('Y') }}
    </div>
</body>
</html>
