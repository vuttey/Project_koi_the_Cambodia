<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    protected $table = 'memberships';
    protected $primaryKey = 'membership_id';
    public $timestamps = false;

    protected $fillable = [
        'membership_level',
        'membership_point',
        'expire_date',
        'member_id'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id', 'member_id');
    }
}