@extends('layouts.app')
@section('page-title', 'زيارة ' . ($visit->mosque->name ?? ''))
@section('breadcrumb', 'الرئيسية / الزيارات الميدانية / تفاصيل الزيارة')
@section('content')

<div class="detail-header">
    <div class="cover"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s7-6.5 7-11.5A7 7 0 0 0 5 9.5C5 14.5 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.3"/></svg></div>
    <div style="flex:1;min-width:0;">
        <h2 style="font-size:18px;font-weight:800;">
            {{ $visit->mosque->name ?? '—' }}
            @switch($visit->status)@case('draft')<span class="badge badge-neutral" style="margin-right:8px;">مسودة</span>@break@case('submitted')<span class="badge badge-info" style="margin-right:8px;">مُرسلة</span>@break@case('reviewed')<span class="badge badge-success" style="margin-right:8px;">تمت المراجعة</span>@endswitch
        </h2>
        <div class="meta">
            <span class="mono">{{ $visit->visit_date->format('Y-m-d') }}</span>
            <span>{{ $visit->visitor->name ?? '—' }}</span>
            <span>@switch($visit->purpose)@case('routine_check')فحص دوري@break@case('report_followup')متابعة بلاغ@break@case('project_followup')متابعة مشروع@break@default أخرى@endswitch</span>
            @if($visit->relatedReport)<span>مرتبط ببلاغ: {{ $visit->relatedReport->title }}</span>@endif
        </div>
    </div>
    <div style="display:flex;gap:8px;flex-shrink:0;">
        @if(auth()->user()->hasPermission('visits.edit'))
        <a href="{{ route('visits.edit', $visit) }}" class="btn btn-ghost btn-sm">تعديل</a>
        @endif
    </div>
</div>

{{-- Notes --}}
@if($visit->notes)
<div class="panel"><div class="panel-header"><h3>ملاحظات الزيارة</h3></div>
<div class="panel-body">
    <p style="font-size:13.5px;line-height:1.9;color:var(--stone-700);white-space:pre-wrap;">{{ $visit->notes }}</p>
</div></div>
@endif

{{-- Photos: Before --}}
<div class="panel">
    <div class="panel-header">
        <h3>صور قبل</h3>
        @if(auth()->user()->hasPermission('visits.edit'))
        <button onclick="document.getElementById('beforeForm').style.display='block'" class="btn btn-primary btn-sm">+ رفع صور قبل</button>
        @endif
    </div>
    <div class="panel-body">
        @if(auth()->user()->hasPermission('visits.edit'))
        <div id="beforeForm" style="display:none;margin-bottom:20px;padding:16px;background:var(--stone-50);border-radius:8px;">
            <form method="POST" action="{{ route('visits.photos.store', $visit) }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="photo_type" value="before">
                <div class="field"><label>اختر الصور (حتى 5)</label><input type="file" name="photos[]" multiple accept="image/jpeg,image/png" required></div>
                <div style="margin-top:12px;display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary btn-sm">رفع</button>
                    <button type="button" onclick="this.closest('#beforeForm').style.display='none'" class="btn btn-ghost btn-sm">إلغاء</button>
                </div>
            </form>
        </div>
        @endif

        @php $beforePhotos = $visit->photos->where('photo_type', 'before'); @endphp
        @if($beforePhotos->count())
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px;">
            @foreach($beforePhotos as $photo)
            <div style="position:relative;border-radius:8px;overflow:hidden;border:1px solid var(--stone-100);">
                <img src="{{ route('files.download', $photo->file_path) }}" alt="{{ $photo->caption }}" style="width:100%;height:140px;object-fit:cover;display:block;">
                @if($photo->caption)<div style="padding:6px 8px;font-size:11px;color:var(--stone-500);">{{ $photo->caption }}</div>@endif
                @if(auth()->user()->hasPermission('visits.edit'))
                <form method="POST" action="{{ route('visits.photos.destroy', $photo) }}" onsubmit="return confirm('حذف الصورة؟');" style="position:absolute;top:6px;left:6px;">
                    @csrf @method('DELETE')
                    <button type="submit" class="icon-btn danger" style="width:24px;height:24px;" title="حذف"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
                </form>
                @endif
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state" style="padding:20px;">لا توجد صور قبل</div>
        @endif
    </div>
</div>

{{-- Photos: After --}}
<div class="panel">
    <div class="panel-header">
        <h3>صور بعد</h3>
        @if(auth()->user()->hasPermission('visits.edit'))
        <button onclick="document.getElementById('afterForm').style.display='block'" class="btn btn-primary btn-sm">+ رفع صور بعد</button>
        @endif
    </div>
    <div class="panel-body">
        @if(auth()->user()->hasPermission('visits.edit'))
        <div id="afterForm" style="display:none;margin-bottom:20px;padding:16px;background:var(--stone-50);border-radius:8px;">
            <form method="POST" action="{{ route('visits.photos.store', $visit) }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="photo_type" value="after">
                <div class="field"><label>اختر الصور (حتى 5)</label><input type="file" name="photos[]" multiple accept="image/jpeg,image/png" required></div>
                <div style="margin-top:12px;display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary btn-sm">رفع</button>
                    <button type="button" onclick="this.closest('#afterForm').style.display='none'" class="btn btn-ghost btn-sm">إلغاء</button>
                </div>
            </form>
        </div>
        @endif

        @php $afterPhotos = $visit->photos->where('photo_type', 'after'); @endphp
        @if($afterPhotos->count())
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px;">
            @foreach($afterPhotos as $photo)
            <div style="position:relative;border-radius:8px;overflow:hidden;border:1px solid var(--stone-100);">
                <img src="{{ route('files.download', $photo->file_path) }}" alt="{{ $photo->caption }}" style="width:100%;height:140px;object-fit:cover;display:block;">
                @if($photo->caption)<div style="padding:6px 8px;font-size:11px;color:var(--stone-500);">{{ $photo->caption }}</div>@endif
                @if(auth()->user()->hasPermission('visits.edit'))
                <form method="POST" action="{{ route('visits.photos.destroy', $photo) }}" onsubmit="return confirm('حذف الصورة؟');" style="position:absolute;top:6px;left:6px;">
                    @csrf @method('DELETE')
                    <button type="submit" class="icon-btn danger" style="width:24px;height:24px;" title="حذف"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
                </form>
                @endif
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state" style="padding:20px;">لا توجد صور بعد</div>
        @endif
    </div>
</div>

@endsection
