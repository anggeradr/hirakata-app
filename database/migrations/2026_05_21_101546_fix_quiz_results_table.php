<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quiz_results', function (Blueprint $table) {
            if (!Schema::hasColumn('quiz_results', 'type')) {
                $table->string('type')->after('id');
            }
            if (!Schema::hasColumn('quiz_results', 'group_slugs')) {
                $table->json('group_slugs')->after('type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('quiz_results', function (Blueprint $table) {
            $table->dropColumn(['type', 'group_slugs']);
        });
    }
};