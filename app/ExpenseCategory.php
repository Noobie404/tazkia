<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpenseCategory extends Model
{
    use SoftDeletes;
    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    public static function forDropdown($show_none = false)
    {
        $expense = ExpenseCategory::pluck('name', 'id');
        if ($show_none) {
            $expense->prepend(__('messages.please_select'), '');
        }
        return $expense;
    }
}
