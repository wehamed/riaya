@extends('layouts.app')
@section('page-title', 'البلاغات والصيانة')
@section('breadcrumb', 'الرئيسية / البلاغات والصيانة')
@section('content')
<div class="toolbar">
    <form method="GET" action="{{ route('reports.index') }}" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;width:100%;">
        <input name="search" placeholder="بحث في عنوان البلاغ أو اسم المسجد..." value="{{ request('search') }}">
        <select name="filter[category]"><option value="">كل التصنيفات</option><option value="electrical" {{ request('filter.category')=='electrical'?'selected':'' }}>كهرباء</option><option value="plumbing" {{ request('filter.category')=='plumbing'?'selected':'' }}>سباكة</option><option value="ac" {{ request('filter.category')=='ac'?'selected':'' }}>تكييف</option><option value="structural" {{ request('filter.category')=='structural'?'selected':'' }}>إنشائي</option><option value="cleaning" {{ request('filter.category')=='cleaning'?'selected':'' }}>نظافة</option><option value="other" {{ request('filter.category')=='other'?'selected':'' }}>أخرى</option></select>
        <select name="filter[priority]"><option value="">كل الأولويات</option><option value="urgent" {{ request('filter.priority')=='urgent'?'selected':'' }}>عاجلة</option><option value="high" {{ request('filter.priority')=='high'?'selected':'' }}>عالية</option><option value="medium" {{ request('filter.priority')=='medium'?'selected':'' }}>متوسطة</option><option value="low" {{ request('filter.priority')=='low'?'selected':'' }}>منخفضة</option></select>
        <select name="filter[status]"><option value="">كل الحالات</option><option value="new" {{ request('filter.status')=='new'?'selected':'' }}>جديد</option><option value="under_review" {{ request('filter.status')=='under_review'?'selected':'' }}>قيد المراجعة</option><option value="approved" {{ request('filter.status')=='approved'?'selected':'' }}>معتمد</option><option value="in_progress" {{ request('filter.status')=='in_progress'?'selected':'' }}>قيد التنفيذ</option><option value="resolved" {{ request('filter.status')=='resolved'?'selected':'' }}>تم الحل</option><option value="rejected" {{ request('filter.status')=='rejected'?'selected':'' }}>مرفوض</option></select>
        <button type="submit" class="btn btn-ghost btn-sm">بحث</button>
        @if(auth()->user()->hasPermission('reports.create'))
        <a href="{{ route('reports.create') }}" class="btn btn-primary" style="margin-right:auto">+ بلاغ جديد</a>
        @endif
    </form>
</div>
<div class="panel"><div class="panel-body" style="padding:0;">
    <table>
        <thead><tr><th>البلاغ</th><th>المسجد</th><th>التصنيف</th><th>الأولوية</th><th>الحالة</th><th>مقدم البلاغ</th><th>التاريخ</th><th></th></tr></thead>
        <tbody>
            @forelse($reports as $report)
            <tr>
                <td data-label="البلاغ"><b><a href="{{ route('reports.show', $report) }}" style="color:inherit;text-decoration:none;">{{ $report->title }}</a></b></td>
                <td data-label="المسجد">{{ $report->mosque->name ?? '—' }}</td>
                <td data-label="التصنيف">@switch($report->category)@case('electrical')كهرباء@break@case('plumbing')سباكة@break@case('ac')تكييف@break@case('structural')إنشائي@break@case('cleaning')نظافة@break@default أخرى@endswitch</td>
                <td data-label="الأولوية">@switch($report->priority)@case('urgent')<span class="badge badge-danger">عاجلة</span>@break@case('high')<span class="badge badge-danger">عالية</span>@break@case('medium')<span class="badge badge-warning">متوسطة</span>@break@default<span class="badge badge-info">منخفضة</span>@endswitch</td>
                <td data-label="الحالة">@switch($report->status)@case('new')<span class="badge badge-neutral">جديد</span>@break@case('under_review')<span class="badge badge-info">قيد المراجعة</span>@break@case('approved')<span class="badge badge-success">معتمد</span>@break@case('in_progress')<span class="badge badge-warning">قيد التنفيذ</span>@break@case('resolved')<span class="badge badge-success">تم الحل</span>@break@case('rejected')<span class="badge badge-danger">مرفوض</span>@endswitch</td>
                <td data-label="مقدم البلاغ">{{ $report->reporter->name ?? '—' }}</td>
                <td data-label="التاريخ" class="mono">{{ $report->created_at->format('Y-m-d') }}</td>
                <td>
                    <div class="row-actions">
                        <a href="{{ route('reports.show', $report) }}" class="icon-btn" title="عرض"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z"/><circle cx="12" cy="12" r="3"/></svg></a>
                        @if(auth()->user()->hasPermission('reports.edit'))
                        <a href="{{ route('reports.edit', $report) }}" class="icon-btn" title="تعديل"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></a>
                        @endif
                        @if(auth()->user()->hasPermission('reports.delete'))
                        <form method="POST" action="{{ route('reports.destroy', $report) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا البلاغ؟');">
                            @csrf @method('DELETE')
                            <button type="submit" class="icon-btn danger" title="حذف"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="empty-state">لا توجد بلاغات مسجلة</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination" style="padding:14px 20px;">
        <span>{{ $reports->firstItem() ?? 0 }}–{{ $reports->lastItem() ?? 0 }} من {{ $reports->total() }} بلاغ</span>
        <div class="pages">{{ $reports->withQueryString()->links() }}</div>
    </div>
</div></div>
@endsection
