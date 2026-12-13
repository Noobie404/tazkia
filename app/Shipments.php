<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Shipments extends Model
{
    protected $table = 'shipments';
    
    protected $fillable = array(
        'shipment_date',
        'quantity',
        'product_id',
        'product_group_id',
        'transaction_id',
        'shipping_status',
        'stock_reduced'
    );

    public function shipment_vehicle()
    {
        return $this->hasOne(\App\ShipmentVehicle::class, 'shipment_id', 'id');
    }

    public function transaction()
    {
        return $this->belongsTo(\App\Transaction::class, 'transaction_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(\App\Product::class, 'product_id', 'id');
    }

    public function variation()
    {
        return $this->belongsTo(\App\Variation::class, 'product_id', 'product_id');
    }
}
