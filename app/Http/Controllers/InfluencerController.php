<?php

namespace App\Http\Controllers;

use App\Models\Influencer;
use App\Services\GoogleDriveService;
use App\Services\MetricsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InfluencerController extends Controller
{
    public function __construct(
        private GoogleDriveService $drive,
        private MetricsService $metrics
    ) {}

    public function index()
    {
        $influencers = Influencer::withCount(['videos', 'projects'])
            ->with(['videos', 'projects'])
            ->orderByDesc('created_at')
            ->get();

        return view('influencers.index', compact('influencers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'handle' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'platform' => 'required|string',
            'niche' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive,paused',
            'notes' => 'nullable|string',
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $influencer = Influencer::create($data);

        // Create Drive folder for the influencer
        try {
            $folder = $this->drive->createFolder($influencer->name);
            $influencer->update([
                'drive_folder_id' => $folder['id'],
                'drive_folder_url' => $folder['url'],
            ]);
        } catch (\Exception $e) {
            // Drive not configured, continue without it
        }

        return redirect()->route('influencers.show', $influencer)
            ->with('success', "Influencer {$influencer->name} added successfully!");
    }

    public function show(Influencer $influencer)
    {
        $influencer->load(['projects.videos', 'videos']);
        $projectMetrics = $this->metrics->getProjectMetrics($influencer);

        return view('influencers.show', compact('influencer', 'projectMetrics'));
    }

    public function update(Request $request, Influencer $influencer)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'handle' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'platform' => 'required|string',
            'niche' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive,paused',
            'notes' => 'nullable|string',
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            if ($influencer->avatar) {
                Storage::disk('public')->delete($influencer->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $influencer->update($data);

        return back()->with('success', 'Influencer updated successfully!');
    }

    public function destroy(Influencer $influencer)
    {
        if ($influencer->avatar) {
            Storage::disk('public')->delete($influencer->avatar);
        }

        $influencer->delete();

        return redirect()->route('influencers.index')
            ->with('success', 'Influencer removed successfully!');
    }
}
