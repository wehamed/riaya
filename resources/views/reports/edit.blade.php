@extends('layouts.app')
@section('page-title', 'تعديل البلاغ')
@section('breadcrumb', 'الرئيسية / البلاغات والصيانة / تعديل')
@section('content')
<div class="panel"><div class="panel-header"><h3>تعديل بلاغ الصيانة</h3></div>
<div class="panel-body">
    @if ($errors->any())<div class="alert-error">@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>@endif
    <form method="POST" action="{{ route('reports.update', $report) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <h4 style="font-size:14px;font-weight:800;color:var(--stone-700);margin-bottom:14px;padding-bottom:8px;border-bottom:1px solid var(--stone-100);">بيانات البلاغ</h4>
        <div class="form-grid">
            <div class="field"><label>المسجد *</label><select name="mosque_id" required disabled><option value="">اختر المسجد</option>@foreach($mosques as $m)<option value="{{ $m->id }}" {{ old('mosque_id',$report->mosque_id)==$m->id?'selected':'' }}>{{ $m->name }}</option>@endforeach</select></div>
            <div class="field"><label>التصنيف *</label><select name="category" required><option value="electrical" {{ old('category',$report->category)=='electrical'?'selected':'' }}>كهرباء</option><option value="plumbing" {{ old('category',$report->category)=='plumbing'?'selected':'' }}>سباكة</option><option value="ac" {{ old('category',$report->category)=='ac'?'selected':'' }}>تكييف</option><option value="structural" {{ old('category',$report->category)=='structural'?'selected':'' }}>إنشائي</option><option value="cleaning" {{ old('category',$report->category)=='cleaning'?'selected':'' }}>نظافة</option><option value="other" {{ old('category',$report->category)=='other'?'selected':'' }}>أخرى</option></select></div>
            <div class="field"><label>الأولوية *</label><select name="priority" required><option value="low" {{ old('priority',$report->priority)=='low'?'selected':'' }}>منخفضة</option><option value="medium" {{ old('priority',$report->priority)=='medium'?'selected':'' }}>متوسطة</option><option value="high" {{ old('priority',$report->priority)=='high'?'selected':'' }}>عالية</option><option value="urgent" {{ old('priority',$report->priority)=='urgent'?'selected':'' }}>عاجلة</option></select></div>
            <div class="field"><label>المكلف بالمتابعة</label><select name="assigned_to"><option value="">غير مكلف</option>@foreach($users as $u)<option value="{{ $u->id }}" {{ old('assigned_to',$report->assigned_to)==$u->id?'selected':'' }}>{{ $u->name }}</option>@endforeach</select></div>
        </div>
        <div class="field" style="margin-top:16px;"><label>عنوان البلاغ *</label><input name="title" value="{{ old('title', $report->title) }}" required maxlength="200"></div>
        <div class="field" style="margin-top:12px;"><label>الوصف التفصيلي</label><textarea name="description" rows="4">{{ old('description', $report->description) }}</textarea></div>

        <h4 style="font-size:14px;font-weight:800;color:var(--stone-700);margin:20px 0 14px;padding-bottom:8px;border-bottom:1px solid var(--stone-100);">مرفقات إضافية</h4>
        <div class="field"><label>إضافة مرفقات جديدة (اختياري)</label><input type="file" name="attachments[]" multiple accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" style="padding:8px;"></div>

        <div style="margin-top:20px;display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">تحديث البلاغ</button>
            <a href="{{ route('reports.show', $report) }}" class="btn btn-ghost">إلغاء</a>
        </div>
    </form>
</div></div>
@endsection
