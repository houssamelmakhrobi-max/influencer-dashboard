<?php

namespace App\Services;

use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class GoogleDriveService
{
    private ?Drive $drive = null;
    private bool $configured = false;

    public function __construct()
    {
        $this->init();
    }

    private function init(): void
    {
        $credentialsPath = config('services.google.credentials_path');
        if (!$credentialsPath || !file_exists($credentialsPath)) {
            $this->configured = false;
            return;
        }

        try {
            $client = new Client();
            $client->setAuthConfig($credentialsPath);
            $client->addScope(Drive::DRIVE);
            $client->setApplicationName('Influencer Dashboard');
            $this->drive = new Drive($client);
            $this->configured = true;
        } catch (\Exception $e) {
            Log::error('Google Drive init failed: ' . $e->getMessage());
            $this->configured = false;
        }
    }

    public function isConfigured(): bool
    {
        return $this->configured;
    }

    /**
     * Create a folder in Google Drive
     */
    public function createFolder(string $name, ?string $parentFolderId = null): array
    {
        if (!$this->configured) {
            return $this->mockFolder($name);
        }

        $fileMetadata = new DriveFile([
            'name' => $name,
            'mimeType' => 'application/vnd.google-apps.folder',
        ]);

        if ($parentFolderId) {
            $fileMetadata->setParents([$parentFolderId]);
        } elseif (config('services.google.root_folder_id')) {
            $fileMetadata->setParents([config('services.google.root_folder_id')]);
        }

        $folder = $this->drive->files->create($fileMetadata, ['fields' => 'id']);

        // Make it publicly viewable
        $this->makePublic($folder->id);

        return [
            'id' => $folder->id,
            'url' => "https://drive.google.com/drive/folders/{$folder->id}",
        ];
    }

    /**
     * Upload a video file to Google Drive
     */
    public function uploadVideo(UploadedFile $file, string $fileName, ?string $folderId = null): array
    {
        if (!$this->configured) {
            return $this->mockFile($fileName);
        }

        $fileMetadata = new DriveFile(['name' => $fileName]);

        if ($folderId) {
            $fileMetadata->setParents([$folderId]);
        }

        $content = file_get_contents($file->getRealPath());
        $mimeType = $file->getMimeType();

        $driveFile = $this->drive->files->create($fileMetadata, [
            'data' => $content,
            'mimeType' => $mimeType,
            'uploadType' => 'multipart',
            'fields' => 'id,name,webViewLink',
        ]);

        $this->makePublic($driveFile->id);

        return [
            'id' => $driveFile->id,
            'name' => $driveFile->name,
            'url' => $driveFile->webViewLink,
        ];
    }

    /**
     * Delete a file from Google Drive
     */
    public function deleteFile(string $fileId): bool
    {
        if (!$this->configured) return true;

        try {
            $this->drive->files->delete($fileId);
            return true;
        } catch (\Exception $e) {
            Log::error('Google Drive delete failed: ' . $e->getMessage());
            return false;
        }
    }

    private function makePublic(string $fileId): void
    {
        try {
            $permission = new \Google\Service\Drive\Permission([
                'type' => 'anyone',
                'role' => 'reader',
            ]);
            $this->drive->permissions->create($fileId, $permission);
        } catch (\Exception $e) {
            Log::warning('Could not make Drive file public: ' . $e->getMessage());
        }
    }

    // Mock responses when Drive is not configured (for local dev/demo)
    private function mockFolder(string $name): array
    {
        $id = 'mock_' . uniqid();
        return [
            'id' => $id,
            'url' => '#',
        ];
    }

    private function mockFile(string $name): array
    {
        $id = 'mock_' . uniqid();
        return [
            'id' => $id,
            'name' => $name,
            'url' => '#',
        ];
    }
}
