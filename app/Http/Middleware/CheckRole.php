<?php

namespace App\Http\Middleware;

use Brian2694\Toastr\Facades\Toastr;
use Closure;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next, ...$roles)
    {
        if (in_array($request->user()->role,$roles)){
            return $next($request);
        }
        Toastr::error('Maaf Anda Tidak Memiliki Akses', 'Failed', ["positionClass" => "toast-top-right"]);
        return redirect()->back();
//        return redirect(route("logout"));
    }
}
