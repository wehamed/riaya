@extends('layouts.app')
@section('page-title', 'مصروف جديد')
@section('breadcrumb', 'الرئيسية / المصروفات / جديد')
@section('content')
<div class="panel"><div class="panel-header"><h3>إضافة مصروف</h3></div>
<div class="panel-body">
    @if ($errors->any())<div class="alert-error">@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>@endif
    <form method="POST" action="{{ route('expenses.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="field"><label>المشروع</label><select name="project_id"><option value="">— بدون مشروع —</option>@foreach($projects as $p)<option value="{{ $p->id }}" {{ old('project_id')==$p->id?'selected':'' }}>{{ $p->title }}</option>@endforeach</select></div>
            <div class="field"><label>المسجد</label><select name="mosque_id"><option value="">— بدون مسجد —</option>@foreach($mosques as $m)<option value="{{ $m->id }}" {{ old('mosque_id')==$m->id?'selected':'' }}>{{ $m->name }}</option>@endforeach</select></div>
            <div class="field"><label>التصنيف *</label><input name="category" value="{{ old('category') }}" required maxlength="100" placeholder="مثال: صيانة عامة، فاتورة كهرباء"></div>
            <div class="field"><label>المبلغ *</label><input name="amount" type="number" step="0.01" min="0.01" value="{{ old('amount') }}" required></div>
            <div class="field"><label>التاريخ *</label><input name="expense_date" type="date" value="{{ old('expense_date', date('Y-m-d')) }}" required></div>
        </div>
        <div class="field" style="margin-top:14px;"><label>الوصف</label><textarea name="description" rows="2">{{ old('description') }}</textarea></div>
        <div class="field" style="margin-top:14px;"><label>مرفق</label><input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png"></div>
        <div style="margin-top:16px;display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">إضافة المصروف</button>
            <a href="{{ route('expenses.index') }}" class="btn btn-ghost">إلغاء</a>
        </div>
    </form>
</div></div>
@endsection
