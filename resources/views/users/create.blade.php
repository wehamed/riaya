@extends('layouts.app')
@section('page-title', 'إضافة مستخدم جديد')
@section('breadcrumb', 'الرئيسية / المستخدمون والصلاحيات / إضافة مستخدم')
@section('content')
<div class="panel"><div class="panel-header"><h3>إضافة مستخدم جديد</h3></div>
<div class="panel-body">
    @if ($errors->any())<div class="alert-error">@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>@endif
    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        <div class="form-grid">
            <div class="field"><label>الاسم الكامل *</label><input name="name" value="{{ old('name') }}" required></div>
            <div class="field"><label>البريد الإلكتروني *</label><input name="email" type="email" value="{{ old('email') }}" required></div>
            <div class="field"><label>الدور *</label><select name="role_id" required><option value="">اختر الدور</option>@foreach($roles as $r)<option value="{{ $r->id }}" {{ old('role_id')==$r->id?'selected':'' }}>{{ $r->name }}</option>@endforeach</select></div>
            <div class="field"><label>كلمة المرور *</label><input name="password" type="password" required></div>
            <div class="field" style="grid-column:span 2"><label>تأكيد كلمة المرور *</label><input name="password_confirmation" type="password" required></div>
        </div>
        <div style="margin-top:16px;display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">إنشاء المستخدم</button>
            <a href="{{ route('users.index') }}" class="btn btn-ghost">إلغاء</a>
        </div>
    </form>
</div></div>
@endsection
