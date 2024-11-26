<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\ActivityLog;
use App\Models\Client;
use App\Models\ClientUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Illuminate\Support\Str;
use DB;
use Illuminate\Support\Facades\Auth;
use App\Traits\SendMail;
use Illuminate\Support\Facades\Hash;

class ClientUsersController extends Controller
{
    use sendMail;

    protected $client_id;
    protected $id;
    protected $parentClient;
    
    public function handleListingClientUsers(Request $request)
    {
        $this->parentClient = ClientUser::where('user_id', Auth::user()->id)->get('client_id');
        $parentId = $this->parentClient[0]->client_id ?? Auth::user()->id;
        $parentData = User::where('id', Auth::user()->id)->first();

        if (Route::currentRouteName() == 'client_user_search') {
            $search = $request->get('search');
            if (empty($search)) {
                return redirect()->route('listing_client_users');
            }
            $client_user = DB::select("SELECT * FROM client_users  INNER JOIN users on client_users.user_id = users.id WHERE client_users.client_id = $parentId AND users.name LIKE '%$search%'");
        } else {
            $client_user = DB::select("select * from client_users join users on users.id = client_users.user_id where client_users.client_id = $parentId");
        }
        array_unshift($client_user, $parentData);

        return view('client_users.users_listing')->with(['client_user' => $client_user, 'search' => $search ?? '']);
    }
    
    public function handleListingAdminClientUsers(Request $request, $client_id)
    {   
        if (Route::currentRouteName() == 'admin_client_user_search') {
            $search = $request->get('search');
            if (empty($search)) {
                return redirect()->route('listing_admin_client_users', ['client_id'=>$client_id]);
            }
            
            $client_user = DB::table('client_users')
                                ->join('users', 'users.id', '=', 'client_users.user_id')
                                ->where('client_users.client_id', $client_id)
                                ->whereNot('users.role_id', 1)
                                ->where('users.name', 'like', '%' . $search . '%')
                                ->get()->toArray();
        } else {

            $client_user = DB::table('client_users')
                                ->join('users', 'users.id', '=', 'client_users.user_id')
                                ->where('client_users.client_id', $client_id)
                                ->whereNot('users.role_id', 1)
                                ->get()->toArray();
            
        }

        return view('client_users.admin_users_listing')->with(['client_user' => $client_user, 'search' => $search ?? '', 'client_id'=>$client_id]);
    }

    public function handleShowAddClientUser()
    {
        return view('client_users.add_user');
    }
    
    public function handleShowAddAdminClientUser()
    {
        return view('client_users.add_admin_client_user');
    }

    
    public function handleAddClientUser(Request $request)
    {
        
        $request->validate([
            'first_name'      => 'required|string|max:255',
            'email'     => 'required|string|email|max:255|unique:users',
            'phone_number' => 'required',
            'location'  => 'required',
            'join_date' => 'required',
            // 'gender' => 'required',
            // 'date_of_birth' => 'required',
        ]);
        try {
            $client_id = Auth::user()->id;

            $getDate = new \DateTime($request->join_date);
            $date = $getDate->format('d-m-Y');

            $getDateOfBirth = new \DateTime($request->date_of_birth);
            $dateofbirth = $getDateOfBirth->format('d-m-Y');

            $allowedfileExtension = ['jpg', 'png', 'jpeg'];

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $profile = time() . "image_$client_id." . $image->getClientOriginalExtension();
                $extension = $image->getClientOriginalExtension();
                $check = in_array($extension, $allowedfileExtension);
                if ($check) {
                    $image->move(public_path('images/client_user_profile'), $profile);
                    $ProfileImagePath = "images/client_user_profile/$profile";
                }
            }
            $name = ucfirst($request->first_name)." ".ucfirst($request->last_name);
              
            $user = new User();
            $user->name = $name ?? NULL;
            $user->first_name = ucfirst($request->first_name) ?? NULL;
            $user->last_name = ucfirst($request->last_name) ?? NULL;
            $user->email = $request->email ?? NULL;
            $user->phone_number = $request->phone_number ?? NULL;
            $user->job_title = $request->job_title ?? NULL;
            $user->join_date = $date ?? NULL;
            $user->gender = $request->gender ?? NULL;
            $user->date_of_birth = $dateofbirth ?? NULL;
            if(auth()->user()->role_id == 1){
                $user->role_name = "Admin";
                $user->role_id = 1;
            }else{
                $user->role_name = "Client";
                $user->role_id = 2;
            }
            $user->avatar = $ProfileImagePath ?? "images/nurse_profile/photo_defaults.jpg";
            $user->status = "Pending";

            if (!$user->save()) {
                Toastr::error('Something went wrong, try again', 'Error');
                return redirect()->back();
            } else {
                $userId = $user->id;
                $date = date('Y-m-d H:i:s');
                
                $Client = $request->Client ?? [] ; 
                $Nurse = $request->Nurse ?? [] ; 
                $Users = $request->Users ?? [] ; 
                $Holiday = $request->Holiday ?? [] ; 
                $Shift_Type = $request->Shift_Type ?? [] ; 
                $Nurse_Position = $request->Nurse_Position ?? [] ; 
                $Shift_Schedule = $request->Shift_Schedule ?? [] ; 
                $Shift_Request = $request->Shift_Request ?? [] ; 
                $Late_Call = $request->Late_Call ?? [] ; 
                $Timesheet = $request->Timesheet ?? [] ;
                
                $visibility_arr = array_merge($Client, $Nurse, $Nurse_Position, $Shift_Schedule, $Shift_Request, $Late_Call, $Timesheet, $Users, $Holiday, $Shift_Type);
                
                $visibility = serialize($visibility_arr);
                
                DB::insert("INSERT INTO client_users_rules (`user_id`, `visibility`, `created_at`)
                              VALUES ('$userId', '$visibility', '$date')");
        

                
                $positions = DB::select("select * from nurses_position where  is_delete = 0");
                foreach ($positions as $position) {
                    DB::insert("INSERT INTO shifts (client_id, shift_type, nurse_position, start_time, end_time, created_at)
                              VALUES ('$userId','AM', '$position->id', '06:00 am', '12:00 am','$date'),
                                      ('$userId','PM', '$position->id', '12:00 pm', '06:00 pm','$date'),
                                      ('$userId','NOC', '$position->id', '12:16 pm', '07:16 pm','$date')
                                      ");
                }

                $ClientUser = new ClientUser();
                $ClientUser->user_id = $userId;
                $ClientUser->client_id = $client_id;
                $ClientUser->location = $request->location ?? NULL;
                $ClientUser->user_status = 1;

                if ($ClientUser->save()) {
                    $parent_data = DB::table('client_users')
                        ->join('users', 'client_users.user_id', '=', 'users.id')
                        ->where('client_users.user_id', $user->id)->get()->first();

                    $mail_to = [];
                    if(!empty($parent_data)){
                        $mail_to = [$user->email, $parent_data->email];
                    }else{
                        $mail_to = [$user->email];
                    }

                    $updater = auth()->user()->name;
                    $visibility_data = $this->handlePermissionStringReplace($visibility_arr);
                    $this->sendMail('mail.rule_permission', ['text'=>"Role and Permission has added",'updater'=>$updater, 'user'=>$user, 'visibilities' => $visibility_data], 'Role And Permission Added', $mail_to);

                    $data = ['user' => $user, 'client_user' => $ClientUser];
                    $activityMsg = "user has created new user $user->name";
                    $activity = new ActivityLog();
                    $activity->activityLogs(Auth::user()->id, $activityMsg, $data, true);
                    // Helper::ActivityLog(Auth::user()->id, $activityMsg, $ClientUser);

                    $token = Str::random(60);
                    \DB::table('password_resets')->insert(
                        ['email' => $request->email, 'token' => $token, 'created_at' => Carbon::now()]
                    );

                    $this->sendMail('mail.generate_password', ['token' => $token], 'Generate Password', $request->email);

                    // if(!$mail){
                    //     \DB::rollback();
                    //     Toastr::error('Something went wrong, try again', 'Error');
                    //     return redirect()->route('listing_client_users');
                    // }

                    // \Mail::send('auth.verify', ['token' => $token], function ($message) use ($request) {
                    //     $message->from(env('MAIL_FROM_ADDRESS'));
                    //     $message->to($request->email);
                    //     /** input your email to send */
                    //     $message->subject('Generate Password Notification');
                    // });
                    Toastr::success('User has been stored,Please Check Mail', 'Success');
                    return redirect()->route('listing_client_users');
                } else {
                    Toastr::error('Something went wrong, try again', 'Error');
                    return redirect()->back();
                }
            }
        } catch (\Exception $e) {
            \Log::info($e);
            \DB::rollback();
            Toastr::error('Add new USER fail :)', 'Error');
            return redirect()->back();
        }
    }
    
    public function handleAddAdminClientUser(Request $request, $client_id)
    {
        
        $request->validate([
            'first_name'      => 'required|string|max:255',
            'email'     => 'required|string|email|max:255|unique:users',
            'phone_number' => 'required',
            'location'  => 'required',
            'join_date' => 'required',
            // 'gender' => 'required',
            // 'date_of_birth' => 'required',
        ]);
        // try {
            $client_id = $client_id;

            $getDate = new \DateTime($request->join_date);
            $date = $getDate->format('d-m-Y');

            $getDateOfBirth = new \DateTime($request->date_of_birth);
            $dateofbirth = $getDateOfBirth->format('d-m-Y');

            $allowedfileExtension = ['jpg', 'png', 'jpeg'];

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $profile = time() . "image_$client_id." . $image->getClientOriginalExtension();
                $extension = $image->getClientOriginalExtension();
                $check = in_array($extension, $allowedfileExtension);
                if ($check) {
                    $image->move(public_path('images/client_user_profile'), $profile);
                    $ProfileImagePath = "images/client_user_profile/$profile";
                }
            }
            $name = ucfirst($request->first_name)." ".ucfirst($request->last_name);

            $user = new User();
            $user->name = $name ?? NULL;
            $user->first_name = ucfirst($request->first_name) ?? NULL;
            $user->last_name = ucfirst($request->last_name) ?? NULL;
            $user->email = $request->email ?? NULL;
            $user->phone_number = $request->phone_number ?? NULL;
            $user->job_title = $request->job_title ?? NULL;
            $user->join_date = $date ?? NULL;
            $user->gender = $request->gender ?? NULL;
            $user->date_of_birth = $dateofbirth ?? NULL;
            $user->role_name = "Client";
            $user->role_id = 2;
            $user->avatar = $ProfileImagePath ?? "images/nurse_profile/photo_defaults.jpg";
            $user->status = "Pending";
            $user->parent_id =  $client_id ?? NULL;

            if (!$user->save()) {
                Toastr::error('Something went wrong, try again', 'Error');
                return redirect()->back();
            } else {
                $userId = $user->id;
                $date = date('Y-m-d H:i:s');
                
                $Client = $request->Client ?? [] ; 
                $Nurse = $request->Nurse ?? [] ; 
                $Users = $request->Users ?? [] ; 
                $Holiday = $request->Holiday ?? [] ; 
                $Shift_Type = $request->Shift_Type ?? [] ; 
                $Nurse_Position = $request->Nurse_Position ?? [] ; 
                $Shift_Schedule = $request->Shift_Schedule ?? [] ; 
                $Shift_Request = $request->Shift_Request ?? [] ; 
                $Late_Call = $request->Late_Call ?? [] ; 
                $Timesheet = $request->Timesheet ?? [] ;
                
                $visibility_arr = array_merge($Client, $Nurse, $Nurse_Position, $Shift_Schedule, $Shift_Request, $Late_Call, $Timesheet, $Users, $Holiday, $Shift_Type);
                
                $visibility = serialize($visibility_arr);
                
                DB::insert("INSERT INTO client_users_rules (`user_id`, `visibility`, `created_at`)
                              VALUES ('$userId', '$visibility', '$date')");
        

                $positions = DB::select("select * from nurses_position where  is_delete = 0");
                foreach ($positions as $position) {
                    DB::insert("INSERT INTO shifts (client_id, shift_type, nurse_position, start_time, end_time, created_at)
                              VALUES ('$userId','AM', '$position->id', '06:00 am', '12:00 am','$date'),
                                      ('$userId','PM', '$position->id', '12:00 pm', '06:00 pm','$date'),
                                      ('$userId','NOC', '$position->id', '12:16 pm', '07:16 pm','$date')
                                      ");
                }

                $ClientUser = new ClientUser();
                $ClientUser->user_id = $userId;
                $ClientUser->client_id = $client_id;
                $ClientUser->location = $request->location ?? NULL;
                $ClientUser->user_status = 1;

                if ($ClientUser->save()) {
                    $parent_data = DB::table('client_users')
                        ->join('users', 'client_users.user_id', '=', 'users.id')
                        ->where('client_users.user_id', $user->id)->get()->first();

                    $mail_to = [];
                    if(!empty($parent_data)){
                        $mail_to = [$user->email, $parent_data->email];
                    }else{
                        $mail_to = [$user->email];
                    }

                    $updater = auth()->user()->name;
                    $visibility_data = $this->handlePermissionStringReplace($visibility_arr);
                    $this->sendMail('mail.rule_permission', ['text'=>"Role and Permission has added",'updater'=>$updater, 'user'=>$user, 'visibilities' => $visibility_data], 'Role And Permission Added', $mail_to);

                    $data = ['user' => $user, 'client_user' => $ClientUser];
                    $activityMsg = "user has created new user $user->name";
                    $activity = new ActivityLog();
                    $activity->activityLogs(Auth::user()->id, $activityMsg, $data, true);
                    // Helper::ActivityLog(Auth::user()->id, $activityMsg, $ClientUser);

                    $token = Str::random(60);
                    DB::table('password_resets')->insert(
                        ['email' => $request->email, 'token' => $token, 'created_at' => Carbon::now()]
                    );

                    $this->sendMail('mail.generate_password', ['token' => $token], 'Generate Password', $request->email);

                    // if(!$mail){
                    //     Toastr::error('Failed to send mail', 'Error');
                    //     return redirect()->route('listing_admin_client_users', ['client_id'=>$client_id]);
                    // }

                    // \Mail::send('auth.verify', ['token' => $token], function ($message) use ($request) {
                    //     $message->from(env('MAIL_FROM_ADDRESS'));
                    //     $message->to($request->email);
                    //     /** input your email to send */
                    //     $message->subject('Generate Password Notification');
                    // });
                    Toastr::success('User has been stored,Please Check Mail', 'Success');
                    return redirect()->route('listing_admin_client_users', ['client_id'=>$client_id]);
                } else {
                    Toastr::error('Something went wrong, try again', 'Error');
                    return redirect()->back();
                }
            }
        // } catch (\Exception $e) {
        //     \Log::info($e);
        //     DB::rollback();
        //     Toastr::error('Add new USER fail :)', 'Error');
        //     return redirect()->back();
        // }
    }
    
    public function handleShowEditClientUser($id)
    {
        if (!empty($id)) {;
            $client_id = session('client_id');

            // $client_user = DB::select("select * from users right join client_users on client_users.user_id = users.id where users.id = " . $id . " and client_users.client_id = " . $client_id . "");
            $client_user = DB::select("select * from users right join client_users on client_users.user_id = users.id where users.id = " . $id . " ");
            $client_users_rules =  DB::select("select * from client_users_rules where user_id = '$id' ");
            if (!empty($client_user)) {

                return view('client_users.edit_user')->with(['client_user' => $client_user, 'client_users_rules' => $client_users_rules]);
            } else {
                $client_user = DB::select("select * from users where id = " . $id . " ");
                if(!empty($client_user)) {
                    return view('client_users.edit_user')->with(['client_user' => $client_user]);
                }
                Toastr::error('User Not Found', 'Error');
                return redirect()->back();
            }
        } else {
            Toastr::error('Try again', 'Error');
            return redirect()->back();
        }
    }
    
    public function handleShowEditAdminClientUser($client_id, $id)
    {
        if (!empty($id)) {;
            // $client_id = session('client_id');

            // $client_user = DB::select("select * from users right join client_users on client_users.user_id = users.id where users.id = " . $id . " and client_users.client_id = " . $client_id . "");
            $client_user = DB::select("select * from users right join client_users on client_users.user_id = users.id where users.id = " . $id . " ");
            $client_users_rules =  DB::select("select * from client_users_rules where user_id = '$id' ");
            // $client = DB::select("select * from client_users where user_id = '$id' ");
            // $client_id = $client[0]->client_id;
            if (!empty($client_user)) {

                return view('client_users.edit_admin_client_user')->with(['client_user' => $client_user, 'client_users_rules' => $client_users_rules, 'client_id' => $client_id ]);
            } else {
                Toastr::error('User Not Found', 'Error');
                return redirect()->back();
            }
        } else {
            Toastr::error('Try again', 'Error');
            return redirect()->back();
        }
    }

    public function handleEditClientUser(Request $request, $id)
    {
        $request->validate([
            'first_name'      => 'required|string|max:255',
            'phone_number' => 'required',
            'location'  => 'required',
            'join_date' => 'required',
            // 'gender' => 'required',
            // 'date_of_birth' => 'required',
        ]);
        if (!empty($id)) {
            $client_id = session('client_id');

            $getDate = new \DateTime($request->join_date);
            $date = $getDate->format('d-m-Y');

            $getDateOfBirth = new \DateTime($request->date_of_birth);
            $dateofbirth = $getDateOfBirth->format('d-m-Y');

            $allowedfileExtension = ['jpg', 'png', 'jpeg'];
            $client_user = ClientUser::find($id);
            $mainUser = false;
            if(!empty($client_user) && $id !== "1"){
                $user = User::find($client_user->user_id);
            }else{
                $user = User::find($id);
                $mainUser = true;
            }

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $profile = time() . "image_$client_id." . $image->getClientOriginalExtension();
                $extension = $image->getClientOriginalExtension();
                $check = in_array($extension, $allowedfileExtension);
                if ($check) {
                    $image->move(public_path('images/client_user_profile'), $profile);
                    if (\File::exists(public_path($user->avatar))) {
                        \File::delete(public_path($user->avatar));
                    }
                    $ProfileImagePath = "images/client_user_profile/$profile";
                }
            } else {
                $ProfileImagePath = $user->avatar ?? '';
            }
            $name = ucfirst($request->first_name)." ".ucfirst($request->last_name);
            $user->name = $name;
            $user->first_name = ucfirst($request->first_name);
            $user->last_name = ucfirst($request->last_name);
            $user->phone_number = $request->phone_number;
            $user->join_date = $date;
            $user->job_title = $request->job_title;
            $user->gender = $request->gender;
            $user->date_of_birth = $dateofbirth;
            $user->avatar = $ProfileImagePath;
            if ($user->update()) {
                
                $userId = $client_user->user_id ?? $id;
                $date = date('Y-m-d H:i:s');
                
                $Client = $request->Client ?? [] ; 
                $Nurse = $request->Nurse ?? [] ; 
                $Users = $request->Users ?? [] ; 
                $Holiday = $request->Holiday ?? [] ; 
                $Shift_Type = $request->Shift_Type ?? [] ; 
                $Nurse_Position = $request->Nurse_Position ?? [] ; 
                $Shift_Schedule = $request->Shift_Schedule ?? [] ; 
                $Shift_Request = $request->Shift_Request ?? [] ; 
                $Late_Call = $request->Late_Call ?? [] ; 
                $Timesheet = $request->Timesheet ?? [] ;
                
                $visibility_arr = array_merge($Client, $Nurse, $Nurse_Position, $Shift_Schedule, $Shift_Request, $Late_Call, $Timesheet, $Users, $Holiday, $Shift_Type);
                
                $visibility = serialize($visibility_arr);
                
                $client_user_role_data = DB::table('client_users_rules')->where('user_id', $userId)->get()->first();
                if(empty($client_user_role_data)){

                    DB::insert("INSERT INTO client_users_rules (`user_id`, `visibility`, `created_at`)
                              VALUES ('$userId', '$visibility', '$date')");
                }else{
                    DB::update("UPDATE client_users_rules set visibility = '$visibility', updated_at = '$date' where user_id = '$userId' ");
                }
                if(!$mainUser){
                    $client_user->client_id = $client_user->client_id;
                    $client_user->location = $request->location;
                    $updated = $client_user->update();
                }else{
                    $updated = true;
                }
                if ($updated) {
                    if(!$mainUser){
                        $parent_data = DB::table('client_users')
                        ->join('users', 'client_users.user_id', '=', 'users.id')
                        ->where('client_users.user_id', $user->id)->get()->first();
                    }else{
                        $parent_data = DB::table('users')
                        ->where('users.id', $user->id)->get()->first();
                    }

                    $mail_to = [];
                    if(!empty($parent_data)){
                        $mail_to = [$user->email, $parent_data->email];
                    }else{
                        $mail_to = [$user->email];
                    }

                    $updater = auth()->user()->name;
                    $visibility_data = $this->handlePermissionStringReplace($visibility_arr);
                    $this->sendMail('mail.rule_permission', ['text'=>"Role and Permission has added",'updater'=>$updater, 'user'=>$user, 'visibilities' => $visibility_data], 'Role And Permission Added', $mail_to);

                    $data = ['user' => $user, 'client_user' => $client_user ??'-'];
                    $activityMsg = "user has updated user $user->name";
                    $activity = new ActivityLog();
                    $activity->activityLogs(Auth::user()->id, $activityMsg, $data, true);

                    Toastr::success('User has been Updated', 'Success');
                    return redirect()->route('listing_client_users');
                } else {
                    Toastr::error('Something went wrong, try again', 'Error');
                    return redirect()->back();
                }
            } else {
                Toastr::error('Something went wrong, try again', 'Error');
                return redirect()->back();
            }
        }
    }
    
    public function handleEditAdminClientUser(Request $request, $client_id, $id)
    {
        $request->validate([
            'first_name'      => 'required|string|max:255',
            'phone_number' => 'required',
            'location'  => 'required',
            'join_date' => 'required',
            // 'gender' => 'required',
            // 'date_of_birth' => 'required',
        ]);
        if (!empty($id)) {
            $client_id =$client_id;

            $getDate = new \DateTime($request->join_date);
            $date = $getDate->format('d-m-Y');

            $getDateOfBirth = new \DateTime($request->date_of_birth);
            $dateofbirth = $getDateOfBirth->format('d-m-Y');

            $allowedfileExtension = ['jpg', 'png', 'jpeg'];
            $client_user = ClientUser::find($id);
            $user = User::find($client_user->user_id);

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $profile = time() . "image_$client_id." . $image->getClientOriginalExtension();
                $extension = $image->getClientOriginalExtension();
                $check = in_array($extension, $allowedfileExtension);
                if ($check) {
                    $image->move(public_path('images/client_user_profile'), $profile);
                    if (\File::exists(public_path($user->avatar))) {
                        \File::delete(public_path($user->avatar));
                    }
                    $ProfileImagePath = "images/client_user_profile/$profile";
                }
            } else {
                $ProfileImagePath = $user->avatar;
            }
            $name = ucfirst($request->first_name)." ".ucfirst($request->last_name);
            $user->name = $name;
            $user->first_name = ucfirst($request->first_name);
            $user->last_name = ucfirst($request->last_name);
            $user->phone_number = $request->phone_number;
            $user->join_date = $date;
            $user->job_title = $request->job_title;
            $user->gender = $request->gender;
            $user->date_of_birth = $dateofbirth;
            $user->avatar = $ProfileImagePath;
            if ($user->update()) {
                
                $userId = $client_user->user_id;
                $date = date('Y-m-d H:i:s');
                
                $Client = $request->Client ?? [] ; 
                $Nurse = $request->Nurse ?? [] ; 
                $Users = $request->Users ?? [] ; 
                $Holiday = $request->Holiday ?? [] ; 
                $Shift_Type = $request->Shift_Type ?? [] ; 
                $Nurse_Position = $request->Nurse_Position ?? [] ; 
                $Shift_Schedule = $request->Shift_Schedule ?? [] ; 
                $Shift_Request = $request->Shift_Request ?? [] ; 
                $Late_Call = $request->Late_Call ?? [] ; 
                $Timesheet = $request->Timesheet ?? [] ;
                
                $visibility_arr = array_merge($Client, $Nurse, $Nurse_Position, $Shift_Schedule, $Shift_Request, $Late_Call, $Timesheet, $Users, $Holiday, $Shift_Type);
                // dd($visibility_arr);
                $visibility = serialize($visibility_arr);
                $client_user_role_data = DB::table('client_users_rules')->where('user_id', $userId)->get()->first();
                if(empty($client_user_role_data)){

                    DB::insert("INSERT INTO client_users_rules (`user_id`, `visibility`, `created_at`)
                              VALUES ('$userId', '$visibility', '$date')");
                }else{

                    DB::update("UPDATE client_users_rules set visibility = '$visibility', updated_at = '$date' where user_id = '$userId' ");
                }
                $parent_data = DB::table('client_users')
                ->join('users', 'client_users.user_id', '=', 'users.id')
                ->where('client_users.user_id', $user->id)->get()->first();

                $mail_to = [];
                if(!empty($parent_data)){
                    $mail_to = [$user->email, $parent_data->email];
                }else{
                    $mail_to = [$user->email];
                }

                $updater = auth()->user()->name;
                $visibility_data = $this->handlePermissionStringReplace($visibility_arr);
                $this->sendMail('mail.rule_permission', ['text'=>"Role and Permission has updated",'updater'=>$updater, 'user'=>$user, 'visibilities' => $visibility_data], 'Role And Permission Update', $mail_to);

                $client_user->client_id = $client_user->client_id;
                $client_user->location = $request->location;
                if ($client_user->update()) {

                    $data = ['user' => $user, 'client_user' => $client_user];
                    $activityMsg = "user has updated user $user->name";
                    $activity = new ActivityLog();
                    $activity->activityLogs(Auth::user()->id, $activityMsg, $data, true);

                    Toastr::success('User has been Updated', 'Success');
                    return redirect()->route('listing_admin_client_users', ['client_id'=>$client_id]);
                } else {
                    Toastr::error('Something went wrong, try again', 'Error');
                    return redirect()->back();
                }
            } else {
                Toastr::error('Something went wrong, try again', 'Error');
                return redirect()->back();
            }
        }
    }

    public function handleDeleteClientUser(Request $request)
    {
        $userId = $request->id;
        if ($userId) {
            $deletedUser = DB::update("UPDATE users set is_deleted= 1 where id = '$userId' ");
            if ($deletedUser) {
                $deletedClientUser = DB::update("UPDATE client_users set is_deleted= 1 where user_id = '$userId' ");
                if ($deletedClientUser) {
                    $data = ['deletedUser' => $deletedUser, 'deletedClientUser' => $deletedClientUser];
                    $activityMsg = "user has deleted user $deletedUser->name " ;
                    $activity = new ActivityLog();
                    $activity->activityLogs(Auth::user()->id, $activityMsg, $data, true);

                    Toastr::success('User has been deleted', 'Success');
                    return redirect()->route('listing_client_users');
                } else {
                    Toastr::error('Try again', 'Error');
                    return redirect()->route('listing_client_users');
                }
            } else {
                Toastr::error('User not deleted, Try again', 'Error');
                return redirect()->route('listing_client_users');
            }
        } else {
            Toastr::error('Try again', 'Error');
            return redirect()->route('listing_client_users');
        }
    }

    public function handleClientUserStatus(Request $request, $id)
    {

        if (isset($id)) {

            $user = User::where('id', $id)->first();
            $clientUser = ClientUser::where('user_id', $id)->first();

            if(!empty($clientUser)){
                if ($clientUser->user_status == 1) {
                    $user->status = 'Inactive';
                }else {
                    $user->status = 'Active';
                }
            }
            
            if(auth()->user()->id == $id && empty($clientUser)){
                if ($user->status == 'Active') {

                    $user->status = 'Inactive';
                } else {
                    $user->status = 'Active';
                }

                if($user->update()){
                    $data = ['user' => $user];
                    $activityMsg = "user has changed status of $user->name to $user->status";
                    $activity = new ActivityLog();
                    $activity->activityLogs(Auth::user()->id, $activityMsg, $data, true);

                    return response()->json(['status'=>1, 'message'=>"status has been change."]);
                }
            }
            
            if ($user->update()) {
                if ($clientUser->user_status == 1) {
                    $clientUser->user_status = 0;
                } else {
                    $clientUser->user_status = 1;
                }

                if ($clientUser->update()) {
                    
                    $data = ['user' => $user, 'clientUser' => $clientUser];
                    $activityMsg = "user has changed status of $user->name to $user->status";
                    $activity = new ActivityLog();
                    $activity->activityLogs(Auth::user()->id, $activityMsg, $data, true);

                    return response()->json(['status'=>1, 'message'=>"status has been change."]);

                    
                } else {
                    return response()->json(['status'=>0, 'message'=>"Please, Try Again :)"]);

                }
            } else {
                return response()->json(['status'=>0, 'message'=>"Please, Try Again :)"]);

            }
        }
        return response()->json(['status'=>0, 'message'=>"Please, Try Again :)"]);

    }

    public function handleUserPasswordChange(Request $request) {

        if(!empty($request->user_id)){
            $user = User::find($request->user_id);
            $user->password = Hash::make($request->password);

            if($user->update()){
                $activityMsg = "user has reset password of $user->name";
                $activity = new ActivityLog();
                $activity->activityLogs(Auth::user()->id, $activityMsg, $user, true);

                $this->sendMail('mail.change_password', ['text' => "$user->name, your password has been reset", 'password' => "$request->password"], 'Reset Password', $user->email);

                // if(!$mail){
                //     return response()->json(['status'=>0, 'message'=>"Something went wrong, try again"]);
                // }
                return response()->json(['status'=>1, 'message'=>"Password has been reset, successfully :)"]);
            }
            return response()->json(['status'=>0, 'message'=>"Something went wrong, try again"]);
        }
        return response()->json(['status'=>0, 'message'=>"Something went wrong, try again"]);
    }

    public function handlePermissionStringReplace($array = []){
        $new_arr = [];
        if(!empty($array)){
            foreach($array as $key=>$value){
                $data = str_replace('_', " ", $value);
                array_push($new_arr, $data);
            }
        }

        return $new_arr;

    }
}
