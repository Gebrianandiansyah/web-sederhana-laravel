<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laboratorium;
use Illuminate\Support\Facades\Log;

class LaboratoriumController extends Controller
{
    // 1. Menampilkan seluruh daftar lab dan akumulasi total unit PC
    public function index()
    {
        $daftar_lab = Laboratorium::ambilSemuaLab();

        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori & Inventaris Laboratorium Komputer',
            'filter_aktif' => 'Semua Lab',
            'data_lab' => $daftar_lab,
            'total_pc' => $total_pc
        ]);
    }

    // 2. Menampilkan detail satu lab berdasarkan kode_lab
    public function detail($kode)
    {
        $lab_pilihan = Laboratorium::cariKodeLab($kode);

        if (!$lab_pilihan) {
            abort(404, 'Data Laboratorium dengan kode tersebut tidak ditemukan.');
        }

        return view('lab_detail', [
            'lab' => $lab_pilihan
        ]);
    }

    // 3. Memfilter daftar lab berdasarkan status dari URL
    public function statusLab($status = 'Tersedia')
    {
        // Penyesuaian parameter URL 'Maintenance' agar cocok dengan data 'Sedang Maintenance'
        $status_dicari = (strtolower($status) === 'maintenance') ? 'Sedang Maintenance' : $status;

        $daftar_lab = Laboratorium::filterBerdasarkanStatus($status_dicari);

        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium - Status: ' . ucwords($status_dicari),
            'filter_aktif' => ucwords($status_dicari),
            'data_lab' => $daftar_lab,
            'total_pc' => $total_pc
        ]);
    }
    // FITUR BARU TUGAS 16: Simulasi Pembagian PC per Kelompok + Error Handling & Debugging
    public function simulasiKelompok(Request $request, $kode, $jumlah_kelompok)
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if (!$lab) {
            Log::warning("Simulasi gagal - Kode lab tidak ditemukan: {$kode}");
            abort(404, "Laboratorium dengan kode {$kode} tidak terdaftar di sistem inventaris.");
        }

        // Fitur Debugging dengan parameter ?debug=1
        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Inspeksi data lab sebelum pembagian kelompok',
                'data_lab' => $lab,
                'jumlah_kelompok' => $jumlah_kelompok
            ]);
        }

        try {
            if ($lab['status'] !== 'Tersedia') {
                throw new \Exception("Laboratorium {$lab['nama_lab']} berstatus '{$lab['status']}' sehingga tidak dapat digunakan untuk praktikum.");
            }

            if (!is_numeric($jumlah_kelompok) || (int)$jumlah_kelompok <= 0) {
                throw new \Exception("Jumlah kelompok tidak valid (tidak boleh bernilai 0 atau negatif).");
            }

            $pc_per_kelompok = floor($lab['kapasitas_pc'] / (int)$jumlah_kelompok);
            $sisa_pc = $lab['kapasitas_pc'] % (int)$jumlah_kelompok;

            Log::info("Simulasi pembagian PC berhasil pada {$kode}", [
                'kelompok' => $jumlah_kelompok,
                'pc_per_kelompok' => $pc_per_kelompok
            ]);

            return view('lab_simulasi', [
                'lab' => $lab,
                'jumlah_kelompok' => (int)$jumlah_kelompok,
                'pc_per_kelompok' => $pc_per_kelompok,
                'sisa_pc' => $sisa_pc,
                'pesan_error' => null
            ]);
        } catch (\Throwable $e) {
            Log::error("Error Simulasi Lab {$kode}: " . $e->getMessage(), [
                'jumlah_kelompok' => $jumlah_kelompok
            ]);

            return view('lab_simulasi', [
                'lab' => $lab,
                'jumlah_kelompok' => $jumlah_kelompok,
                'pc_per_kelompok' => 0,
                'sisa_pc' => 0,
                'pesan_error' => $e->getMessage()
            ]);
        }
    }
}