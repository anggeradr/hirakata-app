<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('character_groups', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['hiragana', 'katakana']);
            $table->string('group_name'); // "A Row", "Ka Row", dst
            $table->string('slug');       // "a-row", "ka-row", dst
            $table->integer('order');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('character_groups');
    }
};