@extends('layouts.app')
@section('title', $influencer->name . ' — Creator Profile')
@section('page-title', $influencer->name)
@section('page-subtitle', ($influencer->handle ? '@'.$influencer->handle.' · ' : '') . ucfirst($influencer->platform) . ($influencer->niche ? ' · '.$influencer->niche : ''))

@section('header-actions')
    <a href="{{ route('influencers.index') }}" class="btn-secondary text-sm">
        <i class="fa fa-arrow-left mr-2"></i>Back
    </a>
    <button onclick="openEditCreatorModal()" class="btn-secondary text-sm">
        <i class="fa fa-pen mr-2"></i>Edit Creator
    </button>
    <button onclick="document.getElementById('addProjectModal').classList.remove('hidden')" class="btn-primary text-sm">
        <i class="fa fa-plus mr-2"></i>New Project/Folder
    </button>
@endsection

@section('content')
<div x-data="{ activeProject: null }">

    {{-- Creator Overview Metrics --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="metric-card">
            <span class="text-xs text-slate-400 font-medium">Total Spend</span>
            <p class="text-2xl font-bold text-slate-900">${{ number_format($influencer->totalBudget(), 0) }}</p>
        </div>
        <div class="metric-card">
            <span class="text-xs text-slate-400 font-medium">Total Views</span>
            @php $tv = $influencer->totalViews(); @endphp
            <p class="text-2xl font-bold text-slate-900">{{ $tv >= 1000000 ? round($tv/1000000,1).'M' : ($tv >= 1000 ? round($tv/1000,1).'K' : $tv) }}</p>
        </div>
        <div class="metric-card">
            <span class="text-xs text-slate-400 font-medium">Total Videos</span>
            <p class="text-2xl font-bold text-slate-900">{{ $influencer->totalVideos() }}</p>
        </div>
        <div class="metric-card bg-violet-50 border-violet-200">
            <span class="text-xs text-violet-500 font-medium">Overall CPM</span>
            <p class="text-2xl font-bold text-violet-700">${{ $influencer->cpm() }}</p>
        </div>
        <div class="metric-card bg-emerald-50 border-emerald-200">
            <span class="text-xs text-emerald-500 font-medium">Views per $</span>
            <p class="text-2xl font-bold text-emerald-700">{{ $influencer->roiScore() }}</p>
        </div>
    </div>

    {{-- Projects / Folders --}}
    @if($influencer->projects->isEmpty())
        <div class="card text-center py-16">
            <div class="w-14 h-14 bg-violet-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fa fa-folder text-violet-500 text-xl"></i>
            </div>
            <h3 class="font-bold text-slate-700 text-lg mb-2">No projects yet</h3>
            <p class="text-slate-400 mb-5">Create a project or folder to start adding videos and tracking budget.</p>
            <button onclick="document.getElementById('addProjectModal').classList.remove('hidden')" class="btn-primary">
                <i class="fa fa-plus mr-2"></i>Create First Project
            </button>
        </div>
    @else
        <div class="space-y-5">
            @foreach($influencer->projects as $project)
            @php
                $pViews = $project->totalViews();
                $pCpm = $project->cpm();
            @endphp
            <div class="card">
                {{-- Project Header --}}
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-violet-100 rounded-xl flex items-center justify-center">
                            <i class="fa fa-folder text-violet-600"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-bold text-slate-900">{{ $project->name }}</h3>
                                <span class="badge-{{ $project->status }}">{{ ucfirst($project->status) }}</span>
                                <span class="bg-slate-100 text-slate-500 text-xs px-2 py-0.5 rounded-full font-medium capitalize">{{ $project->type }}</span>
                            </div>
                            @if($project->description)
                                <p class="text-sm text-slate-400 mt-0.5">{{ $project->description }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="flex gap-2">
                        @if($project->drive_folder_url && $project->drive_folder_url !== '#')
                        <a href="{{ $project->drive_folder_url }}" target="_blank" class="btn-secondary text-xs py-1.5 px-3">
                            <i class="fab fa-google-drive mr-1"></i>Drive
                        </a>
                        @endif
                        <button
                            onclick="openEditProjectModal({{ $project->id }}, {{ json_encode($project) }})"
                            class="btn-secondary text-xs py-1.5 px-3"
                        ><i class="fa fa-pen"></i></button>
                        <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Delete project {{ $project->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger text-xs py-1.5 px-3"><i class="fa fa-trash"></i></button>
                        </form>
                    </div>
                </div>

                {{-- Project Metrics Row --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-4">
                    <div class="bg-slate-50 rounded-xl p-3">
                        <p class="text-xs text-slate-400 mb-1">Budget Paid</p>
                        <p class="font-bold text-slate-800">${{ number_format($project->budget, 0) }}</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-3">
                        <p class="text-xs text-slate-400 mb-1">Total Views</p>
                        <p class="font-bold text-slate-800">
                            {{ $pViews >= 1000000 ? round($pViews/1000000,1).'M' : ($pViews >= 1000 ? round($pViews/1000,1).'K' : $pViews) }}
                        </p>
                    </div>
                    <div class="bg-violet-50 rounded-xl p-3">
                        <p class="text-xs text-violet-400 mb-1">CPM</p>
                        <p class="font-bold text-violet-700">${{ $pCpm }}</p>
                    </div>
                    <div class="bg-emerald-50 rounded-xl p-3">
                        <p class="text-xs text-emerald-400 mb-1">Videos</p>
                        <p class="font-bold text-emerald-700">{{ $project->totalVideos() }}</p>
                    </div>
                </div>

                {{-- Videos List --}}
                @if($project->videos->isNotEmpty())
                <div class="border border-slate-100 rounded-xl overflow-hidden mb-4">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="text-left px-4 py-3 text-slate-500 font-semibold">Video</th>
                                <th class="text-right px-4 py-3 text-slate-500 font-semibold">Views</th>
                                <th class="text-right px-4 py-3 text-slate-500 font-semibold hidden sm:table-cell">Likes</th>
                                <th class="text-right px-4 py-3 text-slate-500 font-semibold hidden md:table-cell">Date</th>
                                <th class="text-right px-4 py-3 text-slate-500 font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($project->videos as $video)
                            <tr class="hover:bg-slate-50 group" id="video-row-{{ $video->id }}">
                                <td class="px-4 py-3">
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $video->title }}</p>
                                        @if($video->drive_file_name)
                                            <p class="text-xs text-blue-500 mt-0.5">
                                                <i class="fab fa-google-drive mr-1"></i>
                                                @if($video->drive_file_url && $video->drive_file_url !== '#')
                                                    <a href="{{ $video->drive_file_url }}" target="_blank" class="hover:underline">{{ $video->drive_file_name }}</a>
                                                @else
                                                    {{ $video->drive_file_name }}
                                                @endif
                                            </p>
                                        @endif
                                        @if($video->platform_url)
                                            <a href="{{ $video->platform_url }}" target="_blank" class="text-xs text-violet-500 hover:underline mt-0.5 inline-block">
                                                <i class="fa fa-external-link-alt mr-1"></i>View Post
                                            </a>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right font-semibold text-slate-800">{{ $video->formattedViews() }}</td>
                                <td class="px-4 py-3 text-right text-slate-500 hidden sm:table-cell">
                                    {{ $video->likes > 0 ? $video->formattedViews() : '—' }}
                                    @php $l = $video->likes; echo $l >= 1000000 ? round($l/1000000,1).'M' : ($l >= 1000 ? round($l/1000,1).'K' : ($l > 0 ? $l : '—')); @endphp
                                </td>
                                <td class="px-4 py-3 text-right text-slate-400 text-xs hidden md:table-cell">
                                    {{ $video->published_at ? $video->published_at->format('M d, Y') : $video->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex justify-end gap-1">
                                        <button onclick="openEditVideoModal({{ $video->id }}, {{ json_encode($video) }})" class="text-slate-400 hover:text-violet-600 p-1.5 rounded-lg hover:bg-violet-50 transition-colors">
                                            <i class="fa fa-pen text-xs"></i>
                                        </button>
                                        <form method="POST" action="{{ route('videos.destroy', $video) }}" onsubmit="return confirm('Delete this video?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-slate-400 hover:text-red-500 p-1.5 rounded-lg hover:bg-red-50 transition-colors">
                                                <i class="fa fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

                {{-- Add Video Button --}}
                <button
                    onclick="openAddVideoModal({{ $project->id }}, '{{ $project->name }}')"
                    class="w-full border-2 border-dashed border-slate-200 hover:border-violet-400 hover:bg-violet-50 text-slate-400 hover:text-violet-600 rounded-xl py-3 text-sm font-semibold transition-all"
                >
                    <i class="fa fa-plus mr-2"></i>Add Video to this Project
                </button>
            </div>
            @endforeach
        </div>
    @endif

    {{-- ===== MODALS ===== --}}

    {{-- Add Project Modal --}}
    <div id="addProjectModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-40 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
                <h2 class="font-bold text-slate-900 text-lg"><i class="fa fa-folder-plus mr-2 text-violet-600"></i>New Project / Folder</h2>
                <button onclick="document.getElementById('addProjectModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <i class="fa fa-times text-xl"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('projects.store', $influencer) }}" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="label">Project / Folder Name *</label>
                    <input type="text" name="name" class="input" placeholder="e.g. January Campaign 2025" required />
                </div>
                <div>
                    <label class="label">Description</label>
                    <textarea name="description" class="input" rows="2" placeholder="What is this project about?"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="label">Budget Paid ($) *</label>
                        <input type="number" name="budget" class="input" placeholder="0.00" step="0.01" min="0" required />
                    </div>
                    <div>
                        <label class="label">Type</label>
                        <select name="type" class="input">
                            <option value="project">One-Time Project</option>
                            <option value="monthly">Monthly</option>
                        </select>
                    </div>
                    <div>
                        <label class="label">Start Date</label>
                        <input type="date" name="start_date" class="input" />
                    </div>
                    <div>
                        <label class="label">End Date</label>
                        <input type="date" name="end_date" class="input" />
                    </div>
                    <div class="col-span-2">
                        <label class="label">Status</label>
                        <select name="status" class="input">
                            <option value="active">Active</option>
                            <option value="completed">Completed</option>
                            <option value="paused">Paused</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn-primary flex-1"><i class="fa fa-folder-plus mr-2"></i>Create Project</button>
                    <button type="button" onclick="document.getElementById('addProjectModal').classList.add('hidden')" class="btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Project Modal --}}
    <div id="editProjectModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-40 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
                <h2 class="font-bold text-slate-900 text-lg">Edit Project</h2>
                <button onclick="document.getElementById('editProjectModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <i class="fa fa-times text-xl"></i>
                </button>
            </div>
            <form id="editProjectForm" method="POST" class="p-6 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="label">Project Name *</label>
                    <input type="text" name="name" id="ep_name" class="input" required />
                </div>
                <div>
                    <label class="label">Description</label>
                    <textarea name="description" id="ep_desc" class="input" rows="2"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="label">Budget ($)</label>
                        <input type="number" name="budget" id="ep_budget" class="input" step="0.01" min="0" />
                    </div>
                    <div>
                        <label class="label">Type</label>
                        <select name="type" id="ep_type" class="input">
                            <option value="project">One-Time Project</option>
                            <option value="monthly">Monthly</option>
                        </select>
                    </div>
                    <div>
                        <label class="label">Start Date</label>
                        <input type="date" name="start_date" id="ep_start" class="input" />
                    </div>
                    <div>
                        <label class="label">End Date</label>
                        <input type="date" name="end_date" id="ep_end" class="input" />
                    </div>
                    <div class="col-span-2">
                        <label class="label">Status</label>
                        <select name="status" id="ep_status" class="input">
                            <option value="active">Active</option>
                            <option value="completed">Completed</option>
                            <option value="paused">Paused</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn-primary flex-1"><i class="fa fa-save mr-2"></i>Save Changes</button>
                    <button type="button" onclick="document.getElementById('editProjectModal').classList.add('hidden')" class="btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Add Video Modal --}}
    <div id="addVideoModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-40 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
                <div>
                    <h2 class="font-bold text-slate-900 text-lg"><i class="fa fa-video mr-2 text-blue-500"></i>Add Video</h2>
                    <p id="addVideoSubtitle" class="text-sm text-slate-400 mt-0.5"></p>
                </div>
                <button onclick="document.getElementById('addVideoModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <i class="fa fa-times text-xl"></i>
                </button>
            </div>
            <form id="addVideoForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="label">Video Title *</label>
                    <input type="text" name="title" class="input" placeholder="e.g. Brand Review Reel" required />
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="label">Views</label>
                        <input type="number" name="views" class="input" placeholder="0" min="0" />
                    </div>
                    <div>
                        <label class="label">Likes</label>
                        <input type="number" name="likes" class="input" placeholder="0" min="0" />
                    </div>
                    <div>
                        <label class="label">Comments</label>
                        <input type="number" name="comments" class="input" placeholder="0" min="0" />
                    </div>
                    <div>
                        <label class="label">Shares</label>
                        <input type="number" name="shares" class="input" placeholder="0" min="0" />
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="label">Platform</label>
                        <select name="platform" class="input">
                            <option value="">Select...</option>
                            <option value="instagram">Instagram</option>
                            <option value="tiktok">TikTok</option>
                            <option value="youtube">YouTube</option>
                            <option value="twitter">Twitter/X</option>
                        </select>
                    </div>
                    <div>
                        <label class="label">Published Date</label>
                        <input type="date" name="published_at" class="input" />
                    </div>
                </div>
                <div>
                    <label class="label">Post URL</label>
                    <input type="url" name="platform_url" class="input" placeholder="https://..." />
                </div>
                <div>
                    <label class="label">Upload Video File <span class="text-slate-400 font-normal">(optional – uploads to Drive)</span></label>
                    <input type="file" name="video_file" accept="video/*" class="input text-sm py-2" />
                    <p class="text-xs text-slate-400 mt-1"><i class="fab fa-google-drive mr-1 text-blue-400"></i>File will be saved to Drive: <em>CreatorName / ProjectName / YYYY-MM-DD_VideoTitle</em></p>
                </div>
                <div>
                    <label class="label">Notes</label>
                    <textarea name="notes" class="input" rows="2" placeholder="Any notes about this video..."></textarea>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn-primary flex-1" id="addVideoBtn">
                        <i class="fa fa-upload mr-2"></i>Add Video
                    </button>
                    <button type="button" onclick="document.getElementById('addVideoModal').classList.add('hidden')" class="btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Video Modal --}}
    <div id="editVideoModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-40 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
                <h2 class="font-bold text-slate-900 text-lg">Edit Video</h2>
                <button onclick="document.getElementById('editVideoModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <i class="fa fa-times text-xl"></i>
                </button>
            </div>
            <form id="editVideoForm" method="POST" class="p-6 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="label">Video Title *</label>
                    <input type="text" name="title" id="ev_title" class="input" required />
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="label">Views</label>
                        <input type="number" name="views" id="ev_views" class="input" min="0" />
                    </div>
                    <div>
                        <label class="label">Likes</label>
                        <input type="number" name="likes" id="ev_likes" class="input" min="0" />
                    </div>
                    <div>
                        <label class="label">Comments</label>
                        <input type="number" name="comments" id="ev_comments" class="input" min="0" />
                    </div>
                    <div>
                        <label class="label">Shares</label>
                        <input type="number" name="shares" id="ev_shares" class="input" min="0" />
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="label">Platform</label>
                        <select name="platform" id="ev_platform" class="input">
                            <option value="">Select...</option>
                            <option value="instagram">Instagram</option>
                            <option value="tiktok">TikTok</option>
                            <option value="youtube">YouTube</option>
                            <option value="twitter">Twitter/X</option>
                        </select>
                    </div>
                    <div>
                        <label class="label">Published Date</label>
                        <input type="date" name="published_at" id="ev_published_at" class="input" />
                    </div>
                </div>
                <div>
                    <label class="label">Post URL</label>
                    <input type="url" name="platform_url" id="ev_platform_url" class="input" placeholder="https://..." />
                </div>
                <div>
                    <label class="label">Description</label>
                    <textarea name="description" id="ev_description" class="input" rows="2"></textarea>
                </div>
                <div>
                    <label class="label">Notes</label>
                    <textarea name="notes" id="ev_notes" class="input" rows="2"></textarea>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn-primary flex-1"><i class="fa fa-save mr-2"></i>Save Changes</button>
                    <button type="button" onclick="document.getElementById('editVideoModal').classList.add('hidden')" class="btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Creator Modal --}}
    <div id="editCreatorModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-40 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
                <h2 class="font-bold text-slate-900 text-lg">Edit Creator Info</h2>
                <button onclick="document.getElementById('editCreatorModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <i class="fa fa-times text-xl"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('influencers.update', $influencer) }}" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="label">Full Name *</label>
                        <input type="text" name="name" class="input" value="{{ $influencer->name }}" required />
                    </div>
                    <div>
                        <label class="label">Handle</label>
                        <input type="text" name="handle" class="input" value="{{ $influencer->handle }}" />
                    </div>
                    <div>
                        <label class="label">Platform</label>
                        <select name="platform" class="input">
                            @foreach(['instagram','tiktok','youtube','twitter','facebook','other'] as $p)
                                <option value="{{ $p }}" {{ $influencer->platform === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label">Niche</label>
                        <input type="text" name="niche" class="input" value="{{ $influencer->niche }}" />
                    </div>
                    <div>
                        <label class="label">Status</label>
                        <select name="status" class="input">
                            @foreach(['active','paused','inactive'] as $s)
                                <option value="{{ $s }}" {{ $influencer->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label">Email</label>
                        <input type="email" name="email" class="input" value="{{ $influencer->email }}" />
                    </div>
                    <div>
                        <label class="label">Phone</label>
                        <input type="text" name="phone" class="input" value="{{ $influencer->phone }}" />
                    </div>
                    <div class="col-span-2">
                        <label class="label">New Avatar</label>
                        <input type="file" name="avatar" accept="image/*" class="input text-sm py-2" />
                    </div>
                    <div class="col-span-2">
                        <label class="label">Notes</label>
                        <textarea name="notes" class="input" rows="3">{{ $influencer->notes }}</textarea>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="btn-primary flex-1"><i class="fa fa-save mr-2"></i>Save</button>
                    <button type="button" onclick="document.getElementById('editCreatorModal').classList.add('hidden')" class="btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function openEditCreatorModal() {
    document.getElementById('editCreatorModal').classList.remove('hidden');
}

function openAddVideoModal(projectId, projectName) {
    document.getElementById('addVideoForm').action = `/projects/${projectId}/videos`;
    document.getElementById('addVideoSubtitle').textContent = `Project: ${projectName}`;
    document.getElementById('addVideoModal').classList.remove('hidden');
}

function openEditProjectModal(id, data) {
    document.getElementById('editProjectForm').action = `/projects/${id}`;
    document.getElementById('ep_name').value = data.name || '';
    document.getElementById('ep_desc').value = data.description || '';
    document.getElementById('ep_budget').value = data.budget || 0;
    document.getElementById('ep_type').value = data.type || 'project';
    document.getElementById('ep_start').value = data.start_date ? data.start_date.substring(0,10) : '';
    document.getElementById('ep_end').value = data.end_date ? data.end_date.substring(0,10) : '';
    document.getElementById('ep_status').value = data.status || 'active';
    document.getElementById('editProjectModal').classList.remove('hidden');
}

function openEditVideoModal(id, data) {
    document.getElementById('editVideoForm').action = `/videos/${id}`;
    document.getElementById('ev_title').value = data.title || '';
    document.getElementById('ev_views').value = data.views || 0;
    document.getElementById('ev_likes').value = data.likes || 0;
    document.getElementById('ev_comments').value = data.comments || 0;
    document.getElementById('ev_shares').value = data.shares || 0;
    document.getElementById('ev_platform').value = data.platform || '';
    document.getElementById('ev_platform_url').value = data.platform_url || '';
    document.getElementById('ev_published_at').value = data.published_at ? data.published_at.substring(0,10) : '';
    document.getElementById('ev_description').value = data.description || '';
    document.getElementById('ev_notes').value = data.notes || '';
    document.getElementById('editVideoModal').classList.remove('hidden');
}

// Show uploading state when video form submitted
document.getElementById('addVideoForm').addEventListener('submit', function() {
    const btn = document.getElementById('addVideoBtn');
    const fileInput = this.querySelector('[name="video_file"]');
    if (fileInput.files.length > 0) {
        btn.innerHTML = '<i class="fa fa-spinner fa-spin mr-2"></i>Uploading to Drive...';
        btn.disabled = true;
    }
});
</script>
@endpush
