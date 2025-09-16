<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AddonDetail extends Model
{
    protected $table = 'addon_details';
    protected $primaryKey = 'addondetail_id';
    public $timestamps = false;

    protected $fillable = ['name', 'price'];

    public function addons()
    {
        return $this->hasMany(Addon::class, 'addondetail_id', 'addondetail_id');
    }
}
