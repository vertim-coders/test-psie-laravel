<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;
    protected $table = 'job_offers';
    protected $fillable = [
        'title',
        'company',
        'location',
        'description',
        'salary_min',
        'salary_max',
        'published_at'
    ];

    // Define relationship with Application model
        public function applications()
    {
        return $this->hasMany(Application::class, 'job_id');
    }
}
