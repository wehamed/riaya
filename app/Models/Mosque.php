<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mosque extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'code', 'region_id', 'city', 'neighborhood', 'address',
        'latitude', 'longitude', 'capacity', 'imam_name', 'imam_phone',
        'muezzin_name', 'construction_year', 'ownership_type', 'status',
        'cover_image_path', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'capacity' => 'integer',
            'construction_year' => 'integer',
        ];
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attachments()
    {
        return $this->hasMany(MosqueAttachment::class);
    }

    public function maintenanceReports()
    {
        return $this->hasMany(MaintenanceReport::class);
    }

    public function fieldVisits()
    {
        return $this->hasMany(FieldVisit::class);
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_mosques');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }
}
