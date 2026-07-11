@extends('layouts.app')
@section('page-title', 'تعديل: ' . $mosque->name)
@section('breadcrumb', 'الرئيسية / إدارة المساجد / تعديل')
@section('content')
<div class="panel"><div class="panel-header"><h3>تعديل بيانات المسجد</h3></div>
<div class="panel-body">
    @if ($errors->any())<div class="alert-error">@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>@endif
    <form method="POST" action="{{ route('mosques.update', $mosque) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <h4 style="font-size:14px;font-weight:800;color:var(--stone-700);margin-bottom:14px;padding-bottom:8px;border-bottom:1px solid var(--stone-100);">البيانات الأساسية</h4>
        <div class="form-grid">
            <div class="field"><label>اسم المسجد *</label><input name="name" value="{{ old('name', $mosque->name) }}" required maxlength="200"></div>
            <div class="field"><label>الرقم التعريفي *</label><input name="code" value="{{ old('code', $mosque->code) }}" required maxlength="50"></div>
            <div class="field"><label>القطاع *</label><select name="region_id" required><option value="">اختر القطاع</option>@foreach($regions as $r)<option value="{{ $r->id }}" {{ old('region_id',$mosque->region_id)==$r->id?'selected':'' }}>{{ $r->name }}</option>@endforeach</select></div>
            <div class="field"><label>المدينة</label><input name="city" value="{{ old('city', $mosque->city) }}" maxlength="100"></div>
            <div class="field"><label>الحي</label><input name="neighborhood" value="{{ old('neighborhood', $mosque->neighborhood) }}" maxlength="100"></div>
            <div class="field"><label>العنوان التفصيلي</label><input name="address" value="{{ old('address', $mosque->address) }}" maxlength="255"></div>
            <div class="field"><label>الطاقة الاستيعابية</label><input type="number" name="capacity" value="{{ old('capacity', $mosque->capacity) }}" min="0"></div>
            <div class="field"><label>سنة البناء</label><input type="number" name="construction_year" value="{{ old('construction_year', $mosque->construction_year) }}" min="1900" max="{{ date('Y') }}"></div>
            <div class="field"><label>نوع الملكية</label><select name="ownership_type"><option value="">اختر</option><option value="waqf" {{ old('ownership_type',$mosque->ownership_type)=='waqf'?'selected':'' }}>وقف</option><option value="private" {{ old('ownership_type',$mosque->ownership_type)=='private'?'selected':'' }}>أهلي</option><option value="government" {{ old('ownership_type',$mosque->ownership_type)=='government'?'selected':'' }}>حكومي</option></select></div>
            <div class="field"><label>الحالة *</label><select name="status" required><option value="active" {{ old('status',$mosque->status)=='active'?'selected':'' }}>نشط</option><option value="under_maintenance" {{ old('status',$mosque->status)=='under_maintenance'?'selected':'' }}>تحت الصيانة</option><option value="closed" {{ old('status',$mosque->status)=='closed'?'selected':'' }}>مغلق</option></select></div>
        </div>

        <h4 style="font-size:14px;font-weight:800;color:var(--stone-700);margin:20px 0 14px;padding-bottom:8px;border-bottom:1px solid var(--stone-100);">بيانات الأفراد</h4>
        <div class="form-grid">
            <div class="field"><label>اسم الإمام</label><input name="imam_name" value="{{ old('imam_name', $mosque->imam_name) }}" maxlength="150"></div>
            <div class="field"><label>جوال الإمام</label><input name="imam_phone" value="{{ old('imam_phone', $mosque->imam_phone) }}" maxlength="20"></div>
            <div class="field"><label>اسم المؤذن</label><input name="muezzin_name" value="{{ old('muezzin_name', $mosque->muezzin_name) }}" maxlength="150"></div>
        </div>

        <h4 style="font-size:14px;font-weight:800;color:var(--stone-700);margin:20px 0 14px;padding-bottom:8px;border-bottom:1px solid var(--stone-100);">الموقع الجغرافي</h4>
        <div class="form-grid">
            <div class="field"><label>خط العرض (Latitude)</label><input type="number" step="0.0000001" name="latitude" value="{{ old('latitude', $mosque->latitude) }}"></div>
            <div class="field"><label>خط الطول (Longitude)</label><input type="number" step="0.0000001" name="longitude" value="{{ old('longitude', $mosque->longitude) }}"></div>
        </div>

        <h4 style="font-size:14px;font-weight:800;color:var(--stone-700);margin:20px 0 14px;padding-bottom:8px;border-bottom:1px solid var(--stone-100);">الصورة والمرفقات</h4>
        <div class="form-grid">
            <div class="field"><label>صورة الغلاف الجديدة (اترك فارغة للاحتفاظ الحالية)</label><input type="file" name="cover_image" accept="image/jpeg,image/png"></div>
            @if($mosque->cover_image_path)
            <div class="field"><label>الصورة الحالية</label><div style="padding:8px;background:var(--stone-50);border-radius:8px;font-size:12px;color:var(--stone-500);">{{ $mosque->cover_image_path }}</div></div>
            @endif
        </div>

        <div class="field" style="margin-top:16px;"><label>ملاحظات عامة</label><textarea name="notes" rows="3">{{ old('notes', $mosque->notes) }}</textarea></div>

        <div style="margin-top:20px;display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">تحديث البيانات</button>
            <a href="{{ route('mosques.show', $mosque) }}" class="btn btn-ghost">إلغاء</a>
        </div>
    </form>
</div></div>
@endsection
