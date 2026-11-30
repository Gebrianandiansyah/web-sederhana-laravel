<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Inventaris Laboratorium Komputer</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; color: #333; }
        .container { max-width: 1050px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #1e3a8a; border-bottom: 3px solid #2563eb; padding-bottom: 10px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #e9ecef; }
        select { padding: 8px 12px; border-radius: 5px; border: 1px solid #ccc; }
        .btn { padding: 8px 14px; border-radius: 5px; text-decoration: none; color: white; font-size: 13px; font-weight: bold; border: none; cursor: pointer; display: inline-block; }
        .btn-filter { background: #34495e; }
        .btn-preview { background: #e67e22; }
        .btn-pdf { background: #e74c3c; }
        .btn-excel { background: #27ae60; }
        .btn-print { background: #2563eb; }
        .btn-kembali { background: #7f8c8d; margin-top: 18px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th, td { padding: 10px 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #1e3a8a; color: white; }
        .text-center { text-align: center; }
        .badge { padding: 4px 10px; border-radius: 12px; color: white; font-size: 12px; font-weight: bold; display: inline-block; }
        .bg-tersedia { background: #27ae60; }
        .bg-maintenance { background: #e74c3c; }
        .summary-box { margin-top: 20px; padding: 15px; background: #eef6ff; border-left: 5px solid #2563eb; border-radius: 5px; line-height: 1.8; }

        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .container { box-shadow: none; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Laporan Inventaris Laboratorium Komputer (Status: {{ $status_aktif }})</h2>

        <!-- Filter & Tombol Export (Sinkron dengan Status Terpilih) -->
        <div class="toolbar no-print">
            <form method="GET" action="{{ url('/laboratorium/laporan') }}">
                <label><b>Filter Status Lab:</b></label>
                <select name="status">
                    <option value="Semua" {{ $status_aktif == 'Semua' ? 'selected' : '' }}>Semua Laboratorium</option>
                    <option value="Tersedia" {{ $status_aktif == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Sedang Maintenance" {{ $status_aktif == 'Sedang Maintenance' ? 'selected' : '' }}>Sedang Maintenance</option>
                </select>
                <button type="submit" class="btn btn-filter">Terapkan Filter</button>
            </form>

            <div>
                <a href="{{ url('/laboratorium/laporan/pdf?status=' . urlencode($status_aktif) . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
                <a href="{{ url('/laboratorium/laporan/pdf?status=' . urlencode($status_aktif) . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
                <a href="{{ url('/laboratorium/laporan/excel?status=' . urlencode($status_aktif)) }}" class="btn btn-excel">Export Excel (CSV)</a>
                <button onclick="window.print()" class="btn btn-print">Cetak Langsung</button>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>Kode Lab</th>
                    <th>Nama Laboratorium</th>
                    <th>Penanggung Jawab</th>
                    <th>Fasilitas Utama</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Kapasitas PC</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data_lab as $lab)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td><b>{{ $lab['kode_lab'] }}</b></td>
                    <td>{{ $lab['nama_lab'] }}</td>
                    <td>{{ $lab['penanggung_jawab'] }}</td>
                    <td>{{ $lab['fasilitas'] }}</td>
                    <td class="text-center">
                        @if ($lab['status'] === 'Tersedia')
                            <span class="badge bg-tersedia">Tersedia</span>
                        @else
                            <span class="badge bg-maintenance">{{ $lab['status'] }}</span>
                        @endif
                    </td>
                    <td class="text-center"><b>{{ $lab['kapasitas_pc'] }} Unit</b></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary-box">
            <b>Total Ruang Laboratorium:</b> {{ $rekap['total_lab'] }} Ruang
            (Tersedia: {{ $rekap['lab_tersedia'] }} | Sedang Maintenance: {{ $rekap['lab_maintenance'] }}) <br>
            <b>Akumulasi Total Kapasitas Perangkat:</b>
            <span style="font-size: 16px; color: #1e3a8a;"><b>{{ $rekap['total_pc'] }} Unit PC</b></span>
        </div>

        <a href="{{ url('/laboratorium') }}" class="btn btn-kembali no-print">&laquo; Kembali ke Direktori Laboratorium</a>
    </div>
</body>
</html>