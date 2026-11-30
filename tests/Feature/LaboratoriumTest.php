<?php

namespace Tests\Feature;

use Tests\TestCase;

class LaboratoriumTest extends TestCase
{
    // 1. Uji Skenario Normal (Positive Test)
    public function test_halaman_utama_laboratorium_dapat_diakses(): void
    {
        $response = $this->get('/laboratorium');
        $response->assertStatus(200);
        $response->assertSee('Direktori & Inventaris Laboratorium Komputer', false);
        $response->assertSee('Lab Pemrograman Dasar');
    }

    // 2. Uji Skenario Normal Perhitungan Alokasi PC
    public function test_simulasi_alokasi_pc_normal_berhasil(): void
    {
        $response = $this->get('/laboratorium/simulasi/LAB01/4');
        $response->assertStatus(200);
        $response->assertSee('10 Unit PC');
    }

    // 3. Uji Skenario Penanganan Error (Exception Test - Pembagian Nol & Maintenance)
    public function test_error_handling_saat_jumlah_kelompok_nol(): void
    {
        $response = $this->get('/laboratorium/simulasi/LAB01/0');
        $response->assertStatus(200);
        $response->assertSee('Jumlah kelompok tidak valid');
    }

    public function test_error_handling_saat_lab_sedang_maintenance(): void
    {
        $response = $this->get('/laboratorium/simulasi/LAB03/5');
        $response->assertStatus(200);
        $response->assertSee('tidak dapat digunakan untuk praktikum');
    }

    // 4. Uji Skenario Data Tidak Ditemukan (Negative Test 404)
    public function test_kode_lab_tidak_terdaftar_menampilkan_error_404(): void
    {
        $response = $this->get('/laboratorium/simulasi/LAB99/4');
        $response->assertStatus(404);
    }
}