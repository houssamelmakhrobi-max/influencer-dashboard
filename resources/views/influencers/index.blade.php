@extends('layouts.app')
@section('title', 'Creators')
@section('page-title', 'Creators')
@section('page-subtitle', 'Manage your influencers & UGC creators')

@section('header-actions')
    <button onclick="document.getElementById('addInfluencerModal').classList.remove('hidden')" class="btn-primary text-sm">
        <i class="fa fa-plus mr-2"></i>Add Creator
    </button>
@endsection

@section('content')
<div x-data="{}">

    {{-- Influencer Grid --}}
    @if($influencers->isEmpty())
        <div class="card text-center py-20">
            <div class="w-16 h-16 bg-violet-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fa fa-users text-violet-500 text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-700 mb-2">No creators yet</h3>
            <p class="text-slate-400 mb-6">Add your first influencer or UGC creator to start tracking campaigns.</p>
            <button onclick="document.getElementById('addInfluencerModal').classList.remove('hidden')" class="btn-primary">
                <i class="fa fa-plus mr-2"></i>Add First Creator
            </button>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($influencers as $inf)
            <div class="card hover:shadow-md transition-shadow group relative">
                {{-- Status badge --}}
                <div class="absolute top-4 right-4">
                    <span class="badge-{{ $inf->status }}">{{ ucfirst($inf->status) }}</span>
                </div>

                {{-- Avatar + Info --}}
                <div class="flex items-center gap-4 mb-5">
                    <div class="w-14 h-14 rounded-2xl bg-violet-100 flex items-center justify-center overflow-hidden flex-shrink-0">
                        @if($inf->avatar)
                            <img src="{{ Storage::url($inf->avatar) }}" class="w-full h-full object-cover" />
                        @else
                            <span class="text-violet-700 font-bold text-xl">{{ strtoupper(substr($inf->name, 0, 2)) }}</span>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-bold text-slate-900 text-lg truncate pr-16">{{ $inf->name }}</h3>
                        @if($inf->handle)
                            <p class="text-slate-400 text-sm">@{{ $inf->handle }}</p>
                        @endif
                        <div class="flex items-center gap-2 mt-1">
                            @php
                                $icons = ['instagram'=>'fa-instagram','tiktok'=>'fa-tiktok','youtube'=>'fa-youtube','twitter'=>'fa-twitter','facebook'=>'fa-facebook'];
                            @endphp
                            <i class="fab {{ $icons[$inf->platform] ?? 'fa-globe' }} text-slate-400 text-sm"></i>
                            <span class="text-slate-400 text-xs capitalize">{{ $inf->platform }}</span>
                            @if($inf->niche)
                                <span class="text-slate-300">·</span>
                                <span class="text-slate-400 text-xs">{{ $inf->niche }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Metrics --}}
                <div class="grid grid-cols-3 gap-3 mb-5">
                    <div class="bg-slate-50 rounded-xl p-3 text-center">
                        <p class="text-lg font-bold text-slate-800">
                            {{ $inf->videos_count }}
                        </p>
                        <p class="text-xs text-slate-400">Videos</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-3 text-center">
                        @php $v = $inf->totalViews(); @endphp
                        <p class="text-lg font-bold text-slate-800">
                            {{ $v >= 1000000 ? round($v/1000000,1).'M' : ($v >= 1000 ? round($v/1000,1).'K' : $v) }}
                        </p>
                        <p class="text-xs text-slate-400">Views</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-3 text-center">
                        <p class="text-lg font-bold text-slate-800">${{ number_format($inf->totalBudget(), 0) }}</p>
                        <p class="text-xs text-slate-400">Spent</p>
                    </div>
                </div>

                @if($inf->cpm() > 0)
                <div class="flex items-center justify-between bg-violet-50 rounded-xl px-4 py-2.5 mb-4">
                    <div class="text-center">
                        <p class="font-bold text-violet-700 text-sm">${{ $inf->cpm() }}</p>
                        <p class="text-violet-400 text-xs">CPM</p>
                    </div>
                    <div class="w-px h-8 bg-violet-200"></div>
                    <div class="text-center">
                        <p class="font-bold text-violet-700 text-sm">${{ $inf->cpv() }}</p>
                        <p class="text-violet-400 text-xs">CPV</p>
                    </div>
                    <div class="w-px h-8 bg-violet-200"></div>
                    <div class="text-center">
                        <p class="font-bold text-violet-700 text-sm">{{ $inf->roiScore() }}</p>
                        <p class="text-violet-400 text-xs">Views/$</p>
                    </div>
                </div>
                @endif

                {{-- Actions --}}
                <div class="flex gap-2">
                    <a href="{{ route('influencers.show', $inf) }}" class="btn-primary flex-1 text-center text-sm py-2">
                        <i class="fa fa-folder-open mr-1"></i>Open
                    </a>
                    <button
                        onclick="openEditModal({{ $inf->id }}, {{ json_encode($inf) }})"
                        class="btn-secondary text-sm px-3 py-2"
                        title="Edit"
                    ><i class="fa fa-pen"></i></button>
                    <form method="POST" action="{{ route('influencers.destroy', $inf) }}" onsubmit="return confirm('Delete {{ $inf->name }}? This will delete all their projects and videos.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-danger text-sm px-3 py-2" title="Delete">
                            <i class="fa fa-trash"></i>
                        </button>
                    </form>
                </div>

                @if($inf->drive_folder_url && $inf->drive_folder_url !== '#')
                <div class="mt-3 text-center">
                    <a href="{{ $inf->drive_folder_url }}" target="_blank" class="text-xs text-slate-400 hover:text-blue-500">
                        <i class="fab fa-google-drive mr-1"></i>View Drive Folder
                    </a>
                </div>
                @endif
            </div>
            @endforeach
        </div>
    @endif

    {{-- Add Creator Modal --}}
    <div id="addInfluencerModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-40 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
                <h2 class="font-bold text-slate-900 text-lg">Add New Creator</h2>
                <button onclick="document.getElementById('addInfluencerModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <i class="fa fa-times text-xl"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('influencers.store') }}" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="label">Full Name *</label>
                        <input type="text" name="name" class="input" placeholder="e.g. Sarah Johnson" required />
                    </div>
                    <div>
                        <label class="label">Handle / Username</label>
                        <input type="text" name="handle" class="input" placeholder="@sarah" />
                    </div>
                    <div>
                        <label class="label">Platform *</label>
                        <select name="platform" class="input" required>
                            <option value="instagram">Instagram</option>
                            <option value="tiktok">TikTok</option>
                            <option value="youtube">YouTube</option>
                            <option value="twitter">Twitter/X</option>
                            <option value="facebook">Facebook</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="label">Niche / Category</label>
                        <input type="text" name="niche" class="input" placeholder="e.g. Beauty, Fitness" />
                    </div>
                    <div>
                        <label class="label">Status</label>
                        <select name="status" class="input">
                            <option value="active">Active</option>
                            <option value="paused">Paused</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div>
                        <label class="label">Email</label>
                        <input type="email" name="email" class="input" placeholder="creator@email.com" />
                    </div>
                    <div>
                        <label class="label">Phone</label>
                        <input type="text" name="phone" class="input" placeholder="+1 234 567 8900" />
                    </div>
                    <div class="col-span-2">
                        <label class="label">Avatar / Profile Photo</label>
                        <input type="file" name="avatar" accept="image/*" class="input text-sm py-2" />
                    </div>
                    <div class="col-span-2">
                        <label class="label">Notes</label>
                        <textarea name="notes" class="input" rows="3" placeholder="Any notes about this creator..."></textarea>
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn-primary flex-1">
                        <i class="fa fa-plus mr-2"></i>Add Creator
                    </button>
                    <button type="button" onclick="document.getElementById('addInfluencerModal').classList.add('hidden')" class="btn-secondary">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Creator Modal --}}
    <div id="editInfluencerModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-40 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
                <h2 class="font-bold text-slate-900 text-lg">Edit Creator</h2>
                <button onclick="document.getElementById('editInfluencerModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <i class="fa fa-times text-xl"></i>
                </button>
            </div>
            <form id="editInfluencerForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="label">Full Name *</label>
                        <input type="text" name="name" id="edit_name" class="input" required />
                    </div>
                    <div>
                        <label class="label">Handle / Username</label>
                        <input type="text" name="handle" id="edit_handle" class="input" />
                    </div>
                    <div>
                        <label class="label">Platform *</label>
                        <select name="platform" id="edit_platform" class="input" required>
                            <option value="instagram">Instagram</option>
                            <option value="tiktok">TikTok</option>
                            <option value="youtube">YouTube</option>
                            <option value="twitter">Twitter/X</option>
                            <option value="facebook">Facebook</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="label">Niche / Category</label>
                        <input type="text" name="niche" id="edit_niche" class="input" />
                    </div>
                    <div>
                        <label class="label">Status</label>
                        <select name="status" id="edit_status" class="input">
                            <option value="active">Active</option>
                            <option value="paused">Paused</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div>
                        <label class="label">Email</label>
                        <input type="email" name="email" id="edit_email" class="input" />
                    </div>
                    <div>
                        <label class="label">Phone</label>
                        <input type="text" name="phone" id="edit_phone" class="input" />
                    </div>
                    <div class="col-span-2">
                        <label class="label">New Avatar (leave empty to keep current)</label>
                        <input type="file" name="avatar" accept="image/*" class="input text-sm py-2" />
                    </div>
                    <div class="col-span-2">
                        <label class="label">Notes</label>
                        <textarea name="notes" id="edit_notes" class="input" rows="3"></textarea>
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn-primary flex-1">
                        <i class="fa fa-save mr-2"></i>Save Changes
                    </button>
                    <button type="button" onclick="document.getElementById('editInfluencerModal').classList.add('hidden')" class="btn-secondary">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openEditModal(id, data) {
    document.getElementById('editInfluencerForm').action = `/influencers/${id}`;
    document.getElementById('edit_name').value = data.name || '';
    document.getElementById('edit_handle').value = data.handle || '';
    document.getElementById('edit_platform').value = data.platform || 'instagram';
    document.getElementById('edit_niche').value = data.niche || '';
    document.getElementById('edit_status').value = data.status || 'active';
    document.getElementById('edit_email').value = data.email || '';
    document.getElementById('edit_phone').value = data.phone || '';
    document.getElementById('edit_notes').value = data.notes || '';
    document.getElementById('editInfluencerModal').classList.remove('hidden');
}
</script>
@endpush
@endsection
