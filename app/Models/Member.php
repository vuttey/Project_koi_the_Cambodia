<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'members';
    protected $primaryKey = 'member_id';
    public $timestamps = false;

    protected $fillable = [
        'last_name',
        'first_name',
        'tel',
        'dob',
        'email'
    ];

    public function membership()
    {
        return $this->hasOne(Membership::class, 'member_id', 'member_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'member_id', 'member_id');
    }
}