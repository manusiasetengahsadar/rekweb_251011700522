<?php

namespace Tests\Unit;

use App\Services\ProductDebugService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class ProductDebugServiceTest extends TestCase
{
    private ProductDebugService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ProductDebugService();
    }

    public function test_hitung_harga_setelah_diskon_produk()
    {
        $this->assertEquals(90000, $this->service->hargaSetelahDiskon(100000, 10));
    }

    public function test_hitung_harga_diskon_melempar_exception_jika_persen_tidak_valid()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->service->hargaSetelahDiskon(100000, 150);
    }

    public function test_hitung_total_nilai_aset_stok_produk()
    {
        $this->assertEquals(50000, $this->service->nilaiAsetStok(5000, 10));
    }

    public function test_cek_status_stok_produk()
    {
        $this->assertSame('Habis', $this->service->statusStok(0));
        $this->assertSame('Menipis', $this->service->statusStok(3));
        $this->assertSame('Tersedia', $this->service->statusStok(20));
    }
}