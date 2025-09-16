<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $table = 'branches';
    protected $primaryKey = 'branch_id';
    public $timestamps = false;

    protected $fillable = [
        'location'
    ];

    public function positions()
    {
        return $this->hasMany(Position::class, 'branch_id', 'branch_id');
    }

    public function staff()
    {
        return $this->hasManyThrough(Staff::class, Position::class, 'branch_id', 'position_id', 'branch_id', 'position_id');
    }
}