<?php

namespace App\Http\Middleware;

use App\User;
use Closure;
use Illuminate\Support\Facades\Hash;

class CheckPassword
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
        $result = 'Forbidden';

        $data_id = User::select('users.nik', 'users.nama', 'users.password')
            ->where('users.nik', auth()->user()->nik)
            ->first();

        $checkPassword = Hash::check('Petrokimia1', $data_id->password);

        if ($checkPassword){
            return response()->view('auth.passwords.confirm');
        }else{
            return $next($request);
        }
    }
}
