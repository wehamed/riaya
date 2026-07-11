<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MosqueAttachment extends Model
{
    protected $fillable = ['mosque_id', 'title', 'file_path', 'file_type', 'uploaded_by'];

    public function mosque()
    {
        return $this->belongsTo(Mosque::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
