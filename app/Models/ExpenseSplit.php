<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseSplit extends Model
{
    protected $fillable = ['expense_id', 'member_id', 'share_amount', 'is_paid'];

    public function expense()
    {
        return $this->belongsTo(Expense::class);
    }

    public function member()
    {
        return $this->belongsTo(GroupMember::class, 'member_id');
    }
}