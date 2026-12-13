<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class assignProduct extends Model
{
    protected $table = 'product_to_employee';
    
    protected $fillable = array(
        'quantity',
        'product_id',
        'employee_id'
    );
    
    public function employee(){
        return $this->belongsTo(\App\Employee::class, 'employee_id');
    }
    
    public function product(){
        return $this->belongsTo(\App\Product::class, 'product_id');
    }
}
