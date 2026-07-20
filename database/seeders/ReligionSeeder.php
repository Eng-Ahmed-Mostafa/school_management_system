<?php

namespace Database\Seeders;

use App\Models\Religion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ReligionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        Religion::truncate();
        Schema::enableForeignKeyConstraints();
        $religions = [
            [
                'en' => 'Christianity',
                'ar' => 'المسيحية',
            ],
            [
                'en' => 'Islam',
                'ar' => 'الإسلام',
            ],
            [
                'en' => 'Hinduism',
                'ar' => 'الهندوسية',
            ],
        ];

        foreach ($religions as $religion) {
            Religion::create([
                'name' => json_encode($religion),
            ]);
        }
    }
}
