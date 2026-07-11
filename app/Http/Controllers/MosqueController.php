<?php

namespace App\Http\Controllers;

use App\Models\Mosque;
use App\Models\MosqueAttachment;
use App\Models\Region;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class MosqueController extends Controller
{
    public function index(Request $request)
    {
        $query = Mosque::with(['region', 'creator']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($regionId = $request->input('filter.region_id')) {
            $query->where('region_id', $regionId);
        }

        if ($city = $request->input('filter.city')) {
            $query->where('city', 'like', "%{$city}%");
        }

        if ($status = $request->input('filter.status')) {
            $query->where('status', $status);
        }

        $sort = $request->input('sort', 'created_at');
        $order = $request->input('order', 'desc');
        $query->orderBy($sort, $order);

        $mosques = $query->paginate($request->input('per_page', 15));
        $regions = Region::all();

        return view('mosques.index', compact('mosques', 'regions'));
    }

    public function create()
    {
        $regions = Region::all();
        return view('mosques.create', compact('regions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'code' => 'required|string|max:50|unique:mosques,code',
            'region_id' => 'required|exists:regions,id',
            'city' => 'nullable|string|max:100',
            'neighborhood' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'capacity' => 'nullable|integer|min:0',
            'imam_name' => 'nullable|string|max:150',
            'imam_phone' => 'nullable|string|max:20',
            'muezzin_name' => 'nullable|string|max:150',
            'construction_year' => 'nullable|digits:4|integer|min:1900|max:' . date('Y'),
            'ownership_type' => 'nullable|in:waqf,private,government',
            'status' => 'required|in:active,under_maintenance,closed',
            'notes' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'attachment' => 'nullable|file|max:5120',
        ]);

        $validated['created_by'] = auth()->id();

        if ($request->hasFile('cover_image')) {
            $validated['cover_image_path'] = $request->file('cover_image')->store('mosques/covers');
        }

        unset($validated['attachment']);
        $mosque = Mosque::create($validated);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $mosque->attachments()->create([
                'title' => $file->getClientOriginalName(),
                'file_path' => $file->store('mosques/attachments'),
                'file_type' => $file->getMimeType(),
                'uploaded_by' => auth()->id(),
            ]);
        }

        AuditLogService::log('create', 'mosques', $mosque->id, null, $mosque->toArray());

        return redirect()->route('mosques.index')->with('success', 'تم إضافة المسجد بنجاح.');
    }

    public function show(Mosque $mosque)
    {
        $mosque->load(['region', 'creator', 'maintenanceReports', 'fieldVisits', 'attachments']);
        return view('mosques.show', compact('mosque'));
    }

    public function edit(Mosque $mosque)
    {
        $regions = Region::all();
        return view('mosques.edit', compact('mosque', 'regions'));
    }

    public function update(Request $request, Mosque $mosque)
    {
        $oldValues = $mosque->toArray();

        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'code' => 'required|string|max:50|unique:mosques,code,' . $mosque->id,
            'region_id' => 'required|exists:regions,id',
            'city' => 'nullable|string|max:100',
            'neighborhood' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'capacity' => 'nullable|integer|min:0',
            'imam_name' => 'nullable|string|max:150',
            'imam_phone' => 'nullable|string|max:20',
            'muezzin_name' => 'nullable|string|max:150',
            'construction_year' => 'nullable|digits:4|integer|min:1900|max:' . date('Y'),
            'ownership_type' => 'nullable|in:waqf,private,government',
            'status' => 'required|in:active,under_maintenance,closed',
            'notes' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image_path'] = $request->file('cover_image')->store('mosques/covers');
        }

        $mosque->update($validated);

        AuditLogService::log('update', 'mosques', $mosque->id, $oldValues, $mosque->fresh()->toArray());

        return redirect()->route('mosques.show', $mosque)->with('success', 'تم تحديث بيانات المسجد بنجاح.');
    }

    public function destroy(Mosque $mosque)
    {
        $oldValues = $mosque->toArray();
        $mosque->delete();

        AuditLogService::log('delete', 'mosques', $mosque->id, $oldValues);

        return redirect()->route('mosques.index')->with('success', 'تم حذف المسجد بنجاح.');
    }

    public function storeAttachment(Request $request, Mosque $mosque)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'file' => 'required|file|max:5120',
        ]);

        $file = $request->file('file');
        $mosque->attachments()->create([
            'title' => $validated['title'],
            'file_path' => $file->store('mosques/attachments'),
            'file_type' => $file->getMimeType(),
            'uploaded_by' => auth()->id(),
        ]);

        AuditLogService::log('create', 'mosque_attachments', null, null, ['mosque_id' => $mosque->id, 'title' => $validated['title']]);

        return redirect()->route('mosques.show', ['mosque' => $mosque, 'tab' => 'attachments'])->with('success', 'تم رفع المرفق بنجاح.');
    }
}
