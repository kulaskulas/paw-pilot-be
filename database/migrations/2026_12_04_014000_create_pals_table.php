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
        Schema::create('pals', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pet_profile_id')
                ->constrained('pet_profiles')
                ->cascadeOnDelete();

            $table->foreignId('pal_pet_profile_id')
                ->constrained('pet_profiles')
                ->cascadeOnDelete();

            $table->enum('status', ['pending', 'accepted', 'rejected'])
                ->default('pending');

            $table->timestamps();
            $table->softDeletes();

            $table->unique([
                'pet_profile_id',
                'pal_pet_profile_id'
            ]);

            $table->index([
                'pet_profile_id',
                'status'
            ]);

            $table->index([
                'pal_pet_profile_id',
                'status'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pals');
    }
};
