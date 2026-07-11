@extends('layouts.app')
@section('page-title', 'المصروفات')
@section('breadcrumb', 'الرئيسية / المصروفات')
@section('content')
<div class="toolbar">
    <form method="GET" action="{{ route('expenses.index') }}" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;width:100%;">
        <select name="filter[project_id]"><option value="">كل المشاريع</option>@foreach($projects as $p)<option value="{{ $p->id }}" {{ request('filter.project_id')==$p->id?'selected':'' }}>{{ $p->title }}</option>@endforeach</select>
        <select name="filter[mosque_id]"><option value="">كل المساجد</option>@foreach($mosques as $m)<option value="{{ $m->id }}" {{ request('filter.mosque_id')==$m->id?'selected':'' }}>{{ $m->name }}</option>@endforeach</select>
        <input name="filter[date_from]" type="date" value="{{ request('filter.date_from') }}" style="min-width:140px;">
        <input name="filter[date_to]" type="date" value="{{ request('filter.date_to') }}" style="min-width:140px;">
        <button type="submit" class="btn btn-ghost btn-sm">بحث</button>
        @if(auth()->user()->hasPermission('expenses.create'))
        <a href="{{ route('expenses.create') }}" class="btn btn-primary" style="margin-right:auto">+ مصروف جديد</a>
        @endif
    </form>
</div>
<div class="panel"><div class="panel-body" style="padding:0;">
    <table>
        <thead><tr><th>التاريخ</th><th>المشروع</th><th>المسجد</th><th>التصنيف</th><th>المبلغ</th><th>المرفق</th></tr></thead>
        <tbody>
            @forelse($expenses as $exp)
            <tr>
                <td data-label="التاريخ" class="mono">{{ $exp->expense_date->format('Y-m-d') }}</td>
                <td data-label="المشروع">{{ $exp->project->title ?? '—' }}</td>
                <td data-label="المسجد">{{ $exp->mosque->name ?? '—' }}</td>
                <td data-label="التصنيف">{{ $exp->category }}</td>
                <td data-label="المبلغ" class="mono">{{ number_format($exp->amount, 2) }}</td>
                <td data-label="المرفق">@if($exp->attachment_path)<a href="{{ route('files.download', $exp->attachment_path) }}" target="_blank" class="link">📎</a>@else — @endif</td>
            </tr>
            @empty
            <tr><td colspan="6" class="empty-state">لا توجد مصروفات مسجلة</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination" style="padding:14px 20px;">
        <span>{{ $expenses->firstItem() ?? 0 }}–{{ $expenses->lastItem() ?? 0 }} من {{ $expenses->total() }} مصروف</span>
        <div class="pages">{{ $expenses->withQueryString()->links() }}</div>
    </div>
</div></div>
@endsection
