@extends('layouts.app')
@section('page-title', 'الحوكمة والشفافية')
@section('breadcrumb', 'الرئيسية / الحوكمة والشفافية')
@section('content')
<div class="toolbar">
    <form method="GET" action="{{ route('governance.index') }}" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;width:100%;">
        <input name="search" placeholder="بحث بالعنوان..." value="{{ request('search') }}">
        <select name="filter[type]"><option value="">كل الأنواع</option><option value="policy" {{ request('filter.type')=='policy'?'selected':'' }}>سياسة</option><option value="disclosure" {{ request('filter.type')=='disclosure'?'selected':'' }}>كشف</option><option value="meeting_minutes" {{ request('filter.type')=='meeting_minutes'?'selected':'' }}>محضر اجتماع</option><option value="other" {{ request('filter.type')=='other'?'selected':'' }}>أخرى</option></select>
        <select name="filter[status]"><option value="">كل الحالات</option><option value="draft" {{ request('filter.status')=='draft'?'selected':'' }}>مسودة</option><option value="published" {{ request('filter.status')=='published'?'selected':'' }}>منشور</option></select>
        <button type="submit" class="btn btn-ghost btn-sm">بحث</button>
        @if(auth()->user()->hasPermission('governance.create'))
        <a href="{{ route('governance.create') }}" class="btn btn-primary" style="margin-right:auto">+ سجل جديد</a>
        @endif
    </form>
</div>
<div class="panel"><div class="panel-body" style="padding:0;">
    <table>
        <thead><tr><th>العنوان</th><th>النوع</th><th>الحالة</th><th>التاريخ</th><th>أنشأه</th><th></th></tr></thead>
        <tbody>
            @forelse($records as $rec)
            <tr>
                <td data-label="العنوان" style="font-weight:700;"><a href="{{ route('governance.show', $rec) }}" style="color:inherit;text-decoration:none;">{{ $rec->title }}</a></td>
                <td data-label="النوع">
                    @switch($rec->type)
                        @case('policy')<span class="badge badge-neutral">سياسة</span>@break
                        @case('disclosure')<span class="badge badge-info">كشف</span>@break
                        @case('meeting_minutes')<span class="badge badge-success">محضر اجتماع</span>@break
                        @default<span class="badge badge-neutral">أخرى</span>
                    @endswitch
                </td>
                <td data-label="الحالة">
                    @if($rec->status === 'published')
                    <span class="badge badge-success">منشور</span>
                    @else
                    <span class="badge badge-neutral">مسودة</span>
                    @endif
                </td>
                <td data-label="التاريخ" class="mono">{{ $rec->disclosure_date?->format('Y-m-d') ?? $rec->created_at->format('Y-m-d') }}</td>
                <td data-label="أنشأه">{{ $rec->creator->name ?? '—' }}</td>
                <td>
                    <div class="row-actions">
                        <a href="{{ route('governance.show', $rec) }}" class="icon-btn" title="عرض"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z"/><circle cx="12" cy="12" r="3"/></svg></a>
                        @if(auth()->user()->hasPermission('governance.edit'))
                        <a href="{{ route('governance.edit', $rec) }}" class="icon-btn" title="تعديل"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></a>
                        @endif
                        @if(auth()->user()->hasPermission('governance.delete'))
                        <form method="POST" action="{{ route('governance.destroy', $rec) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا السجل؟');" style="display:inline;">@csrf @method('DELETE')<button type="submit" class="icon-btn danger" title="حذف"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></button></form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="empty-state">لا توجد سجلات مسجلة</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination" style="padding:14px 20px;">
        <span>{{ $records->firstItem() ?? 0 }}–{{ $records->lastItem() ?? 0 }} من {{ $records->total() }} سجل</span>
        <div class="pages">{{ $records->withQueryString()->links() }}</div>
    </div>
</div></div>
@endsection
