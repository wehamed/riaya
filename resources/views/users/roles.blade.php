@extends('layouts.app')
@section('page-title', 'إدارة الأدوار والصلاحيات')
@section('breadcrumb', 'الرئيسية / المستخدمون والصلاحيات / الأدوار')
@section('content')
<div class="toolbar">
    <div style="width:100%;display:flex;align-items:center;gap:10px;">
        <b style="font-size:16px;">الأدوار والصلاحيات</b>
        @if(auth()->user()->hasPermission('users.create'))
        <a href="{{ route('roles.create') }}" class="btn btn-primary" style="margin-right:auto">+ إضافة دور جديد</a>
        @endif
    </div>
</div>

@forelse($roles as $role)
<div class="panel" style="margin-bottom:16px;">
    <div class="panel-header">
        <h3>{{ $role->name }} <span class="badge badge-neutral" style="margin-left:4px;">{{ $role->users_count ?? 0 }} مستخدم</span></h3>
        @if(auth()->user()->hasPermission('users.edit'))
        <a href="{{ route('roles.edit', $role) }}" class="btn btn-ghost btn-sm">تعديل الصلاحيات</a>
        @endif
    </div>
    <div class="panel-body">
        <p style="color:var(--stone-500);margin-bottom:12px;">{{ $role->description ?: 'لا يوجد وصف' }}</p>
        <div style="display:flex;flex-wrap:wrap;gap:6px;">
            @php
                $allPerms = is_array($role->permissions) ? $role->permissions : (json_decode($role->permissions) ?: []);
            @endphp
            @forelse($allPerms as $perm)
            <span class="badge badge-info" style="font-size:11px;">{{ $perm }}</span>
            @empty
            <span class="badge badge-neutral">لا توجد صلاحيات</span>
            @endforelse
        </div>
    </div>
</div>
@empty
<div class="panel"><div class="panel-body empty-state">لا توجد أدوار</div></div>
@endforelse
@endsection
