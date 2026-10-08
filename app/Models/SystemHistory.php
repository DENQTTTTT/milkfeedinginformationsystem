<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemHistory extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'systems_histories';

    protected $primaryKey = 'id';

    public $timestamps = false;

}
