<?php

namespace App\Models;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('applicant');
    }
    protected $fillable = [
        'applicant_name',
        'beneficiary_name',
        'birth_date',
        'id_number',
        'id_type',
        'occupation',
        'address',
        'phone',
        'status',
        'session_number',
    ];

    public function familyMembers() {
        return $this->hasMany(FamilyMember::class);
    }

    public function students() {
        return $this->hasMany(Student::class);
    }

    public function marriedMembers() {
        return $this->hasMany(MarriedMember::class);
    }

    public function housingInfo() {
        return $this->hasOne(HousingInfo::class);
    }

    public function assistanceRequest() {
        return $this->hasOne(AssistanceRequest::class);
    }

    public function healthAndLiving() {
        return $this->hasOne(HealthAndLiving::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
    
}