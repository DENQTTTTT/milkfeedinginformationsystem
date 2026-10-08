<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'suppliers';
    
    public $timestamps = false;

    public function all_supplier_selectpicker()
    {
        $suppliers = self::where('is_active', 1)
            ->orderBy('name', 'asc')
            ->get();

        $regs = array();
        $regs[''] = 'No selected';
        foreach ($suppliers as $supplier) {
            $regs[$supplier->id] = $supplier->name;
        }

        return $regs;
    }
}
