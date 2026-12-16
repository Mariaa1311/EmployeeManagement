<?php
namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $attendances = Attendance::with('employee')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->whereHas('employee', function ($employeeQuery) use ($search) {
                    $employeeQuery->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('employee_code', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('date'), fn ($query) => $query->whereDate('attendance_date', $request->input('date')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->orderByDesc('attendance_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('attendances.index', compact('attendances'));
    }
    public function create() { return view('attendances.create',['attendance'=>new Attendance,'employees'=>Employee::orderBy('first_name')->get()]); }
    public function store(Request $request)
    {
        Attendance::create($this->validated($request));
        return redirect()->route('attendances.index')->with('success', 'Attendance recorded.');
    }
    public function edit(Attendance $attendance) { return view('attendances.edit',['attendance'=>$attendance,'employees'=>Employee::orderBy('first_name')->get()]); }
    public function update(Request $request, Attendance $attendance)
    {
        $attendance->update($this->validated($request, $attendance));
        return redirect()->route('attendances.index')->with('success', 'Attendance updated.');
    }
    public function destroy(Attendance $attendance) { $attendance->delete(); return back()->with('success','Attendance deleted.'); }
    private function validated(Request $request, ?Attendance $attendance = null): array
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'attendance_date' => 'required|date',
            'status' => 'required|in:Present,Absent,Late,Half Day,Leave',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after:check_in',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $duplicate = Attendance::where('employee_id', $data['employee_id'])
            ->whereDate('attendance_date', $data['attendance_date'])
            ->when($attendance, fn ($query) => $query->where('id', '!=', $attendance->id))
            ->exists();

        if ($duplicate) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'attendance_date' => 'Attendance has already been recorded for this employee on this date.',
            ]);
        }

        return $data;
    }
}
