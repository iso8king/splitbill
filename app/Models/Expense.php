<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = ['group_id', 'paid_by_id', 'title', 'amount', 'extra_fee'];

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function paidBy()
    {
        return $this->belongsTo(GroupMember::class, 'paid_by_id');
    }

    public function splits()
    {
        return $this->hasMany(ExpenseSplit::class);
    }
}
