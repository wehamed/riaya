<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceReportAttachment extends Model
{
    protected $fillable = ['report_id', 'file_path'];

    public function report()
    {
        return $this->belongsTo(MaintenanceReport::class, 'report_id');
    }
}
