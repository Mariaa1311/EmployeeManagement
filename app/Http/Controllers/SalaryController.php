<?php
namespace App\Http\Controllers;

use App\Models\Salary;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SalaryController extends Controller
{
    public function index(Request $request) { $salaries=Salary::with('employee')->when($request->filled('month'),fn($q)=>$q->where('month',$request->month))->when($request->filled('year'),fn($q)=>$q->where('year',$request->year))->when($request->filled('status'),fn($q)=>$q->where('status',$request->status))->orderByDesc('year')->orderByDesc('month')->paginate(15)->withQueryString(); return view('salaries.index',compact('salaries')); }
    public function create() { return view('salaries.create',['salary'=>new Salary,'employees'=>Employee::orderBy('first_name')->get()]); }
    public function store(Request $request) { $data=$this->validated($request); Salary::create($data); return redirect()->route('salaries.index')->with('success','Salary record created.'); }
    public function edit(Salary $salary) { return view('salaries.edit',['salary'=>$salary,'employees'=>Employee::orderBy('first_name')->get()]); }
    public function update(Request $request,Salary $salary) { $salary->update($this->validated($request,$salary)); return redirect()->route('salaries.index')->with('success','Salary updated.'); }
    public function destroy(Salary $salary) { $salary->delete(); return back()->with('success','Salary deleted.'); }
    private function validated(Request $request,?Salary $salary=null): array {
        $data=$request->validate([
            'employee_id'=>'required|exists:employees,id','basic_salary'=>'required|numeric|min:0',
            'allowance'=>'required|numeric|min:0','deduction'=>'required|numeric|min:0',
            'payment_date'=>'nullable|date','month'=>'required|integer|between:1,12',
            'year'=>'required|integer|min:2000|max:2100','status'=>'required|in:Pending,Paid'
        ]);
        $duplicate=Salary::where('employee_id',$data['employee_id'])->where('month',$data['month'])->where('year',$data['year'])
            ->when($salary,fn($q)=>$q->where('id','!=',$salary->id))->exists();
        if($duplicate) throw ValidationException::withMessages(['month'=>'A salary record already exists for this employee and month.']);
        return $data;
    }
}
