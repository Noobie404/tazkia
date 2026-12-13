<?php

namespace App;

use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ShipmentCharge extends Model
{
    use SoftDeletes;

    protected $table = 'shipment_charges';
    
    protected $fillable = array(
        'shipment_charge',
        'from_km',
        'to_km',
        'is_active',
        'vehicle_id'
    );

    public static function forDropdownByVehicle($vehicle_id,$show_none = false)
    {
        $vehicles = ShipmentCharge::select(DB::raw('CONCAT(from_distance, " - ", to_distance, "") as distance'), 'id')->where('is_active','=','1')->where('vehicle_id',$vehicle_id)->get();
        $dropdown = $vehicles->pluck('distance', 'id');
        if ($show_none) {
            $dropdown->prepend(__('messages.please_select'), '');
        }
        
        return $dropdown;
    }

    public static function forDropdownByVehicleHtml($vehicle_id,$show_none = false)
    {
        $distances = ShipmentCharge::select(DB::raw('CONCAT(from_distance, " - ", to_distance, "") as distance'), 'id','shipment_charge')->where('is_active','=','1')->where('vehicle_id',$vehicle_id)->get();
        $html = '';
        if ($show_none) {
            $html = '<option value="">'.__('messages.please_select').'</option>';
        }
        if (!empty($distances)) {
            foreach ($distances as $distance) {
                $html .= '<option data-charge="'.$distance->shipment_charge.'" value="' . $distance->id .'">' .$distance->distance . '</option>';
            }
        }
        return $html;
    }
}
