@extends('layouts.app')
@section('page-title', 'سجل حوكمة جديد')
@section('breadcrumb', 'الرئيسية / الحوكمة والشفافية / جديد')
@section('content')
<div class="panel"><div class="panel-header"><h3>إضافة سجل حوكمة</h3></div>
<div class="panel-body">
    @if ($errors->any())<div class="alert-error">@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>@endif
    <form method="POST" action="{{ route('governance.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="field"><label>العنوان *</label><input name="title" value="{{ old('title') }}" required maxlength="200"></div>
            <div class="field"><label>النوع *</label><select name="type" required><option value="policy" {{ old('type')=='policy'?'selected':'' }}>سياسة</option><option value="disclosure" {{ old('type')=='disclosure'?'selected':'' }}>كشف</option><option value="meeting_minutes" {{ old('type')=='meeting_minutes'?'selected':'' }}>محضر اجتماع</option><option value="other" {{ old('type','other')=='other'?'selected':'' }}>أخرى</option></select></div>
            <div class="field"><label>تاريخ الكشف/الاجتماع</label><input name="disclosure_date" type="date" value="{{ old('disclosure_date') }}"></div>
        </div>
        <div class="field" style="margin-top:14px;"><label>الوصف</label><textarea name="description" rows="3">{{ old('description') }}</textarea></div>
        <div class="field" style="margin-top:14px;"><label>الملف المرفق</label><input type="file" name="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"></div>
        <div style="margin-top:16px;display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">إضافة السجل</button>
            <a href="{{ route('governance.index') }}" class="btn btn-ghost">إلغاء</a>
        </div>
    </form>
</div></div>
@endsection
