<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'refregion';

    protected $primaryKey = 'id';

    public $timestamps = false;

    public function all_regions_selectpicker()
    {
        $refregions = self::where('is_active', 1)
            ->orderBy('id', 'asc')
            ->get();

        $regs = array();
        $regs[''] = 'No selected';
        foreach ($refregions as $refregion) {
            $regs[$refregion->regCode] = $refregion->regDesc;
        }

        return $regs;
    }
}
