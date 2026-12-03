<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThrmMaritalStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $rows = [
            ['TYPE_CODE' => 0, 'NAME_EN' => 'Single', 'NAME_ID' => 'Lajang', 'TABLE_NAME' => 'THRMMaritalStatus', 'created_at' => $now, 'updated_at' => $now],
            ['TYPE_CODE' => 1, 'NAME_EN' => 'Married', 'NAME_ID' => 'Menikah', 'TABLE_NAME' => 'THRMMaritalStatus', 'created_at' => $now, 'updated_at' => $now],
            ['TYPE_CODE' => 2, 'NAME_EN' => 'Widow', 'NAME_ID' => 'Duda', 'TABLE_NAME' => 'THRMMaritalStatus', 'created_at' => $now, 'updated_at' => $now],
            ['TYPE_CODE' => 3, 'NAME_EN' => 'Widower', 'NAME_ID' => 'Janda', 'TABLE_NAME' => 'THRMMaritalStatus', 'created_at' => $now, 'updated_at' => $now],
            ['TYPE_CODE' => 4, 'NAME_EN' => 'Divorce', 'NAME_ID' => 'Bercerai', 'TABLE_NAME' => 'THRMMaritalStatus', 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('thrm_marital_status')->upsert(
            $rows,
            ['TYPE_CODE'],
            ['NAME_EN', 'NAME_ID', 'TABLE_NAME', 'updated_at']
        );
    }
}
