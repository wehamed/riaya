<?php

namespace App\Http\Controllers;

use App\Models\Mosque;
use App\Models\Project;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with(['mosques', 'creator']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('mosques', fn ($mq) => $mq->where('name', 'like', "%{$search}%"));
            });
        }
        if ($status = $request->input('filter.status')) {
            $query->where('status', $status);
        }
        if ($category = $request->input('filter.category')) {
            $query->where('category', $category);
        }
        if ($dateFrom = $request->input('filter.date_from')) {
            $query->where('start_date', '>=', $dateFrom);
        }
        if ($dateTo = $request->input('filter.date_to')) {
            $query->where('end_date', '<=', $dateTo);
        }

        $projects = $query->orderBy('created_at', 'desc')->paginate($request->input('per_page', 15));

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $mosques = Mosque::all();

        return view('projects.create', compact('mosques'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'category' => 'required|in:renovation,equipment,awareness,other',
            'status' => 'required|in:planned,ongoing,completed,cancelled',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
            'mosque_ids' => 'nullable|array',
            'mosque_ids.*' => 'exists:mosques,id',
        ]);

        $validated['created_by'] = auth()->id();
        $mosqueIds = $validated['mosque_ids'] ?? [];
        unset($validated['mosque_ids']);

        $project = Project::create($validated);
        $project->mosques()->attach($mosqueIds);

        AuditLogService::log('create', 'projects', $project->id, null, $project->toArray());

        return redirect()->route('projects.index')->with('success', 'تم إنشاء المشروع بنجاح.');
    }

    public function show(Project $project)
    {
        $project->load(['mosques', 'expenses.mosque', 'creator']);
        $totalExpenses = $project->expenses->sum('amount');

        return view('projects.show', compact('project', 'totalExpenses'));
    }

    public function edit(Project $project)
    {
        $mosques = Mosque::all();
        $project->load('mosques');

        return view('projects.edit', compact('project', 'mosques'));
    }

    public function update(Request $request, Project $project)
    {
        $oldValues = $project->toArray();

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'category' => 'required|in:renovation,equipment,awareness,other',
            'status' => 'required|in:planned,ongoing,completed,cancelled',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
            'mosque_ids' => 'nullable|array',
        ]);

        $mosqueIds = $validated['mosque_ids'] ?? [];
        unset($validated['mosque_ids']);

        $project->update($validated);
        $project->mosques()->sync($mosqueIds);

        AuditLogService::log('update', 'projects', $project->id, $oldValues, $project->fresh()->toArray());

        return redirect()->route('projects.show', $project)->with('success', 'تم تحديث المشروع بنجاح.');
    }

    public function destroy(Project $project)
    {
        $oldValues = $project->toArray();
        $project->mosques()->detach();
        $project->delete();

        AuditLogService::log('delete', 'projects', $project->id, $oldValues);

        return redirect()->route('projects.index')->with('success', 'تم حذف المشروع بنجاح.');
    }
}
