@extends('layouts.app')
@section('page-title', $mosque->name)
@section('breadcrumb', 'الرئيسية / إدارة المساجد / ' . $mosque->name)
@section('content')

{{-- Detail Header --}}
<div class="detail-header">
    <div class="cover">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 21V10L12 4l8 6v11"/><path d="M9 21v-6h6v6"/></svg>
    </div>
    <div style="flex:1;min-width:0;">
        <h2 style="font-size:18px;font-weight:800;">
            {{ $mosque->name }}
            <span class="badge badge-{{ $mosque->status === 'active' ? 'success' : ($mosque->status === 'under_maintenance' ? 'warning' : 'danger') }}" style="margin-right:8px;">
                {{ $mosque->status === 'active' ? 'نشط' : ($mosque->status === 'under_maintenance' ? 'تحت الصيانة' : 'مغلق') }}
            </span>
        </h2>
        <div class="meta">
            <span class="mono">{{ $mosque->code }}</span>
            <span>{{ $mosque->region->name ?? '' }}{{ $mosque->city ? ' — ' . $mosque->city : '' }}</span>
            @if($mosque->capacity)<span>الطاقة: {{ number_format($mosque->capacity) }} مصلٍّ</span>@endif
            @if($mosque->construction_year)<span>سنة البناء: {{ $mosque->construction_year }}</span>@endif
        </div>
    </div>
    <div style="display:flex;gap:8px;flex-shrink:0;">
        @if(auth()->user()->hasPermission('mosques.edit'))
        <a href="{{ route('mosques.edit', $mosque) }}" class="btn btn-ghost btn-sm">تعديل</a>
        @endif
        @if(auth()->user()->hasPermission('mosques.delete'))
        <form method="POST" action="{{ route('mosques.destroy', $mosque) }}" onsubmit="return confirm('هل أنت متأكد من حذف «{{ $mosque->name }}»؟ سيتم الحذف ناعمًا.');">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger-ghost btn-sm">حذف</button>
        </form>
        @endif
    </div>
</div>

{{-- Tabs --}}
@php
    $activeTab = request('tab', 'info');
@endphp
<div class="tabs" id="mosqueTabs">
    <a href="{{ route('mosques.show', ['mosque' => $mosque, 'tab' => 'info']) }}" class="tab {{ $activeTab === 'info' ? 'active' : '' }}">البيانات الأساسية</a>
    <a href="{{ route('mosques.show', ['mosque' => $mosque, 'tab' => 'reports']) }}" class="tab {{ $activeTab === 'reports' ? 'active' : '' }}">البلاغات ({{ $mosque->maintenanceReports->count() }})</a>
    <a href="{{ route('mosques.show', ['mosque' => $mosque, 'tab' => 'visits']) }}" class="tab {{ $activeTab === 'visits' ? 'active' : '' }}">الزيارات الميدانية ({{ $mosque->fieldVisits->count() }})</a>
    <a href="{{ route('mosques.show', ['mosque' => $mosque, 'tab' => 'attachments']) }}" class="tab {{ $activeTab === 'attachments' ? 'active' : '' }}">المرفقات ({{ $mosque->attachments->count() }})</a>
</div>

{{-- Tab: Basic Info --}}
@if($activeTab === 'info')
<div class="panel"><div class="panel-body">
    <div class="info-grid">
        <div class="info-item"><div class="k">اسم الإمام</div><div class="v">{{ $mosque->imam_name ?? '—' }}</div></div>
        <div class="info-item"><div class="k">جوال الإمام</div><div class="v mono">{{ $mosque->imam_phone ?? '—' }}</div></div>
        <div class="info-item"><div class="k">اسم المؤذن</div><div class="v">{{ $mosque->muezzin_name ?? '—' }}</div></div>
        <div class="info-item"><div class="k">نوع الملكية</div><div class="v">{{ match($mosque->ownership_type) { 'waqf' => 'وقف', 'private' => 'أهلي', 'government' => 'حكومي', default => '—' } }}</div></div>
        <div class="info-item"><div class="k">الحي</div><div class="v">{{ $mosque->neighborhood ?? '—' }}</div></div>
        <div class="info-item"><div class="k">العنوان التفصيلي</div><div class="v">{{ $mosque->address ?? '—' }}</div></div>
        <div class="info-item"><div class="k">خط العرض</div><div class="v mono">{{ $mosque->latitude ?? '—' }}</div></div>
        <div class="info-item"><div class="k">خط الطول</div><div class="v mono">{{ $mosque->longitude ?? '—' }}</div></div>
        <div class="info-item"><div class="k">أنشأه</div><div class="v">{{ $mosque->creator->name ?? '—' }}</div></div>
        <div class="info-item"><div class="k">تاريخ الإنشاء</div><div class="v mono">{{ $mosque->created_at->format('Y-m-d') }}</div></div>
        <div class="info-item"><div class="k">آخر تحديث</div><div class="v mono">{{ $mosque->updated_at->format('Y-m-d H:i') }}</div></div>
        <div class="info-item"><div class="k">تاريخ آخر زيارة</div><div class="v mono">{{ optional($mosque->fieldVisits->sortByDesc('visit_date')->first())->visit_date?->format('Y-m-d') ?? '—' }}</div></div>
    </div>
    @if($mosque->notes)
    <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--stone-100);">
        <div style="font-size:11.5px;color:var(--stone-500);margin-bottom:6px;">ملاحظات عامة</div>
        <p style="font-size:13.5px;line-height:1.8;color:var(--stone-700);">{{ $mosque->notes }}</p>
    </div>
    @endif
</div></div>
@endif

{{-- Tab: Maintenance Reports --}}
@if($activeTab === 'reports')
<div class="panel">
    <div class="panel-header">
        <h3>البلاغات المرتبطة</h3>
        @if(auth()->user()->hasPermission('reports.create'))
        <a href="{{ route('reports.create') }}?mosque_id={{ $mosque->id }}" class="btn btn-primary btn-sm">+ بلاغ جديد</a>
        @endif
    </div>
    <div class="panel-body" style="padding:0;">
        <table>
            <thead><tr><th>البلاغ</th><th>التصنيف</th><th>الأولوية</th><th>الحالة</th><th>التاريخ</th></tr></thead>
            <tbody>
                @forelse($mosque->maintenanceReports as $report)
                <tr>
                    <td data-label="البلاغ"><b><a href="{{ route('reports.show', $report) }}" style="color:inherit;text-decoration:none;">{{ $report->title }}</a></b></td>
                    <td data-label="التصنيف">@switch($report->category)@case('electrical')كهرباء@break@case('plumbing')سباكة@break@case('ac')تكييف@break@case('structural')إنشائي@break@case('cleaning')نظافة@break@default أخرى@endswitch</td>
                    <td data-label="الأولوية">
                        @switch($report->priority)@case('urgent')<span class="badge badge-danger">عاجلة</span>@break@case('high')<span class="badge badge-danger">عالية</span>@break@case('medium')<span class="badge badge-warning">متوسطة</span>@break@default<span class="badge badge-info">منخفضة</span>@endswitch
                    </td>
                    <td data-label="الحالة">
                        @switch($report->status)@case('new')<span class="badge badge-neutral">جديد</span>@break@case('under_review')<span class="badge badge-info">قيد المراجعة</span>@break@case('approved')<span class="badge badge-success">معتمد</span>@break@case('in_progress')<span class="badge badge-warning">قيد التنفيذ</span>@break@case('resolved')<span class="badge badge-success">تم الحل</span>@break@case('rejected')<span class="badge badge-danger">مرفوض</span>@endswitch
                    </td>
                    <td data-label="التاريخ" class="mono">{{ $report->created_at->format('Y-m-d') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="empty-state">لا توجد بلاغات مسجلة لهذا المسجد</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Tab: Field Visits --}}
@if($activeTab === 'visits')
<div class="panel">
    <div class="panel-header">
        <h3>الزيارات الميدانية</h3>
        @if(auth()->user()->hasPermission('visits.create'))
        <a href="{{ route('visits.create') }}?mosque_id={{ $mosque->id }}" class="btn btn-primary btn-sm">+ زيارة جديدة</a>
        @endif
    </div>
    <div class="panel-body" style="padding:0;">
        <table>
            <thead><tr><th>التاريخ</th><th>الزائر</th><th>الغرض</th><th>الحالة</th></tr></thead>
            <tbody>
                @forelse($mosque->fieldVisits as $visit)
                <tr>
                    <td data-label="التاريخ" class="mono">{{ $visit->visit_date->format('Y-m-d') }}</td>
                    <td data-label="الزائر">{{ $visit->visitor->name ?? '—' }}</td>
                    <td data-label="الغرض">@switch($visit->purpose)@case('routine_check')فحص دوري@break@case('report_followup')متابعة بلاغ@break@case('project_followup')متابعة مشروع@break@default أخرى@endswitch</td>
                    <td data-label="الحالة">
                        @switch($visit->status)@case('draft')<span class="badge badge-neutral">مسودة</span>@break@case('submitted')<span class="badge badge-info">مُرسلة</span>@break@case('reviewed')<span class="badge badge-success">تمت المراجعة</span>@endswitch
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="empty-state">لا توجد زيارات مسجلة لهذا المسجد</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Tab: Attachments --}}
@if($activeTab === 'attachments')
<div class="panel">
    <div class="panel-header">
        <h3>مرفقات المسجد</h3>
        @if(auth()->user()->hasPermission('mosques.edit'))
        <button onclick="document.getElementById('attachmentForm').style.display='block'" class="btn btn-primary btn-sm">+ رفع مرفق</button>
        @endif
    </div>
    <div class="panel-body">
        @if(auth()->user()->hasPermission('mosques.edit'))
        <div id="attachmentForm" style="display:none;margin-bottom:20px;padding:16px;background:var(--stone-50);border-radius:8px;">
            <form method="POST" action="{{ route('mosques.attachments.store', $mosque) }}" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">
                    <div class="field"><label>عنوان المرفق</label><input name="title" required></div>
                    <div class="field"><label>الملف</label><input type="file" name="file" required accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png"></div>
                </div>
                <div style="margin-top:12px;display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary btn-sm">رفع</button>
                    <button type="button" onclick="this.closest('#attachmentForm').style.display='none'" class="btn btn-ghost btn-sm">إلغاء</button>
                </div>
            </form>
        </div>
        @endif

        @forelse($mosque->attachments as $attachment)
        <div style="display:flex;align-items:center;gap:12px;padding:12px 0;{{ !$loop->last ? 'border-bottom:1px solid var(--stone-100);' : '' }}">
            <div style="width:40px;height:40px;border-radius:8px;background:var(--stone-100);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--stone-500)" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
            </div>
            <div style="flex:1;min-width:0;">
                <div style="font-weight:700;font-size:13px;">{{ $attachment->title ?? 'مرفق' }}</div>
                <div style="font-size:11.5px;color:var(--stone-500);">{{ $attachment->file_type ?? 'ملف' }} — {{ $attachment->created_at->format('Y-m-d') }}</div>
            </div>
            <a href="{{ route('files.download', $attachment->file_path) }}" target="_blank" class="icon-btn" title="تحميل"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg></a>
        </div>
        @empty
        <div class="empty-state">لا توجد مرفقات</div>
        @endforelse
    </div>
</div>
@endif

@endsection
