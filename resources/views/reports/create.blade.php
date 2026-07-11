@extends('layouts.app')
@section('page-title', 'بلاغ جديد')
@section('breadcrumb', 'الرئيسية / البلاغات والصيانة / بلاغ جديد')
@section('content')
<div class="panel"><div class="panel-header"><h3>إنشاء بلاغ صيانة جديد</h3></div>
<div class="panel-body">
    @if ($errors->any())<div class="alert-error">@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>@endif
    <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data">
        @csrf
        <h4 style="font-size:14px;font-weight:800;color:var(--stone-700);margin-bottom:14px;padding-bottom:8px;border-bottom:1px solid var(--stone-100);">بيانات البلاغ</h4>
        <div class="form-grid">
            <div class="field"><label>المسجد *</label><select name="mosque_id" required><option value="">اختر المسجد</option>@foreach($mosques as $m)<option value="{{ $m->id }}" {{ old('mosque_id')==$m->id?'selected':'' }}>{{ $m->name }}</option>@endforeach</select></div>
            <div class="field"><label>التصنيف *</label><select name="category" required><option value="electrical" {{ old('category')=='electrical'?'selected':'' }}>كهرباء</option><option value="plumbing" {{ old('category')=='plumbing'?'selected':'' }}>سباكة</option><option value="ac" {{ old('category')=='ac'?'selected':'' }}>تكييف</option><option value="structural" {{ old('category')=='structural'?'selected':'' }}>إنشائي</option><option value="cleaning" {{ old('category')=='cleaning'?'selected':'' }}>نظافة</option><option value="other" {{ old('category','other')=='other'?'selected':'' }}>أخرى</option></select></div>
            <div class="field"><label>الأولوية *</label><select name="priority" required><option value="low" {{ old('priority')=='low'?'selected':'' }}>منخفضة</option><option value="medium" {{ old('priority','medium')=='medium'?'selected':'' }}>متوسطة</option><option value="high" {{ old('priority')=='high'?'selected':'' }}>عالية</option><option value="urgent" {{ old('priority')=='urgent'?'selected':'' }}>عاجلة</option></select></div>
        </div>
        <div class="field" style="margin-top:16px;"><label>عنوان البلاغ *</label><input name="title" value="{{ old('title') }}" required maxlength="200"></div>
        <div class="field" style="margin-top:12px;"><label>الوصف التفصيلي</label><textarea name="description" rows="4">{{ old('description') }}</textarea></div>

        <h4 style="font-size:14px;font-weight:800;color:var(--stone-700);margin:20px 0 14px;padding-bottom:8px;border-bottom:1px solid var(--stone-100);">المرفقات</h4>
        <div class="field"><label>صور أو مستندات مرفقة (اختياري، حتى 5 ملفات)</label><input type="file" name="attachments[]" multiple accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" style="padding:8px;"></div>

        <div style="margin-top:20px;display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">إنشاء البلاغ</button>
            <a href="{{ route('reports.index') }}" class="btn btn-ghost">إلغاء</a>
        </div>
    </form>
</div></div>
@endsection
