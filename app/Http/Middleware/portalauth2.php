<?php

namespace App\Http\Middleware;

use Closure;

class portalauth2
{
    public function handle($request, Closure $next)
    {
		if(!isset($_SESSION)) 
		{ 
			session_start(); 
		} 
		if (isset($_SESSION['pfda_user_id'])) {
			return $next($request);
		} else {
          	return redirect('../main.php');
		}
    }
}
