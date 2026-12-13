<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Requisitions extends Model
{
    protected $table = 'requisitions';
    
    protected $fillable = array(
        'title',
        'product_id',
        'quantity',
        'purchase_price',
        'created_by',
        'type',
        'status',
        'acquired_from_time',
        'acquired_to_time'
    );
    
    public function requisition_groups(){
        return $this->hasMany(\App\RequisitionGroup::class, 'requisition_id');
    }
    public function product(){
        return $this->belongsTo(\App\Product::class, 'product_id');
    }
    public function user(){
        return $this->belongsTo(\App\User::class, 'created_by');
    }
}
