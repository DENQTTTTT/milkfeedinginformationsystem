<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasteurizerType extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'pasteurizer_types';

    protected $primaryKey = 'id';

    public $timestamps = false;

    public function all_pasteurizer_type_selectpicker()
    {
        $pasteurizer_types = self::where('is_active', 1)
            ->orderBy('name', 'asc')
            ->get();

        $regs = array();
        $regs[''] = 'No selected';
        foreach ($pasteurizer_types as $pasteurizer_type) {
            $regs[$pasteurizer_type->id] = $pasteurizer_type->name;
        }

        return $regs;
    }

}
