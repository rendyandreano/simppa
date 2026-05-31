<?php

namespace App\Http\Middleware;

use Brian2694\Toastr\Facades\Toastr;
use Closure;

class SubRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next, ...$role)
    {
        if ($role[0] == "20" and auth()->user()->pegawai->unit_id != "PBD200"){
            if (auth()->user()->grade >= "20" and auth()->user()->grade < "21"){
                return $next($request);
            }
        }elseif ($role[0] == "10"){
            if (auth()->user()->grade >= "10" and auth()->user()->grade < "11"){
                return $next($request);
            }
        }elseif ($role[0] == "20F"){
            if (auth()->user()->grade > "20F"){
                return $next($request);
            }
        }elseif ($role[0] == "PBD200"){
            if (auth()->user()->grade >= "20" and auth()->user()->grade < "21"){
                return $next($request);
            }
        }elseif ($role[0] == "2944769"){
            if (auth()->user()->nik == "2944769"){
                return $next($request);
            }
        }

        Toastr::error('Maaf Anda Tidak Memiliki Akses', 'Failed', ["positionClass" => "toast-top-right"]);
        return redirect()->back();
    }
}
