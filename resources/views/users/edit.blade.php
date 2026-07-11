@extends('layouts.app')
@section('page-title', 'تعديل: ' . $user->name)
@section('breadcrumb', 'الرئيسية / المستخدمون والصلاحيات / تعديل')
@section('content')
<div class="panel"><div class="panel-header"><h3>تعديل بيانات المستخدم</h3></div>
<div class="panel-body">
    @if ($errors->any())<div class="alert-error">@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>@endif
    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf @method('PUT')
        <div class="form-grid">
            <div class="field"><label>الاسم الكامل *</label><input name="name" value="{{ old('name', $user->name) }}" required></div>
            <div class="field"><label>البريد الإلكتروني *</label><input name="email" type="email" value="{{ old('email', $user->email) }}" required></div>
            <div class="field"><label>الدور *</label><select name="role_id" required><option value="">اختر الدور</option>@foreach($roles as $r)<option value="{{ $r->id }}" {{ old('role_id',$user->role_id)==$r->id?'selected':'' }}>{{ $r->name }}</option>@endforeach</select></div>
            <div class="field"><label>الحالة</label><select name="status"><option value="active" {{ old('status',$user->status)=='active'?'selected':'' }}>نشط</option><option value="suspended" {{ old('status',$user->status)=='suspended'?'selected':'' }}>غير نشط</option></select></div>
            <div class="field" style="grid-column:span 2"><label>كلمة مرور جديدة (اتركها فارغة إذا لا تريد تغييرها)</label><input name="password" type="password"></div>
            <div class="field" style="grid-column:span 2"><label>تأكيد كلمة المرور الجديدة</label><input name="password_confirmation" type="password"></div>
        </div>
        <div style="margin-top:16px;display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">تحديث المستخدم</button>
            <a href="{{ route('users.index') }}" class="btn btn-ghost">إلغاء</a>
        </div>
    </form>
</div></div>
@endsection
