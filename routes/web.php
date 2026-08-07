<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FilesReportController;
use App\Http\Controllers\GovernanceController;
use App\Http\Controllers\MosqueController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisitController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Mosques ──
    Route::middleware('permission:mosques.view')->get('mosques', [MosqueController::class, 'index'])->name('mosques.index');
    Route::middleware('permission:mosques.create')->get('mosques/create', [MosqueController::class, 'create'])->name('mosques.create');
    Route::middleware('permission:mosques.create')->post('mosques', [MosqueController::class, 'store'])->name('mosques.store');
    Route::middleware('permission:mosques.view')->get('mosques/{mosque}', [MosqueController::class, 'show'])->name('mosques.show');
    Route::middleware('permission:mosques.edit')->get('mosques/{mosque}/edit', [MosqueController::class, 'edit'])->name('mosques.edit');
    Route::middleware('permission:mosques.edit')->put('mosques/{mosque}', [MosqueController::class, 'update'])->name('mosques.update');
    Route::middleware('permission:mosques.delete')->delete('mosques/{mosque}', [MosqueController::class, 'destroy'])->name('mosques.destroy');
    Route::middleware('permission:mosques.edit')->post('mosques/{mosque}/attachments', [MosqueController::class, 'storeAttachment'])->name('mosques.attachments.store');

    // ── Reports ──
    Route::middleware('permission:reports.view')->get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::middleware('permission:reports.create')->get('reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::middleware('permission:reports.create')->post('reports', [ReportController::class, 'store'])->name('reports.store');
    Route::middleware('permission:reports.view')->get('reports/{report}', [ReportController::class, 'show'])->name('reports.show');
    Route::middleware('permission:reports.edit')->get('reports/{report}/edit', [ReportController::class, 'edit'])->name('reports.edit');
    Route::middleware('permission:reports.edit')->put('reports/{report}', [ReportController::class, 'update'])->name('reports.update');
    Route::middleware('permission:reports.delete')->delete('reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');
    Route::middleware('permission:reports.approve')->post('reports/{report}/approve', [ReportController::class, 'approve'])->name('reports.approve');
    Route::middleware('permission:reports.approve')->post('reports/{report}/reject', [ReportController::class, 'reject'])->name('reports.reject');

    // ── Field Visits ──
    Route::middleware('permission:visits.view')->get('visits', [VisitController::class, 'index'])->name('visits.index');
    Route::middleware('permission:visits.create')->get('visits/create', [VisitController::class, 'create'])->name('visits.create');
    Route::middleware('permission:visits.create')->post('visits', [VisitController::class, 'store'])->name('visits.store');
    Route::middleware('permission:visits.view')->get('visits/{visit}', [VisitController::class, 'show'])->name('visits.show');
    Route::middleware('permission:visits.edit')->get('visits/{visit}/edit', [VisitController::class, 'edit'])->name('visits.edit');
    Route::middleware('permission:visits.edit')->put('visits/{visit}', [VisitController::class, 'update'])->name('visits.update');
    Route::middleware('permission:visits.delete')->delete('visits/{visit}', [VisitController::class, 'destroy'])->name('visits.destroy');
    Route::middleware('permission:visits.edit')->post('visits/{visit}/photos', [VisitController::class, 'storePhotos'])->name('visits.photos.store');
    Route::middleware('permission:visits.delete')->delete('visit-photos/{photo}', [VisitController::class, 'destroyPhoto'])->name('visits.photos.destroy');

    // ── Projects ──
    Route::middleware('permission:projects.view')->get('projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::middleware('permission:projects.create')->get('projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::middleware('permission:projects.create')->post('projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::middleware('permission:projects.view')->get('projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::middleware('permission:projects.edit')->get('projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::middleware('permission:projects.edit')->put('projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::middleware('permission:projects.delete')->delete('projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    // ── Expenses ──
    Route::middleware('permission:expenses.view')->get('expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::middleware('permission:expenses.create')->get('expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::middleware('permission:expenses.create')->post('expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::middleware('permission:expenses.delete')->delete('expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

    // ── Files & Reports ──
    Route::middleware('permission:files.view')->get('files', [FilesReportController::class, 'index'])->name('files.index');
    Route::middleware('permission:files.create')->get('files/create', [FilesReportController::class, 'create'])->name('files.create');
    Route::middleware('permission:files.create')->post('files', [FilesReportController::class, 'store'])->name('files.store');
    Route::middleware('permission:files.approve')->post('files/{file}/approve', [FilesReportController::class, 'approve'])->name('files.approve');
    Route::middleware('permission:files.approve')->post('files/{file}/reject', [FilesReportController::class, 'reject'])->name('files.reject');
    Route::middleware('permission:files.publish')->post('files/{file}/publish', [FilesReportController::class, 'publish'])->name('files.publish');

    // ── Governance ──
    Route::middleware('permission:governance.view')->get('governance', [GovernanceController::class, 'index'])->name('governance.index');
    Route::middleware('permission:governance.create')->get('governance/create', [GovernanceController::class, 'create'])->name('governance.create');
    Route::middleware('permission:governance.create')->post('governance', [GovernanceController::class, 'store'])->name('governance.store');
    Route::middleware('permission:governance.view')->get('governance/{record}', [GovernanceController::class, 'show'])->name('governance.show');
    Route::middleware('permission:governance.edit')->get('governance/{record}/edit', [GovernanceController::class, 'edit'])->name('governance.edit');
    Route::middleware('permission:governance.edit')->put('governance/{record}', [GovernanceController::class, 'update'])->name('governance.update');
    Route::middleware('permission:governance.delete')->delete('governance/{record}', [GovernanceController::class, 'destroy'])->name('governance.destroy');
    Route::middleware('permission:governance.publish')->post('governance/{record}/publish', [GovernanceController::class, 'publish'])->name('governance.publish');

    // ── Users & Roles ──
    Route::middleware('permission:users.view')->get('users', [UserController::class, 'index'])->name('users.index');
    Route::middleware('permission:users.view')->get('users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::middleware('permission:users.create')->get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::middleware('permission:users.create')->post('users', [UserController::class, 'store'])->name('users.store');
    Route::middleware('permission:users.edit')->get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::middleware('permission:users.edit')->put('users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::middleware('permission:users.delete')->delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::middleware('permission:users.view')->get('roles', [RoleController::class, 'index'])->name('roles.index');

    // ── Audit Log ──
    Route::middleware('permission:audit.view')->get('audit-logs', [AuditLogController::class, 'index'])->name('audit.index');

    // ── Settings ──
    Route::middleware('permission:settings.view')->get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::middleware('permission:settings.edit')->put('settings', [SettingController::class, 'update'])->name('settings.update');
    Route::middleware('permission:settings.edit')->post('settings/check-updates', [SettingController::class, 'checkUpdates'])->name('settings.checkUpdates');
    Route::middleware('permission:settings.edit')->post('settings/clear-cache', [SettingController::class, 'clearCache'])->name('settings.clearCache');

    // ── Auth-protected file serving (private storage) ──
    Route::get('files/download/{path}', function ($path) {
        $full = storage_path('app/private/'.$path);
        if (! file_exists($full)) {
            abort(404);
        }

        return response()->file($full);
    })->where('path', '.*')->name('files.download');
});
