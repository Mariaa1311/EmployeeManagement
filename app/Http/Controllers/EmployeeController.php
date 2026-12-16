<?php
namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees=Employee::with(['department','position'])
            ->when($request->search,function($q,$s){ $q->where(fn($sub)=>$sub->where('first_name','like',"%{$s}%")->orWhere('last_name','like',"%{$s}%")->orWhere('employee_code','like',"%{$s}%")->orWhere('email','like',"%{$s}%")); })
            ->orderBy('first_name')->orderBy('last_name')->paginate(10)->withQueryString();
        return view('employees.index',compact('employees'));
    }
    public function create() { return view('employees.create',$this->formData(new Employee)); }
    public function store(Request $request) { Employee::create($this->validated($request)); return redirect()->route('employees.index')->with('success','Employee created.'); }
    public function edit(Employee $employee) { return view('employees.edit',$this->formData($employee)); }
    public function update(Request $request,Employee $employee) { $employee->update($this->validated($request,$employee)); return redirect()->route('employees.index')->with('success','Employee updated.'); }
    public function destroy(Employee $employee) { if($employee->attendances()->exists() || $employee->salaries()->exists()) return back()->with('error','Remove related attendance and salary records before deleting this employee.'); $employee->delete(); return back()->with('success','Employee deleted.'); }

    public function template()
    {
        $headers = ['employee_code','first_name','last_name','gender','date_of_birth','email','phone','address','department_name','position_name','hire_date','salary','status'];
        return response()->streamDownload(function () use ($headers) { $out=fopen('php://output','w'); fputcsv($out,$headers); fclose($out); }, 'employee-import-template.csv', ['Content-Type'=>'text/csv']);
    }

    public function import(Request $request)
    {
        $request->validate(['file'=>['required','file','mimes:csv,txt','max:5120']]);
        $handle=fopen($request->file('file')->getRealPath(),'r');
        if (!$handle) throw ValidationException::withMessages(['file'=>'Unable to read the uploaded CSV file.']);
        $headers=fgetcsv($handle);
        $required=['employee_code','first_name','last_name','gender','hire_date','salary','status'];
        $hasIds=$headers && in_array('department_id',$headers,true) && in_array('position_id',$headers,true);
        $hasNames=$headers && in_array('department_name',$headers,true) && in_array('position_name',$headers,true);
        if (!$headers || array_diff($required,$headers) || (!$hasIds && !$hasNames)) { fclose($handle); throw ValidationException::withMessages(['file'=>'CSV headers are missing. Download and use the provided template.']); }
        $created=0; $errors=[]; $line=1;
        DB::beginTransaction();
        try {
            while (($values=fgetcsv($handle)) !== false) {
                $line++; if (count(array_filter($values,fn($v)=>$v!==null && $v!==''))===0) continue;
                if (count($values)!==count($headers)) { $errors[]="Row {$line}: column count does not match the header."; continue; }
                $row=array_combine($headers,$values);
                if (empty($row['department_id']) && !empty($row['department_name'])) {
                    $department=Department::where('department_name',trim($row['department_name']))->first();
                    $position=$department ? Position::where('department_id',$department->id)->where('position_name',trim($row['position_name'] ?? ''))->first() : null;
                    $row['department_id']=$department?->id; $row['position_id']=$position?->id;
                }
                $validator=validator($row,[
                    'employee_code'=>'required|string|max:50|unique:employees,employee_code',
                    'first_name'=>'required|string|max:100','last_name'=>'required|string|max:100',
                    'gender'=>'required|in:Male,Female,Other','date_of_birth'=>'nullable|date',
                    'email'=>'nullable|email|max:150|unique:employees,email','phone'=>'nullable|string|max:30','address'=>'nullable|string',
                    'department_id'=>'required|exists:departments,id',
                    'position_id'=>['required',Rule::exists('positions','id')->where(fn($q)=>$q->where('department_id',$row['department_id'] ?? 0))],
                    'hire_date'=>'required|date','salary'=>'required|numeric|min:0','status'=>'required|in:Active,Inactive',
                ]);
                if ($validator->fails()) { $errors[]="Row {$line}: ".implode(' ', $validator->errors()->all()); continue; }
                Employee::create($validator->validated()); $created++;
            }
            fclose($handle); DB::commit();
        } catch (\Throwable $e) { fclose($handle); DB::rollBack(); throw $e; }
        $message="Imported {$created} employee(s).";
        if ($errors) $message.=' '.count($errors).' row(s) were skipped: '.implode(' | ',array_slice($errors,0,8));
        return redirect()->route('employees.index')->with($errors?'error':'success',$message);
    }

    private function formData(Employee $employee): array { return ['employee'=>$employee,'departments'=>Department::orderBy('department_name')->get(),'positions'=>Position::with('department')->orderBy('position_name')->get()]; }
    private function validated(Request $request,?Employee $employee=null): array
    {
        return $request->validate([
            'employee_code'=>['required','string','max:50',Rule::unique('employees')->ignore($employee?->id)],
            'first_name'=>'required|string|max:100','last_name'=>'required|string|max:100','gender'=>'required|in:Male,Female,Other','date_of_birth'=>'nullable|date',
            'email'=>['nullable','email','max:150',Rule::unique('employees')->ignore($employee?->id)],'phone'=>'nullable|string|max:30','address'=>'nullable|string',
            'department_id'=>'required|exists:departments,id','position_id'=>['required',Rule::exists('positions','id')->where(fn($q)=>$q->where('department_id',$request->input('department_id')))],
            'hire_date'=>'required|date','salary'=>'required|numeric|min:0','status'=>'required|in:Active,Inactive',
        ]);
    }
}
