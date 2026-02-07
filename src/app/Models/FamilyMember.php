<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FamilyMember extends Model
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
