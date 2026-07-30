<?php

namespace Database\Seeders;

use App\Models\Specialization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class SpecializationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Specialization::truncate();
        Schema::enableForeignKeyConstraints();

        $specializations = [
            [
                'en' => 'arabic',
                'ar' => 'عربيه'
            ],
            [
                'en' => 'math',
                'ar' => 'رياضيات'
            ],
            [
                'en' => 'english',
                'ar' => 'انجليزيه'
            ],
            [
                'en' => 'history',
                'ar' => 'تاريخ'
            ],
            [
                'en' => 'sciense',
                'ar' => 'علوم'
            ]
        ];

        foreach ($specializations as $specialization) {
            Specialization::create([
                'name' => json_encode($specialization)
            ]);
        }
    }
}
