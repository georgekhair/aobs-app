<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncomeSupport extends Model
{
    protected $fillable = [
        'applicant_id',
        'source',
        'amount',
        'frequency',
    ];

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }
}