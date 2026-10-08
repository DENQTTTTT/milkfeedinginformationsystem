<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'reports';
    
    public $timestamps = false;

    public function all_report_selectpicker($id = '')
    {	
        $reports = self::where('is_active', 1)->orderBy('id', 'asc')->get();

        $regs = array();
        $regs[] = array('' => 'No selected');
        foreach ($reports as $report) {
            $regs[] = array(
                $report->id => $report->name
            );
        }

        $reports = array();
        foreach($regs as $reg) {
            foreach($reg as $key => $val) {
                $reports[$key] = $val;
            }
        }

        return $reports;
    }
}
