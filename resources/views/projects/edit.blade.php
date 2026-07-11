@extends('layouts.app')
@section('page-title', 'تعديل: ' . $project->title)
@section('breadcrumb', 'الرئيسية / المشاريع والمبادرات / تعديل')
@section('content')
<div class="panel"><div class="panel-header"><h3>تعديل المشروع</h3></div>
<div class="panel-body">
    @if ($errors->any())<div class="alert-error">@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>@endif
    <form method="POST" action="{{ route('projects.update', $project) }}">
        @csrf @method('PUT')
        <h4 style="font-size:14px;font-weight:800;color:var(--stone-700);margin-bottom:14px;padding-bottom:8px;border-bottom:1px solid var(--stone-100);">بيانات المشروع</h4>
        <div class="form-grid">
            <div class="field"><label>اسم المشروع *</label><input name="title" value="{{ old('title', $project->title) }}" required maxlength="200"></div>
            <div class="field"><label>التصنيف *</label><select name="category" required><option value="renovation" {{ old('category',$project->category)=='renovation'?'selected':'' }}>صيانة وترميم</option><option value="equipment" {{ old('category',$project->category)=='equipment'?'selected':'' }}>تجهيزات</option><option value="awareness" {{ old('category',$project->category)=='awareness'?'selected':'' }}>برامج توعوية</option><option value="other" {{ old('category',$project->category)=='other'?'selected':'' }}>أخرى</option></select></div>
            <div class="field"><label>الحالة *</label><select name="status" required><option value="planned" {{ old('status',$project->status)=='planned'?'selected':'' }}>مخطط</option><option value="ongoing" {{ old('status',$project->status)=='ongoing'?'selected':'' }}>قيد التنفيذ</option><option value="completed" {{ old('status',$project->status)=='completed'?'selected':'' }}>منتهي</option><option value="cancelled" {{ old('status',$project->status)=='cancelled'?'selected':'' }}>ملغي</option></select></div>
            <div class="field"><label>الميزانية المعتمدة</label><input name="budget" type="number" step="0.01" min="0" value="{{ old('budget', $project->budget) }}"></div>
            <div class="field"><label>تاريخ البداية</label><input name="start_date" type="date" value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}"></div>
            <div class="field"><label>تاريخ النهاية</label><input name="end_date" type="date" value="{{ old('end_date', $project->end_date?->format('Y-m-d')) }}"></div>
        </div>
        <div class="field" style="margin-top:16px;"><label>الوصف</label><textarea name="description" rows="3">{{ old('description', $project->description) }}</textarea></div>

        <h4 style="font-size:14px;font-weight:800;color:var(--stone-700);margin:20px 0 14px;padding-bottom:8px;border-bottom:1px solid var(--stone-100);">المساجد المرتبطة</h4>
        <div class="field">
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:8px;">
                @foreach($mosques as $m)
                <label style="display:flex;align-items:center;gap:8px;padding:10px;background:var(--stone-50);border-radius:8px;cursor:pointer;font-size:13px;">
                    <input type="checkbox" name="mosque_ids[]" value="{{ $m->id }}" {{ $project->mosques->contains($m->id) ? 'checked' : '' }}>
                    {{ $m->name }}
                </label>
                @endforeach
            </div>
        </div>

        <div style="margin-top:20px;display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">تحديث المشروع</button>
            <a href="{{ route('projects.show', $project) }}" class="btn btn-ghost">إلغاء</a>
        </div>
    </form>
</div></div>
@endsection
