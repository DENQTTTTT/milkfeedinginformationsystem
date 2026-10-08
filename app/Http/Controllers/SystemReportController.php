<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Reports\LaboratoryRequestExportController;
use App\Models\User;
use App\Models\Area;
use App\Models\LaboratoryRequest;
use App\Models\Report;
use App\Helper\Helper;

class SystemReportController extends Controller
{
    private $models;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {   
        date_default_timezone_set('Asia/Manila');
        $this->middleware('auth');
         
    }

    public function is_permitted($permission)
    {
        $privileges = explode(',', strtolower(Helper::get_privileges()));
        if (!$privileges[$permission] == 1) {
            return abort(404);
        }
    }

    public function generator()
    {   
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);

        $reports = (New Report)->all_report_selectpicker();
        $areas = (New Area)->all_area_selectpicker();
        $user_type = Auth::user()->type;
        $user_area_id = Auth::user()->area_id;
        
        return view('modules.systems.systems-reports.systems-reports.generator')->with(compact('menus', 'flashMessage', 'segment', 'reports', 'areas', 'user_type', 'user_area_id'));
    }

    public function download_report($report_id = '', $area_id = '')
    {
        $this->is_permitted(0);
        $timestamp = date('Y-m-d H:i:s');

        $area_id = ($area_id == 'none') ? '' : $area_id;
        
        if($report_id == 1){
            return  (new LaboratoryRequestExportController)::export($area_id);
        }

        if($report_id == 2){
            //return  (new FarmerExportController)::export($area_id);
        }

        if($report_id == 3){
            //return  (new FarmExportController)::export($area_id);
        }

        if($report_id == 4){
            //return  (new TechnicianExportController)::export($area_id);
        }

        if($report_id == 5){
            //return  (new FacilityExportController)::export($area_id);
        }

    }

    public function preview_report($report_id = '', $area_id = '')
    {
        $this->is_permitted(0);
        $timestamp = date('Y-m-d H:i:s');

        $area_id = ($area_id == 'none') ? '' : $area_id;

        if($report_id == 1){

            $reports = LaboratoryRequest::query();

            $reports->select(   
                        'areas.name as Area_Name', 
                        'laboratories_requests.request_date as Request_Date',
                        'laboratories_requests.request_code as Request_Code',
                        'laboratories_requests.request_status as Request_Status',
                        'laboratories_requests.request_title as Request_Title',
                        //'laboratories_requests.request_message as Request_Message',
                        'laboratories_requests.schedule_date as Schedule_Date',
                        'laboratories_requests.result_date as Result_Date',
                        'laboratories_requests.result_status as Result_Status'
                        //'laboratories_requests.result_message as Result_Message',
                        //'laboratories_requests.sample_description as Sample_Description',
                        )
                    ->addSelect(DB::raw('(SELECT name FROM users WHERE users.id = laboratories_requests.request_from_user_id) as Supplier'))
                    ->addSelect(DB::raw('(SELECT name FROM users WHERE users.id = laboratories_requests.request_to_user_id) as Technician'))
                    ->leftjoin('areas', 'areas.id', 'laboratories_requests.area_id');
                
            if($area_id){
                $reports->where('areas.id', $area_id)->where('laboratories_requests.is_active', 1)->orderBy('Area_Name', 'ASC');
            } else {
                $reports->where('laboratories_requests.is_active', 1)->orderBy('Area_Name', 'ASC');
            }

            $reports = $reports->limit(20)->get();
        }

        if($report_id == 2){
            
        }

        if($report_id == 3){
            
        }

        if($report_id == 4){
            
        }

        if($report_id == 5){
            
        }

        $data = array(
            'reports' => $reports,
            'icon' => 'success',
            'title' => 'Notification!', 
            'text' => 'The report has been successfully retrieved.',
            'class' => 'btn-info',  
            'btncolor' => '#51bcda',
        );
        echo json_encode( $data ); exit();
    }
}
