<?php

namespace App;

use DB;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';
    protected $appends = ['image_url'];
    
    protected $fillable = array(
        'image',
        'first_name',
        'last_name',
        'email',
        'joining_date',
        'base_town',
        'dob',
        'employee_id',
        'salary',
        'type',
        'designation_id',
        'present_address',
        'permanent_address',
        'mobile',
        'certificate',
        'in_service',
        'resignation_date',
        'region_id',
        'parent_id'
    );

    public function sub_category()
    {
        return $this->hasOne(\App\Employee::class, 'id','parent_id');
    }

    public function designation(){
        return $this->belongsTo(\App\Designation::class, 'designation_id', 'id')->withTrashed();
    }
    
    public function getImageUrlAttribute()
    {
        if (!empty($this->image)) {
            $image_url = asset('/uploads/img/' . rawurlencode($this->image));
        } else {
            $image_url = asset('/img/default.png');
        }
        return $image_url;
    }

    public static function forDropdown($show_none = false)
    {
        // $employees = Employee::select(DB::raw('CONCAT(first_name, " ", last_name) as name'), 'id')->get();
        $employees = Employee::select(DB::raw("'(',CONCAT('(',COALESCE(employee_id, ''),') ',COALESCE(first_name, ''),' ',COALESCE(last_name,'')) as name"),'id')->get();
        $dropdown = $employees->pluck('name', 'id');
        if ($show_none) {
            $dropdown->prepend(__('messages.please_select'), '');
        }
        return $dropdown;
    }
    
    public static function forDropdownByRegion($region_id, $show_none = false)
    {
        $employee = Employee::where('region_id',$region_id)->pluck('first_name', 'id');
        if ($show_none) {
            $employee->prepend(__('messages.please_select'), '');
        }
        return $employee;
    }

    public static function forDropdownByRegionHtml($region_id,$show_none = false)
    {
        $employeess = Employee::select('id','first_name')->where('region_id',$region_id)->get();
        $html = '';
        if ($show_none) {
            $html = '<option value="">'.__('messages.please_select').'</option>';
        }
        if (!empty($employeess)) {
            foreach ($employeess as $employee) {
                $html .= '<option value="' . $employee->id .'">' .$employee->first_name . '</option>';
            }
        }
        return $html;
    }

    public static function forDropdownByRegionHtml2($region_id,$show_none = false)
    {
        $employeess = Employee::select('id',DB::raw("CONCAT(COALESCE(employee_id, ''),'|',COALESCE(first_name, ''),' ',COALESCE(last_name,''),'|',COALESCE(present_address,'')) as first_name"))->where('region_id',$region_id)->get();
        $html = '';
        if ($show_none) {
            $html = '<option value="">'.__('messages.please_select').'</option>';
        }
        if (!empty($employeess)) {
            foreach ($employeess as $employee) {
                $html .= '<option value="' . $employee->id .'">' .$employee->first_name . '</option>';
            }
        }
        return $html;
    }

    public static function forDropdownByRegionForEdit($region_id,$show_none = false)
    {
        $employees = Employee::select('id',DB::raw("CONCAT(COALESCE(employee_id, ''),'|',COALESCE(first_name, ''),' ',COALESCE(last_name,''),'|',COALESCE(present_address,'')) as name"))->where('region_id',$region_id)->pluck('name','id');

        return $employees;
    }

    public static function forDropdownByRegionFormated($show_none = false)
    {
        $employees = Employee::select('id',DB::raw("CONCAT(COALESCE(employee_id, ''),'|',COALESCE(first_name, ''),' ',COALESCE(last_name,''),'|',COALESCE(present_address,'')) as name"))->where('in_service',1)->pluck('name','id');

        return $employees;
    }

    public static function forDropdownByRegionHtmlForEdit($region_id,$show_none = false)
    {
        $employeess = Employee::select('id','employee_id','first_name','last_name','present_address')->where('region_id',$region_id)->get();
        $html = '';
        if ($show_none) {
            $html = '<option value="">'.__('messages.please_select').'</option>';
        }
        if (!empty($employeess)) {
            foreach ($employeess as $employee) {
                $html .= '<div class="row">'.
                    '<div class="col-md-3">' . $employee->employee_id . '</div>' .
                    '<div class="col-md-3" style="pading:0px">' . $employee->first_name.' '.$employee->last_name . '</div>' .
                    '<div class="col-md-6">' . $employee->employee_id . '</div>' .
                '</div>';

                // $html .= '<option value="' . $employee->id .'">' .$employee->employee_id.''.$employee->first_name.''.$employee->last_name.''.$employee->present_address. '</option>';
            }
        }
        return $html;
    }
}
