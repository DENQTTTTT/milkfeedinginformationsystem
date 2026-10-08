<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionType extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'production_types';

    protected $primaryKey = 'id';

    public $timestamps = false;

    public function all_production_type_selectpicker()
    {
        $production_types = self::where('is_active', 1)
            ->orderBy('name', 'asc')
            ->get();

        $regs = array();
        $regs[''] = 'No selected';
        foreach ($production_types as $production_type) {
            $regs[$production_type->id] = $production_type->name;
        }

        return $regs;
    }
}
