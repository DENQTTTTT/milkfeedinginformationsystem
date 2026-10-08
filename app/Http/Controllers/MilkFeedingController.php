<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\SystemHistory;
use App\Helper\Helper;
use App\Models\MilkFeeding;
use App\Models\Region;
use App\Models\Province;
use App\Models\Municipality;
use App\Models\Barangay;
use App\Models\Supplier;
use App\Models\Agency;
use App\User;

class MilkFeedingController extends Controller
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

    /**
     * Display a listing of the users
     *
     * @param  \App\Models\User  $model
     * @return \Illuminate\View\View
     */
    public function index(Request $model)
    {
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $milkfeedings = [];
        return view('milkfeedings.index', ['milkfeedings' => $model->paginate(15)]);
    }

    public function manage(Request $request)
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);

        $milkfeedings = MilkFeeding::with(['supplier:id,name', 'agency:id,name'])
            ->where('is_active', 1)
            ->get();

        return view('modules.systems.programs.milk-feedings.manage')->with(compact('menus', 'flashMessage', 'segment', 'milkfeedings'));
    }

    public function inactive(Request $request)
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);

        $milkfeedings = MilkFeeding::with(['supplier:id,name', 'agency:id,name'])
            ->where('is_active', 0)
            ->get();

        return view('modules.systems.programs.milk-feedings.inactive')->with(compact('menus', 'flashMessage', 'segment', 'milkfeedings'));
    }

    public function add(Request $request, $agency_iden = '')
    {
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $milkfeedings = MilkFeeding::where('id', '')->where('is_active', 1)->get();
        $regions = (New Region)->all_regions_selectpicker();
        $provinces = (New Province)->all_provinces_selectpicker();
        $municipalities = (New Municipality)->all_municipalities_selectpicker();
        $barangays = (New Barangay)->all_barangays_selectpicker();
        $suppliers = (New Supplier)->all_supplier_selectpicker();
        $agencies = (New Agency)->all_agency_selectpicker();
        $years = range(date('Y'), 2000);
        return view('modules.systems.programs.milk-feedings.add')->with(compact('menus', 'flashMessage', 'segment', 'milkfeedings', 'regions', 'provinces', 'municipalities', 'barangays', 'suppliers', 'agencies', 'years', 'agency_iden'));
    }
    
    public function edit(Request $request, $id = '')
    {
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $milkfeedings = MilkFeeding::where('id', $id)->where('is_active', 1)->get();
        $regions = (New Region)->all_regions_selectpicker();
        $provinces = (New Province)->all_provinces_selectpicker();
        $municipalities = (New Municipality)->all_municipalities_selectpicker();
        $barangays = (New Barangay)->all_barangays_selectpicker();
        $suppliers = (New Supplier)->all_supplier_selectpicker();
        $agencies = (New Agency)->all_agency_selectpicker();
        $years = range(date('Y'), 2000);
        return view('modules.systems.programs.milk-feedings.edit')->with(compact('menus', 'flashMessage', 'segment', 'milkfeedings', 'regions', 'provinces', 'municipalities', 'barangays', 'suppliers', 'agencies', 'years'));
    }

    public function store(Request $request)
    {
        $this->is_permitted(0);
        $timestamp = date('Y-m-d H:i:s');

        $milkfeeding = MilkFeeding::create([
            'agency_id' => $request->agency_id,
            'supplier_id' => $request->supplier_id,
            'year' => $request->year,
            'regCode' => $request->regCode,
            'provCode' => $request->provCode,
            'citymunCode' => $request->citymunCode,
            'brgyCode' => $request->brgyCode,
            'number_beneficiaries' => $request->number_beneficiaries,
            'number_feedings_days' => $request->number_feedings_days,
            'milk_price' => $request->milk_price,
            'milk_volume' => $request->milk_volume,
            'milk_funds' => $request->milk_funds,
            'admin_fee' => $request->admin_fee,
            'total_funds' => $request->total_funds,
            'created_at' => $timestamp,
            'created_by' => Auth::user()->id,
        ]);

        $this->audit_logs('milkfeedings', $milkfeeding->id, 'has inserted an milkfeeding', MilkFeeding::find($milkfeeding->id), $timestamp, Auth::user()->id);

        $data = array(
            'icon' => 'success',
            'title' => 'Well done!',
            'text' => 'The milkfeeding has been successfully updated.',
            'class' => 'btn-info',  
            'btncolor' => '#51bcda',
        );

        echo json_encode( $data ); exit();
    }

    public function update(Request $request, $id)
    {
        $this->is_permitted(0);
        $timestamp = date('Y-m-d H:i:s');
        
        $milkfeeding = MilkFeeding::where([
            'id' => $id,
        ])
        ->update([
            'agency_id' => $request->agency_id,
            'supplier_id' => $request->supplier_id,
            'year' => $request->year,
            'regCode' => $request->regCode,
            'provCode' => $request->provCode,
            'citymunCode' => $request->citymunCode,
            'brgyCode' => $request->brgyCode,
            'number_beneficiaries' => $request->number_beneficiaries,
            'number_feedings_days' => $request->number_feedings_days,
            'milk_price' => $request->milk_price,
            'milk_volume' => $request->milk_volume,
            'milk_funds' => $request->milk_funds,
            'admin_fee' => $request->admin_fee,
            'total_funds' => $request->total_funds,
            'updated_at' => $timestamp,
            'updated_by' => Auth::user()->id,
        ]);
        
        $this->audit_logs('milkfeedings', $id, 'has modified an milkfeeding.', MilkFeeding::find($id), $timestamp, Auth::user()->id);

        $data = array(
            'icon' => 'success',
            'title' => 'Well done!',
            'text' => 'The milkfeeding has been successfully updated.',
            'class' => 'btn-info',  
            'btncolor' => '#51bcda',
        );

        echo json_encode( $data ); exit();
    }    

    public function update_status(Request $request, $id)
    {   
        $this->is_permitted(3);
        $timestamp = date('Y-m-d H:i:s');
        $action = $request->input('items')[0]['action'];

        if ($action == 'Remove') {
            $milkfeedings = MilkFeeding::where([
                'id' => $id,
            ])
            ->update([
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id,
                'is_active' => 0
            ]);

            $this->audit_logs('milkfeedings', $id, 'has removed an milkfeeding.', MilkFeeding::find($id), $timestamp, Auth::user()->id);

            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The milkfeeding has been successfully removed.',
                'type' => 'success',
                'class' => 'btn-brand'
            );
    
            echo json_encode( $data ); exit();

        } else {

            $milkfeedings = MilkFeeding::where([
                'id' => $id,
            ])
            ->update([
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id,
                'is_active' => 1
            ]);
            
            $this->audit_logs('milkfeedings', $id, 'has retrieved an milkfeeding.', MilkFeeding::find($id), $timestamp, Auth::user()->id);

            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The milkfeeding has been successfully activated.',
                'type' => 'success',
                'class' => 'btn-info'
            );

            echo json_encode( $data ); exit();
        }   
    }

    public function import(Request $request)
    {
        $this->is_permitted(0);
        $allnewMilkFeedings = [];

        $timestamp = now();
        $agencies = Agency::pluck('id', 'code')->toArray();
        $suppliers = Supplier::pluck('id', 'code')->toArray();
        $regions = Region::pluck('regCode', 'regDesc')->toArray();
        $provinces = Province::pluck('provCode', 'ProvDesc')->toArray();
        $municipalities = Municipality::pluck('citymunCode', 'citymunDesc')->toArray();
        $barangays = Barangay::pluck('brgyCode', 'brgyDesc')->toArray();

        foreach ($_FILES as $file) { 
            if (($handle = fopen($file['tmp_name'], 'r')) !== false) {

                $row = 0;
                $newMilkFeedings = [];

                while (($data = fgetcsv($handle, 15000, ',')) !== false) {
                    
                    $row++;
                    if ($row === 1 || empty($data[0])) continue;

                    [$year, $agency_code, $supplier_code, $region, $province, $municipality, 
                    $barangay, $no_beneficiaries, $no_feeding_days, $milk_price] = $data;

                    // Type casting
                    $year = trim($year);
                    $no_beneficiaries = (int) $no_beneficiaries;
                    $no_feeding_days = (int) $no_feeding_days;
                    $milk_price = (float) $milk_price;

                    // Lookup IDs safely
                    $agency_id = $agencies[$agency_code] ?? null;
                    $supplier_id = $suppliers[$supplier_code] ?? null;
                    $regCode = $regions[$region] ?? null;
                    $provCode = $provinces[$province] ?? null;
                    $citymunCode = $municipalities[$municipality] ?? null;
                    $brgyCode = $barangays[$barangay] ?? null;

                    // Skip if essential references are missing
                    if (!$year || !$agency_id || !$supplier_id) {
                        continue;
                    }

                    // Calculations
                    $milk_volume = $no_beneficiaries * $no_feeding_days * 0.2;
                    $milk_funds = $no_beneficiaries * $no_feeding_days * $milk_price;
                    $admin_fee = $milk_funds * 0.02;
                    $total_funds = $milk_funds + $admin_fee;
                    
                    $commonData = [
                        'agency_id' => $agency_id,
                        'supplier_id' => $supplier_id,
                        'year' => $year,
                        'regCode' => $regCode,
                        'provCode' => $provCode,
                        'citymunCode' => $citymunCode,
                        'brgyCode' => $brgyCode,
                        'number_beneficiaries' => $no_beneficiaries,
                        'number_feedings_days' => $no_feeding_days,
                        'milk_price' => $milk_price,
                        'milk_volume' => $milk_volume,
                        'milk_funds' => $milk_funds,
                        'admin_fee' => $admin_fee,
                        'total_funds' => $total_funds
                    ];

                    /*
                    $existing = MilkFeeding::where('year', $year)
                        ->where('agency_id', $agency_id)
                        ->where('supplier_id', $supplier_id)
                        ->where('regCode', $regCode)
                        ->where('provCode', $provCode)
                        ->where('citymunCode', $citymunCode)
                        ->where('brgyCode', $brgyCode)
                        ->first();
                    */
                    //if ($existing) {
                        //$existing->update(array_merge($commonData, [
                            //'updated_at' => $timestamp,
                            //'updated_by' => Auth::id(),
                        //]));
                    //} else {
                        $newMilkFeedings[] = array_merge($commonData, [
                            'created_at' => $timestamp,
                            'created_by' => Auth::id(),
                        ]);
                    //}
                }

                fclose($handle);

                // Batch insert new records
                foreach (array_chunk($newMilkFeedings, 250) as $chunk) {
                    MilkFeeding::insert($chunk);
                }
            }
        }

        $data = array(
            'message' => 'success',
        );

        return json_encode( $data );
    }

    public function reload_province($regCode)
    {
        $res = (new Province)
        ->where([
            'regCode' => $regCode,
            'is_active' => 1
        ])
        ->orderBy('id', 'ASC')->get();

        $arr['provinces'] = $res->map(function($class) {
            return [
                'id' => $class->id,
                'regCode' => $class->regCode,
                'provCode' => $class->provCode,
                'provDesc' => $class->provDesc,
            ];
        });

        echo json_encode( $arr ); exit();
    }

    public function reload_municipality($provCode)
    {
        $res = (new Municipality)
        ->where([
            'provCode' => $provCode,
            'is_active' => 1
        ])
        ->orderBy('id', 'ASC')->get();

        $arr['municipalities'] = $res->map(function($class) {
            return [
                'id' => $class->id,
                'regCode' => $class->regCode,
                'provCode' => $class->provCode,
                'citymunCode' => $class->citymunCode,
                'citymunDesc' => $class->citymunDesc,
            ];
        });

        echo json_encode( $arr ); exit();
    }

    public function reload_barangay($citymunCode)
    {
        $res = (new Barangay)
        ->where([
            'citymunCode' => $citymunCode,
            'is_active' => 1
        ])
        ->orderBy('id', 'ASC')->get();

        $arr['barangays'] = $res->map(function($class) {
            return [
                'id' => $class->id,
                'regCode' => $class->regCode,
                'provCode' => $class->provCode,
                'citymunCode' => $class->citymunCode,
                'brgyCode' => $class->brgyCode,
                'brgyDesc' => $class->brgyDesc,
            ];
        });

        echo json_encode( $arr ); exit();
    }

    public function audit_logs($entity, $entity_id, $description, $data, $timestamp, $user)
    {
        $auditLogs = SystemHistory::create([
            'entity' => $entity,
            'entity_id' => $entity_id,
            'description' => $description,
            'data' => json_encode($data),
            'created_at' => $timestamp,
            'created_by' => $user
        ]);

        return true;
    }
}
