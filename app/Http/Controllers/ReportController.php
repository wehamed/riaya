<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceReport;
use App\Models\MaintenanceReportAttachment;
use App\Models\Mosque;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = MaintenanceReport::with(['mosque', 'reporter', 'assignee', 'approver']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('mosque', fn($mq) => $mq->where('name', 'like', "%{$search}%"));
            });
        }
        if ($category = $request->input('filter.category')) {
            $query->where('category', $category);
        }
        if ($priority = $request->input('filter.priority')) {
            $query->where('priority', $priority);
        }
        if ($status = $request->input('filter.status')) {
            $query->where('status', $status);
        }

        $sort = $request->input('sort', 'created_at');
        $order = $request->input('order', 'desc');
        $query->orderBy($sort, $order);

        $reports = $query->paginate($request->input('per_page', 15));

        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        $mosques = Mosque::all();
        return view('reports.create', compact('mosques'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mosque_id' => 'required|exists:mosques,id',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'category' => 'required|in:electrical,plumbing,structural,cleaning,ac,other',
            'priority' => 'required|in:low,medium,high,urgent',
            'attachments.*' => 'nullable|file|max:5120',
        ]);

        $validated['reported_by'] = auth()->id();
        $validated['status'] = 'new';

        unset($validated['attachments']);
        $report = MaintenanceReport::create($validated);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $report->attachments()->create([
                    'file_path' => $file->store('reports/' . $report->id),
                ]);
            }
        }

        AuditLogService::log('create', 'reports', $report->id, null, $report->toArray());

        return redirect()->route('reports.index')->with('success', 'تم إنشاء البلاغ بنجاح.');
    }

    public function show(MaintenanceReport $report)
    {
        $report->load(['mosque', 'reporter', 'assignee', 'approver', 'attachments', 'fieldVisits']);
        return view('reports.show', compact('report'));
    }

    public function edit(MaintenanceReport $report)
    {
        $mosques = Mosque::all();
        $users = User::all();
        return view('reports.edit', compact('report', 'mosques', 'users'));
    }

    public function update(Request $request, MaintenanceReport $report)
    {
        $oldValues = $report->toArray();

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'category' => 'required|in:electrical,plumbing,structural,cleaning,ac,other',
            'priority' => 'required|in:low,medium,high,urgent',
            'assigned_to' => 'nullable|exists:users,id',
            'attachments.*' => 'nullable|file|max:5120',
        ]);

        unset($validated['attachments']);
        $report->update($validated);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $report->attachments()->create([
                    'file_path' => $file->store('reports/' . $report->id),
                ]);
            }
        }

        AuditLogService::log('update', 'reports', $report->id, $oldValues, $report->fresh()->toArray());

        return redirect()->route('reports.show', $report)->with('success', 'تم تحديث البلاغ بنجاح.');
    }

    public function approve(Request $request, MaintenanceReport $report)
    {
        $oldValues = ['status' => $report->status];

        $validated = $request->validate([
            'status' => 'required|in:approved,in_progress,resolved',
        ]);

        $updateData = $validated;
        if ($validated['status'] === 'approved') {
            $updateData['approved_by'] = auth()->id();
            $updateData['approved_at'] = now();

            if (in_array($report->priority, ['high', 'urgent'])) {
                $report->mosque()->update(['status' => 'under_maintenance']);
            }
        }

        if ($validated['status'] === 'resolved') {
            $updateData['resolved_at'] = now();
        }

        $report->update($updateData);

        AuditLogService::log('approve', 'reports', $report->id, $oldValues, ['status' => $report->fresh()->status]);

        return redirect()->route('reports.show', $report)->with('success', 'تم اعتماد البلاغ بنجاح.');
    }

    public function reject(Request $request, MaintenanceReport $report)
    {
        $oldValues = ['status' => $report->status];

        $report->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        AuditLogService::log('reject', 'reports', $report->id, $oldValues, ['status' => 'rejected']);

        return redirect()->route('reports.show', $report)->with('success', 'تم رفض البلاغ.');
    }

    public function destroy(MaintenanceReport $report)
    {
        $oldValues = $report->toArray();
        $report->delete();

        AuditLogService::log('delete', 'reports', $report->id, $oldValues);

        return redirect()->route('reports.index')->with('success', 'تم حذف البلاغ بنجاح.');
    }
}
