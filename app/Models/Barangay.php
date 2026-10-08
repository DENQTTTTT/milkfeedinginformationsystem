<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barangay extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'refbrgy';

    protected $primaryKey = 'id';

    public $timestamps = false;

    public function all_barangays_selectpicker()
    {
        $refbrgys = self::where('is_active', 1)
            ->orderBy('id', 'asc')
            ->get();

        $regs = array();
        $regs[''] = 'No selected';
        foreach ($refbrgys as $refbrgy) {
            $regs[$refbrgy->brgyCode] = $refbrgy->brgyDesc;
        }

        return $regs;
    }

}
