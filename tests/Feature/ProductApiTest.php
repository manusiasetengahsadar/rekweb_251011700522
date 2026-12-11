<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.api.token' => 'token-test']);
    }

    public function test_check_route_publik()
    {
        $this->getJson('/api/check')->assertOk()->assertJson(['message' => 'API route works']);
    }

    public function test_tanpa_token_ditolak_401()
    {
        $this->getJson('/api/products')
            ->assertStatus(401)
            ->assertJson(['success' => false]);
    }

    public function test_token_salah_ditolak_401()
    {
        $this->withToken('salah')->getJson('/api/products')->assertStatus(401);
    }

    public function test_dengan_token_benar_bisa_ambil_data()
    {
        Product::create(['name' => 'Laptop', 'price' => 8000000, 'stock' => 5]);

        $this->withToken('token-test')->getJson('/api/products')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data');
    }

    public function test_tambah_produk_berhasil_201()
    {
        $this->withToken('token-test')->postJson('/api/products', [
            'name' => 'Mobil', 'description' => 'Avanza', 'price' => 250000000, 'stock' => 1,
        ])->assertStatus(201);

        $this->assertDatabaseHas('products', ['name' => 'Mobil']);
    }

    public function test_tambah_produk_validasi_gagal_422()
    {
        $this->withToken('token-test')->postJson('/api/products', ['name' => ''])
            ->assertStatus(422);
    }

    public function test_produk_tidak_ada_404()
    {
        $this->withToken('token-test')->getJson('/api/products/999')
            ->assertStatus(404)
            ->assertJson(['success' => false]);
    }
}