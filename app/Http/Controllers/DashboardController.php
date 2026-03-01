<?php

namespace App\Http\Controllers;

use App\Models\Influencer;
use App\Models\Video;
use App\Models\Project;
use App\Services\MetricsService;

class DashboardController extends Controller
{
    public function __construct(private MetricsService $metrics) {}

    public function index()
    {
        $metrics = $this->metrics->getDashboardMetrics();
        $influencerMetrics = $this->metrics->getInfluencerMetrics();
        $recentVideos = Video::with(['influencer', 'project'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $topInfluencers = Influencer::with(['videos', 'projects'])
            ->get()
            ->sortByDesc(fn($inf) => $inf->totalViews())
            ->take(5)
            ->values();

        return view('dashboard.index', compact('metrics', 'influencerMetrics', 'recentVideos', 'topInfluencers'));
    }
}
