@extends('layouts.app')
@section('page-title', 'تعديل: ' . $record->title)
@section('breadcrumb', 'الرئيسية / الحوكمة والشفافية / تعديل')
@section('content')
<div class="panel"><div class="panel-header"><h3>تعديل سجل الحوكمة</h3></div>
<div class="panel-body">
    @if ($errors->any())<div class="alert-error">@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>@endif
    <form method="POST" action="{{ route('governance.update', $record) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-grid">
            <div class="field"><label>العنوان *</label><input name="title" value="{{ old('title', $record->title) }}" required maxlength="200"></div>
            <div class="field"><label>النوع *</label><select name="type" required><option value="policy" {{ old('type',$record->type)=='policy'?'selected':'' }}>سياسة</option><option value="disclosure" {{ old('type',$record->type)=='disclosure'?'selected':'' }}>كشف</option><option value="meeting_minutes" {{ old('type',$record->type)=='meeting_minutes'?'selected':'' }}>محضر اجتماع</option><option value="other" {{ old('type',$record->type)=='other'?'selected':'' }}>أخرى</option></select></div>
            <div class="field"><label>الحالة</label><select name="status"><option value="draft" {{ old('status',$record->status)=='draft'?'selected':'' }}>مسودة</option><option value="published" {{ old('status',$record->status)=='published'?'selected':'' }}>منشور</option></select></div>
            <div class="field"><label>تاريخ الكشف/الاجتماع</label><input name="disclosure_date" type="date" value="{{ old('disclosure_date', $record->disclosure_date?->format('Y-m-d')) }}"></div>
        </div>
        <div class="field" style="margin-top:14px;"><label>الوصف</label><textarea name="description" rows="3">{{ old('description', $record->description) }}</textarea></div>
        <div class="field" style="margin-top:14px;">
            <label>الملف المرفق@if($record->file_path) <span style="font-weight:400;color:var(--stone-400);">({{ basename($record->file_path) }} - سيُستبدل)</span>@endif</label>
            <input type="file" name="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
        </div>
        <div style="margin-top:16px;display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">تحديث السجل</button>
            <a href="{{ route('governance.show', $record) }}" class="btn btn-ghost">إلغاء</a>
        </div>
    </form>
</div></div>
@endsection
