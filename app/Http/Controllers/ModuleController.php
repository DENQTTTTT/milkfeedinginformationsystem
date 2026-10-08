<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Module;
use App\Helper\Helper;
use App\Models\SystemHistory;
use App\Models\User;

class ModuleController extends Controller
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
        return view('modules.developers.menus.modules.manage')->with(compact('menus', 'flashMessage', 'segment'));
    }

    public function manage(Request $request)
    {   
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $modules = Module::where('is_active', 1)->get();
        return view('modules.developers.menus.modules.manage')->with(compact('menus', 'flashMessage', 'segment', 'modules'));
    }

    public function inactive(Request $request)
    {   
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $modules = Module::where('is_active', 0)->get();
        return view('modules.developers.menus.modules.inactive')->with(compact('menus', 'flashMessage', 'segment', 'modules'));
    }

    public function all_active(Request $request)
    {  
        $res = Module::where('is_active', 1)->get();
        return $res->map(function($module) {
            return [
                'moduleID' => $module->id,
                'moduleCode' => $module->code,
                'moduleName' => $module->name,
                'moduleDescription' => $module->description,
                'moduleModified' => ($module->updated_at !== NULL) ? date('d-M-Y', strtotime($module->updated_at)).'<br/>'. date('h:i A', strtotime($module->updated_at)) : date('d-M-Y', strtotime($module->created_at)).'<br/>'. date('h:i A', strtotime($module->created_at))
            ];
        });
    }

    public function all_inactive(Request $request)
    {  
        $res = Module::where('is_active', 0)->get();
        return $res->map(function($module) {
            return [
                'moduleID' => $module->id,
                'moduleCode' => $module->code,
                'moduleName' => $module->name,
                'moduleDescription' => $module->description,
                'moduleModified' => ($module->updated_at !== NULL) ? date('d-M-Y', strtotime($module->updated_at)).'<br/>'. date('h:i A', strtotime($module->updated_at)) : date('d-M-Y', strtotime($module->created_at)).'<br/>'. date('h:i A', strtotime($module->created_at))
            ];
        });
    }

    public function add(Request $request, $id = '')
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $modules = Module::where('id', $id)->where('is_active', 1)->get();
        return view('modules.developers.menus.modules.add')->with(compact('menus', 'flashMessage', 'segment', 'modules'));
    }
    
    public function edit(Request $request, $id = '')
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $modules = Module::where('id', $id)->where('is_active', 1)->get();
        return view('modules.developers.menus.modules.edit')->with(compact('menus', 'flashMessage', 'segment', 'modules'));
    }

    public function store(Request $request)
    {
        $this->is_permitted(0);
        $timestamp = date('Y-m-d H:i:s');

        $rows = Module::where([
            'code' => $request->code,
        ])->count();

        if ($rows > 0) {
            $data = array(
                'title' => 'Oh snap!',
                'text' => 'You cannot create a module with an existing code.',
                'type' => 'error',
                'class' => 'btn-danger'
            );
            echo json_encode( $data ); exit();
        }
        
        $count = Module::all()->count() + 1;

        $module = Module::create([
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
            'slug' => str_replace(' ', '-', strtolower($request->name)),
            'order' => $count,
            'created_at' => $timestamp,
            'created_by' => Auth::user()->id
        ]);

        if (!$module) {
            throw new NotFoundHttpException();
        }

        $this->audit_logs('modules', $module->id, 'has inserted a module.', Module::find($module->id), $timestamp, Auth::user()->id);

        $data = array(
            'icon' => 'success',
            'title' => 'Notification!', 
            'text' => 'The module has been successfully registered.',
            'class' => 'btn-info',  
            'btncolor' => '#51bcda',
        );
        echo json_encode( $data ); exit();
    }

    public function update(Request $request, $id)
    {
        $this->is_permitted(2); 
        $timestamp = date('Y-m-d H:i:s');
        
        $rows = Module::where('id', '!=', $id)
            ->where([
                'code' => $request->code,
            ])->count();

        if ($rows > 0) {
            $data = array(
                'title' => 'Oh snap!',
                'text' => 'You cannot update a module with an existing code.',
                'type' => 'error',
                'class' => 'btn-danger'
            );
            echo json_encode( $data ); exit();
        }

        $module = Module::where([
            'id' => $id,
        ])
        ->update([
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
            'updated_at' => $timestamp,
            'updated_by' => Auth::user()->id,
        ]);

        $this->audit_logs('modules', $id, 'has modified a module.', Module::find($id), $timestamp, Auth::user()->id);

        if($module) {
            $data = array(
                'icon' => 'success',
                'title' => 'Notification!', 
                'text' => 'The module has been successfully updated.',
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
            $modules = Module::where([
                'id' => $id,
            ])
            ->update([
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id,
                'is_active' => 0
            ]);

            $this->audit_logs('modules', $id, 'has removed a module.', Module::find($id), $timestamp, Auth::user()->id);

            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The module has been successfully removed.',
                'type' => 'success',
                'class' => 'btn-brand'
            );
    
            echo json_encode( $data ); exit();
        } 
        else if ($action == 'Up') {
            $modules = Module::find($id);

            $modules2 = Module::where([
                'order' => ($modules->order - 1),
            ])
            ->update([
                'order' => $modules->order,
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id
            ]);

            $modules->order = ($modules->order - 1);
            $modules->updated_at = $timestamp;
            $modules->updated_by = Auth::user()->id;
            $modules->update();

            $this->audit_logs('modules', $id, 'has modified the module order up.', Module::find($id), $timestamp, Auth::user()->id);

            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The module has been successfully removed.',
                'type' => 'success',
                'class' => 'btn-brand'
            );
    
            echo json_encode( $data ); exit();
        } 
        else if ($action == 'Down') {
            $modules = Module::find($id);

            $modules2 = Module::where([
                'order' => ($modules->order + 1),
            ])
            ->update([
                'order' => $modules->order,
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id
            ]);

            $modules->order = ($modules->order + 1);
            $modules->updated_at = $timestamp;
            $modules->updated_by = Auth::user()->id;
            $modules->update();
            
            $this->audit_logs('modules', $id, 'has modified the module order down.', Module::find($id), $timestamp, Auth::user()->id);
            
            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The module has been successfully removed.',
                'type' => 'success',
                'class' => 'btn-brand'
            );

            echo json_encode( $data ); exit();
        }         
        else {
            $modules = Module::where([
                'id' => $id,
            ])
            ->update([
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id,
                'is_active' => 1
            ]);
            
            $this->audit_logs('modules', $id, 'has retrieved a module.', Module::find($id), $timestamp, Auth::user()->id);

            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The module has been successfully activated.',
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
