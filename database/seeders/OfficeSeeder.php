<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OfficeSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('offices')->upsert([
            [
                'id'         => 1,
                'branch_id'  => 1,
                'code'       => 'OFF-JKT-01',
                'name'       => 'Office Sudirman',
                'address'    => 'Jl. Jend. Sudirman, Jakarta',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 2,
                'branch_id'  => 1,
                'code'       => 'OFF-JKT-02',
                'name'       => 'Office Kuningan',
                'address'    => 'Jl. HR Rasuna Said, Jakarta',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 3,
                'branch_id'  => 2,
                'code'       => 'OFF-TNG-01',
                'name'       => 'Office Tangerang Hub',
                'address'    => 'Tangerang, Banten',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['id'], ['branch_id', 'code', 'name', 'address', 'updated_at']);
    }
}
