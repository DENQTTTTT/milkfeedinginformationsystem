<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Municipality extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'refcitymun';

    protected $primaryKey = 'id';

    public $timestamps = false;

    public function all_municipalities_selectpicker()
    {
        $refcitymuns = self::where('is_active', 1)
            ->orderBy('id', 'asc')
            ->get();

        $regs = array();
        $regs[''] = 'No selected';
        foreach ($refcitymuns as $refcitymun) {
            $regs[$refcitymun->citymunCode] = $refcitymun->citymunDesc;
        }

        return $regs;
    }
}
