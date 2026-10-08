<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitType extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'unit_types';

    protected $primaryKey = 'id';

    public $timestamps = false;

    public function all_unit_type_selectpicker()
    {
        $unit_types = self::where('is_active', 1)
            ->orderBy('name', 'asc')
            ->get();

        $regs = array();
        $regs[''] = 'No selected';
        foreach ($unit_types as $unit_type) {
            $regs[$unit_type->id] = $unit_type->name;
        }

        return $regs;
    }
}
