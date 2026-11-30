<?php

namespace App\Models;

class Laboratorium
{
    private static $data_lab = [
        [
            'kode_lab' => 'LAB01',
            'nama_lab' => 'Lab Pemrograman Dasar & Algoritma',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc' => 40,
            'status' => 'Tersedia',
            'fasilitas' => '40 Unit PC Core i5, RAM 16GB, Proyektor Epson, AC Sentral, Whiteboard Kaca'
        ],
        [
            'kode_lab' => 'LAB02',
            'nama_lab' => 'Lab Jaringan Komputer & Keamanan Siber',
            'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc' => 35,
            'status' => 'Tersedia',
            'fasilitas' => '35 Unit PC Linux/Windows Dualboot, Cisco Router & Switch Rack, Crimping Tools, LAN Tester'
        ],
        [
            'kode_lab' => 'LAB03',
            'nama_lab' => 'Lab Kecerdasan Buatan & Data Mining',
            'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc' => 30,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '30 Unit PC GPU RTX 3060, RAM 32GB, Server Lokal GPU, Smart TV 65 Inch'
        ],
        [
            'kode_lab' => 'LAB04',
            'nama_lab' => 'Lab Multimedia, Game & Teknologi Imersif',
            'penanggung_jawab' => 'Andi Pratama, S.Kom., M.Cs.',
            'kapasitas_pc' => 25,
            'status' => 'Tersedia',
            'fasilitas' => '25 Unit iMac & Workstation Grafis, Pen Tablet Wacom, 3 Unit Oculus Quest VR'
        ],
        [
            'kode_lab' => 'LAB05',
            'nama_lab' => 'Lab Rekayasa Perangkat Lunak & Basis Data',
            'penanggung_jawab' => 'Dina Marlina, S.T., M.Kom.',
            'kapasitas_pc' => 40,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '40 Unit PC Core i7, Server Database Lokal, Koneksi Fiber Optik Dedicated 500 Mbps'
        ]
    ];

    // 1. Mengembalikan seluruh data lab
    public static function ambilSemuaLab()
    {
        return self::$data_lab;
    }

    // 2. Mengembalikan satu data lab spesifik berdasarkan kode_lab
    public static function cariKodeLab($kode)
    {
        foreach (self::$data_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    // 3. Mengembalikan daftar lab berdasarkan statusnya
    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];
        foreach (self::$data_lab as $lab) {
            if (strtolower($lab['status']) === strtolower($status)) {
                $hasil[] = $lab;
            }
        }
        return $hasil;
    }
}