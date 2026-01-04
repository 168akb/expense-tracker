<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Record;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Faker\Generator as Faker;
use Carbon\Carbon;

class RecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(Faker $faker)
    {
        $categories = Category::all();

        for ($year = 2024; $year <= 2025; $year++) {
            for ($month = 1; $month <= 12; $month++) {
                $daysInMonth = Carbon::create($year, $month)->daysInMonth;
                for ($day = 1; $day <= $daysInMonth; $day++) {
                    // Membuat 1 sampai 5 record per hari
                    for ($i = 0; $i < $faker->numberBetween(1, 5); $i++) {
                        $category = $categories->random();
                        $date = Carbon::create($year, $month, $day, $faker->numberBetween(0, 23), $faker->numberBetween(0, 59), $faker->numberBetween(0, 59));

                        Record::create([
                            'category_id' => $category->id,
                            'type'        => $category->type,
                            'amount'      => $faker->numberBetween(10000, 500000),
                            'note'        => $faker->sentence(),
                            'date'        => $date,
                        ]);
                    }
                }
            }
        }
    }
}
