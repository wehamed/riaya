@extends('layouts.app')
@section('page-title', 'مشروع جديد')
@section('breadcrumb', 'الرئيسية / المشاريع والمبادرات / مشروع جديد')
@section('content')
<div class="panel"><div class="panel-header"><h3>إنشاء مشروع جديد</h3></div>
<div class="panel-body">
    @if ($errors->any())<div class="alert-error">@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>@endif
    <form method="POST" action="{{ route('projects.store') }}">
        @csrf
        <h4 style="font-size:14px;font-weight:800;color:var(--stone-700);margin-bottom:14px;padding-bottom:8px;border-bottom:1px solid var(--stone-100);">بيانات المشروع</h4>
        <div class="form-grid">
            <div class="field"><label>اسم المشروع *</label><input name="title" value="{{ old('title') }}" required maxlength="200"></div>
            <div class="field"><label>التصنيف *</label><select name="category" required><option value="renovation" {{ old('category')=='renovation'?'selected':'' }}>صيانة وترميم</option><option value="equipment" {{ old('category')=='equipment'?'selected':'' }}>تجهيزات</option><option value="awareness" {{ old('category')=='awareness'?'selected':'' }}>برامج توعوية</option><option value="other" {{ old('category','other')=='other'?'selected':'' }}>أخرى</option></select></div>
            <div class="field"><label>الحالة *</label><select name="status" required><option value="planned" {{ old('status','planned')=='planned'?'selected':'' }}>مخطط</option><option value="ongoing" {{ old('status')=='ongoing'?'selected':'' }}>قيد التنفيذ</option><option value="completed" {{ old('status')=='completed'?'selected':'' }}>منتهي</option><option value="cancelled" {{ old('status')=='cancelled'?'selected':'' }}>ملغي</option></select></div>
            <div class="field"><label>الميزانية المعتمدة</label><input name="budget" type="number" step="0.01" min="0" value="{{ old('budget') }}"></div>
            <div class="field"><label>تاريخ البداية</label><input name="start_date" type="date" value="{{ old('start_date') }}"></div>
            <div class="field"><label>تاريخ النهاية</label><input name="end_date" type="date" value="{{ old('end_date') }}"></div>
        </div>
        <div class="field" style="margin-top:16px;"><label>الوصف</label><textarea name="description" rows="3">{{ old('description') }}</textarea></div>

        <h4 style="font-size:14px;font-weight:800;color:var(--stone-700);margin:20px 0 14px;padding-bottom:8px;border-bottom:1px solid var(--stone-100);">المساجد المرتبطة</h4>
        <div class="field">
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:8px;">
                @foreach($mosques as $m)
                <label style="display:flex;align-items:center;gap:8px;padding:10px;background:var(--stone-50);border-radius:8px;cursor:pointer;font-size:13px;">
                    <input type="checkbox" name="mosque_ids[]" value="{{ $m->id }}" {{ in_array($m->id, old('mosque_ids', [])) ? 'checked' : '' }}>
                    {{ $m->name }}
                </label>
                @endforeach
            </div>
        </div>

        <div style="margin-top:20px;display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">إنشاء المشروع</button>
            <a href="{{ route('projects.index') }}" class="btn btn-ghost">إلغاء</a>
        </div>
    </form>
</div></div>
@endsection
