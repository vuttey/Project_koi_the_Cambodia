<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Addon extends Model
{
    protected $table = 'addons'; // ensure this matches your DB table
    protected $primaryKey = 'addon_id';
    public $timestamps = false;

    protected $fillable = ['addondetail_id'];

    public function detail()
    {
        return $this->belongsTo(AddonDetail::class, 'addondetail_id', 'addondetail_id');
    }
}
