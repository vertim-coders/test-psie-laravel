<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Application extends Model
{
    use HasFactory;

    protected $fillable = ['user_id','job_id','cover_letter','cv_path','status'];

    // On ajoute cv_url automatiquement dans les ressources retournées
    protected $appends = ['cv_url'];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function job(){
        return $this->belongsTo(Job::class);
    }

    // Accessor pour générer l'URL du CV automatiquement
    public function getCvUrlAttribute()
    {
        return $this->cv_path ? Storage::url($this->cv_path) : null;
    }
}
