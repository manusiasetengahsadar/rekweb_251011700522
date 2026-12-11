<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Login sebagai ADMIN, karena route products dijaga middleware auth + role.
        // Kalau nilai role di projectmu bukan 'admin', sesuaikan di sini.
        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    private function buatKategori(): Category
    {
        return Category::firstOrCreate(['name' => 'Elektronik']);
    }

    private function dataProduk(array $override = []): array
    {
        return array_merge([
            'name'        => 'Mouse Wireless',
            'category_id' => $this->buatKategori()->id,
            'description' => 'Mouse tanpa kabel',
            'price'       => 150000,
            'stock'       => 10,
        ], $override);
    }

    private function buatProduk(array $override = []): Product
    {
        return Product::create(array_merge([
            'name'        => 'Keyboard',
            'category_id' => $this->buatKategori()->id,
            'price'       => 200000,
            'stock'       => 5,
        ], $override));
    }

    // ===== Test bawaan kamu =====

    public function test_halaman_daftar_produk_bisa_diakses()
    {
        $this->get(route('products.index'))->assertStatus(200);
    }

    public function test_tambah_produk_berhasil()
    {
        $response = $this->post(route('products.store'), $this->dataProduk());

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', ['name' => 'Mouse Wireless']);
    }

    public function test_tambah_produk_gagal_jika_nama_kosong()
    {
        $response = $this->post(route('products.store'), $this->dataProduk(['name' => '']));

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('products', 0);
    }

    public function test_hapus_produk_berhasil()
    {
        $product = $this->buatProduk();

        $response = $this->delete(route('products.destroy', $product));

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_produk_tidak_ditemukan_mengembalikan_404()
    {
        $this->get(route('products.show', 999))->assertStatus(404);
    }

    // ===== Test tambahan =====

    public function test_halaman_tambah_produk_bisa_diakses()
    {
        $this->get(route('products.create'))->assertStatus(200);
    }

    public function test_detail_produk_bisa_diakses()
    {
        $product = $this->buatProduk();

        $this->get(route('products.show', $product))->assertStatus(200);
    }

    public function test_halaman_edit_produk_bisa_diakses()
    {
        $product = $this->buatProduk();

        $this->get(route('products.edit', $product))->assertStatus(200);
    }

    public function test_update_produk_berhasil()
    {
        $product = $this->buatProduk();

        $response = $this->put(route('products.update', $product), $this->dataProduk([
            'name'  => 'Keyboard Mekanik',
            'price' => 350000,
        ]));

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'id'   => $product->id,
            'name' => 'Keyboard Mekanik',
        ]);
    }

    public function test_tambah_produk_gagal_jika_harga_negatif()
    {
        $response = $this->post(route('products.store'), $this->dataProduk(['price' => -1000]));

        $response->assertSessionHasErrors('price');
        $this->assertDatabaseCount('products', 0);
    }

    public function test_tambah_produk_gagal_jika_stok_negatif()
    {
        $response = $this->post(route('products.store'), $this->dataProduk(['stock' => -5]));

        $response->assertSessionHasErrors('stock');
        $this->assertDatabaseCount('products', 0);
    }

    public function test_tamu_yang_belum_login_diarahkan_ke_login()
    {
        auth()->logout(); // buang login dari setUp()

        $this->get(route('products.index'))->assertRedirect(route('login'));
    }
}
