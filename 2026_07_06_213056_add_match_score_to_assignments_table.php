<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assignments', function (Blueprint $table) {

            $table->integer('match_score')->nullable()->after('assignment_status');

            $table->string('recommendation_reason')
                  ->nullable()
                  ->after('match_score');

        });
    }

    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {

            $table->dropColumn([
                'match_score',
                'recommendation_reason'
            ]);

        });
    }
};