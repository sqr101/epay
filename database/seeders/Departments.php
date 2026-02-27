<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class Departments extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $departments = [
            ['id' => 1, 'name' => 'CITY BUSINESS PERMITS AND LICENSING DEPARTMENT', 'abbreviation' => 'CBPLD', 'application_types_id' => 5],
            ['id' => 2, 'name' => 'CCRD', 'abbreviation' => 'CCRD', 'application_types_id' => 5],
            ['id' => 3, 'name' => 'CTTMD', 'abbreviation' => 'CTTMD', 'application_types_id' => 5],
        ];

        DB::table('departments')->insert($departments);
    }
}
