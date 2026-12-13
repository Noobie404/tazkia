<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductionRate extends Model
{
    protected $table = 'production_rate';
    
    protected $fillable = array(
        'production_rate',
        'product_id',
        'type'
    );
    
    
    public function product(){
        return $this->belongsTo(\App\Product::class, 'product_id');
    }
}
