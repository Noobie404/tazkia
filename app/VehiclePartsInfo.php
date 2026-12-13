<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class VehiclePartsInfo extends Model
{
    protected $table = 'vehicle_parts_cost_info';
    protected $fillable = array(
        'parts_name',
        'cost',
        'purchase_date',
        'receipt_image',
        'vehicle_id'
    );
    
    public function vehicle(){
        return $this->belongsTo(\App\Vehicle::class, 'vehicle_id')->withTrashed();
    }
}
