<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title', 'description', 'category', 'status',
        'start_date', 'end_date', 'budget', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'budget' => 'decimal:2',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function mosques()
    {
        return $this->belongsToMany(Mosque::class, 'project_mosques');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }
}
