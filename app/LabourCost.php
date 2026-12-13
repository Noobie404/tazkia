<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LabourCost extends Model
{    
    protected $fillable = array(
        'shipment_date',
        'transaction_id',
        'cost',
        'destination',
    );

    public function transaction()
    {
        return $this->belongs(\App\Transaction::class, 'transaction_id', 'id');
    }
}
