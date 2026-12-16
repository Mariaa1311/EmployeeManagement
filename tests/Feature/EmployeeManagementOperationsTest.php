<?php
namespace Tests\Feature;

use App\Models\User;
use App\Models\Department;
use App\Models\Position;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class EmployeeManagementOperationsTest extends TestCase
{
    use RefreshDatabase;

    private function setupEmployee(): Employee
    {
        $department=Department::create(['department_name'=>'Human Resources']);
        $position=Position::create(['department_id'=>$department->id,'position_name'=>'Officer']);
        return Employee::create([
            'employee_code'=>'EMP001','first_name'=>'Sok','last_name'=>'Dara','gender'=>'Female',
            'email'=>'sok@example.test','department_id'=>$department->id,'position_id'=>$position->id,
            'hire_date'=>'2026-01-01','salary'=>500,'status'=>'Active',
        ]);
    }

    public function test_hr_can_create_an_employee(): void
    {
        $user=User::factory()->create(['role'=>'hr']);
        $department=Department::create(['department_name'=>'IT']);
        $position=Position::create(['department_id'=>$department->id,'position_name'=>'Developer']);
        $this->actingAs($user)->post(route('employees.store'),[
            'employee_code'=>'EMP100','first_name'=>'Mina','last_name'=>'Chan','gender'=>'Female',
            'department_id'=>$department->id,'position_id'=>$position->id,'hire_date'=>'2026-02-01','salary'=>650,'status'=>'Active',
        ])->assertRedirect(route('employees.index'));
        $this->assertDatabaseHas('employees',['employee_code'=>'EMP100','first_name'=>'Mina']);
    }

    public function test_accountant_cannot_open_employee_management(): void
    {
        $user=User::factory()->create(['role'=>'accountant']);
        $this->actingAs($user)->get(route('employees.index'))->assertForbidden();
    }

    public function test_hr_can_import_multiple_employees_from_csv(): void
    {
        $user=User::factory()->create(['role'=>'hr']);
        $department=Department::create(['department_name'=>'Finance']);
        $position=Position::create(['department_id'=>$department->id,'position_name'=>'Assistant']);
        $csv="employee_code,first_name,last_name,gender,date_of_birth,email,phone,address,department_id,position_id,hire_date,salary,status\n";
        for($i=1;$i<=12;$i++) $csv.="EMP".str_pad((string)$i,3,'0',STR_PAD_LEFT).",Test{$i},Person,Female,,test{$i}@example.test,,,{$department->id},{$position->id},2026-01-01,400,Active\n";
        $file=UploadedFile::fake()->createWithContent('employees.csv',$csv);
        $this->actingAs($user)->post(route('employees.import'),['file'=>$file])->assertRedirect(route('employees.index'));
        $this->assertDatabaseCount('employees',12);
    }

    public function test_duplicate_attendance_for_same_employee_and_date_is_rejected(): void
    {
        $employee=$this->setupEmployee();
        $user=User::factory()->create(['role'=>'hr']);
        $payload=['employee_id'=>$employee->id,'attendance_date'=>'2026-12-16','status'=>'Present'];
        $this->actingAs($user)->post(route('attendances.store'),$payload)->assertRedirect(route('attendances.index'));
        $this->actingAs($user)->from(route('attendances.create'))->post(route('attendances.store'),$payload)->assertSessionHasErrors('attendance_date');
        $this->assertDatabaseCount('attendances',1);
    }

    public function test_accountant_can_create_salary_and_duplicate_month_is_rejected(): void
    {
        $employee=$this->setupEmployee();
        $user=User::factory()->create(['role'=>'accountant']);
        $payload=['employee_id'=>$employee->id,'basic_salary'=>500,'allowance'=>50,'deduction'=>10,'month'=>12,'year'=>2026,'status'=>'Pending'];
        $this->actingAs($user)->post(route('salaries.store'),$payload)->assertRedirect(route('salaries.index'));
        $this->actingAs($user)->from(route('salaries.create'))->post(route('salaries.store'),$payload)->assertSessionHasErrors('month');
        $this->assertDatabaseCount('salaries',1);
    }

    public function test_hr_can_view_attendance_report_and_export_employee_csv(): void
    {
        $employee=$this->setupEmployee();
        $user=User::factory()->create(['role'=>'hr']);
        $this->actingAs($user)->get(route('reports.attendance'))->assertOk()->assertSee('Attendance Report');
        $this->actingAs($user)->get(route('reports.employees'))->assertOk()->assertHeader('content-type','text/csv; charset=UTF-8');
    }
}
