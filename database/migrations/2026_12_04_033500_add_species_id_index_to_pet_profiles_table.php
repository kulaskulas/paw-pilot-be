<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pet_profiles', function (Blueprint $table) {
            $table->index(['species', 'id'], 'pet_profiles_species_id_index');
        });
    }

    public function down(): void
    {
        Schema::table('pet_profiles', function (Blueprint $table) {
            $table->dropIndex('pet_profiles_species_id_index');
        });
    }
};

