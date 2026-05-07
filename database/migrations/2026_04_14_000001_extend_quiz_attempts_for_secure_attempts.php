<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('quiz_id')->constrained()->nullOnDelete();
            $table->string('status')->default('in_progress')->after('user_email');
            $table->unsignedInteger('total_points')->default(0)->after('total_questions');
            $table->dateTime('started_at')->nullable()->after('total_points');
            $table->dateTime('submitted_at')->nullable()->after('started_at');
            $table->dateTime('expires_at')->nullable()->after('submitted_at');
            $table->json('question_order')->nullable()->after('expires_at');
            $table->json('option_orders')->nullable()->after('question_order');
            $table->index(['user_id', 'quiz_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'quiz_id', 'status']);
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn([
                'status',
                'total_points',
                'started_at',
                'submitted_at',
                'expires_at',
                'question_order',
                'option_orders',
            ]);
        });
    }
};
