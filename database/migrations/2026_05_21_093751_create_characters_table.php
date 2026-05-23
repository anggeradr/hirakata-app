<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('characters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained('character_groups')->onDelete('cascade');
            $table->string('character');   // あ, い, う, dst
            $table->string('romaji');      // a, i, u, dst
            $table->string('example_word')->nullable();
            $table->string('example_romaji')->nullable();
            $table->string('example_meaning')->nullable();
            $table->integer('order');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('characters');
    }
};