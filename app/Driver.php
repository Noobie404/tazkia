<?php

namespace App;

use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Driver extends Model
{
    use SoftDeletes;
    
    protected $appends = ['image_url','license_url','id_url'];
    
    protected $fillable = array(
        'first_name',
        'last_name',
        'email',
        'mobile_no',
        'image',
        'driving_license',
        'national_id_card',
        'address'
    );
    
    public function getImageUrlAttribute()
    {
        if (!empty($this->image)) {
            $image_url = asset('/uploads/img/' . rawurlencode($this->image));
        } else {
            $image_url = asset('/img/default.png');
        }
        return $image_url;
    }
    public function getLicenseUrlAttribute()
    {
        if (!empty($this->driving_license)) {
            $license_url = asset('/uploads/img/' . rawurlencode($this->driving_license));
        } else {
            $license_url = asset('/img/default.png');
        }
        return $license_url;
    }
    public function getIdUrlAttribute()
    {
        if (!empty($this->national_id_card)) {
            $id_url = asset('/uploads/img/' . rawurlencode($this->national_id_card));
        } else {
            $id_url = asset('/img/default.png');
        }
        return $id_url;
    }
    
    public function vehicles(){
        return $this->belongsToMany(\App\Vehicle::class, 'driver_for_vehicle', 'driver_id', 'vehicle_id')->withTimestamps();
    }

    public static function forDropdown($show_none = false)
    {
        // select('id', DB::raw("CONCAT(COALESCE(surname, ''),' ',COALESCE(first_name, ''),' ',COALESCE(last_name,'')) as full_name"));
        $drivers = Driver::select(DB::raw("CONCAT(COALESCE(first_name, ''),' ',COALESCE(last_name,'')) as name"), 'id')->get();
        $dropdown = $drivers->pluck('name', 'id');
        if ($show_none) {
            $dropdown->prepend(__('messages.please_select'), '');
        }
        
        return $dropdown;
    }
}
