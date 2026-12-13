<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DefectiveProduct extends Model
{
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    public function product()
    {
        return $this->belongsTo(\App\Product::class, 'product_id');
    }

    public function requested_by()
    {
        return $this->belongsTo(\App\User::class, 'product_id');
    }
}
