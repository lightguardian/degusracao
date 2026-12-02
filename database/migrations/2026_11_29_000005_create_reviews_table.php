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

        /*
            Table reviews {
                id integer [pk, increment]
                pet_id integer [ref: > pets.id]
                food_id integer [ref: > foods.id]
                stars integer
                price numeric [null]
                note text [null]
                created_at datetime
                updated_at datetime

                indexes {
                    (pet_id, food_id) [unique]
                }
            }
        */

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_id')->constrained()->cascadeOnDelete();
            $table->foreignId('food_id')->constrained('foods');
            $table->unsignedTinyInteger('stars');
            $table->integer('price')->nullable(); // Melhor para não perder valores
            $table->text('note')->nullable();
            $table->timestamps();
            $table->unique(['pet_id', 'food_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
