<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AreaRegion extends Model
{
    protected $guarded = ['id'];
    protected $primaryKey = 'id';
    protected $table = 'areas_regions';
    public $timestamps = false;


    public function area()
    {
        return $this->belongsTo('App\Models\Area','area_id','id'); //model,foreignkey,modelkey
    }
}
