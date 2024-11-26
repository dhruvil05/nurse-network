<?php



namespace App\Http\Controllers;



use Illuminate\Http\Request;

use Brian2694\Toastr\Facades\Toastr;

use App\Models\LeavesAdmin;

use App\Models\Shift;

use DB;

use DateTime;

use Illuminate\Support\Facades\Session;

use Carbon\Carbon;

use Mail;

use Illuminate\Support\Facades\Auth;

use App\Models\ActivityLog;

use App\Traits\SendMail;

class LeavesController extends Controller

{
    use sendMail;
    /** leaves page */
    public $mail_status = 0;

    public function leaves()

    {

        $leaves = DB::table('leaves_admins')->join('users', 'users.user_id', 'leaves_admins.user_id')->select('leaves_admins.*', 'users.position', 'users.name', 'users.avatar')->get();

        return view('employees.leaves', compact('leaves'));
    }



    /** save record */

    public function saveRecord(Request $request)

    {

        $request->validate([

            'leave_type'   => 'required|string|max:255',

            'from_date'    => 'required|string|max:255',

            'to_date'      => 'required|string|max:255',

            'leave_reason' => 'required|string|max:255',

        ]);



        DB::beginTransaction();

        try {



            $from_date = new DateTime($request->from_date);

            $to_date = new DateTime($request->to_date);

            $day     = $from_date->diff($to_date);

            $days    = $day->d;



            $leaves = new LeavesAdmin;

            $leaves->user_id        = $request->user_id;

            $leaves->leave_type    = $request->leave_type;

            $leaves->from_date     = $request->from_date;

            $leaves->to_date       = $request->to_date;

            $leaves->day           = $days;

            $leaves->leave_reason  = $request->leave_reason;

            $leaves->save();



            DB::commit();

            Toastr::success('Create new Leaves successfully :)', 'Success');

            return redirect()->back();
        } catch (\Exception $e) {

            DB::rollback();

            Toastr::error('Add Leaves fail :)', 'Error');

            return redirect()->back();
        }
    }



    /** edit record */

    public function editRecordLeave(Request $request)

    {

        DB::beginTransaction();

        try {



            $from_date = new DateTime($request->from_date);

            $to_date = new DateTime($request->to_date);

            $day     = $from_date->diff($to_date);

            $days    = $day->d;



            $update = [

                'id'           => $request->id,

                'leave_type'   => $request->leave_type,

                'from_date'    => $request->from_date,

                'to_date'      => $request->to_date,

                'day'          => $days,

                'leave_reason' => $request->leave_reason,

            ];



            LeavesAdmin::where('id', $request->id)->update($update);

            DB::commit();

            Toastr::success('Updated Leaves successfully :)', 'Success');

            return redirect()->back();
        } catch (\Exception $e) {

            DB::rollback();

            Toastr::error('Update Leaves fail :)', 'Error');

            return redirect()->back();
        }
    }



    /** delete record */

    public function deleteLeave(Request $request)

    {

        try {



            LeavesAdmin::destroy($request->id);

            Toastr::success('Leaves admin deleted successfully :)', 'Success');

            return redirect()->back();
        } catch (\Exception $e) {



            DB::rollback();

            Toastr::error('Leaves admin delete fail :)', 'Error');

            return redirect()->back();
        }
    }



    /** leaveSettings page */

    public function leaveSettings()

    {

        return view('employees.leavesettings');
    }



    /** attendance admin */

    public function attendanceIndex()

    {

        return view('employees.attendance');
    }



    /** attendance employee */

    public function AttendanceEmployee()

    {

        return view('employees.attendanceemployee');
    }



    /** leaves Employee */

    public function leavesEmployee()

    {

        return view('employees.leavesemployee');
    }



    /** shift scheduling */

    public function shiftScheduLing(Request $request)

    {

        $client_id = Session::get('client_id');

        $schedule_shift_data = DB::select("select ssd.*, np.position_name, n.location, u.name 

                                           from scheduled_shift_data ssd, nurses_position np, shifts s, nurses n, users u 

                                           where ssd.position_id = np.id AND 

                                                 ssd.shift_id = s.id  AND 

                                                 ssd.nurse_id = n.id AND 

                                                 n.user_id = u.id AND

                                                 ssd.client_id = '$client_id' AND 

                                                 ssd.is_deleted = 0 ");



        return view('employees.shiftscheduling', compact('schedule_shift_data'));

        // return view('employees.shiftscheduling');

    }

    public function shiftScheduLingManage(Request $request)

    {

        $client_id = Session::get('client_id');

        $nurse_id = Auth::user()->id;

        if (Auth::user()->role_id == 3) {
            // $schedule_shift_data = DB::select("select c.location, u.name, np.position_name, u.phone_number, u.avatar, ssd.* 

            //                                    from scheduled_shift_data ssd 

            //                                    LEFT JOIN clients c ON c.id = ssd.client_id

            //                                    LEFT JOIN nurses n ON n.id = ssd.nurse_id 

            //                                    LEFT JOIN users u ON u.id = n.user_id 

            //                                    LEFT JOIN nurses_position np ON np.id = ssd.position_id 

            //                                    where u.id = '$nurse_id' AND ssd.is_deleted = 0 AND ssd.status = 2

            //                                    ORDER BY ssd.id DESC ");

            $schedule_shift_data = DB::select("select u.name, np.position_name, u.phone_number, u.avatar, ssd.* 

                                            from scheduled_shift_data ssd 
                                            
                                            LEFT JOIN nurses n ON n.id = ssd.nurse_id 

                                            LEFT JOIN users u ON u.id = n.user_id 

                                            LEFT JOIN nurses_position np ON np.id = ssd.position_id 

                                            where u.id = '$nurse_id' AND ssd.is_deleted = 0 AND ssd.status = 2

                                            ORDER BY ssd.id DESC ");
        } else {
            // $schedule_shift_data = DB::select("select  n.location, u.name, np.position_name, u.phone_number, u.avatar, ssd.*

            //                               from scheduled_shift_data ssd 

            //                               LEFT JOIN clients c ON c.id = ssd.client_id 

            //                               LEFT JOIN users u ON u.id = c.user_id 

            //                               LEFT JOIN nurses n ON n.id = ssd.nurse_id 

            //                               LEFT JOIN nurses_position np ON np.id = ssd.position_id

            //                               where ssd.client_id = '$client_id' AND ssd.is_deleted = 0 AND (ssd.status = 2)

            //                               ORDER BY ssd.id DESC ");

            $schedule_shift_data = DB::select("select  n.location, u.name, np.position_name, u.phone_number, u.avatar, ssd.*

                                            from scheduled_shift_data ssd 

                                            LEFT JOIN nurses n ON n.id = ssd.nurse_id 

                                            LEFT JOIN users u ON u.id = n.user_id 

                                            LEFT JOIN nurses_position np ON np.id = ssd.position_id

                                            where ssd.client_id = '$client_id' AND ssd.is_deleted = 0 AND (ssd.status = 2)

                                            ORDER BY ssd.id DESC ");
        }


        return view('employees.shiftScheduLingManage', compact('schedule_shift_data'));
    }

    public function cancel_nurse_request(Request $request)

    {
        $client_id = Session::get('client_id');

        $ssd_id = $request->get('ssd_id') ? $request->get('ssd_id') : '';

        $ssd_date = $request->get('ssd_date') ? $request->get('ssd_date') : '';

        $reason = $request->get('reason') ? $request->get('reason') : '';

        $date = date('Y-m-d H:i:s');

        $update = DB::update("UPDATE scheduled_shift_data set cancel_reason='$reason', cancel_by = '$client_id', status='4' , modified_date='$date' where id= '$ssd_id' ");

        $email = Auth::user()->email;



        if ($update) {

            $activityMsg = "has cancelled shift for $ssd_date";

            $activity = new ActivityLog();

            $activity->activityLogs(Auth::user()->id, $activityMsg, null, true);

            $cancel_data = [
                'mail_status' => 3,
                'shift_id' => $ssd_id
            ];

            $this->handleMailing($cancel_data);


            // $data = array('text'=> $activityMsg,'email' => $email,'reason' => $reason);



            // Mail::send('mail.cancel-request', $data, function ($message) use ($data) {

            //     $message->from(env('MAIL_FROM_ADDRESS'), 'Total Nurses Network');

            //     $message->to($data['email']);

            //     /** input your email to send */

            //     $message->subject('Cancel Shift');

            // });



            // Session::flash('alert', ['success', 'Nurse cancelled Successfully.']);
            Toastr::success('Nurse cancelled Successfully.', 'Success');

            return redirect()->back();
        }
    }

    public function confirm_nurse_request(Request $request)

    {

        $client_id = Session::get('client_id');

        $ssd_id = $request->get('ssd_id') ? $request->get('ssd_id') : '';

        $date = date('Y-m-d H:i:s');

        $update = DB::update("UPDATE scheduled_shift_data set status='1', confirm_by = '$client_id', modified_date='$date' where id= '$ssd_id' ");





        if ($update) {

            $shift_data = DB::table('scheduled_shift_data')->where('id', $ssd_id)->get()->first();

            $confirm_data = [
                'mail_status' => 5,
                'shift_id' => $ssd_id,
            ];

            $this->handleMailing($confirm_data);

            $activityMsg = "has confirmed shift for $shift_data->shift_date";

            $activity = new ActivityLog();

            $activity->activityLogs(Auth::user()->id, $activityMsg, null, true);



            $response['status'] = 1;

            $response['msg'] = 'Nurse confirmed Successfully.';
        } else {

            $response['status'] = 0;

            $response['msg'] = 'Something went wrong! please try again.';
        }



        echo json_encode($response);

        die;
    }

    public function request_late_call(Request $request)

    {
        $client_id = Session::get('client_id');

        $position_id = $request->get('nurse_position1') ? $request->get('nurse_position1') : '';

        $shift_type = $request->get('shift_type') ? $request->get('shift_type') : '';

        $arrive_time = $request->get('arrive_time') ? $request->get('arrive_time') : '';

        $shift_date = $request->get('shift_date') ? $request->get('shift_date') : '';

        $no_of_nurses = $request->get('no_of_nurses') ? $request->get('no_of_nurses') : '';

        $pay = !empty($request->get('pay')) && is_array($request->get('pay')) ? implode(',', $request->get('pay')) : '';



        $date = date('Y-m-d H:i:s');

        $update = DB::update("INSERT INTO shift_late_call set stat_pay = '$pay', client_id = '$client_id', arrival_time = '$arrive_time', shift_date = '$shift_date', `status` = 0, position_id = $position_id, shift_type = '$shift_type', no_of_nurses = '$no_of_nurses', created_on='$date'");



        if ($update) {
            $latecall_data = [
                'mail_status' => 6,
                'client_id' => $client_id,
                'shift_date' => $shift_date,
                'shift_type' => $shift_type,
                'position_id' => $position_id,
                'arrival_time' => $arrive_time,
                'no_of_nurses' => $no_of_nurses,
                'pay' => $pay
            ];

            $this->handleMailing($latecall_data);

            $activityMsg = "has requested late call for $shift_date";

            $activity = new ActivityLog();

            $activity->activityLogs(Auth::user()->id, $activityMsg, $update, true);



            // Session::flash('alert', ['success', 'Late call requested Successfully.']);
            Toastr::success('Late call requested Successfully :)', 'Success');

            return redirect()->back();
        } else {

            // Session::flash('alert', ['error', 'Something went wrong.Please try again.']);
            Toastr::error('Something went wrong.Please try again', 'Error');

            return redirect()->back();
        }
    }

    public function late_call_list(Request $request)

    {
        $currentDate = Carbon::now()->toDateString();
        DB::table('shift_late_call')->where('shift_date', '<', $currentDate)->where('status', '=', 0)->update(['status' => 2]);
        
        $client_id = Session::get('client_id');
        $startDate = $request->get('startDate');
        $endDate = $request->get('endDate');
        $status = $request->get('status');

        if (Auth::user()->role_id == 1) {
            $late_call_data = DB::table('shift_late_call');
            if (!empty($startDate)) {
                $late_call_data->where('shift_date', '>=', $startDate);
            }
            if (!empty($endDate)) {
                $late_call_data->where('shift_date', '<=', $endDate);
            }
            if (!is_null($status)) {
                $status_filter = explode('|', $status);
                foreach ($status_filter as $key => $link) {
                    if ($link == '' && $link !== 0) {
                        unset($status_filter[$key]);
                    }
                }
                $late_call_data->whereIn('status', $status_filter);
            }
            $late_call_data = $late_call_data->get();
        } else {
            $check_data = DB::table('client_users')->where('user_id', $client_id)->get()->toArray();
            $arr1 = [];
            if (count($check_data) == 0) {
                array_push($arr1, $client_id);

                $client_users = DB::table('client_users')->where('client_id', $client_id)->get(['user_id'])->toArray();
                $arr2 = [];
                foreach ($client_users as $value) {
                    array_push($arr2, $value->user_id);
                }
                $arr3 = array_merge($arr1, $arr2);
                $late_call_data = DB::table('shift_late_call');
                $late_call_data->whereIn('client_id', $arr3);
                if (!empty($startDate)) {
                    $late_call_data->where('shift_date', '>=', $startDate);
                }
                if (!empty($endDate)) {
                    $late_call_data->where('shift_date', '<=', $endDate);
                }
                if (!is_null($status)) {
                    $status_filter = explode('|', $status);
                    foreach ($status_filter as $key => $link) {
                        if ($link == '' && $link !== 0) {
                            unset($status_filter[$key]);
                        }
                    }
                    $late_call_data->whereIn('status', $status_filter);
                }
                $late_call_data = $late_call_data->get();
            } else {
                $late_call_data = DB::table('shift_late_call');
                $late_call_data->where('client_id', $client_id);
                if (!empty($startDate)) {
                    $late_call_data->where('shift_date', '>=', $startDate);
                }
                if (!empty($endDate)) {
                    $late_call_data->where('shift_date', '<=', $endDate);
                }
                if (!is_null($status)) {
                    $status_filter = explode('|', $status);
                    foreach ($status_filter as $key => $link) {
                        if ($link == '' && $link !== 0) {
                            unset($status_filter[$key]);
                        }
                    }
                    $late_call_data->whereIn('status', $status_filter);
                }
                $late_call_data = $late_call_data->get();
            }
        }

        // $status = !empty($request->get('status')) ? explode('|', $request->get('status')) : '';
        // if (!empty($status)) {
        // array_filter($status,'strlen');
        //     $status_filter = implode("','", $status);
        //     $status_filter = str_replace("|", "','", $_GET['status']);
        //     $late_call_data = DB::select("SELECT * FROM shift_late_call WHERE `status` IN ('".$status_filter."')");
        // } else {
        //     $late_call_data = DB::select("SELECT * FROM shift_late_call");
        // }

        return view('employees.latecall', compact('late_call_data'));
    }

    public function shiftScheduLingClient(Request $request)

    {

        $client_id = Session::get('client_id');

        $schedule_shift_data = DB::select("select ssd.*, np.position_name, n.location, u.name 

                                           from scheduled_shift_data ssd, nurses_position np, shifts s, nurses n, users u 

                                           where ssd.position_id = np.id AND 

                                                 ssd.shift_id = s.id  AND 

                                                 ssd.nurse_id = n.id AND 

                                                 n.user_id = u.id AND

                                                 ssd.client_id = '$client_id' AND 

                                                 ssd.is_deleted = 0 ");



        return view('employees.shiftScheduLingClient', compact('schedule_shift_data'));
    }





    public function schedule_request_create(Request $request)

    {



        return view('employees.schedule_request_form');
    }



    public function add_client_nurse_request(Request $request)

    {



        $client_id = Session::get('client_id');

        $shift_dates = $request->get('shift_date') ? $request->get('shift_date') : '';

        $shift_types = $request->get('shift_type') ? $request->get('shift_type') : '';

        $nurse_positions = $request->get('nurse_position') ? $request->get('nurse_position') : '';

        $no_of_nurses = $request->get('no_of_nurse') ? $request->get('no_of_nurse') : '';



        $date = date('Y-m-d H:i:s');

        $count = count($shift_dates) - 1;



        foreach (range(0, $count) as $i) {

            $shift_date =  $shift_dates[$i];

            $shift_type = $shift_types[$i];

            $nurse_position = $nurse_positions[$i];

            $no_of_nurse = $no_of_nurses[$i];



            $check = DB::select("select * from client_nurse_request where client_id = '$client_id' AND shift_date = '$shift_date' AND shift_type = '$shift_type' AND nurse_position = '$nurse_position' ");

            if ($check) {

                $activityMsg = "user has updated shift request for $shift_date";

                $id = $check[0]->id;

                $update = DB::update("UPDATE client_nurse_request set no_of_nurse='$no_of_nurse', updated_at='$date' where id= '$id' ");
            } else {
                $activityMsg = "user has added shift request for $no_of_nurse nurses for $date";

                $update = DB::insert("INSERT INTO client_nurse_request (client_id, shift_date, shift_type, nurse_position, no_of_nurse, created_at)

                    VALUES ('$client_id','$shift_date','$shift_type','$nurse_position','$no_of_nurse','$date')");
            }
        }



        if ($update) {

            $activity = new ActivityLog();
            $activity->activityLogs(Auth::user()->id, $activityMsg, $update, true);

            // $client = DB::table('users')->where('id', $client_id)->get();

            // $mail =  $this->sendMail('mail.shift_schedule', ['client_name' => $client->name, 'no_of_nurses' => $no_of_nurse], 'Shift Schedule', ['test34@yopmail.com']);

            // if(!$mail){
            //     \DB::rollback();
            //     Toastr::error('Something went wrong, try again', 'Error');
            //     return redirect()->route('form/shiftscheduling/client');
            // }

            // Session::flash('alert', ['success', 'Shift Request added Successfully.']);
            Toastr::success('Shift Request added Successfully :)', 'Success');

            return redirect()->route('form/shiftscheduling/client');
        } else {

            // Session::flash('alert', ['error', 'Something went wrong.Please try again.']);
            Toastr::error('Something went wrong.Please try again', 'Error');
            return redirect()->route('form/shiftscheduling/client');
        }
    }



    public function edit_client_nurse_request(Request $request)

    {
        // dd($request);
        $request->validate([

            'nurse_position'      => 'required|string|max:255',

        ]);



        $client_id = Session::get('client_id');

        $shift_date = $request->get('shift_date') ? $request->get('shift_date') : '';

        $shift_type = $request->get('shift_type') ? $request->get('shift_type') : '';

        $nurse_position = $request->get('nurse_position') ? $request->get('nurse_position') : '';

        $no_of_nurse = $request->get('no_of_nurse') ? $request->get('no_of_nurse') : '';

        $cancel_no_of_nurse = $request->get('cancel_no_of_nurse') ? $request->get('cancel_no_of_nurse') : '';



        $date = date('Y-m-d H:i:s');



        $check = DB::select("select * from client_nurse_request where client_id = '$client_id' AND shift_date = '$shift_date' AND shift_type = '$shift_type' AND nurse_position = '$nurse_position' ");
        
        
        
        if ($check) {
            
            
            $activityMsg = "user has updated shift request for $shift_date";
            
            $activity = new ActivityLog();
            
            $activity->activityLogs(Auth::user()->id, $activityMsg, $check, true);
            
            
            
            $id = $check[0]->id;
            
            $cancel_nurse = $check[0]->cancel_no_of_nurse;
            
            if($no_of_nurse !== 0){
                $current_no_of_nurse = $check[0]->no_of_nurse + (int)$no_of_nurse;
            }
            // dd($current_no_of_nurse);
            // $current_open_shift = (int)$current_no_of_nurse - (int)$cancel_nurse;
            
            // $new_open_shift = !empty($current_open_shift) ? (int)$current_open_shift + (int)$no_of_nurse : (int)$no_of_nurse;
            
            $new_cancel_nurse = !empty($cancel_nurse) ? (int)$cancel_nurse + (int)$cancel_no_of_nurse : (int)$cancel_no_of_nurse;
            // dd($new_cancel_nurse);



            // print_r($new_cancel_nurse);

            // die;

            if(!empty($no_of_nurse)){
                $update = DB::update("UPDATE client_nurse_request set no_of_nurse='$current_no_of_nurse', updated_at='$date' where id= '$id' ");
            }else{
                $update = DB::update("UPDATE client_nurse_request set cancel_no_of_nurse = '$new_cancel_nurse', updated_at='$date' where id= '$id' ");
            }

            $this->mail_status = 2;
        } else {
            $this->mail_status = 1;

            $update = DB::insert("INSERT INTO client_nurse_request (client_id, shift_date, shift_type, nurse_position, no_of_nurse, created_at) VALUES ('$client_id','$shift_date','$shift_type','$nurse_position','$no_of_nurse','$date')");
        }





        $params = [];

        if ($request->get('f_date')) {

            $params['date'] = $request->get('f_date');
        }

        if ($request->get('f_filter')) {

            $params['filter'] = $request->get('f_filter');
        }



        if ($update) {

            $request_data = [
                'mail_status' => $this->mail_status,
                'shift_date' => $shift_date,
                'client_id' => $client_id,
                'position' => $nurse_position,
                'no_of_nurse' => $no_of_nurse ?? null,
                'no_of_cancel_nurse' => $new_cancel_nurse ?? null,
            ];

            $this->handleMailing($request_data);

            $activityMsg = "user has added shift request for $no_of_nurse for $date";

            $activity = new ActivityLog();

            $activity->activityLogs(Auth::user()->id, $activityMsg, $update, true);



            // Session::flash('alert', ['success', 'Shift Request added Successfully.']);
            Toastr::success('Shift Request added Successfully :)', 'Success');

            if (!empty($params)) {

                return redirect()->route('form/shiftscheduling/client', $params);
            } else {

                return redirect()->route('form/shiftscheduling/client');
            }
        } else {
            // Session::flash('alert', ['error', 'Something went wrong.Please try again.']);
            Toastr::error('Something went wrong.Please try again', 'Error');

            if (!empty($params)) {

                return redirect()->route('form/shiftscheduling/client', $params);
            } else {

                return redirect()->route('form/shiftscheduling/client');
            }
        }
    }


    public function shiftScheduLingNurse(Request $request)

    {

        $client_id = Session::get('client_id');

        $schedule_shift_data = DB::select("select ssd.*, np.position_name, c.location ,u.name 

                                           from scheduled_shift_data ssd, nurses_position np, shifts s, nurses n, users u, clients c 

                                           where ssd.position_id = np.id AND 

                                                 ssd.shift_id = s.id  AND 

                                                 ssd.client_id = c.id AND

                                                 c.user_id = u.id AND

                                                 ssd.nurse_id = '$client_id' AND 

                                                 ssd.is_deleted = 0 ");

        return view('employees.shiftScheduLingNurse', compact('schedule_shift_data'));

        // return view('employees.shiftscheduling');

    }



    /** shiftList */

    public function shiftList()

    {

        $client_id = Session::get('client_id');

        // $shifts = Shift::where('is_deleted', 0)->where('client_id', $client_id)->get();

        $shifts = DB::select("select s.*, ns.position_name from shifts s, nurses_position ns where s.nurse_position = ns.id AND s.client_id = '$client_id' AND s.is_deleted = 0 ");

        // $nurse_positions = DB::table('nurses_position')->where('client_id', $client_id)->where('is_delete', 0)->get(['id', 'position_name']);

        $nurse_positions = DB::table('nurses_position')->where('is_delete', 0)->get(['id', 'position_name']);

        return view('employees.shiftlist')->with(['shifts' => $shifts, 'nurse_positions' => $nurse_positions ?? null]);
    }



    public function getNurseData(Request $request)

    {

        $client_id = Session::get('client_id');

        $position = $request->position;

        $shift_id = $request->shift;

        $shift_date = $request->date;

        $nurseData = DB::select("select u.name, u.email, u.phone_number,u.avatar, n.id from nurses n 

                                    LEFT JOIN users u ON u.id = n.user_id 

                                    LEFT JOIN nurses_position np ON n.position_id = np.id 

                                    LEFT JOIN scheduled_shift_data ssd ON n.id = ssd.nurse_id AND ssd.is_deleted = 0 AND ssd.shift_date = '$shift_date' AND ssd.shift_id = '$shift_id'

                                where np.is_delete = 0 AND u.is_deleted = 0 AND n.position_id = '$position' AND (CASE WHEN ssd.id > 0 THEN NULL ELSE 1=1 END) ");

        return $nurseData;
    }



    public function scheduleShift(Request $request)

    {

        $client_id = Session::get('client_id');

        $nurseids = $request->get('nurseid') ? $request->get('nurseid') : [];

        $late_call_id = $request->get('late_call_id') ? $request->get('late_call_id') : '';

        $count = count($nurseids) - 1;
        if ($count < 0) {
            Toastr::error('Please select nurse :)', 'Error');
            return redirect()->back();
        }
        $client = DB::table('users')->find($client_id);

        $shift_time = DB::table('shifts')->where('client_id', $client_id)->where('nurse_position', $request->position)
            ->where('shift_type', $request->shift)->get(['start_time', 'end_time'])->first();

        foreach (range(0, $count) as $i) {

            $nurse_id =  $nurseids[$i];

            $position_id = $request->position;

            $shift_id = $request->shift;

            $shift_date = $request->date;

            $asignee_user_id = Auth::id();

            $status = 2;

            $is_deleted = 0;

            $added_date = date("Y-m-d H:i:s");

            $modified_date = date("Y-m-d H:i:s");



            DB::table('scheduled_shift_data')->insert(

                [
                    'client_id' => $client_id,

                    'position_id' => $position_id,

                    'nurse_id' => $nurse_id,

                    'shift_id' => $shift_id,

                    'shift_date' => $shift_date,

                    'asignee_user_id' => $asignee_user_id,

                    'status' => $status,

                    'is_deleted' => $is_deleted,

                    'added_date' => $added_date,

                    'modified_date' => $modified_date
                ]

            );

            $nurseData = DB::table('nurses')
                ->join('users', "users.id", '=', 'nurses.user_id')
                ->where('nurses.id', $nurse_id)
                ->get()->first();

            $assigned_data = [
                'mail_status' => 4,
                'nurse_name' => $nurseData->name,
                'nurse_email' => $nurseData->email,
                'shift_date' => $shift_date,
                'client_name' => $client->name,
                'start_shift' => $shift_time->start_time,
                'end_time' => $shift_time->end_time
            ];
            $this->handleMailing($assigned_data);
        }



        $nurseData = DB::select("select u.name, u.email, u.phone_number,u.avatar, n.id from nurses n LEFT JOIN users u ON u.id = n.user_id LEFT JOIN nurses_position np ON n.position_id = np.id where n.client_id = '$client_id' AND np.is_delete = 0 AND u.is_deleted = 0 AND n.position_id = '$position_id' ");


        $activityMsg = "user has scheduled shift for $shift_date";

        $activity = new ActivityLog();

        $activity->activityLogs(Auth::user()->id, $activityMsg, $nurseData, true);


        // $mail =  $this->sendMail('mail.shift_schedule', ['client_name' => $client->name, 'shift_date'=>$request->date, 'assigned_nurse'=>$count], 'Shift Schedule', [$client->email, 'test34@yopmail.com']);

        // if(!$mail){
        //     Toastr::error('Unable to send mail to Client', 'Error');
        //     return redirect()->route('form/shiftscheduling/client');
        // }

        Mail::send('employees.schedule-request', ['nurseData' => $nurseData], function ($message) use ($request) {

            $message->from(env('MAIL_FROM_ADDRESS'), 'TNN-Total Nurses Network');

            $message->to("schedule.request@yopmail.com");

            /** input your email to send */

            $message->subject('Schedule Request');
        });



        if (!empty($late_call_id)) {

            $late_call_data = DB::select("SELECT * FROM shift_late_call WHERE id = '$late_call_id'");

            $assigned_at = date("Y-m-d H:i:s");

            $assigned_nurses = count($nurseids) + $late_call_data[0]->assigned_nurses ?? 0;

            $status = 0;

            if ($late_call_data[0]->no_of_nurses == $assigned_nurses) {

                $status = 1;
            }

            DB::update("UPDATE shift_late_call set assigned_nurses = '$assigned_nurses', assigned_at = '$assigned_at', `status` = '$status' where id= '$late_call_id' ");
        }



        $params = [];

        if ($request->get('f_date')) {

            $params['date'] = $request->get('f_date');
        }

        if ($request->get('f_filter')) {

            $params['filter'] = $request->get('f_filter');
        }

        // return true;

        if (!empty($params)) {

            return redirect()->route('form/shiftscheduling/page', $params);
        } else {

            return redirect()->route('form/shiftscheduling/page');
        }
    }

    public function handleMailing($data = [])
    {
        // Note: Shift scheduling status for show and hide data: request = 1, update = 2, cancel = 3, assign = 4, confimed = 5, latecall = 6

        if ($data['mail_status'] == 1) {

            $shift_date = $data['shift_date'];
            $client = DB::table('users')->find($data['client_id']);
            $text = "$client->name has requested for $shift_date.";
            $nurse_position = DB::table('nurses_position')->where('id', $data['position'])->get('position_name')->first();

            $this->sendMail('mail.shift_schedule', [
                'text' => $text,
                'shift_date' => $shift_date,
                'client_data' => $client,
                'no_of_nurse' => $data['no_of_nurse'] ?? null,
                'position' => $nurse_position->position_name,
                'no_of_cancel_nurse' => $data['no_of_cancel_nurse'] ?? null,
                'update_status' => $data['mail_status'],
            ], 'Shift Schedule', 'test34@yopmail.com');
        } elseif ($data['mail_status'] == 2) {

            $shift_date = $data['shift_date'];
            $client = DB::table('users')->find($data['client_id']);
            $text = "$client->name has updated request for $shift_date.";

            $this->sendMail('mail.shift_schedule', [
                'text' => $text,
                'shift_date' => $shift_date,
                'client_data' => $client,
                'no_of_nurse' => $data['no_of_nurse'] ?? null,
                'no_of_cancel_nurse' => $data['no_of_cancel_nurse'] ?? null,
                'update_status' => $data['mail_status'],
            ], 'Shift Schedule', 'test34@yopmail.com');
        } elseif ($data['mail_status'] == 3) {

            $nurseData = DB::table('scheduled_shift_data')
                ->join('nurses', 'nurses.id', '=', 'scheduled_shift_data.nurse_id')
                ->join('users', 'users.id', '=', 'nurses.user_id')
                ->where('scheduled_shift_data.id', $data['shift_id'])
                ->get()->first();

            $shift_data = DB::table('scheduled_shift_data')->where('id', $data['shift_id'])->get()->first();
            $client = DB::table('users')->where('id', $shift_data->client_id)->get()->first();
            $nurse_position = DB::table('nurses_position')->where('id', $shift_data->position_id)->get('position_name')->first();

            $name = auth()->user()->name;
            $text = "Shift has been cancelled for $nurseData->shift_date.";

            $this->sendMail('mail.shift_schedule', [
                'text' => $text,
                'shift_date' => $nurseData->shift_date,
                'cancel_by' => $name,
                'nurse_name' => $nurseData->name,
                'position' => $nurse_position->position_name,
                'update_status' => $data['mail_status'],
            ], 'Shift Schedule', [$client->email, $nurseData->email, 'test34@yopmail.com']);
        } elseif ($data['mail_status'] == 4) {

            $nurse_name = $data['nurse_name'];
            $nurse_email = $data['nurse_email'];

            $text = "$nurse_name, you have request for shift";

            $this->sendMail('mail.nurse_shift_schedule', [
                'text' => $text,
                'shift_date' => $data['shift_date'],
                'client_name' => $data['client_name'],
                'start_shift' => $data['start_shift'],
                'end_time' => $data['end_time'],
                'update_status' => $data['mail_status'],
            ], 'Shift Schedule', [$nurse_email, 'test34@yopmail.com']);
        } elseif ($data['mail_status'] == 5) {

            $shift_data = DB::table('scheduled_shift_data')->where('id', $data['shift_id'])->get()->first();
            $client = DB::table('users')->where('id', $shift_data->client_id)->get()->first();
            $nurse_data = DB::table('nurses')->join('users', 'users.id', '=', 'nurses.user_id')->where('nurses.id', $shift_data->nurse_id)->get()->first();
            $nurse_position = DB::table('nurses_position')->where('id', $shift_data->position_id)->get('position_name')->first();
            $text = "Shift request has been confirmed by Nurse.";

            $this->sendMail('mail.shift_schedule', [
                'text' => $text,
                'shift_date' => $shift_data->shift_date,
                'nurse_name' => $nurse_data->name,
                'position' => $nurse_position->position_name,
                'update_status' => $data['mail_status'],
            ], 'Shift Schedule', [$client->email, 'test34@yopmail.com']);
        } elseif ($data['mail_status'] == 6) {

            $shift_date = $data['shift_date'];
            $client = DB::table('users')->where('id', $data['client_id'])->get()->first();
            $nurse_position = DB::table('nurses_position')->where('id', $data['position_id'])->get('position_name')->first();
            $text = "$client->name has requested late call for $shift_date";

            $this->sendMail('mail.shift_schedule', [
                'text' => $text,
                'shift_date' => $data['shift_date'],
                'shift_type' => $data['shift_type'],
                'position' => $nurse_position->position_name,
                'arrival_time' => $data['arrival_time'],
                'no_of_nurses' => $data['no_of_nurses'],
                'pay' => $data['pay'],
                'update_status' => $data['mail_status'],
            ], 'Shift Schedule', 'test34@yopmail.com');
        } else {
            return false;
        }

        return true;
    }
}
