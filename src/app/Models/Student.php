<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'institution',
        'level',
        'tuition',
        'is_covered',
    ];

    public function applicant() {
        return $this->belongsTo(Applicant::class);
    }
}
