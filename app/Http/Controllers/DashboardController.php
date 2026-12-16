<?php
namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use App\Models\Attendance;
use App\Models\Salary;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'employeeCount' => Employee::count(),
            'departmentCount' => Department::count(),
            'positionCount' => Position::count(),
            'todayAttendance' => Attendance::whereDate('attendance_date', today())->count(),
            'recentEmployees' => Employee::with(['department','position'])->latest()->take(6)->get(),
            'monthlyPayroll' => Salary::where('month', now()->month)->where('year', now()->year)
                ->selectRaw('COALESCE(SUM(basic_salary + allowance - deduction),0) as total')->value('total'),
            'paidPayroll' => Salary::where('month', now()->month)->where('year', now()->year)->where('status', 'Paid')
                ->selectRaw('COALESCE(SUM(basic_salary + allowance - deduction),0) as total')->value('total'),
            'pendingPayroll' => Salary::where('month', now()->month)->where('year', now()->year)->where('status', 'Pending')
                ->selectRaw('COALESCE(SUM(basic_salary + allowance - deduction),0) as total')->value('total'),
        ]);
    }
}
