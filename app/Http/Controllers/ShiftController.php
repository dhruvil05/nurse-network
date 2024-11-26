<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Mail;
use App\Traits\SendMail;

class ShiftController extends Controller
{
    use sendMail;

    public function storeShift(Request $request)
    {
        $request->validate([
            'shift_position' => 'required|string',
            'nurse_position' => 'required|string',
            'start_time' => 'required|string',
            'end_time' => 'required|string',
            // 'break_time' => 'required|string',
        ]);
        $client_id = Session::get('client_id');

        $shift = new Shift();
        $shift->client_id = $client_id;
        $shift->shift_type = $request->shift_position ?? NULL;
        $shift->nurse_position = $request->nurse_position ?? NULL;
        $shift->start_time = $request->start_time ?? NULL;
        $shift->end_time = $request->end_time ?? NULL;
        $shift->break_time = $request->break_time ?? NULL;

        if ($shift->save()) {

            $activityMsg = "user has added shift $shift->shift_type";
            $activity = new ActivityLog();
            $activity->activityLogs(Auth::user()->id, $activityMsg, $shift, true);

            Toastr::success('Shift has been added', 'Success');
            return redirect()->back();
        } else {
            Toastr::error('Somthing went wrong try again', 'Error');
            return redirect()->back();
        }
    }

    public function showEditShift(Request $request, $id)
    {
        return view('shifts.edit_shift');
    }

    public function EditShift(Request $request)
    {
        // dd($request->id);
        $request->validate([
            'shift_position' => 'required|string',
            'start_time' => 'required|string',
            'end_time' => 'required|string',
            // 'break_time' => 'required|string',
        ]);

        $shift = Shift::find($request->id);
        $shift->shift_type = $request->shift_position ?? NULL;
        $shift->start_time = $request->start_time ?? NULL;
        $shift->end_time = $request->end_time ?? NULL;
        // $shift->break_time = $request->break_time ?? NULL;

        if ($shift->save()) {

            $activityMsg = "user has updated shift $shift->shift_type";
            $activity = new ActivityLog();
            $activity->activityLogs(Auth::user()->id, $activityMsg, $shift, true);

            Toastr::success('Shift has been added', 'Success');
            return redirect()->back();
        } else {
            Toastr::error('Somthing went wrong try again', 'Error');
            return redirect()->back();
        }
    }

    public function shiftDelete(Request $request)
    {
        // dd($request->all());
        if (!empty($request->id)) {
            $isDeleted = Shift::where('id', $request->id)->update(['is_deleted' => 1]);
            if ($isDeleted) {

                $activityMsg = 'user has deleted shift';
                $activity = new ActivityLog();
                $activity->activityLogs(Auth::user()->id, $activityMsg, $isDeleted, true);

                Toastr::success('Shift has been deleted', 'Success');
                return redirect()->back();
            } else {
                Toastr::error('Something went wrong, try again', 'Error');
                return redirect()->back();
            }
        } else {
            Toastr::error('Something went wrong, try again', 'Error');
            return redirect()->back();
        }
    }

    //next-shift-TNN-Admin
    // public function getShiftType(){
    //         // $currentHour = (int) date('H');
    //     $current_time = date('A');

    //         if ($current_time == 'AM') {
    //             $current_time = 'AM';
    //         } elseif ($current_time == 'PM') {
    //             $current_time = 'PM';
    //         } else {
    //             $current_time = 'NOC';
    //         }

    //         return $current_time ;
    //     // $current_shift_type = getShiftType();
    // }


    public function index(Request $request)
    {
        $userId = \Auth::user()->id;
        $client_id = session('client_id');
        // $current_time = date('A');

        $shift_time = DB::table('shifts')
            ->where('client_id', $client_id)
            // ->whereRaw('CAST(`start_time` AS TIME) >= ?', (new \DateTime)->format('h:i a'))
            ->get();
        $nextShift = [];
        foreach ($shift_time as $key => $val) {
            $currentDate = strtotime(date('d-m-y h:i a'));
            $time = date("h:i a", strtotime($val->start_time));
            $date = date('d-m-y');
            $shiftDate = strtotime($date . ' ' . $time);
            if ($currentDate >= $shiftDate) {
                $nextShift[] = $val;
            }
        }
        // dump($nextShift);
        // dump(Carbon::now()->format('h:i a'));
        // dump((new \DateTime)->format('h:i a'));

        // $shift_time = DB::table('shifts')
        // ->join('scheduled_shift_data', 'shifts.client_id', '=', 'scheduled_shift_data.client_id')
        // ->where('shifts.client_id', $client_id)
        // ->whereDate('scheduled_shift_data.shift_date', '>=', (new \DateTime)->format('Y-m-d'))
        // ->where('start_time', '>=', (new \DateTime)->format('h:i a'))
        // // ->where('scheduled_shift_data.shift_id', '!=', 'PM')
        // ->select('shifts.*')
        // ->get();
        // dump($shift_time);
        // dump((new \DateTime)->format('h:i a'));
        // dump($current_time = date('A'));
        // dd($userId);
        // $current_time = date('A');        
        // $current_time_postfix =$this->getShiftType();
        // dump($current_time_postfix);
        $shift_type = !empty($request->get('shift')) ? explode('|', $request->get('shift')) : '';

        if (!empty($shift_type)) {
            $next_shift = DB::table('scheduled_shift_data')->whereDate('shift_date', '>=', (new \DateTime)->format('Y-m-d'))->orderBy('shift_date', 'ASC')->latest('shift_date')
                ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                ->join('users', 'nurses.user_id', '=', 'users.id')
                ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                // ->where('scheduled_shift_data.shift_id', '!=', $current_time)
                ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.status as status', 'nurses_position.position_name as nurses_position_name')
                ->whereIn('shift_id', $shift_type)
                ->get();
        } else {
            $next_shift = DB::table('scheduled_shift_data')->whereDate('shift_date', '>=', (new \DateTime)->format('Y-m-d'))->orderBy('shift_date', 'ASC')->latest('shift_date')
                ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                ->join('users', 'nurses.user_id', '=', 'users.id')
                ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                // ->where('scheduled_shift_data.shift_id', '!=', $current_time)
                ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.status as status', 'nurses_position.position_name as nurses_position_name')
                ->get();
        }
        // dump($next_shift);

        return view('next_shift.next_shift_listing', compact('next_shift'));
    }

    //next-shift-Clients
    public function nextClientShift(Request $request)
    {
        $userId = \Auth::user()->id;
        $client_id = session('client_id');
        $dt = Carbon::now();
        $currentDate = $dt->toDateString();
        $startOfWeek = $dt->startOfWeek()->format('Y-m-d');
        $endOfWeek = $dt->endOfWeek()->format('Y-m-d');
        $currentYear = $dt->year;
        $currentMonth = $dt->month;

        $shift_type = !empty($request->get('shift')) ? explode('|', $request->get('shift')) : '';

        if (!empty($shift_type)) {

            $next_client_shift = DB::table('scheduled_shift_data')
                ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                ->join('users', 'nurses.user_id', '=', 'users.id')
                ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.status as status', 'nurses_position.position_name as nurses_position_name')
                ->whereDate('shift_date', '>=', $currentDate)
                ->whereIn('shift_id', $shift_type)
                ->where('scheduled_shift_data.client_id', '=', $client_id)
                ->orderBy('shift_date', 'ASC')
                ->get();
        } else {
            $next_client_shift = DB::table('scheduled_shift_data')
                ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                ->join('users', 'nurses.user_id', '=', 'users.id')
                ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.status as status', 'nurses_position.position_name as nurses_position_name')
                ->whereDate('shift_date', '>=', $currentDate)
                ->where('scheduled_shift_data.client_id', '=', $client_id)
                ->whereBetween('scheduled_shift_data.shift_date', [$startOfWeek, $endOfWeek])
                ->orderBy('shift_date', 'ASC')
                ->get();
        }

        return view('next_shift.next_client_shift_listing', compact('next_client_shift'));
    }

    //next-nurse-holiday
    public function nextNurseHoliday(Request $request)
    {
        //Holiday
        $dt = Carbon::now();
        $upcoming_holidays = DB::table('holidays')
            ->where('is_deleted', 0)
            ->orderBy('start_holiday', 'asc')
            ->get();
        // dd($upcoming_holidays);
        return view('next_shift.next_nurse_holiday_listing', compact('upcoming_holidays'));
    }

    public function nextNurseShift(Request $request)
    {
        $nurse_id = \Auth::user()->id;
        $current_time = date('A');
        // $next_nurse_shift = DB::table('scheduled_shift_data')->where('scheduled_shift_data.nurse_id', $nurse_id)->where('scheduled_shift_data.shift_id', '>=', $current_time)->whereDate('scheduled_shift_data.shift_date', '>=', (new \DateTime)->format('Y-m-d'))->orderBy('shift_date', 'ASC')->latest('shift_date')
        //     ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
        //     ->join('users', 'scheduled_shift_data.nurse_id', '=', 'users.id')
        //     ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
        //     ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name')
        //     ->get();

        $next_nurse_shift = DB::table('scheduled_shift_data')
            ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
            ->join('users', 'scheduled_shift_data.nurse_id', '=', 'users.id')
            ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
            ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name')
            ->where('nurses.user_id', $nurse_id)->whereDate('scheduled_shift_data.shift_date', '>=', (new \DateTime)->format('Y-m-d'))->orderBy('shift_date', 'ASC')->latest('shift_date')
            ->get();
        // dd($next_nurse_shift);
        return view('next_shift.next_nurse_shift_listing', compact('next_nurse_shift'));
    }

    public function client_shift_data()
    {
        // $now = Carbon::now();
        // $weekStartDate = $now->startOfWeek()->format('Y-m-d');
        // $weekEndDate = $now->endOfWeek()->format('Y-m-d');
        // $shift_data = DB::table('users')
        //     ->join('scheduled_shift_data', 'scheduled_shift_data.client_id', '=', 'users.id')
        //     ->where(['users.role_id' => 2, 'users.is_deleted' => 0, 'users.status' => 'Active'])
        //     ->whereBetween('scheduled_shift_data.shift_date', [$weekStartDate, $weekEndDate])
        //     ->whereIn('scheduled_shift_data.status', [1,3])
        //     ->groupBy('scheduled_shift_data.client_id')
        //     ->get();
        // // dump($shift_data);

        // foreach($shift_data as $shift){
        //     // dump($shift->email);
        //         Mail::send('mail.client_weekly_shift_reminder', $shift, function($message)use($shift){
        //             $message->to($shift->email)
        //             ->subject('Shift Reminder');
        //         });
        //     // $this->sendMail('mail.client_weekly_shift_reminder', [
        //     //     'shift' => $shift,
        //     // ], 'Shift Reminder', [$shift->email]);
        // }


        $now = Carbon::now();
        $weekStartDate = $now->startOfWeek()->format('Y-m-d');
        $weekEndDate = $now->endOfWeek()->format('Y-m-d');
        $users = DB::table('users')
            ->where(['role_id' => 2, 'is_deleted' => 0, 'status' => 'Active'])
            ->get();

        if ($users) {
            foreach ($users as $user) {
                $shift_data = DB::table('scheduled_shift_data')
                    ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                    ->join('users', 'nurses.user_id', '=', 'users.id')
                    ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                    ->where('scheduled_shift_data.client_id', '=', $user->id)
                    ->whereBetween('scheduled_shift_data.shift_date', [$weekStartDate, $weekEndDate])
                    ->whereIn('scheduled_shift_data.status', [1, 3])
                    ->get();

                if (!$shift_data->isEmpty()) {
                    $data = [
                        'user' => $user,
                        'shift_data' => $shift_data,
                    ];

                    Mail::send('mail.client_weekly_shift_reminder', $data, function ($message) use ($user) {
                        $message->to($user->email)
                            ->subject('Shift Reminder');
                    });
                }
            }
        }
    }
}
