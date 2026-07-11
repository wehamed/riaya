@extends('layouts.app')
@section('page-title', 'إدارة المساجد')
@section('breadcrumb', 'الرئيسية / إدارة المساجد')
@section('content')
<div class="toolbar">
    <form method="GET" action="{{ route('mosques.index') }}" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;width:100%;">
        <input name="search" placeholder="بحث باسم المسجد أو الرقم التعريفي..." value="{{ request('search') }}">
        <input name="filter[city]" placeholder="بحث بالمدينة..." value="{{ request('filter.city') }}" style="min-width:160px;">
        <select name="filter[region_id]">
            <option value="">كل القطاعات</option>
            @foreach($regions as $region)
            <option value="{{ $region->id }}" {{ request('filter.region_id') == $region->id ? 'selected' : '' }}>{{ $region->name }}</option>
            @endforeach
        </select>
        <select name="filter[status]">
            <option value="">كل الحالات</option>
            <option value="active" {{ request('filter.status') == 'active' ? 'selected' : '' }}>نشط</option>
            <option value="under_maintenance" {{ request('filter.status') == 'under_maintenance' ? 'selected' : '' }}>تحت الصيانة</option>
            <option value="closed" {{ request('filter.status') == 'closed' ? 'selected' : '' }}>مغلق</option>
        </select>
        <button type="submit" class="btn btn-ghost btn-sm">بحث</button>
        @if(auth()->user()->hasPermission('mosques.create'))
        <a href="{{ route('mosques.create') }}" class="btn btn-primary" style="margin-right:auto">+ إضافة مسجد جديد</a>
        @endif
    </form>
</div>
<div class="panel">
    <div class="panel-body" style="padding:0;">
        <table>
            <thead>
                <tr>
                    <th>الرقم</th>
                    <th>اسم المسجد</th>
                    <th>القطاع</th>
                    <th>المدينة</th>
                    <th>الحالة</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($mosques as $mosque)
                <tr>
                    <td data-label="الرقم" class="mono">{{ $mosque->code }}</td>
                    <td data-label="المسجد"><b><a href="{{ route('mosques.show', $mosque) }}" style="color:inherit;text-decoration:none;">{{ $mosque->name }}</a></b></td>
                    <td data-label="القطاع">{{ $mosque->region->name ?? '—' }}</td>
                    <td data-label="المدينة">{{ $mosque->city ?? '—' }}</td>
                    <td data-label="الحالة">
                        @if($mosque->status === 'active') <span class="badge badge-success">نشط</span>
                        @elseif($mosque->status === 'under_maintenance') <span class="badge badge-warning">تحت الصيانة</span>
                        @else <span class="badge badge-danger">مغلق</span>
                        @endif
                    </td>
                    <td>
                        <div class="row-actions">
                            <a href="{{ route('mosques.show', $mosque) }}" class="icon-btn" title="عرض"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z"/><circle cx="12" cy="12" r="3"/></svg></a>
                            @if(auth()->user()->hasPermission('mosques.edit'))
                            <a href="{{ route('mosques.edit', $mosque) }}" class="icon-btn" title="تعديل"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></a>
                            @endif
                            @if(auth()->user()->hasPermission('mosques.delete'))
                            <form method="POST" action="{{ route('mosques.destroy', $mosque) }}" onsubmit="return confirm('هل أنت متأكد من حذف «{{ $mosque->name }}»؟ سيتم الحذف ناعمًا.');">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-btn danger" title="حذف"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="empty-state">لا توجد مساجد مسجلة</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination" style="padding:14px 20px;">
            <span>{{ $mosques->firstItem() ?? 0 }}–{{ $mosques->lastItem() ?? 0 }} من {{ $mosques->total() }} مسجد</span>
            <div class="pages">{{ $mosques->withQueryString()->links() }}</div>
        </div>
    </div>
</div>
@endsection
