<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Supplier;
use App\Models\Agency;

class MilkFeeding extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'milk_feedings';
    
    public $timestamps = false;

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

}
