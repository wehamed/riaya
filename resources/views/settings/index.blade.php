@extends('layouts.app')
@section('page-title', 'الإعدادات والتحديثات')
@section('breadcrumb', 'الرئيسية / الإعدادات والتحديثات')
@section('content')
<div class="panel">
    <div class="panel-header"><h3>الإعدادات العامة</h3></div>
    <div class="panel-body">
        @if ($errors->any())<div class="alert-error">@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>@endif
        <form method="POST" action="{{ route('settings.update') }}">
            @csrf @method('PUT')
            <div class="form-grid">
                <div class="field"><label>اسم التطبيق</label><input name="app_name" value="{{ old('app_name', $settings->app_name ?? 'رعاية') }}"></div>
                <div class="field"><label>البريد الإلكتروني للدعم</label><input name="support_email" type="email" value="{{ old('support_email', $settings->support_email ?? '') }}"></div>
                <div class="field"><label>عدد العناصر لكل صفحة (باجينيشن)</label><input name="pagination" type="number" value="{{ old('pagination', $settings->pagination ?? 20) }}"></div>
                <div class="field"><label>اللغة الافتراضية</label><select name="locale"><option value="ar" {{ old('locale',$settings->locale??'ar')=='ar'?'selected':'' }}>العربية</option><option value="en" {{ old('locale',$settings->locale??'ar')=='en'?'selected':'' }}>English</option></select></div>
                <div class="field" style="grid-column:span 2"><label>الوصف القصير للتطبيق</label><input name="app_description" value="{{ old('app_description', $settings->app_description ?? '') }}"></div>
            </div>
            <div style="margin-top:20px;display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary">حفظ الإعدادات</button>
            </div>
        </form>
    </div>
</div>

@if(auth()->user()->hasPermission('settings.edit'))
<div class="panel" style="margin-top:20px;">
    <div class="panel-header"><h3>تحديث النظام</h3></div>
    <div class="panel-body">
        <p style="color:var(--stone-500);margin-bottom:12px;">تحقق من وجود إصدار أحدث للنظام أو تطبيق التحديثات المتاحة.</p>
        <div style="display:flex;gap:10px;">
            <form method="POST" action="{{ route('settings.checkUpdates') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-ghost">التحقق من التحديثات</button>
            </form>
            <form method="POST" action="{{ route('settings.clearCache') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-ghost">مسح الذاكرة المؤقتة</button>
            </form>
        </div>
        @if(session('update_status'))
        <div style="margin-top:16px;" class="alert-{{ session('update_status') === 'success' ? 'success' : 'error' }}">{{ session('update_message') }}</div>
        @endif
    </div>
</div>
@endif
@endsection
