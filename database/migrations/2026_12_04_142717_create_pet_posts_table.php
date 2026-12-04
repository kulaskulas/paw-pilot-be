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
        Schema::create('pet_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_profile_id')
                ->constrained('pet_profiles')
                ->cascadeOnDelete();
            $table->text('content')->nullable();
            $table->string('tag', 50)->nullable();

            $table->enum('visibility', [
                'public',
                'pals',
                'private'
            ])->default('public');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['pet_profile_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pet_posts');
    }
};
