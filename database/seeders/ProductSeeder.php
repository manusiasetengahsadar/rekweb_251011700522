<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name' => 'Laptop Lenovo',       'description' => 'Laptop untuk kebutuhan perkuliahan', 'price' => 8000000,  'stock' => 10],
            ['name' => 'Mouse Logitech',      'description' => 'Mouse wireless untuk komputer',       'price' => 250000,   'stock' => 25],
            ['name' => 'Keyboard Mechanical', 'description' => 'Keyboard untuk kebutuhan pemrograman','price' => 750000,   'stock' => 15],
            ['name' => 'Laptop Asus TUF',     'description' => 'Laptop Gaming',                       'price' => 12000000, 'stock' => 1],
            ['name' => 'Laptop Acer Nitro',   'description' => 'Laptop Gaming',                       'price' => 10000000, 'stock' => 3],
            ['name' => 'Laptop HP Victus',    'description' => 'Laptop Gaming',                       'price' => 11000000, 'stock' => 2],
        ];

        foreach ($data as $row) {
            $row['image'] = $this->findImage(Str::slug($row['name']));

            Product::updateOrCreate(['name' => $row['name']], $row);
        }
    }

    private function findImage(string $slug): ?string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            if (file_exists(storage_path("app/public/products/{$slug}.{$ext}"))) {
                return "products/{$slug}.{$ext}";
            }
        }

        return null;
    }
}