<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TransactionRecoverd extends Model
{
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    public function transactions()
    {
        return $this->belongsTo(\App\Transaction::class, 'transaction_id');
    }

    public function parent_transaction()
    {
        return $this->belongsTo(\App\Transaction::class, 'transaction_parent_id');
    }
}
