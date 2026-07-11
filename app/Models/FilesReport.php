<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FilesReport extends Model
{
    protected $table = 'files_reports';

    protected $fillable = [
        'title', 'type', 'related_module', 'related_id', 'file_path',
        'status', 'approved_by', 'published_at', 'created_by',
    ];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
