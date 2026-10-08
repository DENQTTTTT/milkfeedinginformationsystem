<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\SystemHistory;
use App\Helper\Helper;
use App\Models\PasteurizerType;
use App\Models\User;

class PasteurizerTypeController extends Controller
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
        $pasteurizer_types = [];
        return view('pasteurizer-types.index', ['pasteurizer-types' => $model->paginate(15)]);
    }

    public function manage(Request $request)
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $pasteurizer_types = PasteurizerType::where('is_active', 1)->get(); 
        return view('modules.settings.administrations.pasteurizer-types.manage')->with(compact('menus', 'flashMessage', 'segment', 'pasteurizer_types'));
    }

    public function inactive(Request $request)
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $pasteurizer_types = PasteurizerType::where('is_active', 0)->get(); 
        return view('modules.settings.administrations.pasteurizer-types.inactive')->with(compact('menus', 'flashMessage', 'segment', 'pasteurizer_types'));
    }

    public function add(Request $request, $id = '')
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $pasteurizer_types = PasteurizerType::where('id', $id)->where('is_active', 1)->get();
        return view('modules.settings.administrations.pasteurizer-types.add')->with(compact('menus', 'flashMessage', 'segment', 'pasteurizer_types'));
    }
    
    public function edit(Request $request, $id = '')
    {
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $pasteurizer_types = PasteurizerType::where('id', $id)->where('is_active', 1)->get();
        return view('modules.settings.administrations.pasteurizer-types.edit')->with(compact('menus', 'flashMessage', 'segment', 'pasteurizer_types'));
    }

    public function store(Request $request)
    {
        $this->is_permitted(0);
        $timestamp = date('Y-m-d H:i:s');

        $rows = PasteurizerType::where([
            'code' => $request->code
        ])->count();

        if ($rows > 0) {
            $data = array(
                'title' => 'Oh snap!',
                'text' => 'You cannot create a pasteurizer type with an existing code',
                'type' => 'error',
                'class' => 'btn-danger'
            );
            echo json_encode( $data ); exit();
        }

        $pasteurizer_types = PasteurizerType::create([
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
            'created_at' => $timestamp,
            'created_by' => Auth::user()->id,
        ]);

        $this->audit_logs('pasteurizer_types', $pasteurizer_types->id, 'has inserted a pasteurizer type', PasteurizerType::find($pasteurizer_types->id), $timestamp, Auth::user()->id);

        $data = array(
            'icon' => 'success',
            'title' => 'Well done!',
            'text' => 'The pasteurizer type has been successfully updated.',
            'class' => 'btn-info',  
            'btncolor' => '#51bcda',
        );

        echo json_encode( $data ); exit();
    }

    public function update(Request $request, $id)
    {
        $this->is_permitted(0);
        $timestamp = date('Y-m-d H:i:s');
        
        $rows = PasteurizerType::where('id', '!=', $id)
        ->where([
            'code' => $request->code,
        ])->count();

        if ($rows > 0) {
            $data = array(
                'title' => 'Oh snap!',
                'text' => 'You cannot update a pasteurizer type with an existing code.',
                'type' => 'error',
                'class' => 'btn-danger'
            );
            echo json_encode( $data ); exit();
        }

        $pasteurizer_types = PasteurizerType::where([
            'id' => $id,
        ])
        ->update([
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
            'updated_at' => $timestamp,
            'updated_by' => Auth::user()->id,
        ]);
        
        $this->audit_logs('pasteurizer_types', $id, 'has modified a pasteurizer type .', PasteurizerType::find($id), $timestamp, Auth::user()->id);

        $data = array(
            'icon' => 'success',
            'title' => 'Well done!',
            'text' => 'The pasteurizer type has been successfully updated.',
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
            $pasteurizer_types = PasteurizerType::where([
                'id' => $id,
            ])
            ->update([
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id,
                'is_active' => 0
            ]);

            $this->audit_logs('pasteurizer_types', $id, 'has removed a pasteurizer type .', PasteurizerType::find($id), $timestamp, Auth::user()->id);

            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The pasteurizer type has been successfully removed.',
                'type' => 'success',
                'class' => 'btn-brand'
            );
    
            echo json_encode( $data ); exit();

        } else {

            $pasteurizer_types = PasteurizerType::where([
                'id' => $id,
            ])
            ->update([
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id,
                'is_active' => 1
            ]);
            
            $this->audit_logs('pasteurizer_types', $id, 'has retrieved a pasteurizer type .', PasteurizerType::find($id), $timestamp, Auth::user()->id);

            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The pasteurizer type has been successfully activated.',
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
