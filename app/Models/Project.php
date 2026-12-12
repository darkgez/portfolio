<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title', 'slug', 'description', 'image',
        'tech_stack', 'demo_url', 'repo_url',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}