<?php

namespace App\Http\Controllers\Auth;

use App\Actions\SyncDofAction;
use App\Actions\SyncUnitAction;
use App\User;
use GuzzleHttp\Client;
use Illuminate\Foundation\Auth\RedirectsUsers;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use phpDocumentor\Reflection\Types\Object_;
use PHPUnit\Util\Exception;

trait AuthenticatesUsers
{
    use RedirectsUsers, ThrottlesLogins;

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(Request $request)
    {
        //  2
        //        if ($request['nik'] == 'B1190041'){
        //            $request['nik'] = '1190041';
        //        }

        $this->validateLogin($request);
        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if (
            method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)
        ) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
            return $this->sendLoginResponse($request);
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

    /**
     * Validate the user login request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validateLogin(Request $request)
    {
        //  3
        $request->validate([
            'nik' => 'required|string',
            'password' => 'required|string',
        ]);
    }



    /**
     * Attempt to log the user into the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function attemptLogin(Request $request)
    {
        //  4


        $data = new \stdClass();
        $data->username = trim($request['nik']);
        $data->password = trim($request['password']);
        //        dd($data);

        $client = new Client(array('verify' => public_path('cacert.pem')));
        $Body = array(
            "grant_type" => "password",
            "username" => $data->username,
            "password" => $data->password,
        );
        $base_url_dev = 'https://sso.petrokimia-gresik.net/dev/api/User/Login';
        $base_url_prod = 'https://sso.petrokimia-gresik.net/api/User/Login';

        //        dd($request);
        $data_post = $client->post($base_url_prod, array('form_params' => $Body));
        $data_json = \GuzzleHttp\json_decode($data_post->getBody(), true);


        try {
            if ($data_json['status'] == true) {
                $cek_dof = User::where('nik', $data_json['userName'])->first();
                if (is_null($cek_dof)) {
                    return false;
                }
                return $this->guard('1', $cek_dof)->attempt(
                    $this->credentials($request),
                    $request->filled('remember')
                );
            } else {

                $user_khusus = DB::table("users")
                    ->where(function ($query) use ($data) {
                        $query->where('nik', $data->username)
                            ->whereIn("role", ["Super Admin", "Admin TI", "Bpo"]);
                    })->orwhere(function ($query1) use ($data) {
                        $cek = Str::contains($data->username, ['20F', '10D']);
                        if ($cek) {
                            $query1->where('nik', $data->username)
                                ->whereBetween('grade', ["10", "21"]);
                        }
                    })
                    ->first();
                //    dd($user_khusus);

                if (!is_null($user_khusus)) {

                    return $this->guard('0')->attempt(
                        $this->credentials($request),
                        $request->filled('remember')
                    );

                } else {
                    return false;
                }
            }
        } catch (\Exception $exception) {
            return false;
        }

    }

    //    protected function attemptLogin(Request $request)
    //    {
    //        //  4
    //
    //        $data = new \stdClass();
    //        $data->username =trim($request['nik']);
    //        $data->password = trim($request['password']);
    //
    //        $client = new Client(array('verify' => public_path('cacert.pem')));
    //        $Body = array(
    //            "grant_type" => "password",
    //            "username" => $data->username,
    //            "password" => $data->password,
    //        );
    //        $base_url_dev = 'https://sso.petrokimia-gresik.net/dev/api/User/Login';
    //        $base_url_prod = 'https://sso.petrokimia-gresik.net/api/User/Login';
    //        $login = array();
    //        try {
    //            $test = $client->post($base_url_dev, array('form_params' => $Body));
    //            $data_test = \GuzzleHttp\json_decode($test->getBody(), true);
    //            // dd($data_test);
    //            if ($data_test['status'] == true) {
    //                $login['username'] = $data_test['userName'];
    //            }else{
    //                $user = DB::table('users')->where('nik',$data->username)->first();
    //                // dd($user);
    //                $login['username'] = $user->nik;
    //
    //            }
    //
    //
    //
    //            if (isset($login['username'])){
    //
    ////                $user = DB::table('data_pegawai')
    ////                    ->where('nik', $data_test['userName'])
    ////                    ->first();
    //
    ////                Session::put("data", $user);
    ////                return true;
    ////                dd(Session::get('data')->foto);
    //                $request['password'] = '123456789';
    ////                dd($request);
    //                return $this->guard()->attempt(
    //                    $this->credentials($request), $request->filled('remember')
    //                );
    //            }
    //        }catch (\Exception $exception){
    //            return false;
    //        }
    //
    //
    ////        dd($request, $data_test, $data_user);
    //
    //    }




    /**
     * Get the needed authorization credentials from the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function credentials(Request $request)
    {
        //  5
        //        dd($request);
        //        return $request->only($this->username(), 'password');
        return $request->only('nik', 'password');
        //        return $request->only('nik');
    }

    /**
     * Send the response after the user was authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    protected function sendLoginResponse(Request $request)
    {

        //  6

        $request->session()->regenerate();
        $this->clearLoginAttempts($request);
        $response = $this->authenticated($request, $this->guard()->user());
        //    dd($response);
        if ($response = $this->authenticated($request, $this->guard()->user())) {
            return $response;
        }
        //        dd($request->wantsJson());
        return $request->wantsJson()
            ? new JsonResponse([], 204)
            : redirect()->intended($this->redirectPath());
    }

    /**
     * The user has been authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
        //  7
        //        dd($request);
    }

    /**
     * Get the failed login response instance.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        //  8 (Fail)
        //        dd('Fail');
        throw ValidationException::withMessages([
            $this->username() => [trans('auth.failed')],
        ]);
    }

    /**
     * Get the login username to be used by the controller.
     *
     * @return string
     */
    public function username()
    {
        return 'email';
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        $this->guardlogout()->logout();
        $request->session()->invalidate();

        $request->session()->regenerateToken();

        if ($response = $this->loggedOut($request)) {
            return $response;
        }

        return $request->wantsJson()
            ? new JsonResponse([], 204)
            : redirect('/');
    }

    /**
     * The user has logged out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    protected function loggedOut(Request $request)
    {
        //
    }

    /**
     * Get the guard to be used during authentication.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard($status = null, $nik = null)
    {
        //        dd(Auth::guard());
        if ($status == '1') {
            //            dd($nik);
            //            dd(Auth::login($nik, true));
            return Auth::login($nik, true);
        } else {
            //            dd(Auth::guard());
            return Auth::guard();
        }
    }
    protected function guardlogout()
    {
        return Auth::guard();
    }

    //    protected function guard()
    //    {
    ////        dd(Auth::guard());
    //        return Auth::guard();
    //    }
}
