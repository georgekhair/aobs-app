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
        Schema::table('applicants', function (Blueprint $table) {
            $table->string('review_status')->nullable();
            $table->text('review_notes')->nullable();
            $table->decimal('review_to_pay_amount', 10, 2)->nullable();
            $table->longText('reviewer_signature')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            Schema::table('applicants', function (Blueprint $table) {
                $table->dropForeign(['reviewed_by']);
                $table->dropColumn([
                    'review_status',
                    'review_notes',
                    'review_to_pay_amount',
                    'reviewer_signature',
                    'reviewed_by',
                ]);
            });
        });
    }
};
