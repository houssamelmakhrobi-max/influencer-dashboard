<?php

namespace App\Http\Controllers;

use App\Services\MetricsService;

class MetricsController extends Controller
{
    public function __construct(private MetricsService $metrics) {}

    public function index()
    {
        $influencerMetrics = $this->metrics->getInfluencerMetrics();
        $dashboardMetrics = $this->metrics->getDashboardMetrics();

        return view('metrics.index', compact('influencerMetrics', 'dashboardMetrics'));
    }
}
