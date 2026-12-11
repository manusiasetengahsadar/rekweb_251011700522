<?php

namespace Tests\Unit;

use App\Services\ProductDebugService;
use PHPUnit\Framework\TestCase;

class HitungTest extends TestCase
{
    public function test_hitung_total_harga()
    {
        $hasil = (new ProductDebugService())->hitungTotal(5000, 3);
        $this->assertEquals(15000, $hasil);
    }
}