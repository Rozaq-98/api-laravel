<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('roles')->upsert([
            [
                'id'          => 1,
                'name'        => 'super_admin',
                'description' => 'Super Admin',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 2,
                'name'        => 'admin',
                'description' => 'Admin',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 3,
                'name'        => 'staff',
                'description' => 'Staff',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ], ['id'], ['name', 'description', 'updated_at']);
    }
}
