@extends('layouts.app')
@section('page-title', $project->title)
@section('breadcrumb', 'الرئيسية / المشاريع والمبادرات / ' . $project->title)
@section('content')
<div class="detail-header">
    <div class="cover"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7h18M3 12h18M3 17h10"/></svg></div>
    <div style="flex:1;min-width:0;">
        <h2 style="font-size:18px;font-weight:800;">
            {{ $project->title }}
            @switch($project->status)@case('planned')<span class="badge badge-neutral" style="margin-right:8px;">مخطط</span>@break@case('ongoing')<span class="badge badge-warning" style="margin-right:8px;">قيد التنفيذ</span>@break@case('completed')<span class="badge badge-success" style="margin-right:8px;">منتهي</span>@break@case('cancelled')<span class="badge badge-danger" style="margin-right:8px;">ملغي</span>@endswitch
        </h2>
        <div class="meta">
            <span>@switch($project->category)@case('renovation')صيانة وترميم@break@case('equipment')تجهيزات@break@case('awareness')برامج توعوية@break@default أخرى@endswitch</span>
            @if($project->start_date)<span>من {{ $project->start_date->format('Y-m-d') }}</span>@endif
            @if($project->end_date)<span>إلى {{ $project->end_date->format('Y-m-d') }}</span>@endif
        </div>
    </div>
    <div style="display:flex;gap:8px;flex-shrink:0;">
        @if(auth()->user()->hasPermission('projects.edit'))
        <a href="{{ route('projects.edit', $project) }}" class="btn btn-ghost btn-sm">تعديل</a>
        @endif
        @if(auth()->user()->hasPermission('projects.delete'))
        <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا المشروع؟');" style="display:inline;">@csrf @method('DELETE')<button type="submit" class="btn btn-danger-ghost btn-sm">حذف</button></form>
        @endif
    </div>
</div>

<div class="panel"><div class="panel-body">
    <div class="info-grid">
        <div class="info-item"><div class="k">الميزانية المعتمدة</div><div class="v mono">{{ $project->budget ? number_format($project->budget, 2) : '—' }}</div></div>
        <div class="info-item"><div class="k">إجمالي المصروفات</div><div class="v mono">{{ number_format($totalExpenses, 2) }}</div></div>
        <div class="info-item"><div class="k">المتبقي</div><div class="v mono">{{ $project->budget ? number_format($project->budget - $totalExpenses, 2) : '—' }}</div></div>
        <div class="info-item"><div class="k">المساجد المرتبطة</div><div class="v">{{ $project->mosques->pluck('name')->implode('، ') ?: '—' }}</div></div>
        <div class="info-item"><div class="k">أنشأه</div><div class="v">{{ $project->creator->name ?? '—' }}</div></div>
        <div class="info-item"><div class="k">تاريخ الإنشاء</div><div class="v mono">{{ $project->created_at->format('Y-m-d') }}</div></div>
    </div>
    @if($project->budget && $project->budget > 0)
    <div style="margin-top:16px;">
        <div style="font-size:11.5px;color:var(--stone-500);margin-bottom:6px;">نسبة الصرف</div>
        <div style="display:flex;align-items:center;gap:8px;">
            <div style="flex:1;height:8px;border-radius:4px;background:var(--stone-200);overflow:hidden;">
                <div style="width:{{ min(100, round($totalExpenses / $project->budget * 100)) }}%;height:8px;border-radius:4px;background:var(--teal-800);"></div>
            </div>
            <span class="mono" style="font-size:12.5px;">{{ round($totalExpenses / $project->budget * 100) }}%</span>
        </div>
    </div>
    @endif
    @if($project->description)
    <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--stone-100);">
        <div style="font-size:11.5px;color:var(--stone-500);margin-bottom:6px;">الوصف</div>
        <p style="font-size:13.5px;line-height:1.9;color:var(--stone-700);">{{ $project->description }}</p>
    </div>
    @endif
</div></div>

@if($project->expenses->count())
<div class="panel">
    <div class="panel-header"><h3>المصروفات المرتبطة ({{ $project->expenses->count() }})</h3></div>
    <div class="panel-body" style="padding:0;">
        <table>
            <thead><tr><th>التاريخ</th><th>التصنيف</th><th>المسجد</th><th>المبلغ</th><th>الوصف</th></tr></thead>
            <tbody>
                @foreach($project->expenses as $exp)
                <tr>
                    <td data-label="التاريخ" class="mono">{{ $exp->expense_date->format('Y-m-d') }}</td>
                    <td data-label="التصنيف">{{ $exp->category }}</td>
                    <td data-label="المسجد">{{ $exp->mosque->name ?? '—' }}</td>
                    <td data-label="المبلغ" class="mono">{{ number_format($exp->amount, 2) }}</td>
                    <td data-label="الوصف">{{ $exp->description ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
