<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryVehicle extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'delivery_vehicles';

    protected $primaryKey = 'id';

    public $timestamps = false;

    public function all_delivery_vehicle_selectpicker()
    {
        $delivery_vehicles = self::where('is_active', 1)
            ->orderBy('name', 'asc')
            ->get();

        $regs = array();
        $regs[''] = 'No selected';
        foreach ($delivery_vehicles as $delivery_vehicle) {
            $regs[$delivery_vehicle->id] = $delivery_vehicle->name;
        }

        return $regs;
    }
}
