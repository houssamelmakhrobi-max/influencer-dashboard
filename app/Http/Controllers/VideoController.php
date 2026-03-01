<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Video;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function __construct(private GoogleDriveService $drive) {}

    public function store(Request $request, Project $project)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'views' => 'nullable|integer|min:0',
            'likes' => 'nullable|integer|min:0',
            'comments' => 'nullable|integer|min:0',
            'shares' => 'nullable|integer|min:0',
            'platform_url' => 'nullable|url',
            'platform' => 'nullable|string',
            'published_at' => 'nullable|date',
            'notes' => 'nullable|string',
            'video_file' => 'nullable|file|mimes:mp4,mov,avi,mkv,webm|max:512000',
        ]);

        $driveFileId = null;
        $driveFileUrl = null;
        $driveFileName = null;
        $originalFilename = null;
        $driveSuccess = false;

        if ($request->hasFile('video_file')) {
            $file = $request->file('video_file');
            $originalFilename = $file->getClientOriginalName();
            $date = now()->format('Y-m-d');
            $safeName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $data['title']);
            $driveFileName = "{$date}_{$safeName}." . $file->getClientOriginalExtension();

            try {
                $result = $this->drive->uploadVideo(
                    $file,
                    $driveFileName,
                    $project->drive_folder_id
                );
                $driveFileId = $result['id'];
                $driveFileUrl = $result['url'];
                $driveFileName = $result['name'];
                $driveSuccess = true;
            } catch (\Exception $e) {
                // Drive not configured or upload failed
            }
        }

        $video = Video::create([
            'project_id' => $project->id,
            'influencer_id' => $project->influencer_id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'views' => $data['views'] ?? 0,
            'likes' => $data['likes'] ?? 0,
            'comments' => $data['comments'] ?? 0,
            'shares' => $data['shares'] ?? 0,
            'platform_url' => $data['platform_url'] ?? null,
            'platform' => $data['platform'] ?? null,
            'published_at' => $data['published_at'] ?? null,
            'notes' => $data['notes'] ?? null,
            'drive_file_id' => $driveFileId,
            'drive_file_url' => $driveFileUrl,
            'drive_file_name' => $driveFileName,
            'original_filename' => $originalFilename,
        ]);

        $message = "Video '{$video->title}' added!";
        if ($driveSuccess) {
            $message .= ' Uploaded to Google Drive.';
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'drive_success' => $driveSuccess,
                'video' => $video->load(['project', 'influencer']),
            ]);
        }

        return back()->with('video_added', $message)->with('drive_success', $driveSuccess);
    }

    public function update(Request $request, Video $video)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'views' => 'nullable|integer|min:0',
            'likes' => 'nullable|integer|min:0',
            'comments' => 'nullable|integer|min:0',
            'shares' => 'nullable|integer|min:0',
            'platform_url' => 'nullable|url',
            'platform' => 'nullable|string',
            'published_at' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $video->update($data);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'video' => $video]);
        }

        return back()->with('success', 'Video updated successfully!');
    }

    public function destroy(Video $video)
    {
        $project = $video->project;

        if ($video->drive_file_id) {
            try {
                $this->drive->deleteFile($video->drive_file_id);
            } catch (\Exception $e) {
                // Ignore Drive errors on delete
            }
        }

        $video->delete();

        return back()->with('success', 'Video deleted.');
    }
}
