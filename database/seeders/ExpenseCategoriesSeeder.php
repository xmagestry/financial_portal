<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExpenseCategoriesSeeder extends Seeder
{
    public function run()
    {
        DB::table('expense_categories')->insert([
            ['name' => 'Food & Beverages', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Office Supplies', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Travel', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
