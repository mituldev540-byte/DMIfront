<?php

namespace App\Http\Middleware;

use Closure;
use JWTAuth;
use Exception;
use Tymon\JWTAuth\Http\Middleware\BaseMiddleware;

    class JwtMiddleware
    {

        /**
         * Handle an incoming request.
         *
         * @param  \Illuminate\Http\Request  $request
         * @param  \Closure  $next
         * @return mixed
         */
        public function handle($request, Closure $next)
        {
            try {
                $user = JWTAuth::parseToken()->authenticate();
            } catch (Exception $e) {
                if ($e instanceof \Tymon\JWTAuth\Exceptions\TokenInvalidException){
                    return response()->json(['status' => 'Token is Invalid']);
                }else if ($e instanceof \Tymon\JWTAuth\Exceptions\TokenExpiredException){
			
                    //return response()->json(['status' => 'Token is Expired']);
		    //$response = array('status' => 'Token is Expired');
		    $response = array('status' => '401','message' => "Token is Expired");	
                    
                    return response()->json(compact('response'), 401);
			
                }else{
                    return response()->json(['status' => 'token expired']);
                }
            }
            return $next($request);
        }
    }