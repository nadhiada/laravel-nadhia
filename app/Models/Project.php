<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'description',
        'icon',
        'technologies',
        'github_link',
        'demo_link',
        'youtube_link',
        'is_winner',
        'achievement',
        'order'
    ];

    protected $casts = [
        'technologies' => 'array',
        'is_winner' => 'boolean'
    ];
}