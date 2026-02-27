<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class EcedulaCounter extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        {
            $transactions = [
                ['id' => 14, 'code' => 'ECCI', 'description' => 'Individual Cedula', 'counter' => 3],
                ['id' => 15, 'code' => 'ECCC', 'description' => 'Corporate Cedula', 'counter' => 0],
            ];

            DB::table('application_types')->insert($transactions);
        }
    }
}
