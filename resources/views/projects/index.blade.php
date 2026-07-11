@extends('layouts.app')
@section('page-title', 'المشاريع والمبادرات')
@section('breadcrumb', 'الرئيسية / المشاريع والمبادرات')
@section('content')
<div class="toolbar">
    <form method="GET" action="{{ route('projects.index') }}" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;width:100%;">
        <input name="search" placeholder="بحث باسم المشروع أو المسجد..." value="{{ request('search') }}">
        <select name="filter[category]"><option value="">كل التصنيفات</option><option value="renovation" {{ request('filter.category')=='renovation'?'selected':'' }}>صيانة وترميم</option><option value="equipment" {{ request('filter.category')=='equipment'?'selected':'' }}>تجهيزات</option><option value="awareness" {{ request('filter.category')=='awareness'?'selected':'' }}>برامج توعوية</option><option value="other" {{ request('filter.category')=='other'?'selected':'' }}>أخرى</option></select>
        <select name="filter[status]"><option value="">كل الحالات</option><option value="planned" {{ request('filter.status')=='planned'?'selected':'' }}>مخطط</option><option value="ongoing" {{ request('filter.status')=='ongoing'?'selected':'' }}>قيد التنفيذ</option><option value="completed" {{ request('filter.status')=='completed'?'selected':'' }}>منتهي</option><option value="cancelled" {{ request('filter.status')=='cancelled'?'selected':'' }}>ملغي</option></select>
        <input name="filter[date_from]" type="date" value="{{ request('filter.date_from') }}" style="min-width:140px;">
        <input name="filter[date_to]" type="date" value="{{ request('filter.date_to') }}" style="min-width:140px;">
        <button type="submit" class="btn btn-ghost btn-sm">بحث</button>
        @if(auth()->user()->hasPermission('projects.create'))
        <a href="{{ route('projects.create') }}" class="btn btn-primary" style="margin-right:auto">+ مشروع جديد</a>
        @endif
    </form>
</div>
<div class="panel"><div class="panel-body" style="padding:0;">
    <table>
        <thead><tr><th>المشروع</th><th>التصنيف</th><th>المساجد</th><th>الميزانية</th><th>الحالة</th><th>التاريخ</th><th></th></tr></thead>
        <tbody>
            @forelse($projects as $project)
            <tr>
                <td data-label="المشروع"><b><a href="{{ route('projects.show', $project) }}" style="color:inherit;text-decoration:none;">{{ $project->title }}</a></b></td>
                <td data-label="التصنيف">
                    @switch($project->category)
                        @case('renovation')
                            صيانة وترميم
                            @break
                        @case('equipment')
                            تجهيزات
                            @break
                        @case('awareness')
                            برامج توعوية
                            @break
                        @default
                            أخرى
                    @endswitch
                </td>
                <td data-label="المساجد">{{ $project->mosques->pluck('name')->implode(', ') ?: '—' }}</td>
                <td data-label="الميزانية" class="mono">{{ $project->budget ? number_format($project->budget, 2) : '—' }}</td>
                <td data-label="الحالة">
                    @switch($project->status)
                        @case('planned')
                            <span class="badge badge-neutral">مخطط</span>
                            @break
                        @case('ongoing')
                            <span class="badge badge-warning">قيد التنفيذ</span>
                            @break
                        @case('completed')
                            <span class="badge badge-success">منتهي</span>
                            @break
                        @case('cancelled')
                            <span class="badge badge-danger">ملغي</span>
                            @break
                    @endswitch
                </td>
                <td data-label="التاريخ" class="mono">{{ $project->start_date?->format('Y-m-d') ?? '—' }}</td>
                <td>
                    <div class="row-actions">
                        <a href="{{ route('projects.show', $project) }}" class="icon-btn" title="عرض"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z"/><circle cx="12" cy="12" r="3"/></svg></a>
                        @if(auth()->user()->hasPermission('projects.edit'))
                        <a href="{{ route('projects.edit', $project) }}" class="icon-btn" title="تعديل"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></a>
                        @endif
                        @if(auth()->user()->hasPermission('projects.delete'))
                        <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا المشروع؟');" style="display:inline;">@csrf @method('DELETE')<button type="submit" class="icon-btn danger" title="حذف"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></button></form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty-state">لا توجد مشاريع مسجلة</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination" style="padding:14px 20px;">
        <span>{{ $projects->firstItem() ?? 0 }}–{{ $projects->lastItem() ?? 0 }} من {{ $projects->total() }} مشروع</span>
        <div class="pages">{{ $projects->withQueryString()->links() }}</div>
    </div>
</div></div>
@endsection
