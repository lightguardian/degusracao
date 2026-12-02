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
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_id")->constrained()->cascadeOnDelete();
            $table->foreignId("species_id")->nullable()->constrained();
            $table->foreignId("breed_id")->nullable()->constrained();
            $table->string("name");
            $table->string("custom_species")->nullable();
            $table->string("custom_breed")->nullable();
            $table->unsignedInteger("weight_g")->nullable();
            $table->unsignedInteger("height_cm")->nullable(); 
            $table->boolean("neutered")->nullable();
            $table->string("photo_path")->nullable()->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
