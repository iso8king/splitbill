<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupMember extends Model
{
    protected $table = 'group_members';
    protected $fillable = ['group_id', 'name'];

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function splits()
    {
        return $this->hasMany(ExpenseSplit::class, 'member_id');
    }
}