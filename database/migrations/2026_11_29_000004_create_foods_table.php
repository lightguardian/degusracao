<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    /*
        Table foods {
            id integer [pk, increment]
            user_id integer [ref: > users.id]
            name varchar
            brand varchar [null]
            type food_type
            photo_path varchar [null]
            created_at datetime
            updated_at datetime
        }
    */
    
    public function up(): void
    {
        Schema::create('foods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('name');
            $table->string('brand')->nullable();
            $table->enum('type', [
                'dry_food',
                'wet_food',
                'treat',
                'biscuit',
                'bone',
                'sauce',
                'natural_food',
                'supplement',
                'hay',
                'seeds',
                'other',
            ]);
            $table->string('photo_path')->unique()->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('foods');
    }
};
