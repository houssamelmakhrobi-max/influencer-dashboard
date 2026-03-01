<?php

namespace App\Http\Controllers;

use App\Models\Influencer;
use App\Models\Project;
use App\Services\GoogleDriveService;
use App\Services\MetricsService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function __construct(
        private GoogleDriveService $drive,
        private MetricsService $metrics
    ) {}

    public function store(Request $request, Influencer $influencer)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'budget' => 'required|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'type' => 'required|in:monthly,project',
            'status' => 'required|in:active,completed,paused',
        ]);

        $data['influencer_id'] = $influencer->id;
        $project = Project::create($data);

        // Create sub-folder inside influencer's Drive folder
        try {
            $folder = $this->drive->createFolder(
                $project->name,
                $influencer->drive_folder_id
            );
            $project->update([
                'drive_folder_id' => $folder['id'],
                'drive_folder_url' => $folder['url'],
            ]);
        } catch (\Exception $e) {
            // Drive not configured
        }

        return back()->with('success', "Project '{$project->name}' created!");
    }

    public function show(Project $project)
    {
        $project->load(['influencer', 'videos']);
        return view('projects.show', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'budget' => 'required|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'type' => 'required|in:monthly,project',
            'status' => 'required|in:active,completed,paused',
        ]);

        $project->update($data);

        return back()->with('success', 'Project updated successfully!');
    }

    public function destroy(Project $project)
    {
        $influencer = $project->influencer;
        $project->delete();

        return redirect()->route('influencers.show', $influencer)
            ->with('success', 'Project deleted.');
    }
}
