<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['role', 'region']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }
        if ($roleId = $request->input('filter.role_id')) {
            $query->where('role_id', $roleId);
        }
        if ($status = $request->input('filter.status')) {
            $query->where('status', $status);
        }

        $users = $query->paginate($request->input('per_page', 15));
        $roles = Role::all();
        $regions = Region::all();

        return view('users.index', compact('users', 'roles', 'regions'));
    }

    public function create()
    {
        $roles = Role::all();
        $regions = Region::all();

        return view('users.create', compact('roles', 'regions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
            'region_id' => 'nullable|exists:regions,id',
            'status' => 'required|in:active,suspended',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);

        AuditLogService::log('create', 'users', $user->id, null, $user->toArray());

        return redirect()->route('users.index')->with('success', 'تم إضافة المستخدم بنجاح.');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $regions = Region::all();

        return view('users.edit', compact('user', 'roles', 'regions'));
    }

    public function update(Request $request, User $user)
    {
        $oldValues = $user->toArray();

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
            'region_id' => 'nullable|exists:regions,id',
            'status' => 'required|in:active,suspended',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        AuditLogService::log('update', 'users', $user->id, $oldValues, $user->fresh()->toArray());

        return redirect()->route('users.index')->with('success', 'تم تحديث بيانات المستخدم.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'لا يمكنك حذف حسابك الخاص.');
        }

        $oldValues = $user->toArray();
        $user->delete();

        AuditLogService::log('delete', 'users', $user->id, $oldValues);

        return redirect()->route('users.index')->with('success', 'تم حذف المستخدم بنجاح.');
    }
}
