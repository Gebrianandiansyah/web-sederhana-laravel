<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Buku E-Perpustakaan (API Client)</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f7; padding: 40px; }
        .card { max-width: 850px; margin: auto; background: white; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .header-row { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 12px; }
        h2 { margin: 0; color: #1e3a8a; }
        .badge-status { background: #059669; color: white; padding: 6px 14px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .alert { display: none; padding: 10px 14px; border-radius: 5px; font-size: 13px; margin-top: 15px; }
        .alert-sukses { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .form-row { display: flex; gap: 10px; margin-top: 18px; }
        .form-row input { flex: 1; padding: 9px; border: 1px solid #ccc; border-radius: 5px; }
        .btn-simpan { background: #2563eb; color: white; border: none; padding: 9px 18px; border-radius: 5px; font-weight: bold; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th { background: #1e3a8a; color: white; text-align: left; padding: 10px; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        .btn-hapus { background: #dc2626; color: white; border: none; padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header-row">
            <h2>Katalog Buku E-Perpustakaan (RESTful API)</h2>
            <span class="badge-status">API CONNECTED</span>
        </div>

        <div id="kotakPesan" class="alert"></div>

        <form id="formApiBuku" class="form-row">
            <input type="text" id="kode_buku" placeholder="Kode Buku (Mis: BK001)" required>
            <input type="text" id="judul_buku" placeholder="Judul Buku" required>
            <input type="text" id="penulis" placeholder="Nama Penulis" required>
            <input type="number" id="stok" min="0" placeholder="Stok" required>
            <button type="submit" class="btn-simpan">+ Tambah Buku</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tabelBukuApi">
                <tr><td colspan="5">Memuat koleksi buku dari /api/buku...</td></tr>
            </tbody>
        </table>
    </div>

    <script>
        const API_BUKU = '/api/buku';

        function tampilkanPesan(teks, sukses = true) {
            const box = document.getElementById('kotakPesan');
            box.style.display = 'block';
            box.className = 'alert ' + (sukses ? 'alert-sukses' : 'alert-error');
            box.innerText = (sukses ? '✓ ' : '✗ ') + teks;
        }

        // 1. GET /api/buku
        async function muatDataBuku() {
            const res = await fetch(API_BUKU, { headers: { 'Accept': 'application/json' } });
            const json = await res.json();
            const tbody = document.getElementById('tabelBukuApi');
            tbody.innerHTML = '';

            if (json.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;">Belum ada koleksi buku.</td></tr>';
                return;
            }

            json.data.forEach(buku => {
                tbody.innerHTML += `
                    <tr>
                        <td><b>${escapeHtml(buku.kode_buku)}</b></td>
                        <td>${escapeHtml(buku.judul_buku)}</td>
                        <td>${escapeHtml(buku.penulis)}</td>
                        <td>${Number(buku.stok)} Eks.</td>
                        <td>
                            <button class="btn-hapus" onclick="hapusBuku(${Number(buku.id)})">Hapus (DELETE)</button>
                        </td>
                    </tr>
                `;
            });
        }

        // 2. POST /api/buku
        document.getElementById('formApiBuku').addEventListener('submit', async function(e) {
            e.preventDefault();
            const payload = {
                kode_buku: document.getElementById('kode_buku').value,
                judul_buku: document.getElementById('judul_buku').value,
                penulis: document.getElementById('penulis').value,
                stok: parseInt(document.getElementById('stok').value)
            };

            const res = await fetch(API_BUKU, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            const json = await res.json();
            if (res.status === 201) {
                tampilkanPesan(json.pesan, true);
                this.reset();
                muatDataBuku();
            } else {
                tampilkanPesan(json.pesan, false);
            }
        });

        // 3. DELETE /api/buku/{id}
        async function hapusBuku(id) {
            const res = await fetch(`${API_BUKU}/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json' }
            });

            const json = await res.json();
            tampilkanPesan(json.pesan, res.ok);
            muatDataBuku();
        }

        function escapeHtml(teks) {
            const div = document.createElement('div');
            div.textContent = String(teks ?? '');
            return div.innerHTML;
        }

        muatDataBuku();
    </script>
</body>
</html>