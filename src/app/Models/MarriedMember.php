<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarriedMember extends Model
{
    protected $fillable = [
        'applicant_id',
        'name',
        'relationship',
        'age',
        'marital_status',
        'occupation',
    ];

    public function applicant() {
        return $this->belongsTo(Applicant::class);
    }
}
