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
        Schema::create('post_reacts', function (Blueprint $table) {
            $table->id();
             $table->foreignId('post_id')
                ->constrained('pet_posts')
                ->cascadeOnDelete();

            $table->foreignId('pet_profile_id')
                ->constrained('pet_profiles')
                ->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['post_id', 'pet_profile_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_reacts');
    }
};
