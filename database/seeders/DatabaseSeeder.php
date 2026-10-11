<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_kategori' => 'Komputer & Laptop', 'deskripsi' => 'Laptop dan PC praktik'],
            ['nama_kategori' => 'Perangkat Jaringan', 'deskripsi' => 'Router, switch, access point'],
            ['nama_kategori' => 'Alat Perkabelan', 'deskripsi' => 'Kabel LAN, crimping tool'],
            ['nama_kategori' => 'Multimedia', 'deskripsi' => 'Proyektor dan perangkat presentasi'],
        ];

        foreach ($data as $item) {
            Kategori::create($item);
        }
    }
}