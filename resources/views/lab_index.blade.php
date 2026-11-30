<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul_halaman }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 0; padding: 30px; color: #333; }
        .container { max-width: 960px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h1 { color: #2c3e50; margin-top: 0; border-bottom: 3px solid #ff2d20; padding-bottom: 10px; }
        .nav-filter { margin-bottom: 20px; display: flex; gap: 10px; }
        .nav-btn { padding: 8px 16px; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 14px; background-color: #ecf0f1; color: #2c3e50; transition: 0.2s; }
        .nav-btn:hover { background-color: #bdc3c7; }
        .nav-btn.active { background-color: #2c3e50; color: #fff; }
        .info-box { background: #eef6ff; border-left: 4px solid #3498db; padding: 12px 15px; margin-bottom: 20px; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f9f9f9; }
        .badge { padding: 5px 12px; border-radius: 12px; font-size: 12px; font-weight: bold; color: white; display: inline-block; }
        .badge-tersedia { background-color: #27ae60; }
        .badge-maintenance { background-color: #e74c3c; }
        .btn-detail { background-color: #3498db; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px; font-size: 13px; white-space: nowrap; }
        .btn-detail:hover { background-color: #2980b9; }
    </style>
</head>
<body>
    <div class="container">
        <h1>{{ $judul_halaman }}</h1>

        <!-- Navigasi Filter -->
        <div class="nav-filter">
            <a href="{{ url('/laboratorium') }}" class="nav-btn {{ $filter_aktif == 'Semua Lab' ? 'active' : '' }}">Semua Lab</a>
            <a href="{{ url('/laboratorium/status/Tersedia') }}" class="nav-btn {{ $filter_aktif == 'Tersedia' ? 'active' : '' }}">Tersedia</a>
            <a href="{{ url('/laboratorium/status/Maintenance') }}" class="nav-btn {{ $filter_aktif == 'Sedang Maintenance' ? 'active' : '' }}">Maintenance</a>
        </div>

        <!-- Info Akumulasi Unit PC -->
        <div class="info-box">
            Menampilkan <b>{{ count($data_lab) }} Ruang Laboratorium</b> ({{ $filter_aktif }}) dengan total kapasitas <b>{{ $total_pc }} Unit PC</b>.
        </div>

        <!-- Tabel Daftar Laboratorium -->
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Lab</th>
                    <th>Nama Laboratorium</th>
                    <th>Penanggung Jawab</th>
                    <th>Kapasitas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data_lab as $lab)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><b>{{ $lab['kode_lab'] }}</b></td>
                    <td>{{ $lab['nama_lab'] }}</td>
                    <td>{{ $lab['penanggung_jawab'] }}</td>
                    <td>{{ $lab['kapasitas_pc'] }} Unit PC</td>
                    <td>
                        @if ($lab['status'] === 'Tersedia')
                            <span class="badge badge-tersedia">Tersedia</span>
                        @else
                            <span class="badge badge-maintenance">{{ $lab['status'] }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ url('/laboratorium/detail/' . $lab['kode_lab']) }}" class="btn-detail">Lihat Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #7f8c8d;">Tidak ada data laboratorium untuk kategori ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>