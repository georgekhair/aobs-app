<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = ['file_path', 'original_name'];

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }
}
