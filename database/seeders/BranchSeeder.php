<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('branches')->upsert([
            [
                'id'         => 1,
                'code'       => 'JKT-01',
                'name'       => 'Cabang Jakarta Pusat',
                'address'    => 'Menteng, Jakarta Pusat',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 2,
                'code'       => 'TNG-01',
                'name'       => 'Cabang Tangerang',
                'address'    => 'Pasar Kemis / Grand Batavia',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['id'], ['code', 'name', 'address', 'updated_at']);
    }
}
