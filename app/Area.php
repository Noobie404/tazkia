<?php

namespace App;

use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Area extends Model
{
    use SoftDeletes;

    protected $fillable = array(
        'name','region_id'
    );

    public function region(){
        return $this->belongsTo(\App\Region::class, 'region_id');
    }

    public static function forDropdown($show_none = false)
    {
        $area = Area::pluck('name', 'id');
        if ($show_none) {
            $area->prepend(__('messages.please_select'), '');
        }
        return $area;
    }

    public static function forDropdownByRegion($region_id, $show_none = false)
    {
        $area = Area::where('region_id',$region_id)->pluck('name', 'id');
        if ($show_none) {
            $area->prepend(__('messages.please_select'), '');
        }
        return $area;
    }
    
    public static function forDropdownByRegionHtml($region_id,$show_none = false)
    {
        $areas = Area::select('id','name')->where('region_id',$region_id)->get();
        $html = '';
        if ($show_none) {
            $html = '<option value="">'.__('messages.please_select').'</option>';
        }
        if (!empty($areas)) {
            foreach ($areas as $area) {
                $html .= '<option value="' . $area->id .'">' .$area->name . '</option>';
            }
        }
        return $html;
    }
}
