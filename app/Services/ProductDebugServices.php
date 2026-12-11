<?php

namespace App\Services;

use InvalidArgumentException;

class ProductDebugService
{
    public function hitungTotal(int|float $harga, int $qty): int|float
    {
        return $harga * $qty;
    }

    public function hargaSetelahDiskon(int|float $harga, int|float $persen): int|float
    {
        if ($persen < 0 || $persen > 100) {
            throw new InvalidArgumentException('Persen diskon harus 0 sampai 100');
        }
        return $harga - ($harga * $persen / 100);
    }

    public function nilaiAsetStok(int|float $harga, int $stok): int|float
    {
        return $harga * $stok;
    }

    public function statusStok(int $stok): string
    {
        if ($stok <= 0) {
            return 'Habis';
        }
        return $stok <= 5 ? 'Menipis' : 'Tersedia';
    }
}