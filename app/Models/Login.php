<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Login extends Model
{
    protected $table = 'logins';
    protected $primaryKey = 'login_id';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'password',
        'staff_id'
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'staff_id');
    }
    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id', 'member_id');
    }
}