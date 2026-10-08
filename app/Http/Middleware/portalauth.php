<?php

namespace App\Http\Middleware;

use Closure;

class portalauth
{
    public function handle($request, Closure $next)
    {
		if(!isset($_SESSION)) 
		{ 
			session_start(); 
		} 
		if (isset($_SESSION['user_id'])) {
			return $next($request);
		} else {
          	return redirect('../main.php');
		}
    }
}
