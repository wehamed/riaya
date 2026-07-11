@extends('layouts.app')
@section('page-title', $report->title)
@section('breadcrumb', 'الرئيسية / البلاغات والصيانة / ' . $report->title)
@section('content')

<div class="detail-header">
    <div class="cover">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9 2.5 17a2 2 0 0 0 1.7 3h15.6a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
    </div>
    <div style="flex:1;min-width:0;">
        <h2 style="font-size:18px;font-weight:800;">
            {{ $report->title }}
            @switch($report->status)@case('new')<span class="badge badge-neutral" style="margin-right:8px;">جديد</span>@break@case('under_review')<span class="badge badge-info" style="margin-right:8px;">قيد المراجعة</span>@break@case('approved')<span class="badge badge-success" style="margin-right:8px;">معتمد</span>@break@case('in_progress')<span class="badge badge-warning" style="margin-right:8px;">قيد التنفيذ</span>@break@case('resolved')<span class="badge badge-success" style="margin-right:8px;">تم الحل</span>@break@case('rejected')<span class="badge badge-danger" style="margin-right:8px;">مرفوض</span>@endswitch
        </h2>
        <div class="meta">
            <span>{{ $report->mosque->name ?? '—' }}</span>
            <span>مقدم بواسطة: {{ $report->reporter->name ?? '—' }}</span>
            <span class="mono">{{ $report->created_at->format('Y-m-d') }}</span>
            @switch($report->category)@case('electricity')<span>كهرباء</span>@break@case('electrical')<span>كهرباء</span>@break@case('plumbing')<span>سباكة</span>@break@case('ac')<span>تكييف</span>@break@case('structural')<span>إنشائي</span>@break@case('cleaning')<span>نظافة</span>@break@default<span>أخرى</span>@endswitch
            @switch($report->priority)@case('urgent')<span class="badge badge-danger">عاجلة</span>@break@case('high')<span class="badge badge-danger">عالية</span>@break@case('medium')<span class="badge badge-warning">متوسطة</span>@break@default<span class="badge badge-info">منخفضة</span>@endswitch
        </div>
    </div>
    <div style="display:flex;gap:8px;flex-shrink:0;">
        @if(auth()->user()->hasPermission('reports.edit'))
        <a href="{{ route('reports.edit', $report) }}" class="btn btn-ghost btn-sm">تعديل</a>
        @endif
        @if(auth()->user()->hasPermission('reports.delete'))
        <form method="POST" action="{{ route('reports.destroy', $report) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا البلاغ؟');">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger-ghost btn-sm">حذف</button>
        </form>
        @endif
    </div>
</div>

{{-- Approval Workflow Flow --}}
<div class="panel"><div class="panel-body">
    <div style="font-size:12px;font-weight:700;color:var(--stone-500);margin-bottom:8px;">سير الاعتماد</div>
    <div class="flow">
        @php
            $statuses = ['new'=>'جديد','under_review'=>'قيد المراجعة','approved'=>'معتمد','in_progress'=>'قيد التنفيذ','resolved'=>'تم الحل'];
            $keys = array_keys($statuses);
            $currentIdx = array_search($report->status, $keys);
            if($currentIdx === false) $currentIdx = -1;
        @endphp
        @foreach($keys as $i => $key)
        <div class="step {{ $i < $currentIdx ? 'done' : ($i == $currentIdx ? 'current' : '') }}">{{ $statuses[$key] }}</div>
        @if(!$loop->last)<span class="arrow">←</span>@endif
        @endforeach
        @if($report->status === 'rejected')
        <span class="arrow">←</span>
        <div class="step" style="background:#F7ECE9;color:var(--danger);">مرفوض</div>
        @endif
    </div>

    @if($report->approved_by)
    <div style="font-size:12px;color:var(--stone-500);margin-top:8px;">
        اعتمد بواسطة: <b>{{ $report->approver->name ?? '—' }}</b> في {{ $report->approved_at?->format('Y-m-d H:i') ?? '—' }}
    </div>
    @endif
    @if($report->resolved_at)
    <div style="font-size:12px;color:var(--stone-500);margin-top:4px;">تم الحل في: {{ $report->resolved_at->format('Y-m-d H:i') }}</div>
    @endif

    {{-- Action Buttons --}}
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:16px;padding-top:16px;border-top:1px solid var(--stone-100);">
        @if(auth()->user()->hasPermission('reports.approve') && in_array($report->status, ['new','under_review']))
        <form method="POST" action="{{ route('reports.approve', $report) }}" style="display:inline;">@csrf<button type="submit" name="status" value="approved" class="btn btn-brass btn-sm">اعتماد البلاغ</button></form>
        @endif
        @if(auth()->user()->hasPermission('reports.approve') && $report->status === 'approved')
        <form method="POST" action="{{ route('reports.approve', $report) }}" style="display:inline;">@csrf<button type="submit" name="status" value="in_progress" class="btn btn-brass btn-sm">بدء التنفيذ</button></form>
        @endif
        @if(auth()->user()->hasPermission('reports.approve') && $report->status === 'in_progress')
        <form method="POST" action="{{ route('reports.approve', $report) }}" style="display:inline;">@csrf<button type="submit" name="status" value="resolved" class="btn btn-brass btn-sm">تم الحل</button></form>
        @endif
        @if(auth()->user()->hasPermission('reports.approve') && !in_array($report->status, ['resolved','rejected']))
        <form method="POST" action="{{ route('reports.reject', $report) }}" style="display:inline;">@csrf<button type="submit" class="btn btn-danger-ghost btn-sm">رفض البلاغ</button></form>
        @endif
    </div>
</div></div>

{{-- Description --}}
@if($report->description)
<div class="panel"><div class="panel-header"><h3>وصف البلاغ</h3></div>
<div class="panel-body">
    <p style="font-size:13.5px;line-height:1.9;color:var(--stone-700);">{{ $report->description }}</p>
</div></div>
@endif

{{-- Assignee --}}
@if($report->assignee)
<div class="panel"><div class="panel-body">
    <div class="info-grid">
        <div class="info-item"><div class="k">المكلف بالمتابعة</div><div class="v">{{ $report->assignee->name }}</div></div>
    </div>
</div></div>
@endif

{{-- Attachments --}}
@if($report->attachments->count())
<div class="panel">
    <div class="panel-header"><h3>المرفقات ({{ $report->attachments->count() }})</h3></div>
    <div class="panel-body">
        @foreach($report->attachments as $att)
        <div style="display:flex;align-items:center;gap:12px;padding:10px 0;{{ !$loop->last ? 'border-bottom:1px solid var(--stone-100);' : '' }}">
            <div style="width:36px;height:36px;border-radius:8px;background:var(--stone-100);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--stone-500)" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
            </div>
            <div style="flex:1;min-width:0;">
                <div style="font-size:13px;font-weight:600;">{{ basename($att->file_path) }}</div>
                <div style="font-size:11.5px;color:var(--stone-500);">{{ $att->created_at->format('Y-m-d') }}</div>
            </div>
            <a href="{{ route('files.download', $att->file_path) }}" target="_blank" class="icon-btn" title="تحميل"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg></a>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- Related Visits --}}
@if($report->fieldVisits->count())
<div class="panel">
    <div class="panel-header"><h3>الزيارات المرتبطة ({{ $report->fieldVisits->count() }})</h3></div>
    <div class="panel-body" style="padding:0;">
        <table>
            <thead><tr><th>التاريخ</th><th>الزائر</th><th>الحالة</th></tr></thead>
            <tbody>
                @foreach($report->fieldVisits as $v)
                <tr>
                    <td data-label="التاريخ" class="mono">{{ $v->visit_date->format('Y-m-d') }}</td>
                    <td data-label="الزائر">{{ $v->visitor->name ?? '—' }}</td>
                    <td data-label="الحالة">@switch($v->status)@case('draft')<span class="badge badge-neutral">مسودة</span>@break@case('submitted')<span class="badge badge-info">مُرسلة</span>@break@case('reviewed')<span class="badge badge-success">تمت المراجعة</span>@endswitch</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection
