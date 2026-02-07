<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HousingInfo extends Model
{
    protected $fillable = [
        'applicant_id',
        'housing_type',
        'has_insurance',
        'insurance_type',
        'has_unrwa_card',
        'has_car',
        'family_assets',
        'number_of_workers',
        'monthly_income',
        'receives_ministry_assistance',
        'receives_other_assistance',
        'association_assistance',
        'ministry_assistance_details',
        'other_assistance_details',
    ];

    protected $casts = [
        'has_insurance'  => 'boolean',
        'has_unrwa_card' => 'boolean',
        'has_car'        => 'boolean',
        'number_of_workers'             => 'integer',
        'monthly_income'                => 'decimal:2',
        'receives_ministry_assistance'  => 'boolean',
        'receives_other_assistance'     => 'boolean',
    ];

    public function applicant() {
        return $this->belongsTo(Applicant::class);
    }
}