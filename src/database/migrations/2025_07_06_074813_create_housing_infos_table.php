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
        Schema::create('housing_infos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained()->onDelete('cascade');
            $table->enum('housing_type', ['owned', 'rented']);
            $table->text('family_assets')->nullable();
            $table->boolean('has_insurance')->default(false);
            $table->string('insurance_type')->nullable();
            $table->boolean('has_unrwa_card')->default(false);
            $table->boolean('has_car')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('housing_infos');
    }
};
