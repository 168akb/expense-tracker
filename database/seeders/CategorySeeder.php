<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $createCategory = [[
            'image' => 'cat/beauty.png',
            'type' => 'Expense',
            'name' => 'Beauty',
        ],
        [
            'image' => 'cat/bills.png',
            'type' => 'Expense',
            'name' => 'Bills',
        ],
        [
            'image' => 'cat/car.png',
            'type' => 'Expense',
            'name' => 'Car',
        ],
        [
            'image' => 'cat/clothing.png',
            'type' => 'Expense',
            'name' => 'Clothing',
        ],
        [
            'image' => 'cat/entertainment.png',
            'type' => 'Expense',
            'name' => 'Entertainment',
        ],
        [
            'image' => 'cat/food.png',
            'type' => 'Expense',
            'name' => 'Food',
        ],
        [
            'image' => 'cat/health.png',
            'type' => 'Expense',
            'name' => 'Health',
        ],
        [
            'image' => 'cat/home.png',
            'type' => 'Expense',
            'name' => 'Home',
        ],
        [
            'image' => 'cat/motorcycle.png',
            'type' => 'Expense',
            'name' => 'Motorcycle',
        ],
        [
            'image' => 'cat/phone.png',
            'type' => 'Expense',
            'name' => 'Phone',
        ],
        [
            'image' => 'cat/shopping.png',
            'type' => 'Expense',
            'name' => 'Shopping',
        ],
        [
            'image' => 'cat/snack.png',
            'type' => 'Expense',
            'name' => 'Snack',
        ],
        [
            'image' => 'cat/reward.png',
            'type' => 'Income',
            'name' => 'Reward',
        ],
        [
            'image' => 'cat/salary.png',
            'type' => 'Income',
            'name' => 'Salary',
        ],
    ];

    foreach($createCategory as $category){
        Category::UpdateOrCreate(
            ['name' => $category['name']],
            $category
        );
    }
    }
}
