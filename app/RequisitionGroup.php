<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RequisitionGroup extends Model
{
    protected $fillable = array(
        'requisition_id',
        'product_id',
        'quantity',
        'purchase_price',
        'status',
        'type'
    );
    
    public function requisition(){
        return $this->belongsTo(\App\Requisitions::class, 'requisition_id');
    }
    public function product(){
        return $this->belongsTo(\App\Product::class, 'product_id');
    }
    public function user(){
        return $this->belongsTo(\App\User::class, 'created_by');
    }
}
