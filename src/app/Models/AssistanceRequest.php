<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssistanceRequest extends Model
{
    protected $fillable = [
        'applicant_id',
        'medical',
        'humanitarian',
        'educational',
        'has_documents',
        'surgery_location',
        'is_covered',
    ];
    protected $casts = [
        'medical' => 'boolean',
        'humanitarian'  => 'boolean',
        'educational'   => 'boolean',
        'has_documents' => 'boolean',
        'is_covered'    => 'boolean',
    ];
    public function applicant() {
        return $this->belongsTo(Applicant::class);
    }
}
