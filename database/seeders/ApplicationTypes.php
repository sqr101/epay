<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ApplicationTypes extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $transactions = [
            ['id' => 1, 'code' => 'BPL', 'description' => 'Business'],
            ['id' => 2, 'code' => 'RPT', 'description' => 'Real Property'],
            ['id' => 3, 'code' => 'BUR', 'description' => 'Burial'],
            ['id' => 4, 'code' => 'CTI', 'description' => 'Community Tax Individual'],
            ['id' => 5, 'code' => 'MSC', 'description' => 'Miscellaneous'],
            ['id' => 6, 'code' => 'CTC', 'description' => 'Community Tax Corporation'],
            ['id' => 7, 'code' => 'TRI', 'description' => 'Tricycle'],
            ['id' => 8, 'code' => 'MRG', 'description' => 'Marriage'],
            ['id' => 9, 'code' => 'NIC', 'description' => 'Non Income'],
            ['id' => 10, 'code' => 'WTR', 'description' => 'Water'],
            ['id' => 11, 'code' => 'ENG', 'description' => 'Engineering'],
            ['id' => 12, 'code' => 'MAR', 'description' => 'Market'],
            ['id' => 13, 'code' => 'CEM', 'description' => 'Cemetery'],
        ];

        DB::table('application_types')->insert($transactions);
    }
}
