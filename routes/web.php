<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\ReportController;

Route::get('/', fn () => redirect()->route('dashboard'));
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin,hr')->group(function () {
        Route::resource('departments', DepartmentController::class);
        Route::resource('positions', PositionController::class);
        Route::resource('employees', EmployeeController::class);
        Route::get('/employees-import/template', [EmployeeController::class, 'template'])->name('employees.template');
        Route::post('/employees-import', [EmployeeController::class, 'import'])->name('employees.import');
        Route::get('/employees-export', [ReportController::class, 'employees'])->name('reports.employees');
        Route::resource('attendances', AttendanceController::class)->except(['show']);
        Route::get('/attendance-report', [ReportController::class, 'attendance'])->name('reports.attendance');
    });

    Route::middleware('role:admin,accountant')->group(function () {
        Route::resource('salaries', SalaryController::class)->except(['show']);
        Route::get('/salary-export', [ReportController::class, 'salaries'])->name('reports.salaries');
    });
});
require __DIR__.'/auth.php';
