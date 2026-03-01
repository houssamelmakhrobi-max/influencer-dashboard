<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id', 'influencer_id', 'title', 'description',
        'views', 'likes', 'comments', 'shares',
        'platform_url', 'drive_file_id', 'drive_file_url',
        'drive_file_name', 'original_filename', 'platform',
        'published_at', 'notes',
    ];

    protected $casts = [
        'published_at' => 'date',
        'views' => 'integer',
        'likes' => 'integer',
        'comments' => 'integer',
        'shares' => 'integer',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function influencer()
    {
        return $this->belongsTo(Influencer::class);
    }

    public function formattedViews(): string
    {
        $views = $this->views;
        if ($views >= 1000000) return round($views / 1000000, 1) . 'M';
        if ($views >= 1000) return round($views / 1000, 1) . 'K';
        return (string) $views;
    }
}
