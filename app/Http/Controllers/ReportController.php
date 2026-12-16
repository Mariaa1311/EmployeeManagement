<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Salary;
use App\Support\XlsxExporter;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function employees()
    {
        $rows = Employee::with(['department', 'position'])
            ->orderBy('employee_code')
            ->get()
            ->map(fn ($e) => [
                (string) $e->employee_code,
                $e->first_name,
                $e->last_name,
                $e->gender,
                $e->email,
                $e->phone,
                $e->department?->department_name,
                $e->position?->position_name,
                $e->hire_date?->format('Y-m-d'),
                (float) $e->salary,
                $e->status,
            ]);

        return XlsxExporter::download(
            'employees-'.now()->format('Y-m-d').'.xlsx',
            'Employees',
            ['Employee Code', 'First Name', 'Last Name', 'Gender', 'Email', 'Phone', 'Department', 'Position', 'Hire Date', 'Salary', 'Status'],
            $rows
        );
    }

    public function salaries(Request $request)
    {
        $request->validate([
            'month' => 'nullable|integer|between:1,12',
            'year' => 'nullable|integer|min:2000|max:2100',
            'status' => 'nullable|in:Paid,Pending',
        ]);

        $rows = Salary::with('employee')
            ->when($request->filled('month'), fn ($q) => $q->where('month', $request->month))
            ->when($request->filled('year'), fn ($q) => $q->where('year', $request->year))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(fn ($s) => [
                (string) ($s->employee?->employee_code ?? ''),
                $s->employee?->full_name,
                (int) $s->month,
                (int) $s->year,
                (float) $s->basic_salary,
                (float) $s->allowance,
                (float) $s->deduction,
                (float) $s->net_salary,
                $s->payment_date?->format('Y-m-d'),
                $s->status,
            ]);

        return XlsxExporter::download(
            'salary-report-'.now()->format('Y-m-d').'.xlsx',
            'Salary Report',
            ['Employee Code', 'Employee Name', 'Month', 'Year', 'Basic Salary', 'Allowance', 'Deduction', 'Net Salary', 'Payment Date', 'Status'],
            $rows
        );
    }

    public function attendance(Request $request)
    {
        $request->validate(['from' => 'nullable|date', 'to' => 'nullable|date|after_or_equal:from']);
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->endOfMonth()->toDateString());
        $base = Attendance::whereBetween('attendance_date', [$from, $to]);
        $summary = (clone $base)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $records = (clone $base)->with('employee')->orderByDesc('attendance_date')->orderBy('employee_id')->paginate(20)->withQueryString();
        $total = (clone $base)->count();
        $employeeCount = (clone $base)->distinct('employee_id')->count('employee_id');

        return view('reports.attendance', compact('from', 'to', 'summary', 'records', 'total', 'employeeCount'));
    }
}
