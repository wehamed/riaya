<?php

namespace App\Services;

use App\Models\FilesReport;
use App\Models\GovernanceRecord;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WordPressSyncService
{
    public static function sync(FilesReport $file): void
    {
        if ($file->status !== 'published') {
            return;
        }

        $payload = self::buildFilesPayload($file);

        Log::info('WordPress Sync: files_reports', [
            'id' => $file->id,
            'title' => $file->title,
            'status' => $file->status,
        ]);

        self::sendToWordPress($payload);
    }

    public static function syncGovernance(GovernanceRecord $record): void
    {
        if ($record->status !== 'published') {
            return;
        }

        $payload = self::buildGovernancePayload($record);

        Log::info('WordPress Sync: governance_records', [
            'id' => $record->id,
            'title' => $record->title,
            'status' => $record->status,
        ]);

        self::sendToWordPress($payload);
    }

    protected static function buildFilesPayload(FilesReport $file): array
    {
        return [
            'source' => 'mosques-care',
            'module' => 'files_reports',
            'action' => 'published',
            'data' => [
                'id' => $file->id,
                'title' => $file->title,
                'type' => $file->type,
                'related_module' => $file->related_module,
                'related_id' => $file->related_id,
                'file_url' => url('files/download/' . $file->file_path),
                'published_at' => $file->published_at?->toISOString(),
                'approved_by' => $file->approver?->name,
                'created_by' => $file->creator?->name,
            ],
            'timestamp' => now()->toISOString(),
        ];
    }

    protected static function buildGovernancePayload(GovernanceRecord $record): array
    {
        return [
            'source' => 'mosques-care',
            'module' => 'governance_records',
            'action' => 'published',
            'data' => [
                'id' => $record->id,
                'title' => $record->title,
                'type' => $record->type,
                'description' => $record->description,
                'disclosure_date' => $record->disclosure_date?->toISOString(),
                'file_url' => $record->file_path ? url('files/download/' . $record->file_path) : null,
                'created_by' => $record->creator?->name,
            ],
            'timestamp' => now()->toISOString(),
        ];
    }

    protected static function sendToWordPress(array $payload): void
    {
        $wordpressUrl = config('services.wordpress.sync_url');

        if (!$wordpressUrl) {
            Log::info('WordPress Sync skipped: sync_url not configured', ['payload' => $payload]);
            return;
        }

        try {
            Http::withHeaders([
                'Content-Type' => 'application/json',
                'X-Source' => 'mosques-care',
            ])->timeout(10)->post($wordpressUrl, $payload);
        } catch (\Exception $e) {
            Log::error('WordPress Sync failed', [
                'error' => $e->getMessage(),
                'payload' => $payload,
            ]);
        }
    }
}
