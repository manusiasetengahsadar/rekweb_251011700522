<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProductClientController extends Controller
{
    // Satu tempat untuk setting request: URL, token, timeout, header JSON
    private function api()
    {
        return Http::baseUrl(config('services.api.url'))
            ->withToken(config('services.api.token'))
            ->timeout(15)
            ->connectTimeout(10)
            ->acceptJson();
    }

    private function pesanGagal($response, string $aksi): string
    {
        if ($response->status() === 401) {
            return 'Token API salah / tidak ada. Cek API_TOKEN di .env';
        }
        return "Gagal {$aksi} (status API: {$response->status()})";
    }

    // GET ringkasan dashboard dari REST API
    public function dashboard()
    {
        try {
            $response = $this->api()->get('/products');

            if ($response->successful()) {
                $products = $response->json('data') ?? [];

                $totalProducts = count($products);
                $totalStock    = array_sum(array_map(fn ($p) => (int) ($p['stock'] ?? 0), $products));
                $lowStockCount = count(array_filter($products, fn ($p) => (int) ($p['stock'] ?? 0) <= 5));
                $totalValue    = array_sum(array_map(
                    fn ($p) => (float) ($p['price'] ?? 0) * (int) ($p['stock'] ?? 0),
                    $products
                ));

                return view('products_client.dashboard', compact(
                    'products',
                    'totalProducts',
                    'totalStock',
                    'lowStockCount',
                    'totalValue'
                ));
            }

            return view('products_client.dashboard', [
                'products'      => [],
                'totalProducts' => 0,
                'totalStock'    => 0,
                'lowStockCount' => 0,
                'totalValue'    => 0,
                'error'         => $this->pesanGagal($response, 'memuat data dashboard'),
            ]);
        } catch (\Exception $e) {
            Log::error('Client dashboard: ' . $e->getMessage());
            return view('products_client.dashboard', [
                'products'      => [],
                'totalProducts' => 0,
                'totalStock'    => 0,
                'lowStockCount' => 0,
                'totalValue'    => 0,
                'error'         => 'Koneksi ke API gagal: ' . $e->getMessage(),
            ]);
        }
    }

    // GET list + pencarian
    public function index(Request $request)
    {
        try {
            $query    = array_filter(['search' => $request->query('search')]);
            $response = $this->api()->get('/products', $query);

            if ($response->successful()) {
                $products = $response->json('data') ?? [];
                return view('products_client.index', compact('products'));
            }

            return view('products_client.index', [
                'products' => [],
                'error'    => $this->pesanGagal($response, 'memuat API'),
            ]);
        } catch (\Exception $e) {
            Log::error('Client index: ' . $e->getMessage());
            return view('products_client.index', [
                'products' => [],
                'error'    => 'Koneksi ke API gagal: ' . $e->getMessage(),
            ]);
        }
    }

    // GET 1 produk -> halaman detail
    public function show(string $id)
    {
        try {
            $response = $this->api()->get("/products/{$id}");

            if ($response->successful()) {
                $product = $response->json('data');
                return view('products_client.show', compact('product'));
            }

            return redirect()->route('client.products.index')
                ->with('error', $response->status() === 404
                    ? 'Detail produk tidak ditemukan di API.'
                    : $this->pesanGagal($response, 'mengambil detail produk'));
        } catch (\Exception $e) {
            Log::error('Client show: ' . $e->getMessage());
            return redirect()->route('client.products.index')
                ->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('products_client.create');
    }

    // POST
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        try {
            $response = $this->api()->post('/products', $request->only(['name', 'description', 'price', 'stock']));

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', $response->json('message') ?? 'Produk berhasil disimpan');
            }

            if ($response->status() === 422) {
                return back()->withInput()->withErrors($response->json('errors') ?? []);
            }

            return back()->withInput()->with('error', $this->pesanGagal($response, 'simpan ke API'));
        } catch (\Exception $e) {
            Log::error('Client store: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    // GET 1 produk -> form edit
    public function edit(string $id)
    {
        try {
            $response = $this->api()->get("/products/{$id}");

            if ($response->successful()) {
                $product = $response->json('data');
                return view('products_client.edit', compact('product'));
            }

            return redirect()->route('client.products.index')
                ->with('error', $response->status() === 404
                    ? 'Produk tidak ditemukan di API.'
                    : $this->pesanGagal($response, 'mengambil produk'));
        } catch (\Exception $e) {
            Log::error('Client edit: ' . $e->getMessage());
            return redirect()->route('client.products.index')
                ->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    // PUT
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        try {
            $response = $this->api()->put("/products/{$id}", $request->only(['name', 'description', 'price', 'stock']));

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', 'Produk berhasil diupdate!');
            }

            if ($response->status() === 422) {
                return back()->withInput()->withErrors($response->json('errors') ?? []);
            }

            return back()->withInput()->with('error', $this->pesanGagal($response, 'update produk'));
        } catch (\Exception $e) {
            Log::error('Client update: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    // DELETE
    public function destroy(string $id)
    {
        try {
            $response = $this->api()->delete("/products/{$id}");

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', 'Produk berhasil dihapus dari API.');
            }

            return back()->with('error', $this->pesanGagal($response, 'menghapus data'));
        } catch (\Exception $e) {
            Log::error('Client destroy: ' . $e->getMessage());
            return back()->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }
}