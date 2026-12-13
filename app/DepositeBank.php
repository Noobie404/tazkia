<?php

namespace App;

use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DepositeBank extends Model
{
    use SoftDeletes;

    protected $fillable = array(
        'name', 'account_id'
    );
    public static function forDropdown($show_none = false)
    {
        $depositeBank = DepositeBank::pluck('name','id');
        // if ($show_none) {
        //     $depositeBank->prepend(__('messages.please_select'), '');
        // }
        return $depositeBank;
    }
    public static function forDropdownAll($show_none = false)
    {
        $depositeBank = DepositeBank::get();
        // if ($show_none) {
        //     $depositeBank->prepend(__('messages.please_select'), '');
        // }
        return $depositeBank;
    }
}
