@extends('layouts.app')
@section('page-title', 'الزيارات الميدانية')
@section('breadcrumb', 'الرئيسية / الزيارات الميدانية')
@section('content')
<div class="toolbar">
    <form method="GET" action="{{ route('visits.index') }}" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;width:100%;">
        <input name="search" placeholder="بحث باسم المسجد أو الزائر..." value="{{ request('search') }}">
        <select name="filter[purpose]"><option value="">كل الأغراض</option><option value="routine_check" {{ request('filter.purpose')=='routine_check'?'selected':'' }}>فحص دوري</option><option value="report_followup" {{ request('filter.purpose')=='report_followup'?'selected':'' }}>متابعة بلاغ</option><option value="project_followup" {{ request('filter.purpose')=='project_followup'?'selected':'' }}>متابعة مشروع</option><option value="other" {{ request('filter.purpose')=='other'?'selected':'' }}>أخرى</option></select>
        <select name="filter[status]"><option value="">كل الحالات</option><option value="draft" {{ request('filter.status')=='draft'?'selected':'' }}>مسودة</option><option value="submitted" {{ request('filter.status')=='submitted'?'selected':'' }}>مُرسلة</option><option value="reviewed" {{ request('filter.status')=='reviewed'?'selected':'' }}>تمت المراجعة</option></select>
        <input name="filter[date_from]" type="date" value="{{ request('filter.date_from') }}" style="min-width:140px;">
        <input name="filter[date_to]" type="date" value="{{ request('filter.date_to') }}" style="min-width:140px;">
        <button type="submit" class="btn btn-ghost btn-sm">بحث</button>
        @if(auth()->user()->hasPermission('visits.create'))
        <a href="{{ route('visits.create') }}" class="btn btn-primary" style="margin-right:auto">+ تسجيل زيارة جديدة</a>
        @endif
    </form>
</div>
<div class="panel"><div class="panel-body" style="padding:0;">
    <table>
        <thead><tr><th>التاريخ</th><th>المسجد</th><th>الزائر</th><th>الغرض</th><th>الحالة</th><th>الصور</th><th></th></tr></thead>
        <tbody>
            @forelse($visits as $visit)
            <tr>
                <td data-label="التاريخ" class="mono">{{ $visit->visit_date->format('Y-m-d') }}</td>
                <td data-label="المسجد"><b><a href="{{ route('visits.show', $visit) }}" style="color:inherit;text-decoration:none;">{{ $visit->mosque->name ?? '—' }}</a></b></td>
                <td data-label="الزائر">{{ $visit->visitor->name ?? '—' }}</td>
                <td data-label="الغرض">@switch($visit->purpose)@case('routine_check')فحص دوري@break@case('report_followup')متابعة بلاغ@break@case('project_followup')متابعة مشروع@break@default أخرى@endswitch</td>
                <td data-label="الحالة">@switch($visit->status)@case('draft')<span class="badge badge-neutral">مسودة</span>@break@case('submitted')<span class="badge badge-info">مُرسلة</span>@break@case('reviewed')<span class="badge badge-success">تمت المراجعة</span>@endswitch</td>
                <td data-label="الصور" class="mono">{{ $visit->photos->count() }}</td>
                <td>
                    <div class="row-actions">
                        <a href="{{ route('visits.show', $visit) }}" class="icon-btn" title="عرض"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z"/><circle cx="12" cy="12" r="3"/></svg></a>
                        @if(auth()->user()->hasPermission('visits.edit'))
                        <a href="{{ route('visits.edit', $visit) }}" class="icon-btn" title="تعديل"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></a>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty-state">لا توجد زيارات مسجلة</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination" style="padding:14px 20px;">
        <span>{{ $visits->firstItem() ?? 0 }}–{{ $visits->lastItem() ?? 0 }} من {{ $visits->total() }} زيارة</span>
        <div class="pages">{{ $visits->withQueryString()->links() }}</div>
    </div>
</div></div>
@endsection
