<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Salary extends Model
{
    protected $fillable = ['employee_id','basic_salary','allowance','deduction','payment_date','month','year','status'];
    protected $casts = ['payment_date' => 'date','basic_salary'=>'decimal:2','allowance'=>'decimal:2','deduction'=>'decimal:2'];
    public function employee(): BelongsTo { return $this->belongsTo(Employee::class); }

    public function getNetSalaryAttribute(): float
    {
        return (float)$this->basic_salary + (float)$this->allowance - (float)$this->deduction;
    }
}
