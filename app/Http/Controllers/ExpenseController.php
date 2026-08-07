<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Mosque;
use App\Models\Project;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with(['project', 'mosque', 'creator']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }
        if ($projectId = $request->input('filter.project_id')) {
            $query->where('project_id', $projectId);
        }
        if ($mosqueId = $request->input('filter.mosque_id')) {
            $query->where('mosque_id', $mosqueId);
        }
        if ($dateFrom = $request->input('filter.date_from')) {
            $query->where('expense_date', '>=', $dateFrom);
        }
        if ($dateTo = $request->input('filter.date_to')) {
            $query->where('expense_date', '<=', $dateTo);
        }

        $expenses = $query->orderBy('expense_date', 'desc')->paginate($request->input('per_page', 15));
        $projects = Project::all();
        $mosques = Mosque::all();

        return view('expenses.index', compact('expenses', 'projects', 'mosques'));
    }

    public function create()
    {
        $projects = Project::all();
        $mosques = Mosque::all();

        return view('expenses.create', compact('projects', 'mosques'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'nullable|exists:projects,id',
            'mosque_id' => 'nullable|exists:mosques,id',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'description' => 'nullable|string|max:255',
            'attachment' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
        ]);

        $validated['created_by'] = auth()->id();

        if ($request->hasFile('attachment')) {
            $validated['attachment_path'] = $request->file('attachment')->store('expenses');
        }
        unset($validated['attachment']);

        $expense = Expense::create($validated);

        AuditLogService::log('create', 'expenses', $expense->id, null, $expense->toArray());

        return redirect()->route('expenses.index')->with('success', 'تم تسجيل المصروف بنجاح.');
    }

    public function destroy(Expense $expense)
    {
        $oldValues = $expense->toArray();
        $expense->delete();

        AuditLogService::log('delete', 'expenses', $expense->id, $oldValues);

        return redirect()->route('expenses.index')->with('success', 'تم حذف المصروف بنجاح.');
    }
}
