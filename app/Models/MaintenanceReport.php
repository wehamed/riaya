<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceReport extends Model
{
    protected $fillable = [
        'mosque_id', 'title', 'description', 'category', 'priority',
        'status', 'reported_by', 'assigned_to', 'approved_by',
        'approved_at', 'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function mosque()
    {
        return $this->belongsTo(Mosque::class);
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function attachments()
    {
        return $this->hasMany(MaintenanceReportAttachment::class, 'report_id');
    }

    public function fieldVisits()
    {
        return $this->hasMany(FieldVisit::class, 'related_report_id');
    }
}
