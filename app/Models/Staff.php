<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staff';
    protected $primaryKey = 'staff_id';
    public $timestamps = false;

    protected $fillable = [
        'first_name',
        'last_name',
        'gender',
        'tel',
        'address',
        'status',
        'hire_date',
        'position_id'
    ];

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id', 'position_id');
    }

    public function logins()
    {
        return $this->hasMany(Login::class, 'staff_id', 'staff_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'staff_id', 'staff_id');
    }
}