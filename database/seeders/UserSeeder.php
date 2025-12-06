<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan role admin ada
        $role = Role::firstOrCreate(
            ['name' => 'admin'],
            ['description' => 'Administrator'] // opsional, kalau ada kolom ini
        );

        // Buat atau ambil user admin
        $user = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name'     => 'admin',
                'password' => Hash::make('admin123'),
                'role_id'  => $role->id, // pastikan kolom role_id ada di tabel users
            ]
        );

        // Tempelkan semua permission ke ROLE admin
        $role->permissions()->sync(
            Permission::pluck('id')->toArray()
        );
    }
}
