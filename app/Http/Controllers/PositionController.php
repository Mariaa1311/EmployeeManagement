<?php
namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PositionController extends Controller
{
    public function index() { $positions=Position::with('department')->withCount('employees')->orderBy('position_name')->paginate(10); return view('positions.index',compact('positions')); }
    public function create() { return view('positions.create',['position'=>new Position,'departments'=>Department::orderBy('department_name')->get()]); }
    public function store(Request $request) { $data=$request->validate(['department_id'=>'required|exists:departments,id','position_name'=>'required|string|max:150','description'=>'nullable|string']); Position::create($data); return redirect()->route('positions.index')->with('success','Position created.'); }
    public function edit(Position $position) { return view('positions.edit',['position'=>$position,'departments'=>Department::orderBy('department_name')->get()]); }
    public function update(Request $request, Position $position) { $data=$request->validate(['department_id'=>'required|exists:departments,id','position_name'=>'required|string|max:150','description'=>'nullable|string']); $position->update($data); return redirect()->route('positions.index')->with('success','Position updated.'); }
    public function destroy(Position $position) { if($position->employees()->exists()) return back()->with('error','Cannot delete a position assigned to employees.'); $position->delete(); return back()->with('success','Position deleted.'); }
}
