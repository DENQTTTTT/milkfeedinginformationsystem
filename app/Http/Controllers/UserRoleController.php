<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Role;
use App\Models\SystemHistory;
use App\Models\Header;
use App\Models\RoleHeader;
use App\Models\RoleModule;
use App\Models\RoleSubModule;
use App\Helper\Helper;

class UserRoleController extends Controller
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
     * Display a listing of the roles
     *
     * @param  \App\Models\User  $model
     * @return \Illuminate\View\View
     */
    public function index(User $model)
    {
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $roles = [];
        return view('modules.memberships.roles.manage')->with(compact('menus', 'flashMessage', 'segment', 'roles'));
    }

    public function manage(Request $request)
    {   
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $roles = Role::where('is_active', 1)->get();
        return view('modules.memberships.roles.manage')->with(compact('menus', 'flashMessage', 'segment', 'roles'));
    }


    public function inactive(Request $request)
    {   
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $roles = Role::where('is_active', 0)->get();
        return view('modules.memberships.roles.inactive')->with(compact('menus', 'flashMessage', 'segment', 'roles'));
    }

    public function all_active(Request $request)
    {  
        $res = Role::where('is_active', 1)->get();
        return $res->map(function($role) {
            return [
                'roleID' => $role->id,
                'roleCode' => $role->code,
                'roleName' => $role->name,
                'roleDescription' => $role->description,
                'roleModified' => ($role->updated_at !== NULL) ? date('d-M-Y', strtotime($role->updated_at)).'<br/>'. date('h:i A', strtotime($role->updated_at)) : date('d-M-Y', strtotime($role->created_at)).'<br/>'. date('h:i A', strtotime($role->created_at))
            ];
        });
    }

    public function all_inactive(Request $request)
    {  
        $res = Role::where('is_active', 0)->get();
        return $res->map(function($role) {
            return [
                'roleID' => $role->id,
                'roleCode' => $role->code,
                'roleName' => $role->name,
                'roleDescription' => $role->description,
                'roleModified' => ($role->updated_at !== NULL) ? date('d-M-Y', strtotime($role->updated_at)).'<br/>'. date('h:i A', strtotime($role->updated_at)) : date('d-M-Y', strtotime($role->created_at)).'<br/>'. date('h:i A', strtotime($role->created_at))
            ];
        });
    }

    public function add(Request $request, $id = '')
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $role = (new Role)->fetch($id);
        $roles = Role::where('id', $id)->where('is_active', 1)->get();
        $headers = (new Header)->all_modules();
        return view('modules.memberships.roles.add')->with(compact('menus', 'flashMessage', 'segment', 'role', 'roles', 'headers'));
    }

    public function edit(Request $request, $id = '')
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $role = (new Role)->fetch($id);
        $roles = Role::where('id', $id)->where('is_active', 1)->get();
        $headers = (new Header)->all_modules();
        return view('modules.memberships.roles.edit')->with(compact('menus', 'flashMessage', 'segment', 'role', 'roles', 'headers'));
    }

    public function store(Request $request)
    {
        $this->is_permitted(0);
        $timestamp = date('Y-m-d H:i:s');

        $rows = Role::where([
            'code' => $request->code,
        ])->count();

        if ($rows > 0) {
            $data = array(
                'title' => 'Oh snap!',
                'text' => 'You cannot create a role with an existing code.',
                'type' => 'error',
                'class' => 'btn-danger'
            );
            echo json_encode( $data ); exit();
        }

        $role = Role::create([
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
            'created_at' => $timestamp,
            'created_by' => Auth::user()->id
        ]);

        //Create Permissions
        $headers = $request->input('headers');
        foreach($headers as $headerID){
            if ($headerID !== NULL) {
                $role_header = RoleHeader::create([
                    'role_id' => $role->id,
                    'header_id' => $headerID,
                    'created_at' => $timestamp,
                    'created_by' => Auth::user()->id
                ]);
                $this->audit_logs('roles_headers', $role_header->id, 'has inserted a new role header.', RoleHeader::find($role_header->id), $timestamp, Auth::user()->id);
            }
        }

        $modules = $request->input('modules');
        foreach ($modules as $moduleID) {
            if ($moduleID !== NULL) {
                $role_module = RoleModule::create([
                    'role_id' => $role->id,
                    'module_id' => $moduleID,
                    'created_at' => $timestamp,
                    'created_by' => Auth::user()->id
                ]);
                $this->audit_logs('roles_modules', $role_module->id, 'has inserted a new role module.', RoleModule::find($role_module->id), $timestamp, Auth::user()->id);
            }
        }

        $sub_modules = $request->input('sub_modules');
        foreach ($sub_modules as $sub_moduleID) {
            if ($sub_moduleID !== NULL) {
                $permissions   = [];
                $permissions[] = !empty($request->input('crud')[$sub_moduleID][1]) ? 1 : 0;
                $permissions[] = !empty($request->input('crud')[$sub_moduleID][2]) ? 1 : 0;
                $permissions[] = !empty($request->input('crud')[$sub_moduleID][3]) ? 1 : 0;
                $permissions[] = !empty($request->input('crud')[$sub_moduleID][4]) ? 1 : 0;

                $role_sub_module = RoleSubModule::create([
                    'role_id' => $role->id,
                    'sub_module_id' => $sub_moduleID,
                    'permissions' => implode(",", $permissions),
                    'created_at' => $timestamp,
                    'created_by' => Auth::user()->id
                ]);
                $this->audit_logs('roles_sub_modules', $role_sub_module->id, 'has inserted a new role sub module.', RoleSubModule::find($role_sub_module->id), $timestamp, Auth::user()->id);
            }
        }

        if (!$role) {
            throw new NotFoundHttpException();
        }

        $this->audit_logs('roles', $role->id, 'has inserted a role.', Role::find($role->id), $timestamp, Auth::user()->id);

        $data = array(
            'icon' => 'success',
            'title' => 'Notification!', 
            'text' => 'The role has been successfully registered.',
            'class' => 'btn-info',  
            'btncolor' => '#51bcda',
        );
        echo json_encode( $data ); exit();
    }

    public function update(Request $request, $id)
    {
        $this->is_permitted(2); 
        $timestamp = date('Y-m-d H:i:s');
        $role = Role::find($id);

        if(!$role) {
            throw new NotFoundHttpException();
        }

        $rows = Role::where('id', '!=', $id)
            ->where([
                'code' => $request->code,
            ])->count();

        if ($rows > 0) {
            $data = array(
                'title' => 'Oh snap!',
                'text' => 'You cannot update a role with an existing code.',
                'type' => 'error',
                'class' => 'btn-danger'
            );
            echo json_encode( $data ); exit();
        }

        $user_role = Role::where([
            'id' => $id,
        ])
        ->update([
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
            'updated_at' => $timestamp,
            'updated_by' => Auth::user()->id,
        ]);

        RoleHeader::where('role_id', $role->id)->update(['is_active' => 0, 'updated_at' => $timestamp, 'updated_by' => Auth::user()->id]);
        $headers = $request->input('headers');
        foreach($headers as $headerID){
            if ($headerID !== NULL) {
                $headerCount = RoleHeader::where([
                    'role_id' => $role->id,
                    'header_id' => $headerID,
                ])->get();

                if ($headerCount->count() > 0) {
                    $role_header = RoleHeader::where([
                        'id' => $headerCount->first()->id
                    ])->update([
                        'role_id' => $role->id,
                        'header_id' => $headerID,
                        'updated_at' => $timestamp,
                        'updated_by' => Auth::user()->id,
                        'is_active' => 1
                    ]);
                    $this->audit_logs('roles_headers', $headerCount->first()->id, 'has modified a role header.', RoleHeader::find($headerCount->first()->id), $timestamp, Auth::user()->id);
                } else {
                    $role_header = RoleHeader::create([
                        'role_id' => $role->id,
                        'header_id' => $headerID,
                        'created_at' => $timestamp,
                        'created_by' => Auth::user()->id
                    ]);
                    $this->audit_logs('roles_headers', $role_header->id, 'has inserted a new role header.', RoleHeader::find($role_header->id), $timestamp, Auth::user()->id);
                }
            }
        }

        RoleModule::where('role_id', $role->id)->update(['is_active' => 0, 'updated_at' => $timestamp, 'updated_by' => Auth::user()->id]);
        $modules = $request->input('modules');
        foreach ($modules as $moduleID) {
            if ($moduleID !== NULL) {
                $moduleCount = RoleModule::where([
                    'role_id' => $role->id,
                    'module_id' => $moduleID,
                ])->get();
                
                if ($moduleCount->count() > 0) {
                    $role_module = RoleModule::where([
                        'id' => $moduleCount->first()->id
                    ])->update([
                        'role_id' => $role->id,
                        'module_id' => $moduleID,
                        'updated_at' => $timestamp,
                        'updated_by' => Auth::user()->id,
                        'is_active' => 1
                    ]);
                    $this->audit_logs('roles_modules', $moduleCount->first()->id, 'has modified a role module.', RoleModule::find($moduleCount->first()->id), $timestamp, Auth::user()->id);
                } else {
                    $role_module = RoleModule::create([
                        'role_id' => $role->id,
                        'module_id' => $moduleID,
                        'created_at' => $timestamp,
                        'created_by' => Auth::user()->id
                    ]);
                    $this->audit_logs('roles_modules', $role_module->id, 'has inserted a new role module.', RoleModule::find($role_module->id), $timestamp, Auth::user()->id);
                }
            }
        }

        RoleSubModule::where('role_id', $role->id)->update(['is_active' => 0, 'updated_at' => $timestamp, 'updated_by' => Auth::user()->id]);
        $sub_modules = $request->input('sub_modules');
        foreach ($sub_modules as $sub_moduleID) {
            if ($sub_moduleID !== NULL) {
                $permissions   = [];
                $permissions[] = !empty($request->input('crud')[$sub_moduleID][1]) ? 1 : 0;
                $permissions[] = !empty($request->input('crud')[$sub_moduleID][2]) ? 1 : 0;
                $permissions[] = !empty($request->input('crud')[$sub_moduleID][3]) ? 1 : 0;
                $permissions[] = !empty($request->input('crud')[$sub_moduleID][4]) ? 1 : 0;

                $subModuleCount = RoleSubModule::where([
                    'role_id' => $role->id,
                    'sub_module_id' => $sub_moduleID,
                ])->get();
                
                if ($subModuleCount->count() > 0) {
                    $role_sub_module = RoleSubModule::where([
                        'id' => $subModuleCount->first()->id
                    ])->update([
                        'role_id' => $role->id,
                        'sub_module_id' => $sub_moduleID,
                        'permissions' => implode(",", $permissions),
                        'updated_at' => $timestamp,
                        'updated_by' => Auth::user()->id,
                        'is_active' => 1
                    ]);
                    $this->audit_logs('roles_sub_modules', $subModuleCount->first()->id, 'has modified a role sub module.', RoleSubModule::find($subModuleCount->first()->id), $timestamp, Auth::user()->id);
                } else {
                    $role_sub_module = RoleSubModule::create([
                        'role_id' => $role->id,
                        'sub_module_id' => $sub_moduleID,
                        'permissions' => implode(",", $permissions),
                        'created_at' => $timestamp,
                        'created_by' => Auth::user()->id
                    ]);
                    $this->audit_logs('roles_sub_modules', $role_sub_module->id, 'has inserted a new role sub module.', RoleSubModule::find($role_sub_module->id), $timestamp, Auth::user()->id);
                }
            }
        }

        $this->audit_logs('roles', $id, 'has modified a role.', Role::find($id), $timestamp, Auth::user()->id);

        if($user_role) {
            $data = array(
                'icon' => 'success',
                'title' => 'Notification!', 
                'text' => 'The role has been successfully updated.',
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

            $role = Role::where([
                    'id' => $id,
                ])
                ->update([
                    'updated_at' => $timestamp,
                    'updated_by' => Auth::user()->id,
                    'is_active' => 0
                ]);

            $this->audit_logs('roles', $id, 'has removed a role.', Role::find($id), $timestamp, Auth::user()->id);

            if($role) {
                $data = array(
                    'icon' => 'success',
                    'title' => 'Well done!',
                    'text' => 'The role has been successfully removed.',
                    'icon' => 'success',
                );

                return json_encode( $data );
            }

        } else if ($action == 'Active'){

            $role = Role::where([
                'id' => $id,
            ])
            ->update([
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id,
                'is_active' => 1
            ]);

            $this->audit_logs('roles', $id, 'has retrieved a role.', Role::find($id), $timestamp, Auth::user()->id);

            if($role) {
                $data = array(
                    'icon' => 'success',
                    'title' => 'Well done!',
                    'text' => 'The role has been successfully activated.',
                    'icon' => 'success',
                );

                return json_encode( $data );
            }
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

    public function check_header_if_checked($headerID, $roleID)
    {
        $result = (new RoleHeader)->check_header_if_checked($headerID, $roleID);
        return $result;
    }

    public function check_module_if_checked($moduleID, $roleID)
    {
        $result = (new RoleModule)->check_module_if_checked($moduleID, $roleID);
        return $result;
    }

    public function check_sub_module_if_checked($subModuleID, $roleID)
    {
        $result = (new RoleSubModule)->check_sub_module_if_checked($subModuleID, $roleID);
        return $result;
    }
}
