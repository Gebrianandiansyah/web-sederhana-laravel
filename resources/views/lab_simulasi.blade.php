<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Simulasi Alokasi PC - {{ $lab['nama_lab'] }}</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 40px; color: #333; }
        .card { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-sukses { background: #d4edda; color: #155724; border-left: 5px solid #28a745; padding: 15px; border-radius: 5px; margin-top: 15px; }
        .btn { display: inline-block; margin-top: 20px; padding: 8px 16px; background: #2c3e50; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Simulasi Pembagian PC Praktikum</h2>

        @if ($pesan_error)
            <div class="alert-error">
                <b>Peringatan Sistem (Try-Catch Error Handling):</b><br>
                {{ $pesan_error }}
            </div>
        @endif

        <p><b>Kode Lab:</b> {{ $lab['kode_lab'] }}</p>
        <p><b>Nama Laboratorium:</b> {{ $lab['nama_lab'] }}</p>
        <p><b>Status Lab:</b> {{ $lab['status'] }}</p>
        <p><b>Kapasitas Total:</b> {{ $lab['kapasitas_pc'] }} Unit PC</p>

        @if (!$pesan_error)
            <div class="alert-sukses">
                Dibagi untuk <b>{{ $jumlah_kelompok }} Kelompok</b>:<br>
                Jatah per Kelompok: <b>{{ $pc_per_kelompok }} Unit PC</b> (Sisa cadangan: {{ $sisa_pc }} Unit PC)
            </div>
        @endif

        <a href="{{ url('/laboratorium') }}" class="btn">&laquo; Kembali ke Direktori Laboratorium</a>
    </div>
</body>
</html>