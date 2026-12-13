<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductionPerDay extends Model
{
    protected $table = 'production_per_day';
    
    protected $fillable = array(
        'ppd',
        'from_date',
        'to_date'
    );
    
    
}
