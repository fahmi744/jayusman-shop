<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed data awal untuk sistem minimarket Pak Jayusman.
     * Password semua akun di bawah: "password"
     */
    public function run(): void
    {
       
        // 5 Cabang sesuai kasus
        $branches = [
            ['name' => 'Jakarta',  'code' => 'JKT-01', 'city' => 'Jakarta'],
            ['name' => 'Bandung',  'code' => 'BDG-01', 'city' => 'Bandung'],
            ['name' => 'Surabaya', 'code' => 'SBY-01', 'city' => 'Surabaya'],
            ['name' => 'Medan',    'code' => 'MDN-01', 'city' => 'Medan'],
            ['name' => 'Makassar', 'code' => 'MKS-01', 'city' => 'Makassar'],
        ];

        foreach ($branches as $branch) {
            Branch::create(array_merge($branch, ['is_active' => true]));
        }

        // Akun Owner — Pak Jayusman, akses semua cabang (branch_id NULL)
        User::create([
            'name'      => 'Pak Jayusman',
            'email'     => 'owner@jayusman.id',
            'password'  => Hash::make('password'),
            'role'      => 'owner',
            'branch_id' => null,
            'is_active' => true,
        ]);

        // Satu akun per role di cabang Jakarta, buat testing semua dashboard
        $jakarta = Branch::where('code', 'JKT-01')->first();

        $accounts = [
            ['name' => 'Manajer Jakarta',    'email' => 'manager.jakarta@jayusman.id',    'role' => 'manager'],
            ['name' => 'Supervisor Jakarta', 'email' => 'supervisor.jakarta@jayusman.id', 'role' => 'supervisor'],
            ['name' => 'Kasir Jakarta',      'email' => 'kasir.jakarta@jayusman.id',      'role' => 'cashier'],
            ['name' => 'Gudang Jakarta',     'email' => 'gudang.jakarta@jayusman.id',     'role' => 'warehouse'],
        ];

        foreach ($accounts as $account) {
            User::create(array_merge($account, [
                'password'  => Hash::make('password'),
                'branch_id' => $jakarta->id,
                'is_active' => true,
            ]));
        }

         $this->call([
            ProductSeeder::class,
            InventorySeeder::class,
        ]);
    }
}
