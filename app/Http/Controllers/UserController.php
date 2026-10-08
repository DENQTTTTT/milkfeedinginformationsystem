<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\SystemHistory;
use App\Helper\Helper;
use App\Models\Classification;
use App\Models\User;
use App\Models\Role;
use App\Models\Area;
use App\Models\Region;
use App\Models\Province;
use App\Models\Municipality;
use App\Models\Barangay;

class UserController extends Controller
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
    public function index(User $model)
    {
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $users = [];
        return view('users.index', ['users' => $model->paginate(15)]);
    }

    public function manage(Request $request)
    {   
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $users = User::select('users.*', 'roles.name as role_name')->leftjoin('roles', 'roles.id', 'users.type')->where('users.is_active', 1)->get();
        return view('modules.memberships.users.manage')->with(compact('menus', 'flashMessage', 'segment', 'users'));
    }

    public function inactive(Request $request)
    {   
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $users = User::select('users.*', 'roles.name as role_name')->leftjoin('roles', 'roles.id', 'users.type')->where('users.is_active', 0)->get();
        return view('modules.memberships.users.inactive')->with(compact('menus', 'flashMessage', 'segment', 'users'));
    }

    public function all_active(Request $request)
    {  
        $res = User::where('is_active', 1)->get();
        return $res->map(function($user) {
            return [
                'userID' => $user->id,
                'userAreaId' => $user->area_id,
                'userCode' => $user->code,
                'userName' => $user->name,
                'userEmail' => $user->email,
                'userUsername' => $user->username,
                'userType' => Role::where('id', $user->type)->where('is_active', 1)->first()->name,
                'userFilePath' => $user->file_path,
                'userModified' => ($user->updated_at !== NULL) ? date('d-M-Y', strtotime($user->updated_at)).'<br/>'. date('h:i A', strtotime($user->updated_at)) : date('d-M-Y', strtotime($user->created_at)).'<br/>'. date('h:i A', strtotime($user->created_at))
            ];
        });
    }

    public function all_inactive(Request $request)
    {  
        $res = User::where('is_active', 0)->get();
        return $res->map(function($user) {
            return [
                'userID' => $user->id,
                'userAreaId' => $user->area_id,
                'userCode' => $user->code,
                'userName' => $user->name,
                'userEmail' => $user->email,
                'userUsername' => $user->username,
                'userType' => Role::where('id', $user->type)->where('is_active', 1)->first()->name,
                'userFilePath' => $user->file_path,
                'userModified' => ($user->updated_at !== NULL) ? date('d-M-Y', strtotime($user->updated_at)).'<br/>'. date('h:i A', strtotime($user->updated_at)) : date('d-M-Y', strtotime($user->created_at)).'<br/>'. date('h:i A', strtotime($user->created_at))
            ];
        });
    }

    public function add(Request $request, $id = '')
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $users = User::where('id', $id)->where('is_active', 1)->get();
        $roles = (New Role)->all_role_selectpicker();
        $areas = (New Area)->all_area_selectpicker();
        $regions = (New Region)->all_regions_selectpicker();
        $provinces = (New Province)->all_provinces_selectpicker();
        $municipalities = (New Municipality)->all_municipalities_selectpicker();
        $barangays = (New Barangay)->all_barangays_selectpicker();
        return view('modules.memberships.users.add')->with(compact('menus', 'flashMessage', 'segment', 'users', 'roles', 'areas', 'regions', 'provinces', 'municipalities', 'barangays'));
    }

    public function edit(Request $request, $id = '')
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $users = User::where('id', $id)->where('is_active', 1)->get();
        $roles = (New Role)->all_role_selectpicker();
        $areas = (New Area)->all_area_selectpicker();
        $regions = (New Region)->all_regions_selectpicker();
        $provinces = (New Province)->all_provinces_selectpicker();
        $municipalities = (New Municipality)->all_municipalities_selectpicker();
        $barangays = (New Barangay)->all_barangays_selectpicker();
        return view('modules.memberships.users.edit')->with(compact('menus', 'flashMessage', 'segment', 'users', 'roles', 'areas', 'regions', 'provinces', 'municipalities', 'barangays'));
    }

    public function store(Request $request)
    {
        $this->is_permitted(0);
        $timestamp = date('Y-m-d H:i:s');
       
        $rows = User::where([
            'code' => $request->code
        ])
        ->orWhere('email', $request->email)
        ->orWhere('username', $request->username)
        ->count();

        if ($rows > 0) {
            $data = array(
                'title' => 'Oh snap!',
                'text' => 'You cannot create a user with an existing code, email, or username.',
                'type' => 'error',
                'class' => 'btn-danger'
            );
            echo json_encode( $data ); exit();
        }

        $user = User::create([
            'area_id' => AreaRegion::where('regCode', $request->regCode)->first()->area_id,
            'name' => $request->name,
            'email' => $request->email,
            'code' => $request->code,
            'mobile_number' => $request->mobile_number,
            'designation' => $request->designation,
            'regCode' => $request->regCode,
            'provCode' => $request->provCode,
            'citymunCode' => $request->citymunCode,
            'brgyCode' => $request->brgyCode,
            'email_verified_at' => $timestamp,
            'file_path' => rand(1,20).'.png',
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'type' => Role::where('id', $request->type)->first()->id,
            'created_at' => $timestamp,
            'created_by' => Auth::user()->id,
        ]);

        $this->audit_logs('users', $user->id, 'has inserted a user.', User::find($user->id), $timestamp, Auth::user()->id);

        $user_role = UserRole::create([
            'user_id' => $user->id,
            'role_id' => $request->type,
            'created_at' => $timestamp,
            'created_by' => Auth::user()->id
        ]);

        $this->audit_logs('users_roles', $user_role->id, 'has inserted a user role.', UserRole::find($user_role->id), $timestamp, Auth::user()->id);

        $data = array(
            'icon' => 'success',
            'title' => 'Notification!', 
            'text' => 'The user has been successfully registered.',
            'class' => 'btn-info',  
            'btncolor' => '#51bcda',
        );
        echo json_encode( $data ); exit();
    }

    public function update(Request $request, $id)
    {
        $this->is_permitted(2); 
        $timestamp = date('Y-m-d H:i:s');
        
        $rows = User::where('id', '!=', $id)
            ->where([
                'code' => $request->code,
            ])->count();

        if ($rows > 0) {
            $data = array(
                'title' => 'Oh snap!',
                'text' => 'You cannot update a user with an existing code.',
                'type' => 'error',
                'class' => 'btn-danger'
            );
            echo json_encode( $data ); exit();
        }

        $password = str_replace( '\\', '', User::where('id', '=', $id)->first()->password );
        if ($password != $request->password) {
            $user = User::where([
                'id' => $id,
            ])
            ->update([
                'area_id' => AreaRegion::where('regCode', $request->regCode)->first()->area_id,
                'code' => $request->code,
                'name' => $request->name,
                'email' => $request->email,
                'mobile_number' => $request->mobile_number,
                'designation' => $request->designation,
                'regCode' => $request->regCode,
                'provCode' => $request->provCode,
                'citymunCode' => $request->citymunCode,
                'brgyCode' => $request->brgyCode,
                'email_verified_at' => $timestamp,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'type' => Role::where('id', $request->type)->first()->id,
                'updated_at' => $timestamp,
            ]);
        } else {
            $user = User::where([
                'id' => $id,
            ])
            ->update([
                'area_id' => AreaRegion::where('regCode', $request->regCode)->first()->area_id,
                'code' => $request->code,
                'name' => $request->name,
                'email' => $request->email,
                'mobile_number' => $request->mobile_number,
                'designation' => $request->designation,
                'regCode' => $request->regCode,
                'provCode' => $request->provCode,
                'citymunCode' => $request->citymunCode,
                'brgyCode' => $request->brgyCode,
                'email_verified_at' => $timestamp,
                'username' => $request->username,
                'type' => Role::where('id', $request->type)->first()->id,
                'updated_at' => $timestamp,
            ]);
        }
        
        $this->audit_logs('users', $id, 'has modified a user.', User::find($id), $timestamp, Auth::user()->id);

        $user_role = UserRole::where([
            'user_id' => $id,
        ])
        ->update([
            'role_id' => $request->type,
            'updated_at' => $timestamp,
            'updated_by' => Auth::user()->id,
        ]);

        if($user) {
            $data = array(
                'icon' => 'success',
                'title' => 'Notification!', 
                'text' => 'The user has been successfully updated.',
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

            $user = User::where([
                    'id' => $id,
                ])
                ->update([
                    'updated_at' => $timestamp,
                    'is_active' => 0,
                ]);

            $this->audit_logs('users', $id, 'has removed a user.', User::find($id), $timestamp, Auth::user()->id);

            if($user) {
                $data = array(
                    'icon' => 'success',
                    'title' => 'Well done!',
                    'text' => 'The user has been successfully removed.',
                    'icon' => 'success',
                );

                return json_encode( $data );
            }

        } else if ($action == 'Active'){

            $user = User::where([
                'id' => $id,
            ])
            ->update([
                'updated_at' => $timestamp,
                'is_active' => 1,
            ]);

            $this->audit_logs('users', $id, 'has retrieved a user.', User::find($id), $timestamp, Auth::user()->id);

            if($user) {
                $data = array(
                    'icon' => 'success',
                    'title' => 'Well done!',
                    'text' => 'The user has been successfully activated.',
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
}