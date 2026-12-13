<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EmployeeTarget extends Model
{
    protected $fillable = array('employee_id', 'month', 'target',);
    public function employee(){
        return $this->belongsTo(\App\Employee::class, 'employee_id');
    }
}
