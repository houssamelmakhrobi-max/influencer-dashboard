@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Overview of all your influencer campaigns')

@section('header-actions')
    <a href="{{ route('influencers.index') }}" class="btn-primary text-sm">
        <i class="fa fa-plus mr-2"></i>Add Creator
    </a>
@endsection

@section('content')
<div class="space-y-8">

    {{-- KPI Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="metric-card">
            <div class="flex items-center justify-between">
                <span class="text-slate-500 text-sm font-medium">Total Creators</span>
                <div class="w-9 h-9 bg-violet-100 rounded-xl flex items-center justify-center">
                    <i class="fa fa-users text-violet-600 text-sm"></i>
                </div>
            </div>
            <p class="text-3xl font-bold text-slate-900">{{ $metrics['total_influencers'] }}</p>
            <p class="text-xs text-emerald-600 font-medium">{{ $metrics['active_influencers'] }} active</p>
        </div>

        <div class="metric-card">
            <div class="flex items-center justify-between">
                <span class="text-slate-500 text-sm font-medium">Total Videos</span>
                <div class="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fa fa-video text-blue-600 text-sm"></i>
                </div>
            </div>
            <p class="text-3xl font-bold text-slate-900">{{ $metrics['total_videos'] }}</p>
            <p class="text-xs text-slate-400 font-medium">across {{ $metrics['total_projects'] }} projects</p>
        </div>

        <div class="metric-card">
            <div class="flex items-center justify-between">
                <span class="text-slate-500 text-sm font-medium">Total Views</span>
                <div class="w-9 h-9 bg-emerald-100 rounded-xl flex items-center justify-center">
                    <i class="fa fa-eye text-emerald-600 text-sm"></i>
                </div>
            </div>
            <p class="text-3xl font-bold text-slate-900">
                @php
                    $v = $metrics['total_views'];
                    echo $v >= 1000000 ? round($v/1000000,1).'M' : ($v >= 1000 ? round($v/1000,1).'K' : $v);
                @endphp
            </p>
            <p class="text-xs text-slate-400 font-medium">total impressions</p>
        </div>

        <div class="metric-card">
            <div class="flex items-center justify-between">
                <span class="text-slate-500 text-sm font-medium">Total Spend</span>
                <div class="w-9 h-9 bg-amber-100 rounded-xl flex items-center justify-center">
                    <i class="fa fa-dollar-sign text-amber-600 text-sm"></i>
                </div>
            </div>
            <p class="text-3xl font-bold text-slate-900">${{ number_format($metrics['total_budget'], 0) }}</p>
            <p class="text-xs text-slate-400 font-medium">CPM: ${{ $metrics['overall_cpm'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Top Creators --}}
        <div class="lg:col-span-2 card">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-bold text-slate-900 text-lg">Top Creators by Views</h2>
                <a href="{{ route('metrics.index') }}" class="text-violet-600 text-sm font-semibold hover:underline">View All Metrics →</a>
            </div>

            @if($topInfluencers->isEmpty())
                <div class="text-center py-12 text-slate-400">
                    <i class="fa fa-users text-4xl mb-3 opacity-40"></i>
                    <p class="font-medium">No creators yet</p>
                    <a href="{{ route('influencers.index') }}" class="text-violet-600 text-sm mt-2 inline-block">Add your first creator →</a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($topInfluencers as $inf)
                    @php
                        $views = $inf->totalViews();
                        $budget = $inf->totalBudget();
                        $cpm = $inf->cpm();
                        $maxViews = $topInfluencers->max(fn($i) => $i->totalViews());
                        $pct = $maxViews > 0 ? ($views / $maxViews) * 100 : 0;
                    @endphp
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-violet-100 flex items-center justify-center flex-shrink-0 overflow-hidden">
                            @if($inf->avatar)
                                <img src="{{ Storage::url($inf->avatar) }}" class="w-full h-full object-cover" />
                            @else
                                <span class="text-violet-700 font-bold text-sm">{{ strtoupper(substr($inf->name, 0, 2)) }}</span>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between mb-1">
                                <a href="{{ route('influencers.show', $inf) }}" class="font-semibold text-slate-800 hover:text-violet-600 truncate text-sm">{{ $inf->name }}</a>
                                <span class="text-slate-500 text-xs flex-shrink-0 ml-2">
                                    {{ $views >= 1000000 ? round($views/1000000,1).'M' : ($views >= 1000 ? round($views/1000,1).'K' : $views) }} views
                                </span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-violet-500 h-2 rounded-full transition-all" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="text-xs font-bold text-slate-700">${{ $cpm }}</p>
                            <p class="text-xs text-slate-400">CPM</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Recent Activity --}}
        <div class="card">
            <h2 class="font-bold text-slate-900 text-lg mb-5">Recent Videos</h2>
            @if($recentVideos->isEmpty())
                <div class="text-center py-8 text-slate-400">
                    <i class="fa fa-video text-3xl mb-2 opacity-40"></i>
                    <p class="text-sm">No videos uploaded yet</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($recentVideos as $video)
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fa fa-video text-blue-600 text-xs"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-slate-800 text-sm truncate">{{ $video->title }}</p>
                            <p class="text-xs text-slate-400">
                                {{ $video->influencer->name }} · {{ $video->created_at->diffForHumans() }}
                            </p>
                            @if($video->views > 0)
                            <p class="text-xs text-emerald-600 font-medium mt-0.5">
                                <i class="fa fa-eye mr-1"></i>{{ $video->formattedViews() }} views
                            </p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
