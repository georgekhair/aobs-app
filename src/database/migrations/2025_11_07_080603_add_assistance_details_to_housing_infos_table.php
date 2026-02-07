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
        Schema::table('housing_infos', function (Blueprint $table) {
            $table->text('ministry_assistance_details')->nullable();
            $table->text('other_assistance_details')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('housing_infos', function (Blueprint $table) {
            //
        });
    }
};
