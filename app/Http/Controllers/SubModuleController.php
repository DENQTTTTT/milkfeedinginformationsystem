<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\SubModule;
use App\Helper\Helper;
use App\Models\SystemHistory;
use App\Models\User;

class SubModuleController extends Controller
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

    public function index()
    {   
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        return view('modules.developers.menus.submodules.manage')->with(compact('menus', 'flashMessage', 'segment'));
    }

    public function manage(Request $request)
    {   
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $submodules = SubModule::where('is_active', 1)->get();
        return view('modules.developers.menus.submodules.manage')->with(compact('menus', 'flashMessage', 'segment', 'submodules'));
    }

    public function inactive(Request $request)
    {   
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $submodules = SubModule::where('is_active', 0)->get();
        return view('modules.developers.menus.submodules.inactive')->with(compact('menus', 'flashMessage', 'segment', 'submodules'));
    }
    
    public function all_active(Request $request)
    {  
        $res = SubModule::where('is_active', 1)->get();
        return $res->map(function($submodule) {
            return [
                'submoduleID' => $submodule->id,
                'submoduleCode' => $submodule->code,
                'submoduleName' => $submodule->name,
                'submoduleDescription' => $submodule->description,
                'submoduleModified' => ($submodule->updated_at !== NULL) ? date('d-M-Y', strtotime($submodule->updated_at)).'<br/>'. date('h:i A', strtotime($submodule->updated_at)) : date('d-M-Y', strtotime($submodule->created_at)).'<br/>'. date('h:i A', strtotime($submodule->created_at))
            ];
        });
    }

    public function all_inactive(Request $request)
    {  
        $res = SubModule::where('is_active', 0)->get();
        return $res->map(function($submodule) {
            return [
                'submoduleID' => $submodule->id,
                'submoduleCode' => $submodule->code,
                'submoduleName' => $submodule->name,
                'submoduleDescription' => $submodule->description,
                'submoduleModified' => ($submodule->updated_at !== NULL) ? date('d-M-Y', strtotime($submodule->updated_at)).'<br/>'. date('h:i A', strtotime($submodule->updated_at)) : date('d-M-Y', strtotime($submodule->created_at)).'<br/>'. date('h:i A', strtotime($submodule->created_at))
            ];
        });
    }

    public function add(Request $request, $id = '')
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $submodules = SubModule::where('id', $id)->where('is_active', 1)->get();
        return view('modules.developers.menus.submodules.add')->with(compact('menus', 'flashMessage', 'segment', 'submodules'));
    }
    
    public function edit(Request $request, $id = '')
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $submodules = SubModule::where('id', $id)->where('is_active', 1)->get();
        return view('modules.developers.menus.submodules.edit')->with(compact('menus', 'flashMessage', 'segment', 'submodules'));
    }

    public function store(Request $request)
    {
        $this->is_permitted(0);
        $timestamp = date('Y-m-d H:i:s');

        $rows = SubModule::where([
            'code' => $request->code,
        ])->count();

        if ($rows > 0) {
            $data = array(
                'title' => 'Oh snap!',
                'text' => 'You cannot create a submodule with an existing code.',
                'type' => 'error',
                'class' => 'btn-danger'
            );
            echo json_encode( $data ); exit();
        }
        
        $count = SubModule::all()->count() + 1;

        $submodule = SubModule::create([
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
            'slug' => str_replace(' ', '-', strtolower($request->name)),
            'order' => $count,
            'created_at' => $timestamp,
            'created_by' => Auth::user()->id
        ]);

        if (!$submodule) {
            throw new NotFoundHttpException();
        }

        $this->audit_logs('submodules', $submodule->id, 'has inserted a submodule.', SubModule::find($submodule->id), $timestamp, Auth::user()->id);

        $data = array(
            'icon' => 'success',
            'title' => 'Notification!', 
            'text' => 'The submodule has been successfully registered.',
            'class' => 'btn-info',  
            'btncolor' => '#51bcda',
        );
        echo json_encode( $data ); exit();
    }

    public function update(Request $request, $id)
    {
        $this->is_permitted(2); 
        $timestamp = date('Y-m-d H:i:s');
        
        $rows = SubModule::where('id', '!=', $id)
            ->where([
                'code' => $request->code,
            ])->count();

        if ($rows > 0) {
            $data = array(
                'title' => 'Oh snap!',
                'text' => 'You cannot update a submodule with an existing code.',
                'type' => 'error',
                'class' => 'btn-danger'
            );
            echo json_encode( $data ); exit();
        }

        $submodule = SubModule::where([
            'id' => $id,
        ])
        ->update([
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
            'updated_at' => $timestamp,
            'updated_by' => Auth::user()->id,
        ]);

        $this->audit_logs('submodules', $id, 'has modified a submodule.', SubModule::find($id), $timestamp, Auth::user()->id);

        if($submodule) {
            $data = array(
                'icon' => 'success',
                'title' => 'Notification!', 
                'text' => 'The submodule has been successfully updated.',
                'class' => 'btn-info',  
                'btncolor' => '#51bcda',
            );
            echo json_encode( $data ); exit();
        }
    }

    public function update_status(Request $request, $id)
    {   
        $this->is_permitted(3);
        $timestamp = date('Y-m-d H:i:s');
        $action = $request->input('items')[0]['action'];

        if ($action == 'Remove') {
            $submodules = SubModule::where([
                'id' => $id,
            ])
            ->update([
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id,
                'is_active' => 0
            ]);

            $this->audit_logs('submodules', $id, 'has removed a submodule.', SubModule::find($id), $timestamp, Auth::user()->id);

            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The submodule has been successfully removed.',
                'type' => 'success',
                'class' => 'btn-brand'
            );
    
            echo json_encode( $data ); exit();
        } 
        else if ($action == 'Up') {
            $submodules = SubModule::find($id);

            $submodules2 = SubModule::where([
                'order' => ($submodules->order - 1),
            ])
            ->update([
                'order' => $submodules->order,
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id
            ]);

            $submodules->order = ($submodules->order - 1);
            $submodules->updated_at = $timestamp;
            $submodules->updated_by = Auth::user()->id;
            $submodules->update();

            $this->audit_logs('submodules', $id, 'has modified the submodule order up.', SubModule::find($id), $timestamp, Auth::user()->id);

            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The submodule has been successfully removed.',
                'type' => 'success',
                'class' => 'btn-brand'
            );
    
            echo json_encode( $data ); exit();
        } 
        else if ($action == 'Down') {
            $submodules = SubModule::find($id);

            $submodules2 = Module::where([
                'order' => ($submodules->order + 1),
            ])
            ->update([
                'order' => $submodules->order,
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id
            ]);

            $submodules->order = ($submodules->order + 1);
            $submodules->updated_at = $timestamp;
            $submodules->updated_by = Auth::user()->id;
            $submodules->update();
            
            $this->audit_logs('submodules', $id, 'has modified the submodule order down.', SubModule::find($id), $timestamp, Auth::user()->id);
            
            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The submodule has been successfully removed.',
                'type' => 'success',
                'class' => 'btn-brand'
            );

            echo json_encode( $data ); exit();
        }         
        else {
            $submodules = SubModule::where([
                'id' => $id,
            ])
            ->update([
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id,
                'is_active' => 1
            ]);
            
            $this->audit_logs('submodules', $id, 'has retrieved a submodule.', SubModule::find($id), $timestamp, Auth::user()->id);

            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The submodule has been successfully activated.',
                'type' => 'success',
                'class' => 'btn-brand'
            );
    
            echo json_encode( $data ); exit();
        }   
    }

    public function get_user($user_id)
    {
        $user = User::where('id', $user_id)->first()->username;
        return $user;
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
