<?php

namespace App\Http\Controllers;

use App\Models\GovernanceRecord;
use App\Services\AuditLogService;
use App\Services\WordPressSyncService;
use Illuminate\Http\Request;

class GovernanceController extends Controller
{
    public function index(Request $request)
    {
        $query = GovernanceRecord::with('creator');

        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%");
        }
        if ($type = $request->input('filter.type')) {
            $query->where('type', $type);
        }
        if ($status = $request->input('filter.status')) {
            $query->where('status', $status);
        }

        $records = $query->orderBy('created_at', 'desc')->paginate($request->input('per_page', 15));

        return view('governance.index', compact('records'));
    }

    public function create()
    {
        return view('governance.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'type' => 'required|in:policy,disclosure,meeting_minutes,other',
            'description' => 'nullable|string',
            'disclosure_date' => 'nullable|date',
            'file' => 'nullable|file|mimes:pdf,docx,xlsx,jpg,png|max:15360',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['status'] = 'draft';

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')->store('governance');
        }
        unset($validated['file']);

        $record = GovernanceRecord::create($validated);

        AuditLogService::log('create', 'governance', $record->id, null, $record->toArray());

        return redirect()->route('governance.index')->with('success', 'تم إضافة سجل الحوكمة بنجاح.');
    }

    public function show(GovernanceRecord $record)
    {
        $record->load('creator');

        return view('governance.show', compact('record'));
    }

    public function edit(GovernanceRecord $record)
    {
        return view('governance.edit', compact('record'));
    }

    public function update(Request $request, GovernanceRecord $record)
    {
        $oldValues = $record->toArray();

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'type' => 'required|in:policy,disclosure,meeting_minutes,other',
            'description' => 'nullable|string',
            'disclosure_date' => 'nullable|date',
            'file' => 'nullable|file|mimes:pdf,docx,xlsx,jpg,png|max:15360',
        ]);

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')->store('governance');
        }
        unset($validated['file']);

        $record->update($validated);

        AuditLogService::log('update', 'governance', $record->id, $oldValues, $record->fresh()->toArray());

        return redirect()->route('governance.show', $record)->with('success', 'تم تحديث سجل الحوكمة.');
    }

    public function destroy(GovernanceRecord $record)
    {
        $oldValues = $record->toArray();
        $record->delete();

        AuditLogService::log('delete', 'governance', $record->id, $oldValues);

        return redirect()->route('governance.index')->with('success', 'تم حذف سجل الحوكمة.');
    }

    public function publish(GovernanceRecord $record)
    {
        $oldValues = ['status' => $record->status];
        $record->update(['status' => 'published']);

        AuditLogService::log('publish', 'governance', $record->id, $oldValues, ['status' => 'published']);

        WordPressSyncService::syncGovernance($record);

        return redirect()->route('governance.index')->with('success', 'تم نشر سجل الحوكمة.');
    }
}
