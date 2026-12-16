<?php
namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index() { $departments = Department::withCount(['employees','positions'])->orderBy('department_name')->paginate(10); return view('departments.index', compact('departments')); }
    public function create() { $department = new Department; return view('departments.create', compact('department')); }
    public function store(Request $request) { $data=$request->validate(['department_name'=>'required|string|max:150|unique:departments,department_name','description'=>'nullable|string']); Department::create($data); return redirect()->route('departments.index')->with('success','Department created successfully.'); }
    public function edit(Department $department) { return view('departments.edit', compact('department')); }
    public function update(Request $request, Department $department) { $data=$request->validate(['department_name'=>['required','string','max:150',Rule::unique('departments')->ignore($department->id)],'description'=>'nullable|string']); $department->update($data); return redirect()->route('departments.index')->with('success','Department updated successfully.'); }
    public function destroy(Department $department) { if($department->employees()->exists() || $department->positions()->exists()) return back()->with('error','Cannot delete a department that still has employees or positions.'); $department->delete(); return back()->with('success','Department deleted.'); }
}
