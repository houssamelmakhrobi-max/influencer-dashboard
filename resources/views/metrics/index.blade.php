@extends('layouts.app')
@section('title', 'Metrics Board')
@section('page-title', 'Metrics Board')
@section('page-subtitle', 'ROI, CPM & performance overview for all creators')

@section('content')
<div x-data="metricsBoard()" x-init="init()">

    {{-- Summary Row --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="metric-card">
            <span class="text-xs text-slate-400 font-medium">Total Spend</span>
            <p class="text-2xl font-bold text-slate-900">${{ number_format($dashboardMetrics['total_budget'], 0) }}</p>
            <p class="text-xs text-slate-400">across all creators</p>
        </div>
        <div class="metric-card">
            <span class="text-xs text-slate-400 font-medium">Total Views</span>
            @php $tv = $dashboardMetrics['total_views']; @endphp
            <p class="text-2xl font-bold text-slate-900">
                {{ $tv >= 1000000 ? round($tv/1000000,1).'M' : ($tv >= 1000 ? round($tv/1000,1).'K' : $tv) }}
            </p>
            <p class="text-xs text-slate-400">total impressions</p>
        </div>
        <div class="metric-card bg-violet-50 border-violet-200">
            <span class="text-xs text-violet-400 font-medium">Average CPM</span>
            <p class="text-2xl font-bold text-violet-700">${{ $dashboardMetrics['overall_cpm'] }}</p>
            <p class="text-xs text-violet-400">cost per 1,000 views</p>
        </div>
        <div class="metric-card bg-emerald-50 border-emerald-200">
            <span class="text-xs text-emerald-400 font-medium">Average CPV</span>
            <p class="text-2xl font-bold text-emerald-700">${{ $dashboardMetrics['overall_cpv'] }}</p>
            <p class="text-xs text-emerald-400">cost per view</p>
        </div>
    </div>

    {{-- Filter & Sort --}}
    <div class="card mb-6">
        <div class="flex flex-wrap items-center gap-4">
            <div class="flex-1 min-w-48">
                <input
                    type="text"
                    x-model="search"
                    placeholder="Search creator..."
                    class="input text-sm"
                />
            </div>
            <div class="flex items-center gap-2">
                <label class="text-sm text-slate-500 font-medium whitespace-nowrap">Sort by:</label>
                <select x-model="sortBy" class="input text-sm w-auto">
                    <option value="total_views">Total Views</option>
                    <option value="cpm">CPM (lowest)</option>
                    <option value="total_budget">Spend</option>
                    <option value="total_videos">Videos</option>
                    <option value="roi_score">ROI Score</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-sm text-slate-500 font-medium">Platform:</span>
                <select x-model="filterPlatform" class="input text-sm w-auto">
                    <option value="">All Platforms</option>
                    <option value="instagram">Instagram</option>
                    <option value="tiktok">TikTok</option>
                    <option value="youtube">YouTube</option>
                    <option value="twitter">Twitter/X</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Metrics Table --}}
    <div class="card overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="text-left px-4 py-3 text-slate-500 font-semibold">Creator</th>
                    <th class="text-right px-4 py-3 text-slate-500 font-semibold">Videos</th>
                    <th class="text-right px-4 py-3 text-slate-500 font-semibold">Total Views</th>
                    <th class="text-right px-4 py-3 text-slate-500 font-semibold">Spend</th>
                    <th class="text-right px-4 py-3 text-slate-500 font-semibold">CPM</th>
                    <th class="text-right px-4 py-3 text-slate-500 font-semibold">CPV</th>
                    <th class="text-right px-4 py-3 text-slate-500 font-semibold">ROI Score</th>
                    <th class="text-right px-4 py-3 text-slate-500 font-semibold">Performance</th>
                </tr>
            </thead>
            <tbody>
                <template x-if="filtered.length === 0">
                    <tr>
                        <td colspan="8" class="text-center py-12 text-slate-400">
                            <i class="fa fa-search text-3xl mb-3 block opacity-40"></i>
                            No creators found.
                        </td>
                    </tr>
                </template>
                <template x-for="inf in filtered" :key="inf.id">
                    <tr class="border-b border-slate-50 hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-4">
                            <a :href="`/influencers/${inf.id}`" class="flex items-center gap-3 group">
                                <div class="w-9 h-9 rounded-xl bg-violet-100 flex items-center justify-center flex-shrink-0">
                                    <span class="text-violet-700 font-bold text-xs" x-text="inf.name.substring(0,2).toUpperCase()"></span>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800 group-hover:text-violet-600 transition-colors" x-text="inf.name"></p>
                                    <p class="text-xs text-slate-400 capitalize" x-text="(inf.handle ? '@'+inf.handle+' · ' : '') + inf.platform"></p>
                                </div>
                            </a>
                        </td>
                        <td class="px-4 py-4 text-right font-semibold text-slate-700" x-text="inf.total_videos"></td>
                        <td class="px-4 py-4 text-right font-semibold text-slate-700" x-text="fmtNum(inf.total_views)"></td>
                        <td class="px-4 py-4 text-right text-slate-700" x-text="'$' + inf.total_budget.toLocaleString()"></td>
                        <td class="px-4 py-4 text-right">
                            <span class="font-bold" :class="inf.cpm === 0 ? 'text-slate-400' : inf.cpm < 6 ? 'text-emerald-600' : inf.cpm < 10 ? 'text-amber-600' : 'text-red-500'" x-text="inf.cpm > 0 ? '$'+inf.cpm : '—'"></span>
                        </td>
                        <td class="px-4 py-4 text-right text-slate-500" x-text="inf.cpv > 0 ? '$'+inf.cpv : '—'"></td>
                        <td class="px-4 py-4 text-right">
                            <span class="font-bold text-slate-700" x-text="inf.roi_score > 0 ? inf.roi_score : '—'"></span>
                        </td>
                        <td class="px-4 py-4 text-right">
                            <span
                                class="text-xs font-bold px-2.5 py-1 rounded-full"
                                :class="{
                                    'bg-emerald-100 text-emerald-700': inf.performance === 'Excellent',
                                    'bg-blue-100 text-blue-700': inf.performance === 'Good',
                                    'bg-amber-100 text-amber-700': inf.performance === 'Average',
                                    'bg-red-100 text-red-700': inf.performance === 'Below Average',
                                    'bg-slate-100 text-slate-500': inf.performance === 'No Data',
                                }"
                                x-text="inf.performance"
                            ></span>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    {{-- Chart --}}
    @if(count($influencerMetrics) > 0)
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        <div class="card">
            <h3 class="font-bold text-slate-900 mb-4">Views by Creator</h3>
            <canvas id="viewsChart" height="200"></canvas>
        </div>
        <div class="card">
            <h3 class="font-bold text-slate-900 mb-4">CPM Comparison</h3>
            <canvas id="cpmChart" height="200"></canvas>
        </div>
    </div>
    @endif

</div>

@push('scripts')
<script>
const metricsData = @json($influencerMetrics);

function metricsBoard() {
    return {
        all: metricsData,
        search: '',
        sortBy: 'total_views',
        filterPlatform: '',
        get filtered() {
            let data = [...this.all];
            if (this.search) {
                const q = this.search.toLowerCase();
                data = data.filter(i => i.name.toLowerCase().includes(q) || (i.handle && i.handle.toLowerCase().includes(q)));
            }
            if (this.filterPlatform) {
                data = data.filter(i => i.platform === this.filterPlatform);
            }
            data.sort((a, b) => {
                if (this.sortBy === 'cpm') return a.cpm - b.cpm;
                return (b[this.sortBy] || 0) - (a[this.sortBy] || 0);
            });
            return data;
        },
        init() {},
    };
}

function fmtNum(n) {
    if (n >= 1000000) return (n/1000000).toFixed(1) + 'M';
    if (n >= 1000) return (n/1000).toFixed(1) + 'K';
    return n.toString();
}

@if(count($influencerMetrics) > 0)
const chartData = metricsData.filter(i => i.total_views > 0 || i.total_budget > 0).slice(0, 10);
const labels = chartData.map(i => i.name.split(' ')[0]);

// Views chart
new Chart(document.getElementById('viewsChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            label: 'Total Views',
            data: chartData.map(i => i.total_views),
            backgroundColor: 'rgba(124,58,237,0.7)',
            borderRadius: 8,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
            x: { grid: { display: false } }
        }
    }
});

// CPM chart
new Chart(document.getElementById('cpmChart'), {
    type: 'bar',
    data: {
        labels: chartData.filter(i => i.cpm > 0).map(i => i.name.split(' ')[0]),
        datasets: [{
            label: 'CPM ($)',
            data: chartData.filter(i => i.cpm > 0).map(i => i.cpm),
            backgroundColor: chartData.filter(i => i.cpm > 0).map(i =>
                i.cpm < 3 ? 'rgba(16,185,129,0.7)' :
                i.cpm < 6 ? 'rgba(59,130,246,0.7)' :
                i.cpm < 10 ? 'rgba(245,158,11,0.7)' :
                'rgba(239,68,68,0.7)'
            ),
            borderRadius: 8,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
            x: { grid: { display: false } }
        }
    }
});
@endif
</script>
@endpush
@endsection
