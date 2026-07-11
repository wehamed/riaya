@extends('layouts.app')
@section('page-title', 'إضافة مسجد جديد')
@section('breadcrumb', 'الرئيسية / إدارة المساجد / إضافة جديد')
@section('content')
<div class="panel"><div class="panel-header"><h3>إضافة مسجد جديد</h3></div>
<div class="panel-body">
    @if ($errors->any())<div class="alert-error">@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>@endif
    <form method="POST" action="{{ route('mosques.store') }}" enctype="multipart/form-data">
        @csrf
        <h4 style="font-size:14px;font-weight:800;color:var(--stone-700);margin-bottom:14px;padding-bottom:8px;border-bottom:1px solid var(--stone-100);">البيانات الأساسية</h4>
        <div class="form-grid">
            <div class="field"><label>اسم المسجد *</label><input name="name" value="{{ old('name') }}" required maxlength="200"></div>
            <div class="field"><label>الرقم التعريفي *</label><input name="code" value="{{ old('code') }}" required maxlength="50" placeholder="مثال: MSQ-1001"></div>
            <div class="field"><label>القطاع *</label><select name="region_id" required><option value="">اختر القطاع</option>@foreach($regions as $r)<option value="{{ $r->id }}" {{ old('region_id')==$r->id?'selected':'' }}>{{ $r->name }}</option>@endforeach</select></div>
            <div class="field"><label>المدينة</label><input name="city" value="{{ old('city') }}" maxlength="100"></div>
            <div class="field"><label>الحي</label><input name="neighborhood" value="{{ old('neighborhood') }}" maxlength="100"></div>
            <div class="field"><label>العنوان التفصيلي</label><input name="address" value="{{ old('address') }}" maxlength="255"></div>
            <div class="field"><label>الطاقة الاستيعابية</label><input type="number" name="capacity" value="{{ old('capacity') }}" min="0"></div>
            <div class="field"><label>سنة البناء</label><input type="number" name="construction_year" value="{{ old('construction_year') }}" min="1900" max="{{ date('Y') }}"></div>
            <div class="field"><label>نوع الملكية</label><select name="ownership_type"><option value="">اختر</option><option value="waqf" {{ old('ownership_type')=='waqf'?'selected':'' }}>وقف</option><option value="private" {{ old('ownership_type')=='private'?'selected':'' }}>أهلي</option><option value="government" {{ old('ownership_type')=='government'?'selected':'' }}>حكومي</option></select></div>
            <div class="field"><label>الحالة *</label><select name="status" required><option value="active" {{ old('status','active')=='active'?'selected':'' }}>نشط</option><option value="under_maintenance" {{ old('status')=='under_maintenance'?'selected':'' }}>تحت الصيانة</option><option value="closed" {{ old('status')=='closed'?'selected':'' }}>مغلق</option></select></div>
        </div>

        <h4 style="font-size:14px;font-weight:800;color:var(--stone-700);margin:20px 0 14px;padding-bottom:8px;border-bottom:1px solid var(--stone-100);">بيانات الأفراد</h4>
        <div class="form-grid">
            <div class="field"><label>اسم الإمام</label><input name="imam_name" value="{{ old('imam_name') }}" maxlength="150"></div>
            <div class="field"><label>جوال الإمام</label><input name="imam_phone" value="{{ old('imam_phone') }}" maxlength="20" placeholder="05xxxxxxxx"></div>
            <div class="field"><label>اسم المؤذن</label><input name="muezzin_name" value="{{ old('muezzin_name') }}" maxlength="150"></div>
        </div>

        <h4 style="font-size:14px;font-weight:800;color:var(--stone-700);margin:20px 0 14px;padding-bottom:8px;border-bottom:1px solid var(--stone-100);">الموقع الجغرافي</h4>
        <div class="form-grid">
            <div class="field"><label>خط العرض (Latitude)</label><input type="number" step="0.0000001" name="latitude" value="{{ old('latitude') }}" placeholder="مثال: 24.7136000"></div>
            <div class="field"><label>خط الطول (Longitude)</label><input type="number" step="0.0000001" name="longitude" value="{{ old('longitude') }}" placeholder="مثال: 46.6753000"></div>
        </div>

        <h4 style="font-size:14px;font-weight:800;color:var(--stone-700);margin:20px 0 14px;padding-bottom:8px;border-bottom:1px solid var(--stone-100);">صورة الغلاف والمرفقات</h4>
        <div class="form-grid">
            <div class="field"><label>صورة الغلاف</label><input type="file" name="cover_image" accept="image/jpeg,image/png"></div>
            <div class="field"><label>مرفق إضافي (اختياري)</label><input type="file" name="attachment" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png"></div>
        </div>

        <div class="field" style="margin-top:16px;"><label>ملاحظات عامة</label><textarea name="notes" rows="3">{{ old('notes') }}</textarea></div>

        <div style="margin-top:20px;display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">حفظ المسجد</button>
            <a href="{{ route('mosques.index') }}" class="btn btn-ghost">إلغاء</a>
        </div>
    </form>
</div></div>
@endsection
