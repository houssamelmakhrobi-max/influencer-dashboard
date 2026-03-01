<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Influencer Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        [x-cloak] { display: none !important; }
        .sidebar-link { @apply flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-white/10 transition-all duration-200 font-medium; }
        .sidebar-link.active { @apply text-white bg-violet-600; }
        .card { @apply bg-white rounded-2xl shadow-sm border border-slate-100 p-6; }
        .btn-primary { @apply bg-violet-600 hover:bg-violet-700 text-white font-semibold px-5 py-2.5 rounded-xl transition-all duration-200; }
        .btn-secondary { @apply bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-5 py-2.5 rounded-xl transition-all duration-200; }
        .btn-danger { @apply bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2 rounded-xl transition-all duration-200; }
        .input { @apply w-full border border-slate-200 rounded-xl px-4 py-2.5 text-slate-800 focus:outline-none focus:ring-2 focus:ring-violet-400 focus:border-transparent transition-all; }
        .label { @apply block text-sm font-semibold text-slate-600 mb-1; }
        .badge-active { @apply bg-emerald-100 text-emerald-700 text-xs font-bold px-2.5 py-1 rounded-full; }
        .badge-paused { @apply bg-amber-100 text-amber-700 text-xs font-bold px-2.5 py-1 rounded-full; }
        .badge-inactive { @apply bg-red-100 text-red-700 text-xs font-bold px-2.5 py-1 rounded-full; }
        .badge-completed { @apply bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full; }
        .metric-card { @apply bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex flex-col gap-2; }
        .toast { @apply fixed top-6 right-6 z-50 max-w-sm w-full; }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        violet: { 50:'#f5f3ff',100:'#ede9fe',200:'#ddd6fe',300:'#c4b5fd',400:'#a78bfa',500:'#8b5cf6',600:'#7c3aed',700:'#6d28d9',800:'#5b21b6',900:'#4c1d95' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800" x-data="{ sidebarOpen: true }">

{{-- Toast Notification --}}
<div
    id="toast-container"
    x-data="toastManager()"
    x-init="init()"
    class="fixed top-6 right-6 z-50 flex flex-col gap-3 pointer-events-none"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="toast.visible"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-x-8"
            x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0 translate-x-8"
            class="pointer-events-auto flex items-start gap-3 bg-white rounded-2xl shadow-xl border border-slate-100 px-5 py-4 min-w-72 max-w-sm"
        >
            <div class="mt-0.5">
                <div x-show="toast.type === 'success'" class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center">
                    <i class="fa fa-check text-emerald-600 text-sm"></i>
                </div>
                <div x-show="toast.type === 'error'" class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fa fa-times text-red-600 text-sm"></i>
                </div>
                <div x-show="toast.type === 'drive'" class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fab fa-google-drive text-blue-600 text-sm"></i>
                </div>
            </div>
            <div class="flex-1">
                <p class="font-bold text-slate-800 text-sm" x-text="toast.title"></p>
                <p class="text-slate-500 text-xs mt-0.5" x-text="toast.message"></p>
            </div>
            <button @click="remove(toast.id)" class="text-slate-400 hover:text-slate-600 mt-0.5">
                <i class="fa fa-times text-xs"></i>
            </button>
        </div>
    </template>
</div>

<div class="flex h-screen overflow-hidden">
    {{-- Sidebar --}}
    <aside
        :class="sidebarOpen ? 'w-64' : 'w-20'"
        class="bg-slate-900 flex flex-col transition-all duration-300 flex-shrink-0"
    >
        <div class="flex items-center gap-3 px-5 py-6 border-b border-white/10">
            <div class="w-9 h-9 bg-violet-600 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fa fa-star text-white text-sm"></i>
            </div>
            <span x-show="sidebarOpen" x-cloak class="text-white font-bold text-lg tracking-tight">InfluDB</span>
        </div>

        <nav class="flex flex-col gap-1 p-3 flex-1 mt-2">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa fa-chart-pie w-5 text-center"></i>
                <span x-show="sidebarOpen" x-cloak>Dashboard</span>
            </a>
            <a href="{{ route('influencers.index') }}" class="sidebar-link {{ request()->routeIs('influencers.*') ? 'active' : '' }}">
                <i class="fa fa-users w-5 text-center"></i>
                <span x-show="sidebarOpen" x-cloak>Creators</span>
            </a>
            <a href="{{ route('metrics.index') }}" class="sidebar-link {{ request()->routeIs('metrics.*') ? 'active' : '' }}">
                <i class="fa fa-chart-bar w-5 text-center"></i>
                <span x-show="sidebarOpen" x-cloak>Metrics Board</span>
            </a>
        </nav>

        <div class="p-3 border-t border-white/10">
            <button @click="sidebarOpen = !sidebarOpen" class="sidebar-link w-full justify-center">
                <i :class="sidebarOpen ? 'fa-chevron-left' : 'fa-chevron-right'" class="fa"></i>
                <span x-show="sidebarOpen" x-cloak>Collapse</span>
            </button>
        </div>
    </aside>

    {{-- Main content --}}
    <main class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white border-b border-slate-100 px-8 py-4 flex items-center justify-between flex-shrink-0">
            <div>
                <h1 class="text-xl font-bold text-slate-900">@yield('page-title', 'Dashboard')</h1>
                <p class="text-sm text-slate-500 mt-0.5">@yield('page-subtitle', '')</p>
            </div>
            <div class="flex items-center gap-3">
                @yield('header-actions')
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8">
            {{-- Flash success --}}
            @if(session('success'))
                <script>
                    document.addEventListener('alpine:init', () => {
                        window.dispatchEvent(new CustomEvent('show-toast', {
                            detail: { type: 'success', title: 'Done!', message: @json(session('success')) }
                        }));
                    });
                </script>
            @endif

            {{-- Video added to drive --}}
            @if(session('video_added'))
                <script>
                    document.addEventListener('alpine:init', () => {
                        window.dispatchEvent(new CustomEvent('show-toast', {
                            detail: {
                                type: {{ session('drive_success') ? "'drive'" : "'success'" }},
                                title: '{{ session('drive_success') ? "✓ Video Added to Drive!" : "✓ Video Added!" }}',
                                message: @json(session('video_added'))
                            }
                        }));
                    });
                </script>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<script>
function toastManager() {
    return {
        toasts: [],
        nextId: 0,
        init() {
            window.addEventListener('show-toast', (e) => {
                this.add(e.detail.type, e.detail.title, e.detail.message);
            });
        },
        add(type, title, message) {
            const id = this.nextId++;
            this.toasts.push({ id, type, title, message, visible: true });
            setTimeout(() => this.remove(id), 5000);
        },
        remove(id) {
            const toast = this.toasts.find(t => t.id === id);
            if (toast) toast.visible = false;
            setTimeout(() => {
                this.toasts = this.toasts.filter(t => t.id !== id);
            }, 300);
        }
    };
}

// Global helper to show toast from JS
function showToast(type, title, message) {
    window.dispatchEvent(new CustomEvent('show-toast', { detail: { type, title, message } }));
}

// Format big numbers
function fmtNum(n) {
    if (n >= 1000000) return (n/1000000).toFixed(1) + 'M';
    if (n >= 1000) return (n/1000).toFixed(1) + 'K';
    return n.toString();
}
</script>
@stack('scripts')
</body>
</html>
