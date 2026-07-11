@extends('layouts.app')
@section('page-title', $record->title)
@section('breadcrumb', 'الرئيسية / الحوكمة والشفافية / ' . $record->title)
@section('content')
<div class="detail-header">
    <div class="cover"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M16 13H8M16 17H8M10 9H8"/></svg></div>
    <div style="flex:1;min-width:0;">
        <h2 style="font-size:18px;font-weight:800;">
            {{ $record->title }}
            @if($record->status === 'published')<span class="badge badge-success" style="margin-right:8px;">منشور</span>@else<span class="badge badge-neutral" style="margin-right:8px;">مسودة</span>@endif
        </h2>
        <div class="meta">
            <span>@switch($record->type)@case('policy')سياسة@break@case('disclosure')كشف@break@case('meeting_minutes')محضر اجتماع@break@default أخرى@endswitch</span>
            @if($record->disclosure_date)<span class="mono">{{ $record->disclosure_date->format('Y-m-d') }}</span>@endif
            <span>أنشأه {{ $record->creator->name ?? '—' }}</span>
            <span class="mono">{{ $record->created_at->format('Y-m-d') }}</span>
        </div>
    </div>
    <div style="display:flex;gap:8px;flex-shrink:0;">
        @if(auth()->user()->hasPermission('governance.edit'))
        <a href="{{ route('governance.edit', $record) }}" class="btn btn-ghost btn-sm">تعديل</a>
        @endif
        @if(auth()->user()->hasPermission('governance.edit') && $record->status !== 'published')
        <form method="POST" action="{{ route('governance.publish', $record) }}" style="display:inline;">@csrf<button type="submit" class="btn btn-primary btn-sm">نشر</button></form>
        @endif
        @if(auth()->user()->hasPermission('governance.delete'))
        <form method="POST" action="{{ route('governance.destroy', $record) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا السجل؟');" style="display:inline;">@csrf @method('DELETE')<button type="submit" class="btn btn-danger-ghost btn-sm">حذف</button></form>
        @endif
    </div>
</div>

<div class="panel"><div class="panel-body">
    <div class="info-grid">
        <div class="info-item"><div class="k">النوع</div><div class="v">@switch($record->type)@case('policy')سياسة@break@case('disclosure')كشف@break@case('meeting_minutes')محضر اجتماع@break@default أخرى@endswitch</div></div>
        <div class="info-item"><div class="k">الحالة</div><div class="v">{{ $record->status === 'published' ? 'منشور' : 'مسودة' }}</div></div>
        @if($record->disclosure_date)<div class="info-item"><div class="k">التاريخ</div><div class="v mono">{{ $record->disclosure_date->format('Y-m-d') }}</div></div>@endif
        <div class="info-item"><div class="k">أنشأه</div><div class="v">{{ $record->creator->name ?? '—' }}</div></div>
    </div>
    @if($record->file_path)
    <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--stone-100);">
        <div style="font-size:11.5px;color:var(--stone-500);margin-bottom:6px;">الملف المرفق</div>
        <a href="{{ route('files.download', $record->file_path) }}" target="_blank" class="link" style="font-size:13px;display:inline-flex;align-items:center;gap:6px;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
            تحميل الملف
        </a>
    </div>
    @endif
    @if($record->description)
    <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--stone-100);">
        <div style="font-size:11.5px;color:var(--stone-500);margin-bottom:6px;">الوصف</div>
        <p style="font-size:13.5px;line-height:1.9;color:var(--stone-700);">{{ $record->description }}</p>
    </div>
    @endif
</div></div>
@endsection
