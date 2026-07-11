<?php

namespace App\Http\Controllers;

use App\Models\FieldVisit;
use App\Models\Mosque;
use App\Models\MaintenanceReport;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class VisitController extends Controller
{
    public function index(Request $request)
    {
        $query = FieldVisit::with(['mosque', 'visitor', 'relatedReport']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('mosque', fn($mq) => $mq->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('visitor', fn($vq) => $vq->where('name', 'like', "%{$search}%"));
            });
        }
        if ($purpose = $request->input('filter.purpose')) {
            $query->where('purpose', $purpose);
        }
        if ($status = $request->input('filter.status')) {
            $query->where('status', $status);
        }
        if ($dateFrom = $request->input('filter.date_from')) {
            $query->where('visit_date', '>=', $dateFrom);
        }
        if ($dateTo = $request->input('filter.date_to')) {
            $query->where('visit_date', '<=', $dateTo);
        }

        $query->orderBy('visit_date', 'desc');
        $visits = $query->paginate($request->input('per_page', 15));

        return view('visits.index', compact('visits'));
    }

    public function create()
    {
        $mosques = Mosque::all();
        $reports = MaintenanceReport::whereIn('status', ['new', 'under_review', 'approved', 'in_progress'])->get();
        return view('visits.create', compact('mosques', 'reports'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mosque_id' => 'required|exists:mosques,id',
            'visit_date' => 'required|date',
            'purpose' => 'required|in:routine_check,report_followup,project_followup,other',
            'related_report_id' => 'nullable|exists:maintenance_reports,id',
            'notes' => 'nullable|string',
            'status' => 'required|in:draft,submitted',
        ]);

        $validated['visitor_id'] = auth()->id();
        $visit = FieldVisit::create($validated);

        AuditLogService::log('create', 'visits', $visit->id, null, $visit->toArray());

        return redirect()->route('visits.index')->with('success', 'تم تسجيل الزيارة بنجاح.');
    }

    public function show(FieldVisit $visit)
    {
        $visit->load(['mosque', 'visitor', 'relatedReport', 'photos']);
        return view('visits.show', compact('visit'));
    }

    public function edit(FieldVisit $visit)
    {
        $mosques = Mosque::all();
        $reports = MaintenanceReport::whereIn('status', ['new', 'under_review', 'approved', 'in_progress'])->get();
        return view('visits.edit', compact('visit', 'mosques', 'reports'));
    }

    public function update(Request $request, FieldVisit $visit)
    {
        $oldValues = $visit->toArray();

        $validated = $request->validate([
            'visit_date' => 'required|date',
            'purpose' => 'required|in:routine_check,report_followup,project_followup,other',
            'related_report_id' => 'nullable|exists:maintenance_reports,id',
            'notes' => 'nullable|string',
            'status' => 'required|in:draft,submitted,reviewed',
        ]);

        $visit->update($validated);

        AuditLogService::log('update', 'visits', $visit->id, $oldValues, $visit->fresh()->toArray());

        return redirect()->route('visits.show', $visit)->with('success', 'تم تحديث بيانات الزيارة.');
    }

    public function storePhotos(Request $request, FieldVisit $visit)
    {
        $validated = $request->validate([
            'photo_type' => 'required|in:before,after',
            'photos' => 'required|array|min:1|max:5',
            'photos.*' => 'image|max:5120',
            'captions' => 'nullable|array',
            'captions.*' => 'nullable|string|max:255',
        ]);

        foreach ($request->file('photos') as $index => $photo) {
            $path = $photo->store('visits/' . $visit->id . '/' . $validated['photo_type']);
            $visit->photos()->create([
                'photo_type' => $validated['photo_type'],
                'file_path' => $path,
                'caption' => $validated['captions'][$index] ?? null,
            ]);
        }

        AuditLogService::log('create', 'visit_photos', $visit->id, null, [
            'photo_type' => $validated['photo_type'],
            'count' => count($request->file('photos')),
        ]);

        return redirect()->route('visits.show', $visit)->with('success', 'تم رفع الصور بنجاح.');
    }

    public function destroyPhoto(Request $request, $photoId)
    {
        $photo = \App\Models\VisitPhoto::findOrFail($photoId);
        $visit = $photo->visit;

        $photo->delete();

        AuditLogService::log('delete', 'visit_photos', $visit->id, null, ['photo_id' => $photoId]);

        return redirect()->route('visits.show', $visit)->with('success', 'تم حذف الصورة.');
    }
}
