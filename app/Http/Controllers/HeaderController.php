<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Header;
use App\Helper\Helper;
use App\Models\SystemHistory;
use App\Models\User;

class HeaderController extends Controller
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
        return view('modules.developers.menus.headers.manage')->with(compact('menus', 'flashMessage', 'segment'));
    }

    public function manage(Request $request)
    {   
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $headers = Header::where('is_active', 1)->get();
        return view('modules.developers.menus.headers.manage')->with(compact('menus', 'flashMessage', 'segment', 'headers'));
    }

    public function inactive(Request $request)
    {   
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $headers = Header::where('is_active', 0)->get();
        return view('modules.developers.menus.headers.inactive')->with(compact('menus', 'flashMessage', 'segment', 'headers'));
    }

    public function all_active(Request $request)
    {  
        $res = Header::where('is_active', 1)->get();
        return $res->map(function($header) {
            return [
                'headerID' => $header->id,
                'headerCode' => $header->code,
                'headerName' => $header->name,
                'headerDescription' => $header->description,
                'headerModified' => ($header->updated_at !== NULL) ? date('d-M-Y', strtotime($header->updated_at)).'<br/>'. date('h:i A', strtotime($header->updated_at)) : date('d-M-Y', strtotime($header->created_at)).'<br/>'. date('h:i A', strtotime($header->created_at))
            ];
        });
    }

    public function all_inactive(Request $request)
    {  
        $res = Header::where('is_active', 0)->get();
        return $res->map(function($header) {
            return [
                'headerID' => $header->id,
                'headerCode' => $header->code,
                'headerName' => $header->name,
                'headerDescription' => $header->description,
                'headerModified' => ($header->updated_at !== NULL) ? date('d-M-Y', strtotime($header->updated_at)).'<br/>'. date('h:i A', strtotime($header->updated_at)) : date('d-M-Y', strtotime($header->created_at)).'<br/>'. date('h:i A', strtotime($header->created_at))
            ];
        });
    }

    public function add(Request $request, $id = '')
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $headers = Header::where('id', $id)->where('is_active', 1)->get();
        return view('modules.developers.menus.headers.add')->with(compact('menus', 'flashMessage', 'segment', 'headers'));
    }
    
    public function edit(Request $request, $id = '')
    {   
        $this->is_permitted(0);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $headers = Header::where('id', $id)->where('is_active', 1)->get();
        return view('modules.developers.menus.headers.edit')->with(compact('menus', 'flashMessage', 'segment', 'headers'));
    }

    public function store(Request $request)
    {
        $this->is_permitted(0);
        $timestamp = date('Y-m-d H:i:s');

        $rows = Header::where([
            'code' => $request->code,
        ])->count();

        if ($rows > 0) {
            $data = array(
                'title' => 'Oh snap!',
                'text' => 'You cannot create a header with an existing code.',
                'type' => 'error',
                'class' => 'btn-danger'
            );
            echo json_encode( $data ); exit();
        }
        
        $count = Header::all()->count() + 1;

        $header = Header::create([
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
            'slug' => str_replace(' ', '-', strtolower($request->name)),
            'order' => $count,
            'created_at' => $timestamp,
            'created_by' => Auth::user()->id
        ]);

        if (!$header) {
            throw new NotFoundHttpException();
        }

        $this->audit_logs('headers', $header->id, 'has inserted a header.', Header::find($header->id), $timestamp, Auth::user()->id);

        $data = array(
            'icon' => 'success',
            'title' => 'Notification!', 
            'text' => 'The header has been successfully registered.',
            'class' => 'btn-info',  
            'btncolor' => '#51bcda',
        );
        echo json_encode( $data ); exit();
    }

    public function update(Request $request, $id)
    {
        $this->is_permitted(2); 
        $timestamp = date('Y-m-d H:i:s');
        
        $rows = Header::where('id', '!=', $id)
            ->where([
                'code' => $request->code,
            ])->count();

        if ($rows > 0) {
            $data = array(
                'title' => 'Oh snap!',
                'text' => 'You cannot update a header with an existing code.',
                'type' => 'error',
                'class' => 'btn-danger'
            );
            echo json_encode( $data ); exit();
        }

        $header = Header::where([
            'id' => $id,
        ])
        ->update([
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
            'updated_at' => $timestamp,
            'updated_by' => Auth::user()->id,
        ]);

        $this->audit_logs('headers', $id, 'has modified a header.', Header::find($id), $timestamp, Auth::user()->id);

        if($header) {
            $data = array(
                'icon' => 'success',
                'title' => 'Notification!', 
                'text' => 'The header has been successfully updated.',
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
            $headers = Header::where([
                'id' => $id,
            ])
            ->update([
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id,
                'is_active' => 0
            ]);

            $this->audit_logs('headers', $id, 'has removed a header.', Header::find($id), $timestamp, Auth::user()->id);

            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The header has been successfully removed.',
                'type' => 'success',
                'class' => 'btn-brand'
            );
    
            echo json_encode( $data ); exit();
        } 
        else if ($action == 'Up') {
            $headers = Header::find($id);

            $headers2 = Header::where([
                'order' => ($headers->order - 1),
            ])
            ->update([
                'order' => $headers->order,
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id
            ]);

            $headers->order = ($headers->order - 1);
            $headers->updated_at = $timestamp;
            $headers->updated_by = Auth::user()->id;
            $headers->update();

            $this->audit_logs('headers', $id, 'has modified the header order up.', Header::find($id), $timestamp, Auth::user()->id);

            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The header has been successfully removed.',
                'type' => 'success',
                'class' => 'btn-brand'
            );
    
            echo json_encode( $data ); exit();
        } 
        else if ($action == 'Down') {
            $headers = Header::find($id);

            $headers2 = Header::where([
                'order' => ($headers->order + 1),
            ])
            ->update([
                'order' => $headers->order,
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id
            ]);

            $headers->order = ($headers->order + 1);
            $headers->updated_at = $timestamp;
            $headers->updated_by = Auth::user()->id;
            $headers->update();
            
            $this->audit_logs('headers', $id, 'has modified the header order down.', Header::find($id), $timestamp, Auth::user()->id);
            
            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The header has been successfully removed.',
                'type' => 'success',
                'class' => 'btn-brand'
            );

            echo json_encode( $data ); exit();
        }         
        else {
            $headers = Header::where([
                'id' => $id,
            ])
            ->update([
                'updated_at' => $timestamp,
                'updated_by' => Auth::user()->id,
                'is_active' => 1
            ]);
            
            $this->audit_logs('headers', $id, 'has retrieved a header.', Header::find($id), $timestamp, Auth::user()->id);

            $data = array(
                'icon' => 'success',
                'title' => 'Well done!',
                'text' => 'The header has been successfully activated.',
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
