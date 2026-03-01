<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'influencer_id', 'name', 'description', 'budget',
        'start_date', 'end_date', 'type', 'status',
        'drive_folder_id', 'drive_folder_url',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'float',
    ];

    public function influencer()
    {
        return $this->belongsTo(Influencer::class);
    }

    public function videos()
    {
        return $this->hasMany(Video::class);
    }

    public function totalViews(): int
    {
        return $this->videos()->sum('views');
    }

    public function totalVideos(): int
    {
        return $this->videos()->count();
    }

    public function cpm(): float
    {
        $views = $this->totalViews();
        if ($views === 0) return 0;
        return round(($this->budget / $views) * 1000, 2);
    }

    public function cpv(): float
    {
        $views = $this->totalViews();
        if ($views === 0) return 0;
        return round($this->budget / $views, 4);
    }

    public function roiScore(): float
    {
        if ($this->budget === 0) return 0;
        return round($this->totalViews() / $this->budget, 2);
    }
}
