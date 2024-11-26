<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;
use App\Models\ActivityLog;
use App\Models\User;
use Carbon\Carbon;
use Session;
use Brian2694\Toastr\Facades\Toastr;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except([
            'logout',
            'locked',
            'unlock'
        ]);
    }

    /** index login page */
    public function login()
    {
        // dd(Auth::user());
        if (Auth::user()) {
            $this->redirectTo();
        }
        return view('auth.login');

        // if (auth()->user()->role_id == 1) {
        //     return redirect()->route('home');
        // } else if (auth()->user()->role_id == 2) {
        //     return redirect()->route('dashboard.client_dashboard');
        // }else if (auth()->user()->role_id == 3){
        //     return redirect()->route('dashboard.nurse_dashboard');
        // } else {
        //     return view('auth.login');
        // }
    }

    /** login page to check database table users */
    public function authenticate(Request $request)
    {
        $request->validate([
            'email'    => 'required|string',
            'password' => 'required|string',
        ]);
        try {
            $username = $request->email;
            $password = $request->password;

            $dt         = Carbon::now();
            $todayDate  = $dt->toDayDateTimeString();
            $user = User::where('email', $request->email)->get()->first();
            if ($user->is_deleted == 0) {
                if (empty($user->password)) {
                    Toastr::error('Enter valid password :)', 'Error');
                    return redirect()->back();
                }

                if (Auth::attempt(['email' => $username, 'password' => $password, 'status' => 'Active'])) {
                    /** get session */
                    $request->session()->regenerate();

                    $data = ['username' => $username, 'password' => $password];
                    $activityMsg = 'user has Logged in';
                    $activity = new ActivityLog();
                    $activity->activityLogs(Auth::user()->id, $activityMsg, $data, true);

                    $updateLastLogin = ['last_login' => $todayDate,];
                    User::where('email', $username)->update($updateLastLogin);

                    if (Auth::user()->role_id == 1) {
                        Session::put('client_id', '1');

                        Toastr::success('Login successfully :)', 'Success');
                        return redirect()->intended('home');
                    } elseif (Auth::user()->role_id == 2) {
                        Session::put('client_id', Auth::user()->id);
                        Toastr::success('Login successfully :)', 'Success');
                        return redirect()->route('dashboard.client_dashboard');
                    } else {
                        Session::put('client_id', Auth::user()->id);
                        Toastr::success('Login successfully :)', 'Success');
                        return redirect()->route('dashboard.nurse_dashboard');
                    }
                    // Toastr::success('Login successfully :)','Success');
                    // return redirect()->intended('home');
                    if ($clientRole[0]['role'] == 1) {
                        // dd("role id-1 is admin");
                        return redirect()->route('admin.dashboard');
                    } elseif ($clientRole[0]['role'] == 2) {
                        return redirect()->route('client.dashboard');
                    } elseif ($clientRole[0]['role'] == 3) {
                        return redirect()->route('nurse.dashboard');
                    }
                } else {
                    Toastr::error('fail, WRONG USERNAME OR PASSWORD :)', 'Error');
                    return redirect('login');
                }
            } else {
                Toastr::error('Renew Account', 'Error');
                return redirect('login');
            }
        } catch (\Exception $e) {
            \Log::info($e);
            DB::rollback();
            Toastr::error('Enter valid email :)', 'Error');
            return redirect()->back();
        }
    }

    /** logout and forget session */
    public function logout(Request $request)
    {
        // $dt         = Carbon::now();
        // $todayDate  = $dt->toDayDateTimeString();

        // $activityLog = ['name'=> Session::get('name'),'email'=> Session::get('email'),'description' => 'Has log out','date_time'=> $todayDate,];
        // DB::table('activity_logs')->insert($activityLog);
        $activityMsg = 'user has been Logged out';
        $activity = new ActivityLog();
        $activity->activityLogs(Auth::user()->id ?? '', $activityMsg, null, true);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Toastr::success('Logout successfully :)', 'Success');
        return redirect('login');
    }

    protected function redirectTo()
    {

        if (auth()->user()->role_id == 1) {
            return redirect()->route('home');
        } else if (auth()->user()->role_id == 2) {
            return redirect()->route('dashboard.client_dashboard');
        } else {
            return redirect()->route('dashboard.nurse_dashboard');
        }
    }
}
