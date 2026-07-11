<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitPhoto extends Model
{
    protected $fillable = ['visit_id', 'photo_type', 'file_path', 'caption'];

    public function visit()
    {
        return $this->belongsTo(FieldVisit::class, 'visit_id');
    }
}
