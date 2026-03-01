<?php

namespace App\Services;

use App\Models\Influencer;
use App\Models\Project;
use App\Models\Video;

class MetricsService
{
    /**
     * Get dashboard summary metrics
     */
    public function getDashboardMetrics(): array
    {
        $totalInfluencers = Influencer::count();
        $activeInfluencers = Influencer::where('status', 'active')->count();
        $totalVideos = Video::count();
        $totalViews = Video::sum('views');
        $totalBudget = Project::sum('budget');
        $totalProjects = Project::count();

        return [
            'total_influencers' => $totalInfluencers,
            'active_influencers' => $activeInfluencers,
            'total_videos' => $totalVideos,
            'total_views' => $totalViews,
            'total_budget' => $totalBudget,
            'total_projects' => $totalProjects,
            'overall_cpm' => $this->calcCpm($totalBudget, $totalViews),
            'overall_cpv' => $this->calcCpv($totalBudget, $totalViews),
        ];
    }

    /**
     * Get per-influencer metrics for the metrics board
     */
    public function getInfluencerMetrics(): array
    {
        $influencers = Influencer::with(['videos', 'projects'])->get();

        return $influencers->map(function (Influencer $inf) {
            $totalViews = $inf->totalViews();
            $totalBudget = $inf->totalBudget();
            $totalVideos = $inf->totalVideos();
            $cpm = $this->calcCpm($totalBudget, $totalViews);
            $cpv = $this->calcCpv($totalBudget, $totalViews);
            $roi = $this->calcRoiScore($totalBudget, $totalViews);

            return [
                'id' => $inf->id,
                'name' => $inf->name,
                'handle' => $inf->handle,
                'platform' => $inf->platform,
                'status' => $inf->status,
                'total_views' => $totalViews,
                'total_budget' => $totalBudget,
                'total_videos' => $totalVideos,
                'total_projects' => $inf->projects->count(),
                'cpm' => $cpm,
                'cpv' => $cpv,
                'roi_score' => $roi,
                'performance' => $this->getPerformanceLabel($cpm),
            ];
        })->toArray();
    }

    /**
     * Get per-project metrics for a specific influencer
     */
    public function getProjectMetrics(Influencer $influencer): array
    {
        return $influencer->projects()->with('videos')->get()->map(function (Project $project) {
            $totalViews = $project->totalViews();
            $budget = $project->budget;
            return [
                'id' => $project->id,
                'name' => $project->name,
                'type' => $project->type,
                'status' => $project->status,
                'budget' => $budget,
                'total_views' => $totalViews,
                'total_videos' => $project->totalVideos(),
                'cpm' => $this->calcCpm($budget, $totalViews),
                'cpv' => $this->calcCpv($budget, $totalViews),
                'roi_score' => $this->calcRoiScore($budget, $totalViews),
            ];
        })->toArray();
    }

    public function calcCpm(float $budget, int $views): float
    {
        if ($views === 0) return 0;
        return round(($budget / $views) * 1000, 2);
    }

    public function calcCpv(float $budget, int $views): float
    {
        if ($views === 0) return 0;
        return round($budget / $views, 4);
    }

    public function calcRoiScore(float $budget, int $views): float
    {
        if ($budget === 0) return 0;
        return round($views / $budget, 2);
    }

    /**
     * Performance label based on CPM benchmarks
     * Industry average CPM for influencer marketing: $5–$10
     */
    private function getPerformanceLabel(float $cpm): string
    {
        if ($cpm === 0.0) return 'No Data';
        if ($cpm < 3) return 'Excellent';
        if ($cpm < 6) return 'Good';
        if ($cpm < 10) return 'Average';
        return 'Below Average';
    }

    public function formatNumber(int $num): string
    {
        if ($num >= 1000000) return round($num / 1000000, 1) . 'M';
        if ($num >= 1000) return round($num / 1000, 1) . 'K';
        return (string) $num;
    }
}
