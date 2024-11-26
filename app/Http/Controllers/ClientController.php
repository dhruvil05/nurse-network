<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\Client;
use App\Models\ActivityLog;
use Auth;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Traits\SendMail;

class ClientController extends Controller
{
    use sendMail;

    public function index()
    {
        return view('client.index');
    }

    public function checkUserRoleIsAdmin($id){
        $isAdmin = User::where('id', $id)->where('role_name', 'Admin')->first();
        return empty($isAdmin) ? false : true;
    }

    public function testClient()
    {
        echo '<pre>';
        $date = date('Y-m-d H:i:s');

        $clients = DB::select("select * from users where role_name = 'Client' or role_name = 'Admin' ORDER BY id ASC");
        foreach ($clients as $client) {
            $last_client_id = $client->id;
            print_R($client->id . '<br>');
            $positions = DB::select("select * from nurses_position where  is_delete = 0");
            foreach ($positions as $position) {
                print_R($position->id . '<br><br>');
                $shifts = DB::select("SELECT * FROM `shifts` where nurse_position = '$position->id' AND client_id = '$client->id' ");
                print_r($shifts);
                if ($shifts) {
                } else {
                    print_r("INSERT INTO shifts (client_id, shift_type, nurse_position, start_time, end_time, created_at)
                           VALUES ('$last_client_id','AM', '$position->id', '06:00 am', '12:00 am','$date'),
                                  ('$last_client_id','PM', '$position->id', '12:00 pm', '06:00 pm','$date'),
                                  ('$last_client_id','NOC', '$position->id', '12:16 pm', '07:16 pm','$date')
                                  ");
                    DB::insert("INSERT INTO shifts (client_id, shift_type, nurse_position, start_time, end_time, created_at)
                          VALUES ('$last_client_id','AM', '$position->id', '06:00 am', '12:00 am','$date'),
                                  ('$last_client_id','PM', '$position->id', '12:00 pm', '06:00 pm','$date'),
                                  ('$last_client_id','NOC', '$position->id', '12:16 pm', '07:16 pm','$date')
                                  ");
                }
            }
        }
        die;
        DB::insert("INSERT INTO shifts (client_id, shift_type, nurse_position, start_time, end_time, created_at)
                           VALUES ('$last_client_id','AM', '1', '06:00 am', '12:00 am','$date'),
                                  ('$last_client_id','PM', '1', '12:00 pm', '06:00 pm','$date'),
                                  ('$last_client_id','NOC', '1', '12:16 pm', '07:16 pm','$date')
                                  ('$last_client_id','AM', '2', '06:00 am', '12:00 am','$date'),
                                  ('$last_client_id','PM', '2', '12:00 pm', '06:00 pm','$date'),
                                  ('$last_client_id','NOC', '2', '12:16 pm', '07:16 pm','$date')
                                  ('$last_client_id','AM', '3', '06:00 am', '12:00 am','$date'),
                                  ('$last_client_id','PM', '3', '12:00 pm', '06:00 pm','$date'),
                                  ('$last_client_id','NOC', '3', '12:16 pm', '07:16 pm','$date')");
    }

    public function basic_information_form()
    {
        return view('client.basic_information_form');
    }

    public function basic_information_save(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            // 'last_name'      => 'required|string|max:255',
            'email_id'     => 'required|string|email|max:255|unique:users,email',
            'contact' => 'required',
            'location'  => 'required',
            'date' => 'required',
            // 'gender' => 'required',
            // 'date_of_birth' => 'required',
        ]);

        $getDate = new \DateTime($request->date);
        $date = $getDate->format('d-m-Y');

        $getDateOfBirth = new \DateTime($request->date_of_birth);
        $dateofbirth = $getDateOfBirth->format('d-m-Y');

        $allowedfileExtension = ['jpg', 'png', 'jpeg'];

        if ($request->hasFile('client_avatar')) {
            $image = $request->file('client_avatar');
            $profile = time() . '.' . $image->getClientOriginalExtension();
            $extension = $image->getClientOriginalExtension();
            $check = in_array($extension, $allowedfileExtension);
            if ($check) {
                $image->move(public_path('images/client_profile'), $profile);
                $ProfileImagePath = "images/client_profile/$profile";
            }
        }

        $name = ucfirst($request->first_name) . " " . ucfirst($request->last_name);

        $user = new User;
        $user->name = $request->name ?? NULL;
        // $user->first_name = ucfirst($request->first_name) ?? NULL;
        // $user->last_name = ucfirst($request->last_name) ?? NULL;
        $user->phone_number = $request->contact ?? NULL;
        $user->cell_number = $request->contact2 ?? NULL;
        $user->join_date = $date ?? NULL;
        $user->email = $request->email_id ?? NULL;
        $user->gender = $request->gender ?? NULL;
        $user->date_of_birth = $dateofbirth ?? NULL;
        $user->avatar = $ProfileImagePath ?? "images/client_profile/photo_defaults.jpg";
        $user->role_id = 2;
        $user->status = "Pending";
        $user->role_name = "Client";

        if (!$user->save()) {
            Toastr::error('Something went wrong, please try again', 'Error');
            return redirect()->back();
        } else {
            $insertedId = $user->id;

            $client = new Client;
            $client->user_id = $insertedId ?? NULL;
            $client->licence_no = $request->licence_no ?? NULL;
            $client->client_registration_no = $request->client_registration_no ?? NULL;
            $client->taxation_id = $request->taxation_id ?? NULL;
            $client->contractual_agreements_no = $request->contractual_agreements_no ?? NULL;
            $client->location = $request->location ?? NULL;
            $client->professional_certifications = $request->professional_certifications ?? NULL;
            $client->healthcare_registration_no = $request->healthcare_registration_no ?? NULL;
            $client->facility_certifications_no = $request->facility_certifications_no ?? NULL;
            $client->radiation_safety_licenses = $request->radiation_safety_licenses ?? NULL;
            $client->week_begin_day = $request->week_begin_day ?? NULL;
            $client->week_begin_time = $request->week_begin_time ?? NULL;
            $client->week_end_day = $request->week_end_day ?? NULL;
            $client->week_end_time = $request->week_end_time ?? NULL;
            $client->weekend_begin_day = $request->weekend_begin_day ?? NULL;
            $client->weekend_begin_time = $request->weekend_begin_time ?? NULL;
            $client->weekend_end_day = $request->weekend_end_day ?? NULL;
            $client->weekend_end_time = $request->weekend_end_time ?? NULL;
            $client->overtime_pay = $request->overtime_pay ?? NULL;
            $client->overtime_bill = $request->overtime_bill ?? NULL;
            $client->holiday_pay = $request->holiday_pay ?? NULL;
            $client->holiday_bill = $request->holiday_bill ?? NULL;
            $client->stat_pay = $request->stat_pay ?? NULL;
            $client->stat_bill = $request->stat_bill ?? NULL;
            $client->bonus_pay = $request->bonus_pay ?? NULL;
            $client->bonus_bill = $request->bonus_bill ?? NULL;
            $client->lunch_time = $request->lunch_time ?? NULL;
            $client->cancellation_hour = $request->cancellation_hour ?? NULL;
            $client->cancellation_rate = $request->cancellation_rate ?? NULL;

            if ($client->save()) {

                $activityMsg = "user has added client $user->name";
                $activity = new ActivityLog();
                $activity->activityLogs(Auth::user()->id, $activityMsg, $client, true);

                $last_client_id = $client->id;
                // print_r($last_client_id);
                // die;
                $token = Str::random(60);
                \DB::table('password_resets')->insert(
                    ['email' => $request->email_id, 'token' => $token, 'created_at' => Carbon::now()]
                );

                $date = date('Y-m-d H:i:s');
                DB::insert("INSERT INTO shifts (client_id, shift_type, nurse_position, start_time, end_time, created_at)
                                   VALUES ('$insertedId','AM', '1', '06:00 am', '12:00 am','$date'),
                                          ('$insertedId','PM', '1', '12:00 pm', '06:00 pm','$date'),
                                          ('$insertedId','NOC', '1', '12:16 pm', '07:16 pm','$date'),
                                          ('$insertedId','AM', '2', '06:00 am', '12:00 am','$date'),
                                          ('$insertedId','PM', '2', '12:00 pm', '06:00 pm','$date'),
                                          ('$insertedId','NOC', '2', '12:16 pm', '07:16 pm','$date'),
                                          ('$insertedId','AM', '3', '06:00 am', '12:00 am','$date'),
                                          ('$insertedId','PM', '3', '12:00 pm', '06:00 pm','$date'),
                                          ('$insertedId','NOC', '3', '12:16 pm', '07:16 pm','$date')");

                $this->sendMail('mail.generate_password', ['token' => $token], 'Generate Password', $request->email_id);

                // if(!$mail){
                //     \DB::rollback();
                //     Toastr::error('Something went wrong, try again', 'Error');
                //     return redirect()->route('clientManagement');
                // }

                // \Mail::send('auth.verify', ['token' => $token], function ($message) use ($request) {
                //     $message->from(env('MAIL_FROM_ADDRESS'));
                //     $message->to($request->email_id); /* input your email to send */
                //     $message->subject('Generate Password Notification');
                // });

                Toastr::success('Client created successfully', 'Success');
                return redirect()->route('clientManagement');
            } else {
                Toastr::error('Something went wrong, please try again', 'Error');
                return redirect()->back();
            }
        }
    }

    /** get list data and search */
    public function getClientsData(Request $request)
    {
        $draw            = $request->get('draw');
        $start           = $request->get("start");
        $rowPerPage      = $request->get("length"); // total number of rows per page
        $columnIndex_arr = $request->get('order');
        $columnName_arr  = $request->get('columns');
        $order_arr       = $request->get('order');
        $search_arr      = $request->get('search');

        $columnIndex     = $columnIndex_arr[0]['column']; // Column index
        $columnName      = $columnName_arr[$columnIndex]['data']; // Column name
        $columnSortOrder = $order_arr[0]['dir']; // asc or desc
        $searchValue     = $search_arr['value']; // Search value

        $client_id = session('client_id');
        // dd($client_id);
        // $clients =  DB::table('clients');
        $clients = DB::table('users')
            ->select('users.id', 'users.name', 'users.email', 'users.phone_number', 'users.cell_number', 'users.join_date', 'users.status', 'clients.user_id', 'clients.location')
            ->join('clients', 'clients.user_id', '=', 'users.id')
            ->where(['role_id' => 2, 'is_deleted' => 0]);
        if (!$this->checkUserRoleIsAdmin($client_id)) {
            $clients = $clients->where('clients.user_id', $client_id);
        }
        $totalRecords = $clients->count();



        $totalRecordsWithFilter = $clients->where(function ($query) use ($searchValue) {
            $query->where('name', 'like', '%' . $searchValue . '%');
            $query->orWhere('email', 'like', '%' . $searchValue . '%');
            $query->orWhere('phone_number', 'like', '%' . $searchValue . '%');
            $query->orWhere('cell_number', 'like', '%' . $searchValue . '%');
            $query->orWhere('location', 'like', '%' . $searchValue . '%');
            $query->orWhere('join_date', 'like', '%' . $searchValue . '%');
            $query->orWhere('status', 'like', '%' . $searchValue . '%');
        })->count();

        if ($columnName == 'id') {
            $columnName = 'id';
        }
        $records = $clients->orderBy($columnName, $columnSortOrder)
            ->where(function ($query) use ($searchValue) {
                $query->where('name', 'like', '%' . $searchValue . '%');
                $query->orWhere('email', 'like', '%' . $searchValue . '%');
                $query->orWhere('phone_number', 'like', '%' . $searchValue . '%');
                $query->orWhere('cell_number', 'like', '%' . $searchValue . '%');
                $query->orWhere('location', 'like', '%' . $searchValue . '%');
                $query->orWhere('join_date', 'like', '%' . $searchValue . '%');
                $query->orWhere('status', 'like', '%' . $searchValue . '%');
            })
            ->skip($start)
            ->take($rowPerPage)
            ->get();
        $data_arr = [];
        $user_id = Auth::user()->id;
        $client_users_rules =  DB::select("select * from client_users_rules where user_id = '$user_id' ");
        $visibility = !empty($client_users_rules) ? unserialize($client_users_rules[0]->visibility) : [];
        $parent_id = session('parent_id');

        foreach ($records as $key => $record) {


            /** status */
            $full_status = '
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item"><i class="fa fa-dot-circle-o text-success"></i> Active </a>
                    <a class="dropdown-item"><i class="fa fa-dot-circle-o text-danger"></i> Inactive </a>
                    <a class="dropdown-item"><i class="fa fa-dot-circle-o text-warning"></i> Pending </a>
                </div>
            ';

            if ($record->status == 'Active') {
                $status = '
                    <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-dot-circle-o text-success"></i>
                        <span class="status_s">' . $record->status . '</span>
                    </a>
                    ' . $full_status . '
                ';
            } elseif ($record->status == 'Inactive') {
                $status = '
                    <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-dot-circle-o text-danger"></i>
                        <span class="status_s">' . $record->status . '</span>
                    </a>
                    ' . $full_status . '
                ';
            } elseif ($record->status == 'Pending') {
                $status = '
                    <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-dot-circle-o text-warning"></i>
                        <span class="status_s">' . $record->status . '</span>
                    </a>
                    ' . $full_status . '
                ';
            } else {
                $status = '
                    <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-dot-circle-o text-dark"></i>
                        <span class="statuss">' . $record->status . '</span>
                    </a>
                    ' . $full_status . '
                ';
            }
            $edit_tag = '';
            $status_tag = '';
            $password_tag = '';

            if(in_array('edit_client', $visibility) || empty($parent_id)){
                $edit_tag = '<a title="Edit" href="' . route("client/edit", ['id' => $record->id]) . '" class="dropdown-item userUpdate" data-id="' . $record->id . '">
                                    <i class="fa fa-pencil m-r-5"></i> Edit
                                </a>';
            }

            if(in_array('update_client_status', $visibility) || empty($parent_id)){
                $status_tag = '<a class="dropdown-item status-change" data-url="' . route("update-client-status", ['id' => $record->id]) . '" title="'  .           (($record->status == 'Active') ? 'Mark as Inactive' : 'Mark as Active') . '">Mark as  '  . (($record->status == 'Active') ? '<i class="fa-solid fa-user-xmark"></i>' : '<i class="fa-solid fa-user-check"></i>') . '
                            </a>';
            }

            if(in_array('change_client_password', $visibility) || empty($parent_id)){
                $password_tag = '<a class="dropdown-item change_password" data-url="" title="Reset Password" data-user_id= "'.$record->id.'"><i class="fa-solid fa-key"></i>
                            </a>';
            }
        
            if(in_array('show_admin_client_users', $visibility) || empty($parent_id)){
                $all_client_users = '<a href="' . route("listing_admin_client_users", ['client_id' => $record->id]) . '" class="dropdown-item" title="All Users">All Users
                            </a>';
            }else{
                $all_client_users = '<span class="text-danger">*No Permit</span>';
            }

            if(!in_array('edit_client', $visibility) && !in_array('edit_client', $visibility) && in_array('change_client_password', $visibility)){
                $edit_tag = '<span class="text-danger">*No Permit</span>';
            }

            $data_arr[] = [
                "no"           => '<span class="id" data-id = ' . $record->id . '>' . $start + ($key + 1) . '</span>',
                "name"         => $record->name,
                // "first_name"         => $record->first_name ?? '-',
                // "last_name"         => $record->last_name ?? '-',
                "email"      => '<span class="user_id">' . $record->email . '</span>',
                "phone_number"        => '<span class="email">' . $record->phone_number . '</span>',
                "cell_number"        => '<span class="email">' . $record->cell_number . '</span>',
                "location"     => '<span class="position">' . $record->location . '</span>',
                "join_date"     => '<span class="position">' . date('m/d/Y', strtotime($record->join_date)) . '</span>',
                // "status"     => '<a href="' . route("update-client-status", ['id' => $record->id]) . '" class="changeStatus"><span class="position">' . $record->status . '</span></a>',
                "status"     => '<span class="position" style="color:  ' .(($record->status == 'Active') ? '#1eb53a' : (($record->status == 'Inactive') ? '#fb0303' : '#ffa500')) . '">' . $record->status . '</span>',
                "users"     => $all_client_users,
                // "status"     => (($record->status == "Active") || ($record->status == "Inactive") ? '<a  href="' . route("update-client-status", ['id' => $record->id]) . '" data-id="' . $record->id . '" title="'  . (($record->status == 'Active') ? 'Mark as Inactive' : 'Mark as Active') . '" style="color:  ' .(($record->status == 'Active') ? '#1eb53a' : (($record->status == 'Inactive') ? '#fb0303' : '#ffa500')) . '">' . $record->status . '</a>' : '<a style="color:  ' .(($record->status == 'Active') ? '#1eb53a' : (($record->status == 'Inactive') ? '#fb0303' : '#ffa500')) . '">' . $record->status . '</a>'),
                "action"       =>
                '
                <td>
                    <div class="dropdown dropdown-action">
                        <a class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                            <i class="material-icons">more_vert</i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            '.$edit_tag.''.$status_tag.''. $password_tag .'
                        </div>
                    </div>
                </td>
                ',
            ];
        }
        // <a href="' . route("update-client-status", ['id' => $record->id]) . '" class="dropdown-item">' . ($record->status == 'Active') ? 'Inactive' : '' . '</a>
        $response = [
            "draw"                 => intval($draw),
            "iTotalRecords"        => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData"               => $data_arr
        ];
        return response()->json($response);
    }

    public function edit_clientform($id)
    {
        $user_id = $id;
        $client = DB::table('users')
            ->select('users.id', 'users.name', 'users.email', 'users.phone_number', 'users.cell_number', 'users.join_date', 'users.status', 'users.date_of_birth', 'users.gender', 'clients.*')
            ->join('clients', 'clients.user_id', '=', 'users.id')
            ->where(['users.id' => $user_id, 'users.role_id' => 2, 'users.is_deleted' => 0])->first();

        return view('client.edit_clientform', compact('client'));
    }

    public function update_clientform(Request $request, $id)
    {
        $getDate = new \DateTime($request->date);
        $date = $getDate->format('d-m-Y');

        $getDateOfBirth = new \DateTime($request->date_of_birth);
        $dateofbirth = $getDateOfBirth->format('d-m-Y');

        $allowedfileExtension = ['jpg', 'png', 'jpeg'];

        if ($request->hasFile('client_avatar')) {
            $image = $request->file('client_avatar');
            $profile = time() . '.' . $image->getClientOriginalExtension();
            $extension = $image->getClientOriginalExtension();
            $check = in_array($extension, $allowedfileExtension);
            if ($check) {
                $image->move(public_path('images/client_profile'), $profile);
                $ProfileImagePath = "images/client_profile/$profile";
            }
        }

        $user = User::where('id', $id)->first();

        $user->name = $request->client_name ?? NULL;
        $user->phone_number = $request->contact ?? NULL;
        $user->cell_number = $request->contact2 ?? NULL;
        $user->join_date = $date ?? NULL;
        $user->avatar = $ProfileImagePath ?? $user->avatar ?? NULL;
        $user->gender = $request->gender ?? NULL;
        $user->date_of_birth = $dateofbirth ?? NULL;

        if (!$user->update()) {
            Toastr::error('Something went wrong, please try again', 'Error');
            return redirect()->back();
        } else {

            $client = Client::where('user_id', $id)->first();

            $client->licence_no = $request->licence_no ?? NULL;
            $client->client_registration_no = $request->client_registration_no ?? NULL;
            $client->taxation_id = $request->taxation_id ?? NULL;
            $client->contractual_agreements_no = $request->contractual_agreements_no ?? NULL;
            $client->location = $request->location ?? NULL;
            $client->professional_certifications = $request->professional_certifications ?? NULL;
            $client->healthcare_registration_no = $request->healthcare_registration_no ?? NULL;
            $client->facility_certifications_no = $request->facility_certifications_no ?? NULL;
            $client->radiation_safety_licenses = $request->radiation_safety_licenses ?? NULL;
            $client->week_begin_day = $request->week_begin_day ?? NULL;
            $client->week_begin_time = $request->week_begin_time ?? NULL;
            $client->week_end_day = $request->week_end_day ?? NULL;
            $client->week_end_time = $request->week_end_time ?? NULL;
            $client->weekend_begin_day = $request->weekend_begin_day ?? NULL;
            $client->weekend_begin_time = $request->weekend_begin_time ?? NULL;
            $client->weekend_end_day = $request->weekend_end_day ?? NULL;
            $client->weekend_end_time = $request->weekend_end_time ?? NULL;
            $client->overtime_pay = $request->overtime_pay ?? NULL;
            $client->overtime_bill = $request->overtime_bill ?? NULL;
            $client->holiday_pay = $request->holiday_pay ?? NULL;
            $client->holiday_bill = $request->holiday_bill ?? NULL;
            $client->stat_pay = $request->stat_pay ?? NULL;
            $client->stat_bill = $request->stat_bill ?? NULL;
            $client->bonus_pay = $request->bonus_pay ?? NULL;
            $client->bonus_bill = $request->bonus_bill ?? NULL;
            $client->lunch_time = $request->lunch_time ?? NULL;
            $client->cancellation_hour = $request->cancellation_hour ?? NULL;
            $client->cancellation_rate = $request->cancellation_rate ?? NULL;

            if ($client->update()) {
                $activityMsg = "user has updated $user->name";
                $data = ['user' => $user, 'client' => $client];
                $activity = new ActivityLog();
                $activity->activityLogs(Auth::user()->id, $activityMsg, $data, true);

                Toastr::success('Client updated successfully', 'Success');
                return redirect()->route('clientManagement');
            } else {
                Toastr::error('Something went wrong, please try again', 'Error');
                return redirect()->back();
            }
        }
    }

    public function delete(Request $request)
    {
        $user_id = $request->user_id;
        $user = DB::table('users')->where('id', $user_id)->update(['is_deleted' => 1]);
        if ($user) {
            $activityMsg = "user has deleted $user->name";
            $activity = new ActivityLog();
            $activity->activityLogs(Auth::user()->id, $activityMsg, $user, true);

            Toastr::success('Client deleted successfully', 'Success');
            return redirect()->back();
        } else {
            Toastr::error('Something went wrong, please try again', 'Error');
            return redirect()->back();
        }
    }

    public function mangeClientStatus(Request $request, $id)
    {

        if (isset($id)) {
            $user = User::where('id', $id)->first();

            if ($user->status == 'Active') {
                // $user->is_deleted = 1;
                $user->status = 'Inactive';
            } else {
                // $user->is_deleted = 0;
                $user->status = 'Active';
            }

            if ($user->update()) {
                $activityMsg = "user has set status of $user->name to $user->status";
                $activity = new ActivityLog();
                $activity->activityLogs(Auth::user()->id, $activityMsg, $user, true);
                // Toastr::success('Client status updated', 'Success');
                // return redirect()->route('clientManagement');
                return response()->json(['status'=>1, 'message'=>'Client status updated']);
            }
        } else {
            // Toastr::error('Please, Try Again :)', 'error');
            // return redirect()->route('clientManagement');
            return response()->json(['status'=>0, 'message'=>'Please, Try Again :)']);

        }
    }


    // swagger api
    
    public function companyClient(){
        $url = "https://api-training.tn-networks.com/Training/Client";
        
        $curl = curl_init();
        curl_setopt_array($curl,[
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if($err){
            return response()->json(['error' => 'cURL Error: ' . $err],500);
        }else{
            $data = json_decode($response, true);
            return view('client.api_client_listing')->with(['clients' => $data]);
        }
    }

    public function companyClientCreate_form(){
        return view('client.api_client_create');
    }

    public function companyClient_save(Request $request){
        $data = [
            "ClientID" => 0,
            "Code"     => $request->Code ?? "",
            "Name"     => $request->Name ?? "",
            "ClientStatusID" => 0,
            "City"     => $request->City ?? "",
            "ClientAddedDate" => $request->ClientAddedDate ?? "",
            "ClientStatus" => [
                "ClientStatusId" => 0,
                "Code"           => "A",
                "Description"    => "Active",
                "Active"         => true
            ]
        ];

        $jsonData = json_encode($data);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api-training.tn-networks.com/training/Client");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($jsonData)
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        $response = curl_exec($ch);

        if ($response === false) {
            Toastr::error('Something went wrong, please try again', 'Error');
            return redirect()->back();
        } else {
            Toastr::success('Client created successfully', 'Success');
            return redirect()->route('company/client');
        }

        curl_close($ch);
    }

    public function companyClient_edit($id)
    {
        $client_id = $id;
        $url = "https://api-training.tn-networks.com/training/Client/$client_id";
        
        $curl = curl_init();
        curl_setopt_array($curl,[
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $client = json_decode($response, true);
        return view('client.api_client_edit', compact('client'));
    }

    public function companyClient_update(Request $request, $id){
        $data = [
            "ClientID" => $id,
            "Code"     => $request->Code ?? "",
            "Name"     => $request->Name ?? "",
            "ClientStatusID" => $request->ClientStatusID ?? "",
            "City"     => $request->City ?? "",
            "ClientAddedDate" => $request->ClientAddedDate ?? "",
            "ClientStatus" => [
                "ClientStatusId" => $request->ClientStatusID ?? "",
                "Code"           => $request->statusCode ?? "",
                "Description"    => $request->statusDescription ?? "",
                "Active"         => true
            ]
        ];

        $jsonData = json_encode($data);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api-training.tn-networks.com/training/Client");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($jsonData)
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        $response = curl_exec($ch);

        if ($response === false) {
            Toastr::error('Something went wrong, please try again', 'Error');
            return redirect()->back();
        } else {
            Toastr::success('Client updated successfully', 'Success');
            return redirect()->route('company/client');
        }

        curl_close($ch);
    }

    public function companyClientDelete(Request $request)
    {
        $client_id = $request->client_id ?? "";

        $url = "https://api-training.tn-networks.com/Training/Client/{$client_id}";
        
        $curl = curl_init();
        curl_setopt_array($curl,[
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if($err){
            Toastr::error('Something went wrong, please try again', 'Error');
            return redirect()->back();
            
            return response()->json(['error' => 'cURL Error: ' . $err],500);
        }else{
            $data = json_decode($response, true);
            Toastr::success('Client deleted successfully', 'Success');
            return redirect()->back();
        }
    }

    public function companyClientInactive($client_id){
        $url = "https://api-training.tn-networks.com/Training/Client/MarkAsInactive/$client_id";
        
        $curl = curl_init();
        curl_setopt_array($curl,[
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
            ],
        ]);

        curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if($err){
            // Toastr::error('Something went wrong, please try again', 'Error');
            return response()->json(['status'=>0, 'message'=>'Please, Try Again :)']);
            // return redirect()->back();
            
            // return response()->json(['error' => 'cURL Error: ' . $err],500);
        }else{
            // Toastr::success('Client status updated', 'Success');
            return response()->json(['status'=>1, 'message'=>'Client status updated']);
            // return redirect()->back();
        }
    }
}
