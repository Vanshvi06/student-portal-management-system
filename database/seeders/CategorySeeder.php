<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = ['math', 'physics', 'programming', 'gk', 'general-knowledge', 'General Knowledge', 'General-Knowledge', 'economics', 'science', 'history', 'chemistry', 'biology', 'exam-prep', 'blogs'];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['name' => $cat]);
        }
    }
}
