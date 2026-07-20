<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('my_parents', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('password');

            // father information
            $table->string('father_name');
            $table->string('father_national_id');
            $table->string('father_national_id_file')->nullable();
            $table->string('father_passport_id')->nullable();
            $table->string('father_passport_id_file')->nullable();
            $table->string('father_phone')->nullable();
            $table->string('father_job')->nullable();
            $table->foreignId('father_nationality_id')->constrained('nationalities')->onDelete('cascade');
            $table->foreignId('father_blood_type_id')->constrained('bloods')->onDelete('cascade');
            $table->foreignId('father_religion_id')->constrained('religions')->onDelete('cascade');
            $table->string('father_address');

            // mother information
            $table->string('mother_name');
            $table->string('mother_national_id');
            $table->string('mother_national_id_file')->nullable();
            $table->string('mother_passport_id')->nullable();
            $table->string('mother_passport_id_file')->nullable();
            $table->string('mother_phone')->nullable();
            $table->string('mother_job')->nullable();
            $table->foreignId('mother_nationality_id')->constrained('nationalities')->onDelete('cascade');
            $table->foreignId('mother_blood_type_id')->constrained('bloods')->onDelete('cascade');
            $table->foreignId('mother_religion_id')->constrained('religions')->onDelete('cascade');
            $table->string('mother_address');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('my_parents');
    }
};
