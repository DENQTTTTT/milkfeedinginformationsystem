<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SystemHistory;
use App\Models\User;
use App\Helper\Helper;

class SystemHistoryController extends Controller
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
        $systems_histories = SystemHistory::select('users.name as users_name', 'systems_histories.description as description', 'systems_histories.created_at as created_at', 'systems_histories.data as data')->leftjoin('users', 'users.id', 'systems_histories.created_by')->where('systems_histories.is_active', 1)->get();
        return view('modules.developers.audit-logs.system-histories.manage')->with(compact('menus', 'flashMessage', 'segment', 'systems_histories'));
    }

    public function manage(Request $request)
    {   
        $this->is_permitted(1);
        $menus = $this->load_menus();
        $flashMessage = self::messages();
        $segment = request()->segment(4);
        $systems_histories = SystemHistory::select('users.name as users_name', 'systems_histories.description as description', 'systems_histories.created_at as created_at', 'systems_histories.data as data')->leftjoin('users', 'users.id', 'systems_histories.created_by')->where('systems_histories.is_active', 1)->get();
        return view('modules.developers.audit-logs.system-histories.manage')->with(compact('menus', 'flashMessage', 'segment', 'systems_histories'));
    }

    public function all_active(Request $request)
    {  
        $res = SystemHistory::where('is_active', 1)->get();
        return $res->map(function($system_history) {
            return [
                'system_historyEntity' => $system_history->entity,
                'system_historyEntityID' => $system_history->entity_id,
                'system_historyDescription' => $system_history->description,
                'system_historyData' => $system_history->data, 
                'system_historyCreatedBy' => User::where('id', $system_history->created_by)->first()->name,
                'system_historyModified' => ($system_history->updated_at !== NULL) ? date('d-M-Y', strtotime($system_history->updated_at)).'<br/>'. date('h:i A', strtotime($system_history->updated_at)) : date('d-M-Y', strtotime($system_history->created_at)).'<br/>'. date('h:i A', strtotime($system_history->created_at))
            ];
        });
    }

    public function get_user($user_id)
    {
        $user = User::where('id', $user_id)->first()->username;
        return $user;
    }
}
