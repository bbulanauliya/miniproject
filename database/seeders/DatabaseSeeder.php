<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'laboran@simlab.test'], [
            'nis_nip' => '198001012005011001',
            'name' => 'Laboran RPL',
            'password' => Hash::make('password'),
            'role' => 'laboran',
        ]);

        User::updateOrCreate(['email' => 'siswa1@simlab.test'], [
            'nis_nip' => '2024001',
            'name' => 'Siswa Satu',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);

        User::updateOrCreate(['email' => 'siswa2@simlab.test'], [
            'nis_nip' => '2024002',
            'name' => 'Siswa Dua',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);
    }
}