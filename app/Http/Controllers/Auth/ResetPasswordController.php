<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\User;
use Hash;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\ActivityLog;

class ResetPasswordController extends Controller
{
    /** page reset password */
    public function getPassword($token)
    {
       return view('auth.passwords.reset', ['token' => $token]);
    }

    /** update new password */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|exists:users',
            'password' => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required',
        ]);

        $updatePassword = DB::table('password_resets')->where(['email' => $request->email, 'token' => $request->token])->first();
        
        if(!$updatePassword)
        {
            Toastr::error('Link has been expired! :)','Error');
            return back();
        } else{ 

            $user = User::where('email', $request->email)->update(['status'=> 'Active', 'password' => Hash::make($request->password)]);
            DB::table('password_resets')->where(['email'=> $request->email])->delete();

            $activityMsg = "Password has been Updated for $request->email";
            $activity = new ActivityLog();
            $activity->activityLogs(Null, $activityMsg, $request->email);
            
            Toastr::success('Your password has been changed! :)','Success');
            return redirect('/login');
        }
       
    }
}
