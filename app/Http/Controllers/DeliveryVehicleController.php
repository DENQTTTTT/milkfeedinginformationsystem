<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\SystemHistory;
use App\Helper\Helper;
use App\Models\DeliveryVehicle;
use App\Models\User;

class DeliveryVehicleController extends Controller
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
        $delivery_vehicles = [];
        return view('delivery-vehicles.index', ['delivery-vehicles' => $model->paginate(15)]);
    }

    public function manage(Request $request)
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $delivery_vehicles = DeliveryVehicle::where('is_active', 1)->get(); 
        return view('modules.settings.administrations.delivery-vehicles.manage')->with(compact('menus', 'flashMessage', 'segment', 'delivery_vehicles'));
    }

    public function inactive(Request $request)
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $delivery_vehicles = DeliveryVehicle::where('is_active', 0)->get(); 
        return view('modules.settings.administrations.delivery-vehicles.inactive')->with(compact('menus', 'flashMessage', 'segment', 'delivery_vehicles'));
    }

    public function add(Request $request, $id = '')
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $delivery_vehicles = DeliveryVehicle::where('id', $id)->where('is_active', 1)->get();
        return view('modules.settings.administrations.delivery-vehicles.add')->with(compact('menus', 'flashMessage', 'segment', 'delivery_vehicles'));
    }
    
    public function edit(Request $request, $id = '')
    {
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $delivery_vehicles = DeliveryVehicle::where('id', $id)->where('is_active', 1)->get();
        return view('modules.settings.administrations.delivery-vehicles.edit')->with(compact('menus', 'flashMessage', 'segment', 'delivery_vehicles'));
    }

    public function store(Request $request)
    {
        $this->is_permitted(0);
        $timestamp = date('Y-m-d H:i:s');

        $rows = DeliveryVehicle::where([
            'code' => $request->code
        ])->count();

        if ($rows > 0) {
            $data = array(
                'title' => 'Oh snap!',
                'text' => 'You cannot create a delivery vehicle with an existing code',
                'type' => 'error',
                'class' => 'btn-danger'
            );
            echo json_encode( $data ); exit();
        }

        $delivery_vehicle = DeliveryVehicle::create([
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
            'created_at' => $timestamp,
            'created_by' => Auth::user()->id,
        ]);

        $this->audit_logs('delivery_vehicles', $delivery_vehicle->id, 'has inserted a delivery vehicle', DeliveryVehicle::find($delivery_vehicle->id), $timestamp, Auth::user()->id);

        $data = array(
            'icon' => 'success',
            'title' => 'Well done!',
            'text' => 'The delivery vehicle has been successfully updated.',
            'class' => 'btn-info',  
            'btncolor' => '#51bcda',
        );

        echo json_encode( $data ); exit();
    }

    public function update(Request $request, $id)
    {
        $this->is_permitted(0);
        $timestamp = date('Y-m-d H:i:s');
        
        $rows = DeliveryVehicle::where('id', '!=', $id)
        ->where([
            'code' => $request->code,
        ])->count();

        if ($rows > 0) {
            $data = array(
                'title' => 'Oh snap!',
                'text' => 'You cannot update a delivery vehicle with an existing code.',
                'type' => 'error',
                'class' => 'btn-danger'
            );
            echo json_encode( $data ); exit();
        }

        $delivery_vehicle = DeliveryVehicle::where([
            'id' => $id,
        ])
        ->update([
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
            'updated_at' => $timestamp,
            'updated_by' => Auth::user()->id,
        ]);
        
        $this->audit_logs('delivery_vehicles', $id, 'has modified a delivery vehicle.', DeliveryVehicle::find($id), $timestamp, Auth::user()->id);

        $data = array(
            'icon' => 'success',
            'title' => 'Well done!',
            'text' => 'The delivery vehicle has been successfully updated.',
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
            $delivery_vehicles = DeliveryVehicle::where([
                'id' => $id,
            ])
            ->update([
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id,
                'is_active' => 0
            ]);

            $this->audit_logs('delivery_vehicles', $id, 'has removed a delivery vehicle.', DeliveryVehicle::find($id), $timestamp, Auth::user()->id);

            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The delivery vehicle has been successfully removed.',
                'type' => 'success',
                'class' => 'btn-brand'
            );
    
            echo json_encode( $data ); exit();

        } else {

            $delivery_vehicles = DeliveryVehicle::where([
                'id' => $id,
            ])
            ->update([
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id,
                'is_active' => 1
            ]);
            
            $this->audit_logs('delivery_vehicles', $id, 'has retrieved a delivery vehicle.', DeliveryVehicle::find($id), $timestamp, Auth::user()->id);

            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The delivery vehicle has been successfully activated.',
                'type' => 'success',
                'class' => 'btn-info'
            );

            echo json_encode( $data ); exit();
        }   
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
