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
            $table->integer('number_of_workers')->nullable();
            $table->decimal('monthly_income', 10, 2)->nullable();
            $table->boolean('receives_ministry_assistance')->default(false);
            $table->boolean('receives_other_assistance')->default(false);
            $table->text('association_assistance')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('housing_infos', function (Blueprint $table) {
            $table->dropColumn([
                'number_of_workers',
                'monthly_income',
                'receives_ministry_assistance',
                'receives_other_assistance',
                'association_assistance',
            ]);
        });
    }
};
