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
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->string('applicant_name');
            $table->string('beneficiary_name')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('id_number');
            $table->enum('id_type', ['palestinian', 'israeli']);
            $table->string('occupation')->nullable();
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected'])->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};
