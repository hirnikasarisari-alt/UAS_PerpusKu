<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Member;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@perpusku.com'],
            [
                'name' => 'Admin PerpusKu',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Akun Anggota
        $anggota = User::updateOrCreate(
            ['email' => 'anggota@perpusku.com'],
            [
                'name' => 'Anggota PerpusKu',
                'password' => Hash::make('anggota123'),
                'role' => 'anggota',
            ]
        );

        Member::updateOrCreate(
            ['user_id' => $anggota->id],
            [
                'nomor_anggota' => 'AGT001',
                'nama' => 'Anggota PerpusKu',
                'alamat' => 'Tangerang',
                'telepon' => '081234567890',
                'tanggal_daftar' => now()->toDateString(),
            ]
        );
    }
}
