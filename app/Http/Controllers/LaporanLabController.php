<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Laboratorium;

class LaporanLabController extends Controller
{
    private function ambilDataLab($status = 'Semua')
    {
        if ($status === 'Semua' || empty($status)) {
            return Laboratorium::ambilSemuaLab();
        }

        return Laboratorium::filterBerdasarkanStatus($status);
    }

    private function hitungRekap($data_lab)
    {
        $total_pc = 0;
        $lab_tersedia = 0;
        $lab_maintenance = 0;

        foreach ($data_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
            if ($lab['status'] === 'Tersedia') {
                $lab_tersedia++;
            } else {
                $lab_maintenance++;
            }
        }

        return [
            'total_lab' => count($data_lab),
            'total_pc' => $total_pc,
            'lab_tersedia' => $lab_tersedia,
            'lab_maintenance' => $lab_maintenance,
        ];
    }

    // 1. Halaman Utama Laporan Inventaris Lab (/laboratorium/laporan)
    public function index(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $data_lab = $this->ambilDataLab($status);
        $rekap = $this->hitungRekap($data_lab);

        return view('lab_laporan_index', [
            'data_lab' => $data_lab,
            'status_aktif' => $status,
            'rekap' => $rekap
        ]);
    }

    // 2. Export PDF Laporan Inventaris Lab (/laboratorium/laporan/pdf)
    public function exportPdf(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $mode = $request->query('mode', 'download');
        $data_lab = $this->ambilDataLab($status);
        $rekap = $this->hitungRekap($data_lab);

        $pdf = Pdf::loadView('lab_laporan_pdf', [
            'data_lab' => $data_lab,
            'status_aktif' => $status,
            'rekap' => $rekap,
            'tanggal_cetak' => date('d F Y')
        ])->setPaper('a4', 'landscape');

        $slug_status = str_replace(' ', '-', $status);
        $nama_file = 'Laporan-Inventaris-Lab-' . $slug_status . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 3. Export Excel / CSV Inventaris Lab (/laboratorium/laporan/excel)
    public function exportExcel(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $data_lab = $this->ambilDataLab($status);
        $rekap = $this->hitungRekap($data_lab);

        $slug_status = str_replace(' ', '-', $status);
        $nama_file = 'Laporan-Inventaris-Lab-' . $slug_status . '-' . date('Ymd') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($data_lab, $rekap) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar Excel membaca karakter & kolom dengan rapi
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Kode Lab',
                'Nama Laboratorium',
                'Penanggung Jawab',
                'Status',
                'Fasilitas',
                'Kapasitas PC (Unit)'
            ], ';');

            $no = 1;
            foreach ($data_lab as $lab) {
                fputcsv($handle, [
                    $no++,
                    $lab['kode_lab'],
                    $lab['nama_lab'],
                    $lab['penanggung_jawab'],
                    $lab['status'],
                    $lab['fasilitas'],
                    $lab['kapasitas_pc']
                ], ';');
            }

            // Ringkasan Total di bawah tabel
            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', 'TOTAL RUANG LABORATORIUM', $rekap['total_lab'] . ' Ruang', '', 'TOTAL KAPASITAS PC', $rekap['total_pc']], ';');
            fputcsv($handle, ['', '', 'LAB TERSEDIA', $rekap['lab_tersedia'] . ' Ruang', '', 'LAB MAINTENANCE', $rekap['lab_maintenance'] . ' Ruang'], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}