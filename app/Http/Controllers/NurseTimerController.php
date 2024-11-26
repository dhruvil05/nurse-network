<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Nurse;
use App\Models\NurseTimer;
use App\Models\User;
use App\Models\Client;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Traits\SendMail;

class NurseTimerController extends Controller
{
    use sendMail;
    protected $nurseId;
    protected $todaysDate;
    protected $shift_client_id;
    protected $shift_type_id;

    public function clockIn(Request $request)
    {
        // Your clock-in logic here
        $this->nurseId = \Auth::user()->id;
        $this->shift_client_id = $request->shift_client_id;
        $this->shift_type_id = $request->shift_type_id;

        if($request->timer_status == 1){
            $totalTime = $this->getTotalUserTime($this->shift_client_id, $this->shift_type_id);
            // $data = NurseTimer::with('nurse')->whereHas('nurse', function($query){
            //     $query->where('nurse_id', $this->nurseId)->where('date', date('d-m-Y'));
            // })->latest()->first();

            $data = DB::table('nurse_timer')
                ->join('users', 'nurse_timer.nurse_id', '=', 'users.id')
                ->where('nurse_timer.nurse_id', $this->nurseId)
                ->where('nurse_timer.client_id', $this->shift_client_id)
                ->where('nurse_timer.shift_id', $this->shift_type_id)
                ->where('nurse_timer.date', date('d-m-Y'))
                ->latest('nurse_timer.created_at')->first();
            
            if(isset($data->timer_status)){
                $disableBtn = $this->handleDisableBtn($data);
            }

            if(session('total_time') != ''){

                return response()->json([
                    'status'=>1, 
                    'tracking_status' => $data->timer_status ?? null,
                    'disabled_check_in'=>$disableBtn['checkInBtn'] ?? false, 
                    'disabled_check_out'=>$disableBtn['checkOutBtn'] ?? true, 
                    'message'=> "Check Out to Check In", 
                    'totalTime'=>$totalTime, 
                ]);
                
            }else{
            
                if(empty($data->clock_out) && !empty($data)){

                    return response()->json([
                        'status'=>1, 
                        'tracking_status' => NULL,
                        'disabled_check_in'=>$disableBtn['checkInBtn'], 
                        'disabled_check_out'=>$disableBtn['checkOutBtn'],  
                        'message'=> "Check Out to Check In", 
                        'totalTime'=>$totalTime, 
                    ]);
                }else{

                    return response()->json([
                        'status'=>1, 
                        'tracking_status' => $data->timer_status ?? null,
                        'disabled_check_in'=> false, 
                        'disabled_check_out'=> true,  
                        'message'=> "Please, Check in" , 
                        'totalTime'=>$totalTime, 
                    ]);
                }
            }

        }else{

            $checkInTime = $request->check_in ?? date('H:i:s');
            $timer_status = 1;
            $ontime_status = 1;
            $activitymsg = 'user nurse clock-in';
            $message = "Check in Successfully";
            // $allowCheckIn = $this->handleUserCheckInAllow($request->start_shift_time, $request->end_shift_time);
            $allowCheckInAndCount = $this->handleCheckInAllowAndCount($request->all());
            if($allowCheckInAndCount['status'] == false){
                return response()->json([
                    'status'=> 0, 
                    'message'=> $allowCheckInAndCount['message']
                ]);
            }

            $datetime = new \DateTime();
            $this->todaysDate = $datetime->format('d-m-Y');

            $date = date('Y-m-d H:i:s');

            // $data = NurseTimer::with('nurse')->whereHas('nurse', function($query){
            //     $query->where('nurse_id', $this->nurseId)->where('date', date('d-m-Y'));
            // })->latest()->first();

            $data = DB::table('nurse_timer')
                ->join('users', 'nurse_timer.nurse_id', '=', 'users.id')
                ->where('nurse_timer.nurse_id', $this->nurseId)
                ->where('nurse_timer.client_id', $this->shift_client_id)
                ->where('nurse_timer.shift_id', $this->shift_type_id)
                ->where('nurse_timer.date', date('d-m-Y'))
                ->latest('nurse_timer.created_at')->first();

            if(empty($data) || ( !empty($data) && !empty($data->clock_out))){
                // if(!$allowCheckIn){
                //     return response()->json([
                //         'status'=>0, 
                //         'message'=> "Late, You can't Check in.Time was: $request->start_shift_time"
                //     ]);
                // }

                // if($this->handleClockInCount($this->nurseId, $this->shift_client_id, $request->shift_position_id,$this->shift_type_id) >= 1){
                //     return response()->json([
                //         'status'=>0, 
                //         'message'=> "you can't Check in twice."
                //     ]);
                // };

                $timer = new NurseTimer();
                $timer->date = $this->todaysDate;
                $timer->nurse_id = $this->nurseId;
                $timer->client_id = $this->shift_client_id;
                $timer->position_id = $request->shift_position_id;
                $timer->shift_id = $this->shift_type_id;
                $timer->clock_in = $checkInTime;
                $timer->ontime_status = $ontime_status;
                $timer->timer_status = $timer_status ; 
                $timer->status = "Pending" ; 
                $timer->created_at = $date;

                if(!empty($data) && $data->break_status == 1){
                    $timer->break_status = 1;
                }

                if($timer->save()) {
                    $data = ['nurseTimer'=>$timer];
                    $activity = new ActivityLog();
                    $activity->activityLogs(Auth::user()->id, $activitymsg, $data, true);

                    $totalTime = $this->getTotalUserTime($this->shift_client_id, $this->shift_type_id);

                    $checkInBtn = true;
                    $checkOutBtn = false;

                    return response()->json([
                        'status'=>1, 
                        'message'=> $message, 
                        'disabled_check_in'=>$checkInBtn, 
                        'disabled_check_out'=> $checkOutBtn, 
                        'totalTime'=>$totalTime
                    ]);
                
                }else{

                    return response()->json([
                        'status'=>0, 
                        'message'=> "Check in Failed, try again."
                    ]);
                }
                
            }else{
                $totalTime = $this->getTotalUserTime($this->shift_client_id, $this->shift_type_id);
                $checkInBtn = false;
                $checkOutBtn = true;
                Session::forget('counted_total_time');

                return response()->json([
                    'status'=>1, 
                    'disabled_check_in'=>$checkInBtn, 
                    'disabled_check_out'=> $checkOutBtn,
                    'totalTime'=>$totalTime
                ]);
            }
        }
    }

    public function clockOut(Request $request)
    {

        $this->nurseId = \Auth::user()->id;
        $this->shift_client_id = $request->shift_client_id;
        $this->shift_type_id = $request->shift_type_id;

        $checkOutTime = $request->check_out ?? $request->break_start ?? $request->break_end;
        $checkOutReason = $request->reason ?? 'Break Start/Clock-out';

        $timer_status = 4;
        
        if(isset($request->break_status)){
            $activitymsg = "user has started break";
            $message = "Break taken Successfully";
        }else{
            $activitymsg = "user has check out shift";
            $message = "Check Out Successfully";
        }

        $date = date('Y-m-d H:i:s');

        // $data = NurseTimer::with('nurse')->whereHas('nurse', function($query){
        //     $query->where('nurse_id', $this->nurseId)->where('client_id', $this->shift_client_id)->where('shift_id', $this->shift_type_id)->where('date', date('d-m-Y'));
        // })->latest()->first();

        $data = DB::table('nurse_timer')
            ->leftJoin('users', 'nurse_timer.nurse_id', '=', 'users.id')
            ->where('nurse_timer.nurse_id', $this->nurseId)
            ->where('nurse_timer.client_id', $this->shift_client_id)
            ->where('nurse_timer.shift_id', $this->shift_type_id)
            ->where('nurse_timer.date', date('d-m-Y'))
            ->latest('nurse_timer.created_at')->get('nurse_timer.*')->first();

        if(!empty($data) && empty($data->clock_out)){
            $data = NurseTimer::find($data->id);

            if(isset($request->break_status)){
                $data->break_status = $request->break_status;
            }else{
                $data->clock_out = $checkOutTime;
                $data->comments = $checkOutReason ?? NULL;
                $data->timer_status = $timer_status;
            }

            $data->updated_at = $date;

            if($data->update()){
                $datas = ['data'=>$data];
                $activity = new ActivityLog();
                $activity->activityLogs(Auth::user()->id, $activitymsg, $datas, true);

                $totalTime = $this->getTotalUserTime($this->shift_client_id, $this->shift_type_id);
                
                $checkInBtn = true;
                $checkOutBtn = false;
                if(!isset($request->break_status)){
                    Session::forget('counted_total_time');
                }

                $clockout_data = [
                    'nurse_timer_id' => $data->id,
                ];
                $this->handleTimerMailing($clockout_data);
                return response()->json([
                    'status'=>1, 
                    'tracking_status'=> $data->timer_status ?? 3,
                    'message'=> $message,
                    'disabled_check_in'=>$checkInBtn,
                    'disabled_check_out'=> $checkOutBtn, 
                    'totalTime'=>$totalTime
                ]);
            }else{
                return response()->json([
                    'status'=>0, 
                    'message'=> "Check Out/Break In Failed, try again."
                ]);
            }

        }else{
            $totalTime = $this->getTotalUserTime($this->shift_client_id, $this->shift_type_id);
            $checkInBtn = false;
            $checkOutBtn = true;
            Session::forget('counted_total_time');

            return response()->json([
                'status'=>1, 
                'message'=> "Please, Check in first", 
                'disabled_check_in'=>$checkInBtn, 
                'disabled_check_out'=> $checkOutBtn,
                'totalTime'=>$totalTime
            ]);
        }
    }

    public function handleAddBreak($time, $status) {
        $datetime = new \DateTime();
        $this->todaysDate = $datetime->format('d-m-Y');

        $date = date('Y-m-d H:i:s');

        $data = NurseTimer::with('nurse')->whereHas('nurse', function($query){
            $query->where('nurse_id', $this->nurseId)->where('date', date('d-m-Y'));
        })->latest()->first();

        if($status == 2){
           $checkOutReason = "Break Start"; 
        }else{
           $checkOutReason = "Break End"; 
        }

        if(empty($data) || ( !empty($data) && !empty($data->clock_out))){

            $timer = new NurseTimer();
            $timer->date = $this->todaysDate;
            $timer->nurse_id = $this->nurseId;
            $timer->clock_in = $time;
            $timer->comments = $checkOutReason ?? NULL;
            $timer->timer_status = $status;
            $timer->created_at = $date;

            if($timer->save()){
                $data = ['nurseTimer'=>$timer];
                $activitymsg = "user has started break";
                $activity = new ActivityLog();
                $activity->activityLogs(Auth::user()->id, $activitymsg, $data, true);
            }
        }
    }

    public function getTotalUserTime($client_id, $type_id) {
        $this->nurseId = \Auth::user()->id;
        $this->shift_client_id = $client_id;
        $this->shift_type_id = $type_id;
        
        $datetime = Carbon::now();
        $datetime->toDateString();
        $this->todaysDate = $datetime->format('d-m-Y');

        // $data = NurseTimer::whereHas('nurse', function($query){
        //     $query->where('nurse_id',$this->nurseId)->where('date', $this->todaysDate);
        // })->get(['date', 'clock_in', 'clock_out'])->toArray();

        $data = DB::table('nurse_timer')
            ->join('users', 'nurse_timer.nurse_id', '=', 'users.id')
            ->where('nurse_timer.nurse_id', $this->nurseId)
            ->where('nurse_timer.client_id', $this->shift_client_id)
            ->where('nurse_timer.shift_id', $this->shift_type_id)
            ->where('nurse_timer.date', $this->todaysDate)
            ->get(['date', 'clock_in', 'clock_out'])->toArray();

        $totalTime=0;

        foreach ($data as $item) {
            $currentTime = $datetime->toTimeString();

            $start  = new Carbon($item->clock_in);
            $end    = new Carbon($item->clock_out ?? $currentTime);

            $timer = $end->diff($start)->format('%H:%i:%s');
            
            $totalTime += $this->timeToSec($timer);
        }

        $lastdata = NurseTimer::whereHas('nurse', function($query){
            $query->where('nurse_id', $this->nurseId)->where('date', $this->todaysDate);
        })->latest()->first();

        // if($totalTime > (30*60)){
        //     $totalTime = $totalTime - (30*60);
        // }

        $totalTime = $this->formatDate($totalTime);
        if(!empty($data)){
            Session::put('counted_total_time', date('H:i:s'));
        }
        Session::put('total_time', $totalTime);

        return $totalTime;
    }

    public function getTotalUserBreakTime() {
        $this->nurseId = \Auth::user()->id;
        
        $datetime = Carbon::now();
        $datetime->toDateString();
        $this->todaysDate = $datetime->format('d-m-Y');

        $data = NurseTimer::whereHas('nurse', function($query){
            $query->where('nurse_id', $this->nurseId)->where('date', $this->todaysDate);
        })->get(['date', 'clock_in', 'clock_out'])->toArray();
       
        $totalBreakTime=0;
        $checkOut = [];
        $checkIn = [];
        $i = 0;
        $j = 0;

        if(empty($data)){
            $totalBreakTime = "00:00:00";
        }else{
            foreach ($data as $item) {
                if($i++ == array_key_last($data)){
                    continue;
                }
                array_push($checkOut, $item['clock_out']);
            }

            foreach ($data as $item) {
                if($j++ == array_key_first($data)){
                    continue;    
                }
                array_push($checkIn, $item['clock_in']);
            }
            
            $MergeArray = array_combine($checkIn,$checkOut);

            foreach ($MergeArray as $key=>$value) {

                $start  = new Carbon($key);
                $end    = new Carbon($value);
                $timer = $start->diff($end)->format('%H:%i:%s');
                
                $totalBreakTime += $this->timeToSec($timer);
            }
            $totalBreakTime = $this->formatDate($totalBreakTime); 
            // Session::put('break_time', $totalBreakTime);
            // Session::put('counted_break_time', date('H:i:s'));

        }
        return $totalBreakTime;
    }

    public function handleEarlyAndLateClockIn(Request $request) {

        $shift_data = DB::table('shifts')->select('*')
            ->where('client_id', $request->client_id)
            ->where('nurse_position', $request->position_id)
            ->where('shift_type', $request->shift_id)
            ->get(); 

        return response()->json([
            'status'=>1,
            'shift_data'=> $shift_data ?? null, 
        ]);
    }

    public function handleUserCheckInAllow($st=null, $et=null) {
        $dt = Carbon::now();
        $current_time = $dt->format('H:i a');
        if(empty($st) || empty($et)){
            return false;
        }

        $earlyTime = date('H:i a', strtotime('-15 minutes', strtotime($st)));
        $lateTime = date('H:i a', strtotime('+15 minutes', strtotime($st)));

        if($current_time >= $earlyTime){

            if($current_time >= $lateTime){
                return false;
            }
            return true;
        }


    }

    public function handleClockInCount($id, $cl_id, $pid, $sid) {
        $data = NurseTimer::where('nurse_id', $id)
            ->where('date', date('d-m-Y'))
            ->where('client_id', $cl_id)
            ->where('position_id', $pid)
            ->where('shift_id', $sid)
            ->count();

        return $data;
    }

    public function handleCheckInAllowAndCount($datas) {

        $dt = Carbon::now();
        $current_time = $dt->format('H:i a');
        $message = 'Can not check-in.';
        $status = false;
        $st = $datas['start_shift_time'];
        $et = $datas['end_shift_time'];
        $id = auth()->user()->id;
        $cl_id = $datas['shift_client_id'];
        $pid = $datas['shift_position_id'];
        $sid = $datas['shift_type_id'];
        
        if(empty($st) || empty($et)){
            $message = 'No shift available';
            $status = false;

            return compact('status', 'message');
        }

        $earlyTime = date('H:i a', strtotime('-15 minutes', strtotime($st)));
        $lateTime = date('H:i a', strtotime('+15 minutes', strtotime($st)));

        if($current_time >= $earlyTime){
            $status = true;

            if($current_time >= $lateTime){
                $message = "Late, Shift time was $st";
                $status = false;
                return compact('status', 'message');
            }

            $data = NurseTimer::where('nurse_id', $id)
            ->where('date', date('d-m-Y'))
            ->where('client_id', $cl_id)
            ->where('position_id', $pid)
            ->where('shift_id', $sid)
            ->count();

            if($data >=1){
                $message = "Can not check-in second time";
                $status = false;
            }
            
        }

        return compact('status', 'message');
    }

    public function handleDisableBtn($data) {

        if($data->timer_status == 1){
            Session::forget('counted_break_time');
            $checkInBtn = true;
            $checkOutBtn = false;
            $breakInBtn = false;
            $breakOutBtn = true;
        }elseif($data->timer_status == 2){
            Session::forget('counted_total_time');

            $checkInBtn = true;
            $checkOutBtn = false;
            $breakInBtn = true;
            $breakOutBtn = false;
        }elseif($data->timer_status == 3){
            Session::forget('counted_break_time');

            $checkInBtn = false;
            $checkOutBtn = true;
            $breakInBtn = true;
            $breakOutBtn = false;
        }else if($data->timer_status == 4){
            Session::forget('counted_total_time');
            
            $checkInBtn = false;
            $checkOutBtn = true;
            $breakInBtn = false;
            $breakOutBtn = true;

        }else{
            $checkInBtn = false;
            $checkOutBtn = true;
            $breakInBtn = false;
            $breakOutBtn = false;
        }
        
        return compact('checkInBtn', 'checkOutBtn', 'breakInBtn', 'breakOutBtn');
    }

    public function formatDate($seconds) {
 
        // Convert milliseconds to seconds with PHP_ROUND_HALF_UP.
        // $seconds = round($milliseconds / 1000, 0, PHP_ROUND_HALF_UP);
        
        // Calculate hours, minutes, and seconds
        $hours = floor($seconds / 3600);
        $seconds %= 3600;
        $minutes = floor($seconds / 60);
        $seconds %= 60;
        
        // Format the result in "H:i:s" format.
        $timeFormat = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
        
        return $timeFormat;

    }

    public function timeToSec($time){
        
        $str_time = $time;

        $str_time = preg_replace("/^([\d]{1,2})\:([\d]{2})$/", "00:$1:$2", $str_time);

        sscanf($str_time, "%d:%d:%d", $hours, $minutes, $seconds);

        $time_seconds = $hours * 3600 + $minutes * 60 + $seconds;

        return $time_seconds;
    }

    public function handleTimeSheet(){
        $client_id = session('client_id');
        $user_role = auth()->user()->role_id;
        
        if($user_role == 3) {

            $datas = DB::table('nurse_timer')
                ->where('nurse_id', auth()->user()->id)
                ->where('is_deleted', 0)
                ->where('timer_status', '=',  4)
                ->latest('created_at')
                ->get();
                
        }else{

            if(session('client_id') != 1){
                $datas = DB::table('nurse_timer')
                ->where('client_id', session('client_id'))
                ->where('is_deleted', 0)
                ->where('timer_status', '=',  4)
                ->latest('created_at')
                ->get();
            }else{
                $datas = DB::table('nurse_timer')
                ->where('is_deleted', 0)
                ->where('timer_status', '=',  4)
                ->latest('created_at')
                ->get();
            }

        }
        
        $sheet = [];
        foreach ($datas as $data) {
            $id = $data->id;
            $nurse = DB::table('users')->find($data->nurse_id);
            $nurse->avatar = $this->setImagePath($nurse->avatar ?? "images/admin_profile/photo_defaults.jpg");
            
            $client = DB::table('users')->find($data->client_id);
            $client->avatar = $this->setImagePath($client->avatar ?? "images/admin_profile/photo_defaults.jpg");

            $position = DB::table('nurses_position')->where('id', $data->position_id)->pluck('position_name');
            $shift_type = $data->shift_id ?? null;
            $status = $data->status ?? null;
            $shift_date =  date('m/d/Y', strtotime($data->date)) ?? null;
            $arrived =  date('h:i a', strtotime($data->clock_in)) ?? null;
            $departed =  empty($data->clock_out) ? '-' : date('h:i a', strtotime($data->clock_out)) ?? null;
            $total_hours = $this->timeSheetTotalHours($data->clock_in, $data->clock_out);
            $data = [
                'id' => $id,
                'nurse' => $nurse,
                'client' => $client,
                'position' => $position,
                'shift_type' => $shift_type,
                'shift_date' => $shift_date,
                'arrived' => $arrived,
                'departed' => $departed,
                'status' => $status,
                'total_hours' => empty($total_hours) ? '-' : date("H:i:s", strtotime($total_hours)),
                'user_role'=>$user_role,
            ];

            array_push($sheet, $data);

        }

        return response()->json([
            'status'=>1,
            'data'=> $sheet ?? null, 
        ]);
    }

    public function setImagePath($image){

        if(!empty($image)) {
            return asset("public/$image");
        }else{
            return "public/images/admin_profile/photo_defaults.jpg";
        }

    }

    public function timeSheetTotalHours($st, $et) {
            $datetime = Carbon::now();

            $currentTime = $datetime->toTimeString();

            $start  = new Carbon($st);
            $end    = new Carbon($et);
            if(empty($et)){
                return '';
            }
            $timer = $end->diff($start)->format('%H:%i:%s');
            
            $totalHours = $this->timeToSec($timer);

            if($totalHours > (30*60)){
                $totalHours = $totalHours - (30*60);
            }
            $totalTime = $this->formatDate($totalHours); 

            return $totalTime;
    }

    public function timeSheetIndex()
    {
        $nurses = DB::table('nurses')
        ->select('users.name as nurse_name', 'nurses.user_id as nurse_id')
        ->join('users', 'users.id', '=', 'nurses.user_id')
        ->where('users.status', '=', 'Active')
        ->where('users.is_deleted', '=', 0)
        ->get();

        $clients = DB::table('clients')
        ->select('users.name as client_name', 'clients.user_id as client_id')
        ->join('users', 'users.id', '=', 'clients.user_id')
        ->where('users.status', '=', 'Active')
        ->where('users.is_deleted', '=', 0)
        ->get();

        $client_id = session('client_id');
        $user_role = auth()->user()->role_id;
        
        if($user_role == 3) {

            $datas = DB::table('nurse_timer')
                ->where('nurse_id', auth()->user()->id)
                ->where('is_deleted', 0)
                ->where('timer_status', '=',  4)
                ->latest('created_at')
                ->get();
                
        }else{

            if(session('client_id') != 1){
                $datas = DB::table('nurse_timer')
                ->where('client_id', session('client_id'))
                ->where('is_deleted', 0)
                ->where('timer_status', '=',  4)
                ->latest('created_at')
                ->get();
            }else{
                $datas = DB::table('nurse_timer')
                ->where('is_deleted', 0)
                ->where('timer_status', '=',  4)
                ->latest('created_at')
                ->get();
            }

        }
        
        $sheet = [];
        foreach ($datas as $data) {
            $id = $data->id;
            $nurse = DB::table('users')->find($data->nurse_id);
            $nurse->avatar = $this->setImagePath($nurse->avatar ?? "images/admin_profile/photo_defaults.jpg");
            
            $client = DB::table('users')->find($data->client_id);
            $client->avatar = $this->setImagePath($client->avatar ?? "images/admin_profile/photo_defaults.jpg");

            $position = DB::table('nurses_position')->where('id', $data->position_id)->pluck('position_name');
            $shift_type = $data->shift_id ?? null;
            $status = $data->status ?? null;
            $shift_date =  date('m/d/Y', strtotime($data->date)) ?? null;
            $arrived =  date('h:i a', strtotime($data->clock_in)) ?? null;
            $departed =  empty($data->clock_out) ? '-' : date('h:i a', strtotime($data->clock_out)) ?? null;
            $total_hours = $this->timeSheetTotalHours($data->clock_in, $data->clock_out);

            $data = [
                'id' => $id,
                'nurse' => $nurse,
                'client' => $client,
                'position' => $position,
                'shift_type' => $shift_type,
                'shift_date' => $shift_date,
                'arrived' => $arrived,
                'departed' => $departed,
                'status' => $status,
                'total_hours' => empty($total_hours) ? '-' : date("H:i:s", strtotime($total_hours)),
                'user_role'=>$user_role,
            ];

            array_push($sheet, $data);

        }
        
        return view('employees.timesheet',compact('clients', 'nurses', 'sheet'));
    }
    
    public function handleAddShift(Request $request){
        $role_id = \Auth::user()->role_id;
        if($role_id == 3){
            $nurse_id = \Auth::user()->id;
            $position_id = DB::table('nurses')
                        ->where('user_id', $nurse_id)
                        ->value('position_id');
        }

        if($role_id == 2){
            $client_id = \Auth::user()->id;
            $nurse_id = $request->nurse_name;
            $position_id = DB::table('nurses')
                        ->where('user_id', $nurse_id)
                        ->value('position_id');
        }

        if($role_id == 1){
            $nurse_id = $request->nurse_name;
            $position_id = DB::table('nurses')
                        ->where('user_id', $nurse_id)
                        ->value('position_id');
        }

        $add_shift = new NurseTimer();
        $add_shift->nurse_id =  $nurse_id ?? $request->nurse_name;
        $add_shift->position_id =  $position_id;
        $add_shift->shift_id = $request->shift_type ?? NULL;
        $add_shift->date = date('d-m-Y', strtotime($request->shift_date));
        $add_shift->client_id = $request->client_name ?? $client_id;
        $add_shift->clock_in = $request->arrived_time ?? NULL;
        $add_shift->clock_out = $request->departed_time ?? NULL;
        $add_shift->ontime_status =  1;
        $add_shift->timer_status =  4;
        $add_shift->status =  "Pending";

        if($add_shift->save()){
            $addshift_data = [
                'nurse_timer_id' => $add_shift->id,
            ];

            $this->handleTimeSheetMailing($addshift_data);

            Toastr::success('Shift added successfully :)', 'Success');
            return redirect()->back();
        }else {
            Toastr::error('Something went wrong, try again', 'Error');
            return redirect()->back();
        }
    }

    public function updateRecordTimeSheets(Request $request){
        $role_id = \Auth::user()->role_id;
        if($role_id == 3){
            $nurse_id = \Auth::user()->id;
            $position_id = DB::table('nurses')
                        ->where('user_id', $nurse_id)
                        ->value('position_id');
        }

        if($role_id == 2){
            $client_id = \Auth::user()->id;
            $nurse_id = $request->nurse;
            $position_id = DB::table('nurses')
                        ->where('user_id', $nurse_id)
                        ->value('position_id');
        }

        if($role_id == 1){
            $nurse_id = $request->nurse;
            $position_id = DB::table('nurses')
                        ->where('user_id', $nurse_id)
                        ->value('position_id');
        }

        $id = $request->id;
        $nurse_id =  $request->nurse;
        $position_id =  $position_id;
        $shift_id = $request->shift_type ?? NULL;
        $date = date('d-m-Y', strtotime($request->shift_date));
        $client_id = $request->client;
        $clock_in = $request->arrived_time ?? NULL;
        $clock_out = $request->departed_time ?? NULL;
        $ontime_status =  1;
        $timer_status =  4;

        $update = [
            'nurse_id' => $nurse_id,
            'client_id' => $client_id,
            'position_id' => $position_id,
            'shift_id' => $shift_id,
            'date' => $date,
            'clock_in' => $clock_in,
            'clock_out' => $clock_out,
            'ontime_status' => $ontime_status,
            'timer_status' => $timer_status
        ];

        $update_shift = NurseTimer::where('id', $id)->update($update);

        if($update_shift){
            $editshift_data = [
                'update' => true,
                'nurse_timer_id' => $id,
            ];

            $this->handleTimeSheetMailing($editshift_data);

            Toastr::success('Shift updated successfully :)', 'Success');
            return redirect()->back();
        }else {
            Toastr::error('Something went wrong, try again', 'Error');
            return redirect()->back();
        }
    }

    public function deleteRecordTimeSheets(Request $request)
    {
        $id = $request->nurse_timer_id;
        $shift = DB::table('nurse_timer')->where('id', $id)->update(['is_deleted' => 1]);
        if ($shift) {

            Toastr::success('Shift deleted successfully', 'Success');
            return redirect()->back();
        } else {
            Toastr::error('Something went wrong, please try again', 'Error');
            return redirect()->back();
        }
    }

    public function handleTimerMailing($data = []) {
        $nurse_timer = NurseTimer::where('id', $data['nurse_timer_id'])->get()->first();
        $nurse = User::where('id', $nurse_timer->nurse_id)->get()->first();
        $client = User::where('id', $nurse_timer->client_id)->get()->first();
        $this->sendMail('mail.timer_mail', [
            'nurse_name' => $nurse->name,
            'shift_date' => $nurse_timer->date,
            'arrived' => $nurse_timer->clock_in,
            'departed' => $nurse_timer->clock_out,
            'lunch' => 30,
        ], 'Time Sheet Status', [$client->email, 'test34@yopmail.com']);

        // if(!$mail){
        //     Toastr::error('Unable to send mail', 'Error');
        //     return false;
        // }

        return true;
    }

    public function handleTimeSheetMailing($data = []) {

        $nurse_timer = NurseTimer::where('id', $data['nurse_timer_id'])->get()->first();
        $nurse = User::where('id', $nurse_timer->nurse_id)->get()->first();
        $client = User::where('id', $nurse_timer->client_id)->get()->first();
        $send = [];
        $update = $data['update'] ?? false;
        $user_name = auth()->user()->name;
        if($update){
            $text = "$user_name has updated Timesheet.";
        }
        if(auth()->user()->role_id == 1){
            $send = [$client->email, $nurse->email, 'test34@yopmail.com'];

        }elseif(auth()->user()->role_id == 2){
            $send = [$nurse->email, 'test34@yopmail.com'];

        }else{
            $send = [$client->email, 'test34@yopmail.com'];
        }

        $this->sendMail('mail.timer_mail', [
            'text' => $text ?? null,
            'nurse_name' => $nurse->name,
            'shift_date' => $nurse_timer->date,
            'arrived' => $nurse_timer->clock_in,
            'departed' => $nurse_timer->clock_out,
            'lunch' => 30,
        ], 'Time Sheet Status', $send);

        // if(!$mail){
        //     Toastr::error('Unable to send mail', 'Error');
        //     return false;
        // }

        return true;
    }

    public function updateNurseTimeStatus(Request $request){
        $id = $request->id;
        $status = $request->status;

        $update = NurseTimer::where('id', $id)->first();
        
        $update->status = $status;
        if($update->update()){
            return response()->json(['status'=>1, 'message'=>'Status updated successfully']);
        }else{
            return response()->json(['status'=>0, 'message'=>'Please, Try Again :)']);
        }
    }

    public function validateTimeSheetShiftTime(Request $request) {
        $position = DB::table('nurses')
            ->where('user_id', $request->nurse_name)
            ->get('position_id')->first();

        $shift_time = DB::table('shifts')
            ->where('shift_type', $request->shift_type)
            ->where('nurse_position', $position->position_id)
            ->where('client_id', $request->client_name ?? 1)
            ->get()->first();

        // Convert $at and $dt to a Carbon instance
        $shift_start = Carbon::createFromFormat('h:i a', $shift_time->start_time);
        $shift_end = Carbon::createFromFormat('h:i a', $shift_time->end_time);

        if($request->validate_type == 1){
            $atTime = Carbon::createFromFormat('h:i a', $request->arrived_time);

            if ($atTime->gte($shift_start) && $atTime->lt($shift_end)) {
                echo "true";
            } else {
                echo "false";
            }

        }else{
            $dtTime = Carbon::createFromFormat('h:i a', $request->departed_time);

            if ($dtTime->gt($shift_start) && $dtTime->lte($shift_end)) {
                echo "true";
            } else {
                echo "false";
            }
        }

    }

    public function handleTimeSheetTest(Request $request) {
        $draw            = $request->get('draw');
        $client_id = session('client_id');
        $user_role = auth()->user()->role_id;
        
        if($user_role == 3) {

            $datas = DB::table('nurse_timer')
                ->where('nurse_id', auth()->user()->id)
                ->where('is_deleted', 0)
                ->where('timer_status', '=',  4)
                ->latest('created_at')
                ->get();
                
        }else{

            if(session('client_id') != 1){
                $datas = DB::table('nurse_timer')
                ->where('client_id', session('client_id'))
                ->where('is_deleted', 0)
                ->where('timer_status', '=',  4)
                ->latest('created_at')
                ->get();
            }else{
                $datas = DB::table('nurse_timer')
                ->where('is_deleted', 0)
                ->where('timer_status', '=',  4)
                ->latest('created_at')
                ->get();
            }

        }
        
        $sheet = [];
        foreach ($datas as $data) {
            $id = $data->id;
            $nurse = DB::table('users')->find($data->nurse_id);
            $nurse->avatar = $this->setImagePath($nurse->avatar ?? "images/admin_profile/photo_defaults.jpg");
            
            $client = DB::table('users')->find($data->client_id);
            $client->avatar = $this->setImagePath($client->avatar ?? "images/admin_profile/photo_defaults.jpg");

            $position = DB::table('nurses_position')->where('id', $data->position_id)->pluck('position_name');
            $shift_type = $data->shift_id ?? null;
            $status = $data->status ?? null;
            $shift_date =  date('m/d/Y', strtotime($data->date)) ?? null;
            $arrived =  date('h:i a', strtotime($data->clock_in)) ?? null;
            $departed =  empty($data->clock_out) ? '-' : date('h:i a', strtotime($data->clock_out)) ?? null;
            $total_hours = $this->timeSheetTotalHours($data->clock_in, $data->clock_out);
            $data = [
                'id' => $id,
                'nurse' => $nurse,
                'client' => $client,
                'position' => $position,
                'shift_type' => $shift_type,
                'shift_date' => $shift_date,
                'arrived' => $arrived,
                'departed' => $departed,
                'status' => $status,
                'total_hours' => empty($total_hours) ? '-' : date("H:i:s", strtotime($total_hours)),
                'user_role'=>$user_role,
            ];

            array_push($sheet, $data);

        }
        $totalRecords = count($sheet);

        $data_arr = [];
        $user_id = Auth::user()->id;
        $client_users_rules =  DB::select("select * from client_users_rules where user_id = '$user_id' ");
        $visibility = !empty($client_users_rules) ? unserialize($client_users_rules[0]->visibility) : [];
        $parent_id = session('parent_id');
        foreach ($sheet as $key => $record) {
            $color = '';
            if($record['status'] == "Approve"){
                $color = 'green';
            }else if($record['status'] == "Decline"){
                $color = 'red';
            }else{
                $color = 'orange';
            }

            $edit_tag = '';
            $approve_tag = '';
            $decline_tag = '';

            if($record['user_role'] == 1 && (in_array('edit_timesheet', $visibility) || empty($parent_id))){
                $edit_tag = '<a class="dropdown-item edit-shift" href="#" title="Edit" data-toggle="modal" data-target="#edit_todaywork" data-id="'.$record["id"].'" data-shift-type="'.$record["shift_type"].'" data-shift-date="'.$record["shift_date"].'" data-nurse="'.$record["nurse"]->id.'" data-client="'.$record["client"]->id.'" data-arrived="'.$record['arrived'].'" data-departed="'.$record['departed'].'"><i class="fa fa-pencil m-r-5"></i> Edit</a>';
            }

            if(($record['user_role'] == 1 || $record['user_role'] == 2) && (in_array('approve_status_timesheet', $visibility) || empty($parent_id)) && $record['status'] != 'Approve'){
                $approve_tag = '<a class="dropdown-item status-change" data-id="'. $record['id'] .'" data-status="Approve" title="Mark as Approve">
                            <i class="fa fa-check-square-o" style=""></i>
                        </a>';
            }

            if(($record['user_role'] == 1 || $record['user_role'] == 2) && (in_array('decline_status_timesheet', $visibility) || empty($parent_id)) && $record['status'] != 'Decline'){
                $decline_tag = '<a class="dropdown-item status-change" data-id="'. $record['id'] .'" data-status="Decline" title="Mark as Decline">
                            <i class="fa fa-close" style=""></i>
                        </a>';
            }
            

            $data_arr[] = [
                "no"           => '<span class="id">' . ($key + 1) . '</span>',
                "employee"           => '<h2 class="table-avatar">
                                                    <a href="javascript:void(0)" class="avatar"><img alt="" src="' . ($record['nurse']->avatar) . '"></a>
                                                    <a href="javascript:void(0)">' . ($record['nurse']->name) . '<span>' . ($record['position'][0]) . '</span></a>
                                                </h2>',
                "shift_date"         => $record['shift_date'],
                "shift_type"      => $record['shift_type'],
                "client"        => '<h2 class="table-avatar">
                                                    <a href="javascript:void(0)" class="avatar"><img alt="" src="' . ($record['client']->avatar) . '"></a>
                                                    <a href="javascript:void(0)">' . ($record['client']->name) . '</a>
                                                </h2>',
                "arrived"     => '<span class="position">' . $record['arrived'] . '</span>',
                "departed"     => '<span class="position">' . $record['departed'] . '</span>',
                "break"     => '<span class="position">30 min</span>',
                "working_hours"     => '<span class="position">' . $record['total_hours'] . '</span>',
                // "status"     => '<a href="' . route("update-client-status", ['id' => $record->id]) . '" class="changeStatus"><span class="position">' . $record->status . '</span></a>',
                "status"     => '<span class="position" style="color:  ' . $color . '">' . $record['status'] . '</span>',
                // "status"     => (($record->status == "Active") || ($record->status == "Inactive") ? '<a  href="' . route("update-client-status", ['id' => $record->id]) . '" data-id="' . $record->id . '" title="'  . (($record->status == 'Active') ? 'Mark as Inactive' : 'Mark as Active') . '" style="color:  ' .(($record->status == 'Active') ? '#1eb53a' : (($record->status == 'Inactive') ? '#fb0303' : '#ffa500')) . '">' . $record->status . '</a>' : '<a style="color:  ' .(($record->status == 'Active') ? '#1eb53a' : (($record->status == 'Inactive') ? '#fb0303' : '#ffa500')) . '">' . $record->status . '</a>'),
                "actions"       =>'
                <td>
                    <div class="dropdown dropdown-action">
                        <a class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                            <i class="material-icons">more_vert</i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            '.$edit_tag.''.$approve_tag.''. $decline_tag .'
                        </div>
                    </div>
                </td>
                ',
            ];
        }

        $response = [
            "draw"                 => intval($draw),
            "iTotalRecords"        => $totalRecords,
            "aaData"               => $data_arr
        ];

        return response()->json($response);

        // return response()->json([
        //     'status'=>1,
        //     'data'=> $sheet ?? null, 
        // ]);
    }
}
