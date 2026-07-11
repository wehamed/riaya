@extends('layouts.app')
@section('page-title', 'الملفات والتقارير')
@section('breadcrumb', 'الرئيسية / الملفات والتقارير')
@section('content')
<div class="toolbar">
    <form method="GET" action="{{ route('files.index') }}" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;width:100%;">
        <input name="search" placeholder="بحث بالعنوان..." value="{{ request('search') }}">
        <select name="filter[type]"><option value="">كل الأنواع</option><option value="report" {{ request('filter.type')=='report'?'selected':'' }}>تقرير</option><option value="file" {{ request('filter.type')=='file'?'selected':'' }}>ملف</option></select>
        <select name="filter[status]"><option value="">كل الحالات</option><option value="draft" {{ request('filter.status')=='draft'?'selected':'' }}>مسودة</option><option value="pending_approval" {{ request('filter.status')=='pending_approval'?'selected':'' }}>بانتظار الاعتماد</option><option value="approved" {{ request('filter.status')=='approved'?'selected':'' }}>معتمد</option><option value="published" {{ request('filter.status')=='published'?'selected':'' }}>منشور</option><option value="rejected" {{ request('filter.status')=='rejected'?'selected':'' }}>مرفوض</option></select>
        <button type="submit" class="btn btn-ghost btn-sm">بحث</button>
        @if(auth()->user()->hasPermission('files.create'))
        <a href="{{ route('files.create') }}" class="btn btn-primary" style="margin-right:auto">+ ملف جديد</a>
        @endif
    </form>
</div>
<div class="panel"><div class="panel-body" style="padding:0;">
    <table>
        <thead><tr><th>العنوان</th><th>النوع</th><th>الوحدة</th><th>الحالة</th><th>أنشأه</th><th>التاريخ</th><th></th></tr></thead>
        <tbody>
            @forelse($files as $file)
            <tr>
                <td data-label="العنوان" style="font-weight:700;">
                    @if($file->file_path)
                    <a href="{{ route('files.download', $file->file_path) }}" target="_blank" class="link" style="color:inherit;text-decoration:none;">{{ $file->title }}</a>
                    @else
                    {{ $file->title }}
                    @endif
                </td>
                <td data-label="النوع"><span class="badge badge-neutral">{{ $file->type === 'report' ? 'تقرير' : 'ملف' }}</span></td>
                <td data-label="الوحدة">{{ $file->related_module ?? '—' }}</td>
                <td data-label="الحالة">
                    @switch($file->status)
                        @case('draft')
                            <span class="badge badge-neutral">مسودة</span>
                            @break
                        @case('pending_approval')
                            <span class="badge badge-warning">بانتظار الاعتماد</span>
                            @break
                        @case('approved')
                            <span class="badge badge-success">معتمد</span>
                            @break
                        @case('published')
                            <span class="badge badge-info">منشور</span>
                            @break
                        @case('rejected')
                            <span class="badge badge-danger">مرفوض</span>
                            @break
                    @endswitch
                </td>
                <td data-label="أنشأه">{{ $file->creator->name ?? '—' }}</td>
                <td data-label="التاريخ" class="mono">{{ $file->created_at->format('Y-m-d') }}</td>
                <td>
                    <div class="row-actions">
                        @if(auth()->user()->hasPermission('files.approve') && in_array($file->status, ['pending_approval']))
                        <form method="POST" action="{{ route('files.approve', $file) }}" style="display:inline;">@csrf<button type="submit" class="btn btn-success btn-sm">اعتماد</button></form>
                        <form method="POST" action="{{ route('files.reject', $file) }}" style="display:inline;">@csrf<button type="submit" class="btn btn-danger-ghost btn-sm">رفض</button></form>
                        @endif
                        @if(auth()->user()->hasPermission('files.approve') && in_array($file->status, ['approved']))
                        <form method="POST" action="{{ route('files.publish', $file) }}" style="display:inline;">@csrf<button type="submit" class="btn btn-primary btn-sm">نشر</button></form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty-state">لا توجد ملفات مسجلة</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination" style="padding:14px 20px;">
        <span>{{ $files->firstItem() ?? 0 }}–{{ $files->lastItem() ?? 0 }} من {{ $files->total() }} ملف</span>
        <div class="pages">{{ $files->withQueryString()->links() }}</div>
    </div>
</div></div>
@endsection
