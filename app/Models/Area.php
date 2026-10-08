<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'areas';

    protected $primaryKey = 'id';

    public $timestamps = false;

    public function all_area_selectpicker()
    {
        $areas = self::where('is_active', 1)
            ->orderBy('id', 'asc')
            ->get();

        $regs = array();
        $regs[''] = 'No selected';
        foreach ($areas as $area) {
            $regs[$area->id] = $area->name;
        }

        return $regs;
    }

    public function fetch($id)
    {
        $area = self::find($id);
        if ($area) {
            $results = array(
                'id' => ($area->id) ? $area->id : '',
                'code' => ($area->code) ? $area->code : '',
                'name' => ($area->name) ? $area->name : '',
                'description' => ($area->description) ? $area->description : ''
            );
        } else {
            $results = array(
                'id' => '',
                'code' => '',
                'name' => '',
                'description' => ''
            );
        }
        return (object) $results;
    }

    public function all_areas()
    {	
    	$areas = self::where('is_active', 1)->orderBy('id', 'asc')->get();

        $areax = array();
        $areax[] = array('' => 'select a role');
        foreach ($areas as $area) {
            $areax[] = array(
                $area->id => $area->name
            );
        }

        $areas = array();
        foreach($areax as $desig) {
            foreach($desig as $key => $val) {
                $areas[$key] = $val;
            }
        }

        return $areas;
    }
}
