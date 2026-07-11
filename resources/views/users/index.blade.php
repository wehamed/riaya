@extends('layouts.app')
@section('page-title', 'المستخدمون والصلاحيات')
@section('breadcrumb', 'الرئيسية / المستخدمون والصلاحيات')
@section('content')
<div class="toolbar">
    <form method="GET" action="{{ route('users.index') }}" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;width:100%;">
        <input name="search" placeholder="بحث باسم المستخدم أو البريد..." value="{{ request('search') }}">
        <select name="filter[role_id]"><option value="">كل الأدوار</option>@foreach($roles as $role)<option value="{{ $role->id }}" {{ request('filter.role_id')==$role->id?'selected':'' }}>{{ $role->name }}</option>@endforeach</select>
        <select name="filter[status]"><option value="">كل الحالات</option><option value="active" {{ request('filter.status')=='active'?'selected':'' }}>نشط</option><option value="suspended" {{ request('filter.status')=='suspended'?'selected':'' }}>غير نشط</option></select>
        <button type="submit" class="btn btn-ghost btn-sm">بحث</button>
        @if(auth()->user()->hasPermission('users.create'))
        <a href="{{ route('users.create') }}" class="btn btn-primary" style="margin-right:auto">+ إضافة مستخدم</a>
        @endif
    </form>
</div>
<div class="panel"><div class="panel-body" style="padding:0;">
    <table>
        <thead><tr><th>الاسم</th><th>البريد الإلكتروني</th><th>الدور</th><th>آخر نشاط</th><th>الحالة</th><th></th></tr></thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td><b>{{ $user->name }}</b></td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role->name ?? '—' }}</td>
                <td class="mono">{{ $user->last_login_at ? $user->last_login_at->format('Y-m-d H:i') : '—' }}</td>
                <td>@if($user->status)<span class="badge badge-success">نشط</span>@else<span class="badge badge-neutral">غير نشط</span>@endif</td>
                <td class="row-actions">
                    <a href="{{ route('users.edit', $user) }}" class="icon-btn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5Z"/></svg></a>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="empty-state">لا توجد مستخدمين</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination" style="padding:14px 20px;">{{ $users->withQueryString()->links() }}</div>
</div></div>
@endsection
