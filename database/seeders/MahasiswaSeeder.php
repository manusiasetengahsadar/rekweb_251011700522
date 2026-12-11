<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nim' => '22101140001', 'nama' => 'Ahmad Rizky',    'jurusan' => 'Teknik Informatika'],
            ['nim' => '22101140002', 'nama' => 'Siti Nurhaliza', 'jurusan' => 'Sistem Informasi'],
        ];

        foreach ($data as $row) {
            Mahasiswa::updateOrCreate(['nim' => $row['nim']], $row);
        }
    }
}
