<?php

namespace App;

use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use SoftDeletes;
    protected $table = 'vehicles';
    
    protected $fillable = array(
        'name',
        'number_plate',
        'capacity_ton',
        'in_service'
    );
    
    public function drivers(){
        return $this->belongsToMany(\App\Driver::class, 'driver_for_vehicle', 'vehicle_id', 'driver_id')->withTimestamps();
    }
    
    public function driver(){
        return $this->hasOne(\App\Driver::class, 'id', 'driver_id')->withTrashed();
    }

    public static function forDropdown($show_none = false)
    {
        $vehicles = Vehicle::select(DB::raw('CONCAT(name, " (", number_plate, ")") as name'), 'id')->where('in_service','=','1')->get();
        $dropdown = $vehicles->pluck('name', 'id');
        if ($show_none) {
            $dropdown->prepend(__('messages.please_select'), '');
        }
        
        return $dropdown;
    }

    public static function forDropdownByType($vehicle_type,$show_none = false)
    {
        $vehicles = Vehicle::select(DB::raw('CONCAT(name, " (", number_plate, ")") as name'), 'id')->where('in_service','=','1')->where('truck_type',$vehicle_type)->get();
        $dropdown = $vehicles->pluck('name', 'id');
        if ($show_none) {
            $dropdown->prepend(__('messages.please_select'), '');
        }
        
        return $dropdown;
    }

    public static function forDropdownByTypeHtml($vehicle_type,$show_none = false)
    {
        $vehicles = Vehicle::select(DB::raw('CONCAT(name, " (", number_plate, ")") as name'), 'id')->where('in_service','=','1')->where('truck_type',$vehicle_type)->get();
        $html = '';
        if ($show_none) {
            $html = '<option value="">'.__('messages.please_select').'</option>';
        }
        if (!empty($vehicles)) {
            foreach ($vehicles as $vehicle) {
                $html .= '<option value="' . $vehicle->id .'">' .$vehicle->name . '</option>';
            }
        }
        return $html;
    }
}
