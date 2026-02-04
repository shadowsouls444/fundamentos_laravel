<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class age
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    // Un ejemplo de middleware
    public function handle(Request $request, Closure $next): Response
    {

        // Una forma de obtener los valores en el parametro
        if($request->age >= 18){
            return $next($request);
        } else {
            return redirect('/');
        }

        //Una forma de obtener valores en el cuerpo de la solicitud
        /*
        if(auth()->user()->email == "angel@gmail.com"){
            return $next($request);
        } else {
            return redirect('/');
        }
        */
    }
}
