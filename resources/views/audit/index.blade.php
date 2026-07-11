@extends('layouts.app')
@section('page-title', 'سجل العمليات')
@section('breadcrumb', 'الرئيسية / سجل العمليات')
@section('content')
<div class="toolbar">
    <form method="GET" action="{{ route('audit.index') }}" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;width:100%;">
        <input name="search" placeholder="بحث في التفاصيل..." value="{{ request('search') }}">
        <select name="filter[action]"><option value="">كل الإجراءات</option><option value="created" {{ request('filter.action')=='created'?'selected':'' }}>إنشاء</option><option value="updated" {{ request('filter.action')=='updated'?'selected':'' }}>تعديل</option><option value="deleted" {{ request('filter.action')=='deleted'?'selected':'' }}>حذف</option><option value="approved" {{ request('filter.action')=='approved'?'selected':'' }}>اعتماد</option><option value="rejected" {{ request('filter.action')=='rejected'?'selected':'' }}>رفض</option></select>
        <select name="filter[model]"><option value="">كل الأنواع</option><option value="mosque" {{ request('filter.model')=='mosque'?'selected':'' }}>مسجد</option><option value="report" {{ request('filter.model')=='report'?'selected':'' }}>بلاغ</option><option value="visit" {{ request('filter.model')=='visit'?'selected':'' }}>زيارة</option><option value="project" {{ request('filter.model')=='project'?'selected':'' }}>مشروع</option><option value="expense" {{ request('filter.model')=='expense'?'selected':'' }}>مصروف</option><option value="user" {{ request('filter.model')=='user'?'selected':'' }}>مستخدم</option><option value="role" {{ request('filter.model')=='role'?'selected':'' }}>دور</option></select>
        <button type="submit" class="btn btn-ghost btn-sm">بحث</button>
    </form>
</div>
<div class="panel"><div class="panel-body" style="padding:0;">
    <table>
        <thead><tr><th>التاريخ والوقت</th><th>المستخدم</th><th>الإجراء</th><th>النوع</th><th>التفاصيل</th></tr></thead>
        <tbody>
            @forelse($logs as $log)
            <tr>
                <td class="mono" style="white-space:nowrap;">{{ $log->created_at->format('Y-m-d H:i') }}</td>
                <td>{{ $log->user->name ?? '—' }}</td>
                <td>@switch($log->action)@case('created')<span class="badge badge-success">إنشاء</span>@break@case('updated')<span class="badge badge-warning">تعديل</span>@break@case('deleted')<span class="badge badge-danger">حذف</span>@break@case('approved')<span class="badge badge-success">اعتماد</span>@break@case('rejected')<span class="badge badge-danger">رفض</span>@break@default<span class="badge badge-neutral">{{ $log->action }}</span>@endswitch</td>
                <td>{{ $log->model ?? '—' }}</td>
                <td style="max-width:300px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $log->description ?? '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="empty-state">لا توجد سجلات</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination" style="padding:14px 20px;">{{ $logs->withQueryString()->links() }}</div>
</div></div>
</div>
@endsection
