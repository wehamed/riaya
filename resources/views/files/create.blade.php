@extends('layouts.app')
@section('page-title', 'ملف جديد')
@section('breadcrumb', 'الرئيسية / الملفات والتقارير / جديد')
@section('content')
<div class="panel"><div class="panel-header"><h3>إضافة ملف أو تقرير</h3></div>
<div class="panel-body">
    @if ($errors->any())<div class="alert-error">@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>@endif
    <form method="POST" action="{{ route('files.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="field"><label>العنوان *</label><input name="title" value="{{ old('title') }}" required maxlength="200"></div>
            <div class="field"><label>النوع *</label><select name="type" required><option value="report" {{ old('type')=='report'?'selected':'' }}>تقرير</option><option value="file" {{ old('type','file')=='file'?'selected':'' }}>ملف</option></select></div>
            <div class="field"><label>وحدة الربط</label><select name="related_module"><option value="">— بدون وحدة —</option><option value="mosque" {{ old('related_module')=='mosque'?'selected':'' }}>مسجد</option><option value="project" {{ old('related_module')=='project'?'selected':'' }}>مشروع</option><option value="visit" {{ old('related_module')=='visit'?'selected':'' }}>زيارة ميدانية</option><option value="report" {{ old('related_module')=='report'?'selected':'' }}>بلاغ/صيانة</option><option value="files_report" {{ old('related_module')=='files_report'?'selected':'' }}>ملف/تقرير</option></select></div>
            <div class="field"><label>معرف الوحدة</label><input name="related_id" type="number" min="1" value="{{ old('related_id') }}"></div>
        </div>
        <div class="field" style="margin-top:14px;"><label>الملف المرفق</label><input type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"></div>
        <div class="field" style="margin-top:14px;"><label>ملاحظات</label><textarea name="notes" rows="2">{{ old('notes') }}</textarea></div>
        <div style="margin-top:16px;display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">إضافة الملف</button>
            <a href="{{ route('files.index') }}" class="btn btn-ghost">إلغاء</a>
        </div>
    </form>
</div></div>
@endsection
