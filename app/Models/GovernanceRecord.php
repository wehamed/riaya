<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceRecord extends Model
{
    protected $fillable = [
        'title', 'type', 'description', 'file_path',
        'disclosure_date', 'status', 'created_by',
    ];

    protected function casts(): array
    {
        return ['disclosure_date' => 'date'];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
