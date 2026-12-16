<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = ['employee_id','attendance_date','status','check_in','check_out','remarks'];
    protected $casts = ['attendance_date' => 'date'];
    public function employee(): BelongsTo { return $this->belongsTo(Employee::class); }
}
