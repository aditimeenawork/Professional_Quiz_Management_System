<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('student')->after('password');
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->dateTime('available_from')->nullable()->after('status');
            $table->dateTime('available_until')->nullable()->after('available_from');
            $table->unsignedTinyInteger('pass_percentage')->default(50)->after('available_until');
            $table->unsignedInteger('max_attempts')->nullable()->after('pass_percentage');
            $table->boolean('randomize_questions')->default(false)->after('max_attempts');
            $table->boolean('randomize_options')->default(false)->after('randomize_questions');
            $table->boolean('review_enabled')->default(true)->after('randomize_options');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->unsignedInteger('points')->default(1)->after('question_type');
        });
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn('points');
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn([
                'available_from',
                'available_until',
                'pass_percentage',
                'max_attempts',
                'randomize_questions',
                'randomize_options',
                'review_enabled',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
