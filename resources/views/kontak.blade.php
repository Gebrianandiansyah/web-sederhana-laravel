<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kampus</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 40px; color: #333; }
        .card { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #1e3a8a; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .item { margin-bottom: 12px; line-height: 1.6; }
        .btn { display: inline-block; margin-top: 15px; padding: 8px 16px; background: #1e3a8a; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Informasi Kontak Kampus</h2>
        <div class="item"><b>Instansi:</b> Fakultas Ilmu Komputer - Program Studi Teknik Informatika</div>
        <div class="item"><b>Alamat:</b> Jl. Raya Puspitek, Buaran, Kec. Pamulang, Kota Tangerang Selatan, Banten</div>
        <div class="item"><b>Telepon:</b> (021) 7412566</div>
        <div class="item"><b>Email Resmi:</b> informatika@unpam.ac.id</div>
        <a href="{{ url('/laboratorium') }}" class="btn">&laquo; Kembali ke Direktori Lab</a>
    </div>
</body>
</html>