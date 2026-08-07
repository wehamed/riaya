<?php

namespace App\Http\Controllers;

use App\Models\FilesReport;
use App\Services\AuditLogService;
use App\Services\WordPressSyncService;
use Illuminate\Http\Request;

class FilesReportController extends Controller
{
    public function index(Request $request)
    {
        $query = FilesReport::with(['approver', 'creator']);

        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%");
        }
        if ($type = $request->input('filter.type')) {
            $query->where('type', $type);
        }
        if ($status = $request->input('filter.status')) {
            $query->where('status', $status);
        }

        $files = $query->orderBy('updated_at', 'desc')->paginate($request->input('per_page', 15));

        return view('files.index', compact('files'));
    }

    public function create()
    {
        return view('files.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'type' => 'required|in:report,file',
            'related_module' => 'nullable|string|max:50',
            'related_id' => 'nullable|integer',
            'file' => 'required|file|mimes:pdf,docx,xlsx,jpg,png|max:15360',
        ]);

        $path = $request->file('file')->store('files_reports');

        $validated['file_path'] = $path;
        $validated['created_by'] = auth()->id();
        $validated['status'] = 'draft';

        unset($validated['file']);
        $file = FilesReport::create($validated);

        AuditLogService::log('create', 'files', $file->id, null, $file->toArray());

        return redirect()->route('files.index')->with('success', 'تم رفع الملف بنجاح.');
    }

    public function approve(FilesReport $file)
    {
        $oldValues = ['status' => $file->status];

        if ($file->status === 'draft' || $file->status === 'rejected') {
            $file->update([
                'status' => 'pending_approval',
            ]);
            AuditLogService::log('update', 'files', $file->id, $oldValues, ['status' => 'pending_approval']);

            return redirect()->route('files.index')->with('success', 'تم إرسال الملف للاعتماد.');
        }

        if ($file->status === 'pending_approval') {
            $file->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
            ]);
            AuditLogService::log('approve', 'files', $file->id, $oldValues, ['status' => 'approved']);

            return redirect()->route('files.index')->with('success', 'تم اعتماد التقرير.');
        }

        return redirect()->route('files.index')->with('error', 'لا يمكن اعتماد هذا الملف في حالته الحالية.');
    }

    public function reject(FilesReport $file)
    {
        $oldValues = ['status' => $file->status];
        $file->update(['status' => 'rejected']);

        AuditLogService::log('reject', 'files', $file->id, $oldValues, ['status' => 'rejected']);

        return redirect()->route('files.index')->with('success', 'تم رفض الملف.');
    }

    public function publish(FilesReport $file)
    {
        if ($file->status !== 'approved') {
            return redirect()->route('files.index')->with('error', 'يجب اعتماد الملف أولاً قبل النشر.');
        }

        $oldValues = ['status' => $file->status];
        $file->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        AuditLogService::log('publish', 'files', $file->id, $oldValues, ['status' => 'published']);

        WordPressSyncService::sync($file);

        return redirect()->route('files.index')->with('success', 'تم نشر التقرير بنجاح.');
    }
}
