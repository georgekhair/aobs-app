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
        Schema::create('income_supports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained()->onDelete('cascade');
            $table->integer('workers_count')->default(0);
            $table->decimal('monthly_income', 10, 2)->default(0);
            $table->boolean('gets_mosa')->default(false); // Ministry of Social Affairs
            $table->string('other_aid')->nullable();
            $table->string('aid_from_us')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('income_supports');
    }
};
