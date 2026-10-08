<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'refprovince';

    protected $primaryKey = 'id';

    public $timestamps = false;

    public function all_provinces_selectpicker()
    {
        $refprovinces = self::where('is_active', 1)
            ->orderBy('id', 'asc')
            ->get();

        $regs = array();
        $regs[''] = 'No selected';
        foreach ($refprovinces as $refprovince) {
            $regs[$refprovince->provCode] = $refprovince->provDesc;
        }

        return $regs;
    }
}
