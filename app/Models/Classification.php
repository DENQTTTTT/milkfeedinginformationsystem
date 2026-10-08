<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classification extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'classifications';
    
    public $timestamps = false;

    public function all_classification_selectpicker()
    {
        $classifications = self::where('is_active', 1)
            ->orderBy('name', 'asc')
            ->get();

        $regs = array();
        $regs[''] = 'No selected';
        foreach ($classifications as $classification) {
            $regs[$classification->id] = $classification->name;
        }

        return $regs;
    }
}
