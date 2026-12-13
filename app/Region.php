<?php

namespace App;

use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Region extends Model
{
    use SoftDeletes;

    protected $fillable = array(
        'name'
    );
    public static function forDropdown($show_none = false)
    {
        $region = Region::pluck('name', 'id');
        if ($show_none) {
            $region->prepend(__('messages.please_select'), '');
        }
        return $region;
    }
}
