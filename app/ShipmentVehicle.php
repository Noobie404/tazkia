<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ShipmentVehicle extends Model
{
    protected $table = 'shipment_vehicles';
    protected $fillable = array(
        'vehicle_id',
        'shipment_id',
        'status',
        'from_time',
        'to_time'
    );
    public function vehicle()
    {
        return $this->hasOne(\App\Vehicle::class, 'id', 'vehicle_id');
    }
}
