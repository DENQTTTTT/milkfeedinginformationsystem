<?php

namespace App\Http\Middleware;

use Closure;
use DB;
use App\Http\Controllers\AccessRedirectController;

class accessauth
{
    public function handle($request, Closure $next,$ACL)
    {
            $access = new AccessRedirectController;
            $acl_ret = $access->authenticate();

        if ($ACL == 'admin') {
            if($acl_ret != 1)
            {
                return redirect(route('RedirecttoHome'));
            }
            else
            {
                return $next($request);
            }
        } else {
           if($acl_ret == 1)
            {
                return redirect(route('RedirecttoHome'));
            }
            else
            {
                return $next($request);
            }
        }
		
    }
}
