<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthAndLiving extends Model
{
    protected $fillable = [
        'applicant_id',
        'health_description',
        'living_description',
    ];

    public function applicant() {
        return $this->belongsTo(Applicant::class);
    }
}
