<?php

namespace Database\Seeders;

use App\Models\Blood;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class BloodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        Blood::truncate();

        Schema::enableForeignKeyConstraints();

        $bloods = ['A', 'A+', 'B', 'B+', 'AB', 'AB+', 'O', 'O+'];

        foreach ($bloods as $blood) {
            Blood::create(['name' => $blood]);
        }
    }
}
