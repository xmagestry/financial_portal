<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExpenseAISeedSamplesSeeder extends Seeder
{
    public function run()
    {
        DB::table('expenses')->insert([
            [
                'description' => 'Team lunch meeting',
                'amount' => 2500.00,
                'category_id' => 1, // must exist in expense_categories
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'description' => 'Office supplies purchase',
                'amount' => 1200.00,
                'category_id' => 2, 
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'description' => 'Client travel expense',
                'amount' => 5600.00,
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
