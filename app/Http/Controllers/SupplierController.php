<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\SystemHistory;
use App\Helper\Helper;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Classification;
use App\Models\PasteurizerType;
use App\Models\ProductionType;
use App\Models\UnitType;
use App\Models\DeliveryVehicle;

class SupplierController extends Controller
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
        $suppliers = [];
        return view('suppliers.index', ['suppliers' => $model->paginate(15)]);
    }

    public function manage(Request $request)
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $suppliers = Supplier::where('is_active', 1)->get(); 
        return view('modules.registrations.entities.suppliers.manage')->with(compact('menus', 'flashMessage', 'segment', 'suppliers'));
    }

    public function inactive(Request $request)
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $suppliers = Supplier::where('is_active', 0)->get(); 
        return view('modules.registrations.entities.suppliers.inactive')->with(compact('menus', 'flashMessage', 'segment', 'suppliers'));
    }

    public function add(Request $request, $id = '')
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $suppliers = Supplier::where('id', $id)->where('is_active', 1)->get();

        $yes_no = [0 => 'No', 1 => 'Yes'];        
        $classifications = (New Classification)->all_classification_selectpicker();
        $pasteurizer_types = (New PasteurizerType)->all_pasteurizer_type_selectpicker();
        $production_types = (New ProductionType)->all_production_type_selectpicker();
        $unit_types = (New UnitType)->all_unit_type_selectpicker();
        $delivery_types = (New DeliveryVehicle)->all_delivery_vehicle_selectpicker();

        return view('modules.registrations.entities.suppliers.add')
                ->with(compact('menus', 'flashMessage', 'segment', 'suppliers', 'yes_no', 'classifications', 'pasteurizer_types', 'production_types', 'unit_types', 'delivery_types'));
    }
    
    public function edit(Request $request, $id = '')
    {
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $suppliers = Supplier::where('id', $id)->where('is_active', 1)->get();

        $yes_no = [0 => 'No', 1 => 'Yes'];        
        $classifications = (New Classification)->all_classification_selectpicker();
        $pasteurizer_types = (New PasteurizerType)->all_pasteurizer_type_selectpicker();
        $production_types = (New ProductionType)->all_production_type_selectpicker();
        $unit_types = (New UnitType)->all_unit_type_selectpicker();
        $delivery_types = (New DeliveryVehicle)->all_delivery_vehicle_selectpicker();

        return view('modules.registrations.entities.suppliers.add')
                ->with(compact('menus', 'flashMessage', 'segment', 'suppliers', 'yes_no', 'classifications', 'pasteurizer_types', 'production_types', 'unit_types', 'delivery_types'));
    }

    public function store(Request $request)
    {
        $this->is_permitted(0);
        $timestamp = date('Y-m-d H:i:s');
        
        $rows = Supplier::where([
            'code' => $request->code
        ])->count();

        if ($rows > 0) {
            $data = array(
                'title' => 'Oh snap!',
                'text' => 'You cannot create an supplier with an existing code',
                'type' => 'error',
                'class' => 'btn-danger'
            );
            echo json_encode( $data ); exit();
        }

        $supplier = Supplier::create([
            'classification_id' => $request->classification_id,
            //'production_type_id' => $request->production_type_id,
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
            'has_PhilGeps' => $request->has_PhilGeps,
            'has_FFEDIS' => $request->has_FFEDIS,
            'has_NDALTO' => $request->has_NDALTO,
            'has_DFALTO' => $request->has_DFALTO,
            'has_pasteurizer' => $request->has_pasteurizer,
            'number_pasteurizer' => $request->number_pasteurizer,
            'pasteurizer_type_id' => $request->pasteurizer_type_id,
            'number_capacity_pasteurizer' => $request->number_capacity_pasteurizer,
            'unit_type_id_pasteurizer' => $request->unit_type_id_pasteurizer,
            'total_capacity_pasteurizer' => $request->total_capacity_pasteurizer,
            'has_homogenizer' => $request->has_homogenizer,
            'kitchen_type_capacity_batch' => $request->kitchen_type_capacity_batch,
            'has_seal_machine_pouch' => $request->has_seal_machine_pouch,
            'number_capacity_seal_machine_pouch' => $request->number_capacity_seal_machine_pouch,
            'unit_type_id_seal_machine_pouch' => $request->unit_type_id_seal_machine_pouch,
            'has_seal_machine_bottle' => $request->has_seal_machine_bottle,
            'number_capacity_seal_manual' => $request->number_capacity_seal_manual,
            'unit_type_id_seal_manual' => $request->unit_type_id_seal_manual,
            'number_bacth_per_shift' => $request->number_bacth_per_shift,
            'number_shifts_per_day' => $request->number_shifts_per_day,
            'number_week_production' => $request->number_week_production,
            'number_quality_check_officer' => $request->number_quality_check_officer,
            'delivery_vehicle_id' => $request->delivery_vehicle_id,
            'avg_raw_milk_accepted' => $request->avg_raw_milk_accepted,
            'avg_raw_milk_mfp_allotment' => $request->avg_raw_milk_mfp_allotment,
            'number_coop' => $request->number_coop,
            'number_member' => $request->number_member,
            'number_farmworker' => $request->number_farmworker,
            'number_plantworker' => $request->number_plantworker,
            'number_oncall' => $request->number_oncall,
            'created_at' => $timestamp,
            'created_by' => Auth::user()->id,
        ]);

        $this->audit_logs('suppliers', $supplier->id, 'has inserted an supplier', Supplier::find($supplier->id), $timestamp, Auth::user()->id);

        $data = array(
            'icon' => 'success',
            'title' => 'Well done!',
            'text' => 'The supplier has been successfully updated.',
            'class' => 'btn-info',  
            'btncolor' => '#51bcda',
        );

        echo json_encode( $data ); exit();
    }

    public function update(Request $request, $id)
    {
        $this->is_permitted(0);
        $timestamp = date('Y-m-d H:i:s');
        
        $rows = Supplier::where('id', '!=', $id)
        ->where([
            'code' => $request->code,
        ])->count();

        if ($rows > 0) {
            $data = array(
                'title' => 'Oh snap!',
                'text' => 'You cannot update an supplier with an existing code.',
                'type' => 'error',
                'class' => 'btn-danger'
            );
            echo json_encode( $data ); exit();
        }

        $supplier = Supplier::where([
            'id' => $id,
        ])
        ->update([
            'classification_id' => $request->classification_id,
            //'production_type_id' => $request->production_type_id,
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
            'has_PhilGeps' => $request->has_PhilGeps,
            'has_FFEDIS' => $request->has_FFEDIS,
            'has_NDALTO' => $request->has_NDALTO,
            'has_DFALTO' => $request->has_DFALTO,
            'has_pasteurizer' => $request->has_pasteurizer,
            'number_pasteurizer' => $request->number_pasteurizer,
            'pasteurizer_type_id' => $request->pasteurizer_type_id,
            'number_capacity_pasteurizer' => $request->number_capacity_pasteurizer,
            'unit_type_id_pasteurizer' => $request->unit_type_id_pasteurizer,
            'total_capacity_pasteurizer' => $request->total_capacity_pasteurizer,
            'has_homogenizer' => $request->has_homogenizer,
            'kitchen_type_capacity_batch' => $request->kitchen_type_capacity_batch,
            'has_seal_machine_pouch' => $request->has_seal_machine_pouch,
            'number_capacity_seal_machine_pouch' => $request->number_capacity_seal_machine_pouch,
            'unit_type_id_seal_machine_pouch' => $request->unit_type_id_seal_machine_pouch,
            'has_seal_machine_bottle' => $request->has_seal_machine_bottle,
            'number_capacity_seal_manual' => $request->number_capacity_seal_manual,
            'unit_type_id_seal_manual' => $request->unit_type_id_seal_manual,
            'number_bacth_per_shift' => $request->number_bacth_per_shift,
            'number_shifts_per_day' => $request->number_shifts_per_day,
            'number_week_production' => $request->number_week_production,
            'number_quality_check_officer' => $request->number_quality_check_officer,
            'delivery_vehicle_id' => $request->delivery_vehicle_id,
            'avg_raw_milk_accepted' => $request->avg_raw_milk_accepted,
            'avg_raw_milk_mfp_allotment' => $request->avg_raw_milk_mfp_allotment,
            'number_coop' => $request->number_coop,
            'number_member' => $request->number_member,
            'number_farmworker' => $request->number_farmworker,
            'number_plantworker' => $request->number_plantworker,
            'number_oncall' => $request->number_oncall,
            'updated_at' => $timestamp,
            'updated_by' => Auth::user()->id,
        ]);
        
        $this->audit_logs('suppliers', $id, 'has modified an supplier.', Supplier::find($id), $timestamp, Auth::user()->id);

        $data = array(
            'icon' => 'success',
            'title' => 'Well done!',
            'text' => 'The supplier has been successfully updated.',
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
            $suppliers = Supplier::where([
                'id' => $id,
            ])
            ->update([
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id,
                'is_active' => 0
            ]);

            $this->audit_logs('suppliers', $id, 'has removed an supplier.', Supplier::find($id), $timestamp, Auth::user()->id);

            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The supplier has been successfully removed.',
                'type' => 'success',
                'class' => 'btn-brand'
            );
    
            echo json_encode( $data ); exit();

        } else {

            $suppliers = Supplier::where([
                'id' => $id,
            ])
            ->update([
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id,
                'is_active' => 1
            ]);
            
            $this->audit_logs('suppliers', $id, 'has retrieved an supplier.', Supplier::find($id), $timestamp, Auth::user()->id);

            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The supplier has been successfully activated.',
                'type' => 'success',
                'class' => 'btn-info'
            );

            echo json_encode( $data ); exit();
        }   
    }

    public function import(Request $request)
    {
        $this->is_permitted(0);
        $allnewSuppliers = array();
        $allnewLogs = array();
        
        $timestamp = now();
        $classifications = Classification::pluck('id', 'code');
        $pasteurizerTypes = PasteurizerType::pluck('id', 'code');
        $unitTypes = UnitType::pluck('id', 'code');
        $deliveryVehicles = DeliveryVehicle::pluck('id', 'code');

        foreach ($_FILES as $file) {
            
            if (($handle = fopen($file['tmp_name'], 'r')) !== false) {

                $row = 0;
                $newSuppliers = [];

                while (($data = fgetcsv($handle, 15000, ',')) !== false) {
                    $row++;
            
                    if ($row === 1 || empty($data[0])) continue;

                    [$code, $name, $description, $classification_code, $has_PhilGeps, $has_FFEDIS, $has_NDALTO, $has_DFALTO, , $has_pasteurizer,
                    $number_pasteurizer, $pasteurizer_type_code, $number_capacity_pasteurizer, $unit_type_code_pasteurizer, $total_capacity_pasteurizer,
                    $has_homogenizer, $kitchen_type_capacity_batch, $has_seal_machine_pouch, $number_capacity_seal_machine_pouch, $unit_type_code_seal_machine_pouch,
                    $has_seal_machine_bottle, $number_capacity_seal_manual, $unit_type_code_seal_manual, $number_bacth_per_shift, $number_shifts_per_day,
                    $number_week_production, $number_quality_check_officer, $delivery_vehicle_code, $avg_raw_milk_accepted, $avg_raw_milk_mfp_allotment,
                    $number_coop, $number_member, $number_farmworker, $number_plantworker, $number_oncall] = $data;

                    $supplier = Supplier::where('code', $code)->first();

                    $commonData = [
                        'classification_id' => $classifications[$classification_code] ?? null,
                        'code' => $code,
                        'name' => $name,
                        'description' => $description !== 'NULL' ? $description : null,
                        'has_PhilGeps' => $has_PhilGeps,
                        'has_FFEDIS' => $has_FFEDIS,
                        'has_NDALTO' => $has_NDALTO,
                        'has_DFALTO' => $has_DFALTO,
                        'has_pasteurizer' => $has_pasteurizer,
                        'number_pasteurizer' => $number_pasteurizer,
                        'pasteurizer_type_id' => $pasteurizerTypes[$pasteurizer_type_code] ?? null,
                        'number_capacity_pasteurizer' => $number_capacity_pasteurizer,
                        'unit_type_id_pasteurizer' => $unitTypes[$unit_type_code_pasteurizer] ?? null,
                        'total_capacity_pasteurizer' => $total_capacity_pasteurizer,
                        'has_homogenizer' => $has_homogenizer,
                        'kitchen_type_capacity_batch' => $kitchen_type_capacity_batch,
                        'has_seal_machine_pouch' => $has_seal_machine_pouch,
                        'number_capacity_seal_machine_pouch' => $number_capacity_seal_machine_pouch,
                        'unit_type_id_seal_machine_pouch' => $unitTypes[$unit_type_code_seal_machine_pouch] ?? null,
                        'has_seal_machine_bottle' => $has_seal_machine_bottle,
                        'number_capacity_seal_manual' => $number_capacity_seal_manual,
                        'unit_type_id_seal_manual' => $unitTypes[$unit_type_code_seal_manual] ?? null,
                        'number_bacth_per_shift' => $number_bacth_per_shift,
                        'number_shifts_per_day' => $number_shifts_per_day,
                        'number_week_production' => $number_week_production,
                        'number_quality_check_officer' => $number_quality_check_officer,
                        'delivery_vehicle_id' => $deliveryVehicles[$delivery_vehicle_code] ?? null,
                        'avg_raw_milk_accepted' => $avg_raw_milk_accepted,
                        'avg_raw_milk_mfp_allotment' => $avg_raw_milk_mfp_allotment,
                        'number_coop' => $number_coop,
                        'number_member' => $number_member,
                        'number_farmworker' => $number_farmworker,
                        'number_plantworker' => $number_plantworker,
                        'number_oncall' => $number_oncall,
                    ];

                    if ($supplier && $name !== '') {
                        $supplier->update(array_merge($commonData, [
                            'updated_at' => $timestamp,
                            'updated_by' => Auth::id(),
                        ]));
                    } else {
                        $newSuppliers[] = array_merge($commonData, [
                            'created_at' => $timestamp,
                            'created_by' => Auth::id(),
                        ]);
                    }
                }

                fclose($handle);

                foreach (array_chunk($newSuppliers, 250) as $chunk) {
                    Supplier::insert($chunk);
                }
            }
        }

        $data = array(
            'message' => 'success',
        );

        return json_encode( $data );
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

