<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Comments; 
use App\Models\User;
use App\Models\Rating;

class Blog extends Model
{
    protected $table = 'blogs';
    protected $fillable = [
        'title',
        'image',
        'description',
        'content',
        'author',
        'created_at',
    ];

    public $timestamps = true;

    public function users()
    {
        return $this->belongsTo(User::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function comments()
    {
        return $this->hasMany(Comments::class)->latest();
    }
}
