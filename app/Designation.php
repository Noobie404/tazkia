<?php

namespace App;

use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Designation extends Model
{
    use SoftDeletes;

    protected $fillable = array(
        'name',
    );
    public static function forDropdown($show_none = false)
    {
        $designation = Designation::pluck('name', 'id');
        if ($show_none) {
            $designation->prepend(__('messages.please_select'), '');
        }
        
        return $designation;
    }
}
