<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductModel extends Model
{
    use SoftDeletes;
    
    protected $guarded = ['id'];

    public static function forDropdown($business_id, $show_none = false)
    {
        $query = ProductModel::where('business_id', $business_id);
        $model = $query->orderBy('name', 'asc')
                    ->pluck('name', 'id');

        if ($show_none) {
            $model->prepend(__('lang_v1.none'), '');
        }

        return $model;
    }
}
