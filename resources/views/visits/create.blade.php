@extends('layouts.app')
@section('page-title', 'تسجيل زيارة جديدة')
@section('breadcrumb', 'الرئيسية / الزيارات الميدانية / تسجيل زيارة')
@section('content')
<div class="panel"><div class="panel-header"><h3>تسجيل زيارة ميدانية جديدة</h3></div>
<div class="panel-body">
    @if ($errors->any())<div class="alert-error">@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>@endif
    <form method="POST" action="{{ route('visits.store') }}">
        @csrf
        <h4 style="font-size:14px;font-weight:800;color:var(--stone-700);margin-bottom:14px;padding-bottom:8px;border-bottom:1px solid var(--stone-100);">بيانات الزيارة</h4>
        <div class="form-grid">
            <div class="field"><label>المسجد *</label><select name="mosque_id" required><option value="">اختر المسجد</option>@foreach($mosques as $m)<option value="{{ $m->id }}" {{ old('mosque_id')==$m->id?'selected':'' }}>{{ $m->name }}</option>@endforeach</select></div>
            <div class="field"><label>تاريخ الزيارة *</label><input name="visit_date" type="date" value="{{ old('visit_date', date('Y-m-d')) }}" required></div>
            <div class="field"><label>الغرض من الزيارة *</label><select name="purpose" required><option value="routine_check" {{ old('purpose')=='routine_check'?'selected':'' }}>فحص دوري</option><option value="report_followup" {{ old('purpose')=='report_followup'?'selected':'' }}>متابعة بلاغ</option><option value="project_followup" {{ old('purpose')=='project_followup'?'selected':'' }}>متابعة مشروع</option><option value="other" {{ old('purpose')=='other'?'selected':'' }}>أخرى</option></select></div>
            <div class="field"><label>مرتبط ببلاغ (اختياري)</label><select name="related_report_id"><option value="">بدون بلاغ</option>@foreach($reports as $r)<option value="{{ $r->id }}" {{ old('related_report_id')==$r->id?'selected':'' }}>{{ $r->title }}</option>@endforeach</select></div>
            <div class="field"><label>حالة التوثيق *</label><select name="status" required><option value="draft" {{ old('status','draft')=='draft'?'selected':'' }}>مسودة</option><option value="submitted" {{ old('status')=='submitted'?'selected':'' }}>مُرسلة</option></select></div>
        </div>
        <div class="field" style="margin-top:16px;"><label>ملاحظات الزيارة</label><textarea name="notes" rows="4">{{ old('notes') }}</textarea></div>

        <div style="margin-top:20px;display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">تسجيل الزيارة</button>
            <a href="{{ route('visits.index') }}" class="btn btn-ghost">إلغاء</a>
        </div>
    </form>
</div></div>
@endsection
