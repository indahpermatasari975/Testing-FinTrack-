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
        Schema::table('notifications', function (Blueprint $table) {
            $table->string('type', 32)->default('general');
            $table->decimal('total_expense', 15, 2)->default(0);
            $table->unsignedInteger('transaction_count')->default(0);
            $table->json('category_details')->nullable();
            $table->date('summary_date')->nullable();
            $table->unique(['user_id', 'type', 'summary_date'], 'notifications_daily_summary_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropUnique('notifications_daily_summary_unique');
            $table->dropColumn(['type', 'total_expense', 'transaction_count', 'category_details', 'summary_date']);
        });
    }
};
