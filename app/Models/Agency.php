<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'agencies';
    
    public $timestamps = false;

    public function all_agency_selectpicker()
    {
        $agencies = self::where('is_active', 1)
            ->orderBy('name', 'asc')
            ->get();

        $regs = array();
        $regs[''] = 'No selected';
        foreach ($agencies as $agency) {
            $regs[$agency->id] = $agency->name;
        }

        return $regs;
    }

}
