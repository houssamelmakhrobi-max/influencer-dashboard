<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Influencer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'handle', 'email', 'phone', 'platform', 'niche',
        'avatar', 'status', 'notes', 'drive_folder_id', 'drive_folder_url',
    ];

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function videos()
    {
        return $this->hasMany(Video::class);
    }

    public function activeProjects()
    {
        return $this->hasMany(Project::class)->where('status', 'active');
    }

    // Total views across all videos for this influencer
    public function totalViews(): int
    {
        return $this->videos()->sum('views');
    }

    // Total budget across all projects
    public function totalBudget(): float
    {
        return $this->projects()->sum('budget');
    }

    // Total video count
    public function totalVideos(): int
    {
        return $this->videos()->count();
    }

    // CPM: Cost per 1000 views
    public function cpm(): float
    {
        $views = $this->totalViews();
        if ($views === 0) return 0;
        return round(($this->totalBudget() / $views) * 1000, 2);
    }

    // CPV: Cost per view
    public function cpv(): float
    {
        $views = $this->totalViews();
        if ($views === 0) return 0;
        return round($this->totalBudget() / $views, 4);
    }

    // ROI score (higher views/dollar = better ROI)
    public function roiScore(): float
    {
        $budget = $this->totalBudget();
        if ($budget === 0) return 0;
        return round(($this->totalViews() / $budget), 2);
    }

    public function platformIcon(): string
    {
        return match($this->platform) {
            'instagram' => 'instagram',
            'tiktok' => 'tiktok',
            'youtube' => 'youtube',
            'twitter' => 'twitter',
            'facebook' => 'facebook',
            default => 'globe',
        };
    }
}
