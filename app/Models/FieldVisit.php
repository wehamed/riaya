<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FieldVisit extends Model
{
    protected $fillable = [
        'mosque_id', 'visitor_id', 'visit_date', 'purpose',
        'related_report_id', 'notes', 'status',
    ];

    protected function casts(): array
    {
        return ['visit_date' => 'date'];
    }

    public function mosque()
    {
        return $this->belongsTo(Mosque::class);
    }

    public function visitor()
    {
        return $this->belongsTo(User::class, 'visitor_id');
    }

    public function relatedReport()
    {
        return $this->belongsTo(MaintenanceReport::class, 'related_report_id');
    }

    public function photos()
    {
        return $this->hasMany(VisitPhoto::class, 'visit_id');
    }
}
