<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Resmi Inventaris Laboratorium</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #222; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 18px; }
        .kop-surat h2 { margin: 0; font-size: 17px; text-transform: uppercase; }
        .kop-surat h4 { margin: 4px 0; font-size: 13px; font-weight: normal; }
        .kop-surat p { margin: 2px 0; font-size: 10px; color: #555; }
        .meta-info { width: 100%; margin-bottom: 14px; }
        .meta-info td { padding: 3px 0; border: none; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .data-table th, .data-table td { border: 1px solid #333; padding: 7px; text-align: left; }
        .data-table th { background-color: #1e3a8a; color: #ffffff; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-row { background-color: #eef2ff; font-weight: bold; }
        .ttd-table { width: 100%; margin-top: 35px; }
        .ttd-table td { border: none; text-align: center; width: 50%; vertical-align: top; }
        .ruang-ttd { height: 60px; }
    </style>
</head>
<body>
    <!-- KOP SURAT INSTANSI -->
    <div class="kop-surat">
        <h2>Laboratorium Teknik Informatika - Fakultas Ilmu Komputer</h2>
        <h4>Laporan Resmi Direktori &amp; Inventaris Perangkat Laboratorium</h4>
        <p>Jl. Raya Puspitek, Buaran, Kec. Pamulang, Kota Tangerang Selatan | Email: lab.ti@kampus.ac.id</p>
    </div>

    <!-- METADATA LAPORAN -->
    <table class="meta-info">
        <tr>
            <td style="width: 18%;"><b>Filter Status</b></td>
            <td style="width: 32%;">: {{ $status_aktif }}</td>
            <td style="width: 18%;"><b>Tanggal Cetak</b></td>
            <td style="width: 32%;">: {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td><b>Jumlah Ruang Lab</b></td>
            <td>: {{ $rekap['total_lab'] }} Ruang</td>
            <td><b>Status Dokumen</b></td>
            <td>: Dokumen Inventaris Resmi</td>
        </tr>
    </table>

    <!-- TABEL DATA UTAMA -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 9%;">Kode</th>
                <th style="width: 22%;">Nama Laboratorium</th>
                <th style="width: 17%;">Penanggung Jawab</th>
                <th style="width: 26%;">Fasilitas Utama</th>
                <th style="width: 12%;">Status</th>
                <th style="width: 10%;">Kapasitas</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data_lab as $lab)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center"><b>{{ $lab['kode_lab'] }}</b></td>
                <td>{{ $lab['nama_lab'] }}</td>
                <td>{{ $lab['penanggung_jawab'] }}</td>
                <td>{{ $lab['fasilitas'] }}</td>
                <td class="text-center">{{ $lab['status'] }}</td>
                <td class="text-center">{{ $lab['kapasitas_pc'] }} Unit</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="6" class="text-right">TOTAL KAPASITAS PERANGKAT ({{ $rekap['total_lab'] }} RUANG LAB)</td>
                <td class="text-center">{{ $rekap['total_pc'] }} Unit</td>
            </tr>
        </tbody>
    </table>

    <!-- TANDA TANGAN PENGESAHAN -->
    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                <b>Ketua Program Studi Teknik Informatika</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
            <td>
                Tangerang Selatan, {{ $tanggal_cetak }}<br>
                <b>Kepala Laboratorium Komputer</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
        </tr>
    </table>
</body>
</html>