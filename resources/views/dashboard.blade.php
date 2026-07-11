@extends('layouts.app')
@section('page-title', 'لوحة المؤشرات')
@section('breadcrumb', 'الرئيسية / لوحة المؤشرات')
@section('content')
<div class="kpi-grid">
    <div class="kpi-card"><div class="label">إجمالي المساجد</div><div class="value">{{ $totalMosques }}</div></div>
    <div class="kpi-card warn"><div class="label">بلاغات مفتوحة</div><div class="value">{{ $openReports }}</div></div>
    <div class="kpi-card"><div class="label">زيارات هذا الشهر</div><div class="value">{{ $thisMonthVisits }}</div></div>
    <div class="kpi-card danger"><div class="label">مساجد تحت الصيانة</div><div class="value">{{ $underMaintenance }}</div></div>
</div>

<div class="panel">
    <div class="panel-header"><h3>أحدث البلاغات</h3><a href="{{ route('reports.index') }}" class="btn btn-ghost btn-sm">عرض الكل</a></div>
    <div class="panel-body" style="padding:0;">
        <table>
            <thead><tr><th>البلاغ</th><th>المسجد</th><th>الأولوية</th><th>الحالة</th><th>تاريخ الإنشاء</th></tr></thead>
            <tbody>
                @forelse($recentReports as $report)
                <tr>
                    <td><b>{{ $report->title }}</b></td>
                    <td>{{ $report->mosque->name ?? '—' }}</td>
                    <td>
                        @switch($report->priority)
                            @case('urgent') <span class="badge badge-danger">عاجلة</span> @break
                            @case('high') <span class="badge badge-danger">عالية</span> @break
                            @case('medium') <span class="badge badge-warning">متوسطة</span> @break
                            @default <span class="badge badge-info">منخفضة</span>
                        @endswitch
                    </td>
                    <td>
                        @switch($report->status)
                            @case('new') <span class="badge badge-neutral">جديد</span> @break
                            @case('under_review') <span class="badge badge-info">قيد المراجعة</span> @break
                            @case('approved') <span class="badge badge-success">معتمد</span> @break
                            @case('in_progress') <span class="badge badge-warning">قيد التنفيذ</span> @break
                            @case('resolved') <span class="badge badge-success">تم الحل</span> @break
                            @case('rejected') <span class="badge badge-danger">مرفوض</span> @break
                        @endswitch
                    </td>
                    <td class="mono">{{ $report->created_at->format('Y-m-d') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="empty-state">لا توجد بلاغات بعد</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
