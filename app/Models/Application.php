<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'user_id', 'job_id', 'cover_letter', 'cv_path', 'status'
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }
}
