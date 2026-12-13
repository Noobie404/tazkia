<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LeaveCategory extends Model
{
    protected $fillable = [
        'created_by', 'leave_category', 'publication_status', 'leave_category_description'
    ];
    
    public static function forDropdown($show_none = false)
    {
        $data = LeaveCategory::where('deletion_status',0)->get();
        $dropdown = $data->pluck('leave_category','id');
        if ($show_none) {
            $dropdown->prepend(__('messages.please_select'), '');
        }
        $select = '<select class="form-control select2">';
        foreach($dropdown as $key => $value){
            $select .= '<option value="'.$key.'">'.$value.'</option>';
        }
        $select .= '</select>';
        
        return $select;
    }
}
