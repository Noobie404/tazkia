<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FuelPrice extends Model
{
    protected $table = 'fuel_info';
    protected $fillable = array(
        'fuel_name',
        'litre_purchased',
        'price_per_unit',
        'date',
        'vehicle_id',
        'receipt_image'
    );
    
    public function vehicle(){
        return $this->belongsTo(\App\Vehicle::class, 'vehicle_id')->withTrashed();
    }

}
