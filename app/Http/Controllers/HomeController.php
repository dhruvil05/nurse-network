<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use PDF;
use App\Models\User;
use App\Models\ScheduledShiftData;
use App\Models\NurseTimer;
use Auth;
use App\Traits\SendMail;
use Illuminate\Support\Facades\Session;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    use sendMail;

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    // main dashboard
    public function index($filterBy = null)
    {
        $routeName = \Request::route()->getName();
        $client_id = session('client_id');
        $dt = Carbon::now();
        $currentDate = date("Y-m-d");
        $currentDateTime = strtotime("now");

        $shiftData =  DB::table('shifts')
            ->where('shifts.client_id', $client_id)
            ->orderBy('shifts.id', 'ASC')
            ->get();
        $currentShift = [];
        $upcomingShift = [];
        foreach ($shiftData as $key => $val) {
            $shiftStartTime = strtotime($val->start_time);
            $shiftEndTime = strtotime($val->end_time);
            if ($currentDateTime > $shiftStartTime && $currentDateTime < $shiftEndTime) {
                $currentShift[] = $val;
                if (empty($currentShiftType)) {
                    $currentShiftType = $val->shift_type;
                }
            } else {
                $upcomingShift[] = $val;
            }
        }
        if (empty($currentShiftType)) {
            $currentShiftType = 'AM';
        }

        $client_count = DB::table('clients')->join('users', 'clients.user_id', '=', 'users.id')->where('is_deleted', 0)->where('status', 'Active');
        $nurse_count = DB::table('nurses');
        $total_shift = DB::table('scheduled_shift_data')->where('client_id', $client_id);
        $confirmed_shifts = DB::table('scheduled_shift_data')->where('status', 1)->where('client_id', $client_id);
        $notConfirmed_shifts = DB::table('scheduled_shift_data')->where('status', 2)->where('client_id', $client_id);
        $inProgress_shifts = DB::table('scheduled_shift_data')->where('status', 3)->where('client_id', $client_id);
        $cancel_shifts = DB::table('scheduled_shift_data')->where('status', 4)->where('client_id', $client_id);
        $open_shifts = DB::table('client_nurse_request');

        if ($client_id != 1) {
            $open_shifts = $open_shifts->where('client_id', $client_id);
        }
        // $currentTime = Carbon::now();
        $current_time = date('A');
        $next_shift = '';
        // ->whereTime('scheduled_shift_data.shift_id', '>=', $current_time);
        // ->where('scheduled_shift_data.client_id', $client_id);
        // dump($filterBy);
        if ($routeName == 'home.filter' && !empty($filterBy)) {

            if ($filterBy == "Day") {

                $client_count = $client_count->count();
                $nurse_count = $nurse_count->count();
                $total_shift = $total_shift->where('shift_date', $currentDate)->count();
                $confirmed_shifts = $confirmed_shifts->where('shift_date', $currentDate)->count();
                $notConfirmed_shifts = $notConfirmed_shifts->where('shift_date', $currentDate)->count();
                $inProgress_shifts = $inProgress_shifts->where('shift_date', $currentDate)->count();
                $cancel_shifts = $cancel_shifts->where('shift_date', $currentDate)->count();
                $open_shifts = $open_shifts->where('shift_date', $currentDate);

                $activityLogs = ActivityLog::whereDate('created_at', $currentDate)->latest()->take(3)->get();
            } elseif ($filterBy == "Week") {
                $startOfWeek = $dt->startOfWeek()->format('Y-m-d');
                $endOfWeek = $dt->endOfWeek()->format('Y-m-d');

                $client_count = $client_count->count();
                $nurse_count = $nurse_count->count();
                $total_shift = $total_shift->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
                $confirmed_shifts = $confirmed_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
                $notConfirmed_shifts = $notConfirmed_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
                $inProgress_shifts = $inProgress_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
                $cancel_shifts = $cancel_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
                $open_shifts = $open_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek]);

                $activityLogs = ActivityLog::whereBetween('created_at', [$startOfWeek, $endOfWeek])->latest()->take(3)->get();
            } else {
                $currentYear = $dt->year;
                $currentMonth = $dt->month;

                $client_count = $client_count->count();
                $nurse_count = $nurse_count->count();
                $total_shift = $total_shift->whereYear('shift_date', $currentYear)->whereMonth('shift_date', $currentMonth)->count();
                $confirmed_shifts = $confirmed_shifts->whereYear('shift_date', $currentYear)->whereMonth('shift_date', $currentMonth)->count();
                $notConfirmed_shifts = $notConfirmed_shifts->whereYear('shift_date', $currentYear)->whereMonth('shift_date', $currentMonth)->count();
                $inProgress_shifts = $inProgress_shifts->whereYear('shift_date', $currentYear)->whereMonth('shift_date', $currentMonth)->count();
                $cancel_shifts = $cancel_shifts->whereYear('shift_date', $currentYear)->whereMonth('shift_date', $currentMonth)->count();
                $open_shifts = $open_shifts->whereYear('shift_date', $currentYear)->whereMonth('shift_date', $currentMonth);

                $activityLogs = ActivityLog::whereYear('created_at', $currentYear)->whereMonth('created_at', $currentMonth)->latest()->take(3)->get();
            }
        } else {
            $startOfWeek = $dt->startOfWeek()->format('Y-m-d');
            $endOfWeek = $dt->endOfWeek()->format('Y-m-d');

            $client_count = $client_count->count();
            $nurse_count = $nurse_count->count();
            $total_shift = $total_shift->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
            $confirmed_shifts = $confirmed_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
            $notConfirmed_shifts = $notConfirmed_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
            $inProgress_shifts = $inProgress_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
            $cancel_shifts = $cancel_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
            $open_shifts = $open_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek]);

            $activityLogs = ActivityLog::whereBetween('created_at', [$startOfWeek, $endOfWeek])->latest()->take(3)->get();
        }
        $amDateCodDate = date('Y-m-d', strtotime('+1 day'));
        $pmDateCodDate = date('Y-m-d', strtotime('+1 day'));
        $nocDateCodDate = date('Y-m-d', strtotime('+1 day'));
        $shiftSort = array('AM', 'PM', 'NOC');

        if ($currentShiftType == 'AM') {
            $shiftSort = array('PM', 'NOC', 'AM');
            $amDateCodDate = date('Y-m-d', strtotime('+1 day'));
            $pmDateCodDate = date('Y-m-d');
            $nocDateCodDate = date('Y-m-d');
        } else if ($currentShiftType == 'PM') {
            $shiftSort = array('NOC', 'AM', 'PM');
            $amDateCodDate = date('Y-m-d', strtotime('+1 day'));
            $pmDateCodDate = date('Y-m-d', strtotime('+1 day'));
            $nocDateCodDate = date('Y-m-d');
        } else if ($currentShiftType == 'NOC') {
            $shiftSort = array('AM', 'PM', 'NOC');
            $amDateCodDate = date('Y-m-d', strtotime('+1 day'));
            $pmDateCodDate = date('Y-m-d', strtotime('+1 day'));
            $nocDateCodDate = date('Y-m-d', strtotime('+1 day'));
        }

        $shiftData['AM'] = DB::table('scheduled_shift_data')
            ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
            ->join('users', 'nurses.user_id', '=', 'users.id')
            ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
            ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name')
            ->where('scheduled_shift_data.shift_id', 'AM')
            ->where('scheduled_shift_data.client_id', $client_id)
            ->whereIn('scheduled_shift_data.status', [1, 3])
            ->whereDate('scheduled_shift_data.shift_date', '>=', $amDateCodDate)
            ->orderBy('scheduled_shift_data.shift_date', 'ASC')
            ->limit(3)
            ->get();

        $shiftData['PM'] = DB::table('scheduled_shift_data')
            ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
            ->join('users', 'nurses.user_id', '=', 'users.id')
            ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
            ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name')
            ->where('scheduled_shift_data.shift_id', 'PM')
            ->where('scheduled_shift_data.client_id', $client_id)
            ->whereDate('scheduled_shift_data.shift_date', '>=', $pmDateCodDate)
            ->whereIn('scheduled_shift_data.status', [1, 3])
            ->orderBy('scheduled_shift_data.shift_date', 'ASC')
            ->limit(3)
            ->get();

        $shiftData['NOC'] = DB::table('scheduled_shift_data')
            ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
            ->join('users', 'nurses.user_id', '=', 'users.id')
            ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
            ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name')
            ->where('scheduled_shift_data.shift_id', 'NOC')
            ->where('scheduled_shift_data.client_id', $client_id)
            ->whereDate('scheduled_shift_data.shift_date', '>=', $nocDateCodDate)
            ->whereIn('scheduled_shift_data.status', [1, 3])
            ->orderBy('scheduled_shift_data.shift_date', 'ASC')
            ->limit(3)
            ->get();


        $total_nurses = $open_shifts->sum('no_of_nurse');
        $total_cancel_nurses = $open_shifts->sum('cancel_no_of_nurse');

        if ($total_nurses <= 0) {
            $total_cancel_nurses = 0;
            $total_shift = 0;
            $cancel_shifts = 0;
            $confirmed_shifts = 0;
            $notConfirmed_shifts = 0;
            $inProgress_shifts = 0;
        }

        // dump($total_nurses, $total_cancel_nurses,$total_shift, $confirmed_shifts, $notConfirmed_shifts, $inProgress_shifts);

        return view('dashboard.dashboard', compact('client_count', 'nurse_count', 'total_shift', 'cancel_shifts', 'confirmed_shifts', 'inProgress_shifts', 'notConfirmed_shifts', 'activityLogs', 'shiftData', 'shiftSort', 'total_nurses', 'total_cancel_nurses'));
    }
    // employee dashboard
    public function emDashboard()
    {
        $dt        = Carbon::now();
        $todayDate = $dt->toDayDateTimeString();
        return view('dashboard.emdashboard', compact('todayDate'));
    }

    public function clientRender($filterBy = null)
    {
        $routeName = \Request::route()->getName();
        $client_id = session('client_id');
        $dt = Carbon::now();
        $currentDate = $dt->toDateString();

        $client_count = DB::table('client_users')->where('client_id', $client_id)->where('is_deleted', 0)->where('user_status', 1);
        $nurse_count = DB::table('nurses');

        // $confirmed_shifts = DB::table('client_nurse_request')->where('client_id', $client_id)
        //     ->join('scheduled_shift_data', 'client_nurse_request.id', '=', 'id');
        $total_shift = DB::table('scheduled_shift_data')->where('client_id', $client_id);

        $confirmed_shifts = DB::table('scheduled_shift_data')->where('status', 1)->where('client_id', $client_id);
        $notConfirmed_shifts = DB::table('scheduled_shift_data')->where('status', 2)->where('client_id', $client_id);
        $inProgress_shifts = DB::table('scheduled_shift_data')->where('status', 3)->where('client_id', $client_id);
        $cancel_shifts = DB::table('scheduled_shift_data')->where('status', 4)->where('client_id', $client_id);
        $open_shifts = DB::table('client_nurse_request')->where('client_id', $client_id);

        $activityLogs = DB::select("select user_id, user_name, message, created_at from activity_logs where user_id = any(select id from users where id = $client_id) or user_id = any(select user_id from client_users where client_id = $client_id) ORDER BY created_at DESC LIMIT 3");

        $current_time = date('A');
        $next_client_shift = '';
        // ->where('shift_id', '>=', $current_time);

        if ($routeName == 'dashboard.client_dashboard.filter' && !empty($filterBy)) {

            if ($filterBy == "Day") {

                $client_count = $client_count->count();
                $nurse_count = $nurse_count->count();
                $total_shift = $total_shift->where('shift_date', $currentDate)->count();
                $confirmed_shifts = $confirmed_shifts->where('shift_date', $currentDate)->count();
                $notConfirmed_shifts = $notConfirmed_shifts->where('shift_date', $currentDate)->count();
                $inProgress_shifts = $inProgress_shifts->where('shift_date', $currentDate)->count();
                $cancel_shifts = $cancel_shifts->where('shift_date', $currentDate)->count();
                $open_shifts = $open_shifts->where('shift_date', $currentDate);

                $activityLogs = DB::select("select user_id, user_name, message, created_at from activity_logs where user_id = any(select id from users where id = $client_id) or user_id = any(select user_id from client_users where client_id = $client_id) and created_at = $currentDate ORDER BY created_at DESC LIMIT 3");

                $next_am_shift = DB::table('scheduled_shift_data')
                    ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                    ->join('users', 'nurses.user_id', '=', 'users.id')
                    ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                    ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name', 'nurses_position.id as np_id')
                    ->where('shift_id', 'AM')
                    ->whereDate('shift_date', $currentDate)
                    ->where('scheduled_shift_data.client_id', $client_id)
                    ->orderBy('shift_date', 'ASC')->limit(3)->get();

                $next_pm_shift = DB::table('scheduled_shift_data')
                    ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                    ->join('users', 'nurses.user_id', '=', 'users.id')
                    ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                    ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name', 'nurses_position.id as np_id')
                    ->where('shift_id', 'PM')
                    ->whereDate('shift_date', $currentDate)
                    ->where('scheduled_shift_data.client_id', $client_id)
                    ->orderBy('shift_date', 'ASC')->limit(3)->get();

                $next_noc_shift = DB::table('scheduled_shift_data')
                    ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                    ->join('users', 'nurses.user_id', '=', 'users.id')
                    ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                    ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name', 'nurses_position.id as np_id')
                    ->where('shift_id', 'NOC')
                    ->whereDate('shift_date', $currentDate)
                    ->where('scheduled_shift_data.client_id', $client_id)
                    ->orderBy('shift_date', 'ASC')->limit(3)->get();
            } elseif ($filterBy == "Week") {
                $startOfWeek = $dt->startOfWeek()->format('Y-m-d');
                $endOfWeek = $dt->endOfWeek()->format('Y-m-d');

                $client_count = $client_count->count();
                $nurse_count = $nurse_count->count();
                $total_shift = $total_shift->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
                $confirmed_shifts = $confirmed_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
                $notConfirmed_shifts = $notConfirmed_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
                $inProgress_shifts = $inProgress_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
                $cancel_shifts = $cancel_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
                $open_shifts = $open_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek]);

                $activityLogs = DB::select("
                SELECT user_id, user_name, message, created_at FROM activity_logs WHERE user_id = ANY(SELECT id FROM users WHERE id = $client_id) OR user_id = ANY(SELECT user_id FROM client_users WHERE client_id = $client_id) AND (created_at BETWEEN '$startOfWeek' AND '$endOfWeek') ORDER BY created_at DESC LIMIT 3");

                $next_am_shift = DB::table('scheduled_shift_data')
                    ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                    ->join('users', 'nurses.user_id', '=', 'users.id')
                    ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                    ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name', 'nurses_position.id as np_id')
                    ->where('shift_id', 'AM')
                    ->whereBetween('shift_date', [$startOfWeek, $endOfWeek])
                    ->where('scheduled_shift_data.client_id', $client_id)
                    ->orderBy('shift_date', 'ASC')->limit(3)->get();

                $next_pm_shift = DB::table('scheduled_shift_data')
                    ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                    ->join('users', 'nurses.user_id', '=', 'users.id')
                    ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                    ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name', 'nurses_position.id as np_id')
                    ->where('shift_id', 'PM')
                    ->whereBetween('shift_date', [$startOfWeek, $endOfWeek])
                    ->where('scheduled_shift_data.client_id', $client_id)
                    ->orderBy('shift_date', 'ASC')->limit(3)->get();

                $next_noc_shift = DB::table('scheduled_shift_data')
                    ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                    ->join('users', 'nurses.user_id', '=', 'users.id')
                    ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                    ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name', 'nurses_position.id as np_id')
                    ->where('shift_id', 'NOC')
                    ->whereBetween('shift_date', [$startOfWeek, $endOfWeek])
                    ->where('scheduled_shift_data.client_id', $client_id)
                    ->orderBy('shift_date', 'ASC')->limit(3)->get();
            } else {
                $currentYear = $dt->year;
                $currentMonth = $dt->month;

                $client_count = $client_count->count();
                $nurse_count = $nurse_count->count();
                $total_shift = $total_shift->whereYear('shift_date', $currentYear)->whereMonth('shift_date', $currentMonth)->count();
                $confirmed_shifts = $confirmed_shifts->whereYear('shift_date', $currentYear)->whereMonth('shift_date', $currentMonth)->count();
                $notConfirmed_shifts = $notConfirmed_shifts->whereYear('shift_date', $currentYear)->whereMonth('shift_date', $currentMonth)->count();
                $inProgress_shifts = $inProgress_shifts->whereYear('shift_date', $currentYear)->whereMonth('shift_date', $currentMonth)->count();
                $cancel_shifts = $cancel_shifts->whereYear('shift_date', $currentYear)->whereMonth('shift_date', $currentMonth)->count();
                $open_shifts = $open_shifts->whereYear('shift_date', $currentYear)->whereMonth('shift_date', $currentMonth);

                $activityLogs = DB::select("
                SELECT user_id, user_name, message, created_at FROM activity_logs WHERE user_id = ANY(SELECT id FROM users WHERE id = $client_id) OR user_id = ANY(SELECT user_id FROM client_users WHERE client_id = $client_id) AND YEAR(created_at = $currentYear) AND MONTH(created_at = $currentMonth) ORDER BY created_at DESC LIMIT 3");

                $next_am_shift = DB::table('scheduled_shift_data')
                    ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                    ->join('users', 'nurses.user_id', '=', 'users.id')
                    ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                    ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name', 'nurses_position.id as np_id')
                    ->where('shift_id', 'AM')
                    ->whereDate('shift_date', '>', $currentDate)
                    ->whereYear('shift_date', $currentYear)
                    ->whereMonth('shift_date', $currentMonth)
                    ->where('scheduled_shift_data.client_id', $client_id)
                    ->orderBy('shift_date', 'ASC')->limit(3)->get();

                $next_pm_shift = DB::table('scheduled_shift_data')
                    ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                    ->join('users', 'nurses.user_id', '=', 'users.id')
                    ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                    ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name', 'nurses_position.id as np_id')
                    ->where('shift_id', 'PM')
                    ->whereDate('shift_date', '>=', $currentDate)
                    ->whereYear('shift_date', $currentYear)
                    ->whereMonth('shift_date', $currentMonth)
                    ->where('scheduled_shift_data.client_id', $client_id)
                    ->orderBy('shift_date', 'ASC')->limit(3)->get();

                $next_noc_shift = DB::table('scheduled_shift_data')
                    ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                    ->join('users', 'nurses.user_id', '=', 'users.id')
                    ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                    ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name', 'nurses_position.id as np_id')
                    ->where('shift_id', 'NOC')
                    ->whereDate('shift_date', '>=', $currentDate)
                    ->whereYear('shift_date', $currentYear)
                    ->whereMonth('shift_date', $currentMonth)
                    ->where('scheduled_shift_data.client_id', $client_id)
                    ->orderBy('shift_date', 'ASC')->limit(3)->get();
            }
        } else {
            $startOfWeek = $dt->startOfWeek()->format('Y-m-d');
            $endOfWeek = $dt->endOfWeek()->format('Y-m-d');

            $client_count = $client_count->count();
            $nurse_count = $nurse_count->count();
            $total_shift = $total_shift->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
            $confirmed_shifts = $confirmed_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
            $notConfirmed_shifts = $notConfirmed_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
            $inProgress_shifts = $inProgress_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
            $cancel_shifts = $cancel_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek])->count();
            $open_shifts = $open_shifts->whereBetween('shift_date', [$startOfWeek, $endOfWeek]);

            $activityLogs = DB::select("
            SELECT user_id, user_name, message, created_at FROM activity_logs WHERE user_id = ANY(SELECT id FROM users WHERE id = $client_id) OR user_id = ANY(SELECT user_id FROM client_users WHERE client_id = $client_id) AND (created_at BETWEEN '$startOfWeek' AND '$endOfWeek') ORDER BY created_at DESC LIMIT 3");


            $next_am_shift = DB::table('scheduled_shift_data')
                ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                ->join('users', 'nurses.user_id', '=', 'users.id')
                ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name', 'nurses_position.id as np_id')
                ->where('shift_id', 'AM')
                ->whereDate('shift_date', '>', $currentDate)
                ->whereBetween('shift_date', [$startOfWeek, $endOfWeek])
                ->where('scheduled_shift_data.client_id', $client_id)
                ->orderBy('shift_date', 'ASC')->limit(3)->get();

            $next_pm_shift = DB::table('scheduled_shift_data')
                ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                ->join('users', 'nurses.user_id', '=', 'users.id')
                ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name', 'nurses_position.id as np_id')
                ->where('shift_id', 'PM')
                ->whereDate('shift_date', '>=', $currentDate)
                ->whereBetween('shift_date', [$startOfWeek, $endOfWeek])
                ->where('scheduled_shift_data.client_id', $client_id)
                ->orderBy('shift_date', 'ASC')->limit(3)->get();

            $next_noc_shift = DB::table('scheduled_shift_data')
                ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
                ->join('users', 'nurses.user_id', '=', 'users.id')
                ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
                ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name', 'nurses_position.id as np_id')
                ->where('shift_id', 'NOC')
                ->whereDate('shift_date', '>=', $currentDate)
                ->whereBetween('shift_date', [$startOfWeek, $endOfWeek])
                ->where('scheduled_shift_data.client_id', $client_id)
                ->orderBy('shift_date', 'ASC')->limit(3)->get();
        }
        // $confirmed_shifts = $confirmed_shifts->sum('client_nurse_request.no_of_nurse');
        $total_nurses = $open_shifts->sum('no_of_nurse');
        $total_cancel_nurses = $open_shifts->sum('cancel_no_of_nurse');

        $currentDate = date("Y-m-d");
        $currentDateTime = strtotime("now");
        $shiftData =  DB::table('shifts')
            ->where('shifts.client_id', $client_id)
            ->orderBy('shifts.id', 'ASC')
            ->get();
        $currentShift = [];
        $upcomingShift = [];
        foreach ($shiftData as $key => $val) {
            $shiftStartTime = strtotime($val->start_time);
            $shiftEndTime = strtotime($val->end_time);
            if ($currentDateTime > $shiftStartTime && $currentDateTime < $shiftEndTime) {
                $currentShift[] = $val;
                if (empty($currentShiftType)) {
                    $currentShiftType = $val->shift_type;
                }
            } else {
                $upcomingShift[] = $val;
            }
        }
        if (empty($currentShiftType)) {
            $currentShiftType = 'AM';
        }
        $CodDate = [];
        $amDateCodDate = date('Y-m-d', strtotime('+1 day'));
        $pmDateCodDate = date('Y-m-d', strtotime('+1 day'));
        $nocDateCodDate = date('Y-m-d', strtotime('+1 day'));
        $shiftSort = array('AM', 'PM', 'NOC');
        if ($currentShiftType == 'AM') {
            $shiftSort = array('PM', 'NOC', 'AM');
            $amDateCodDate = date('Y-m-d', strtotime('+1 day'));
            $pmDateCodDate = date('Y-m-d');
            $nocDateCodDate = date('Y-m-d');
            $CodDate['AM'] = $amDateCodDate;
            $CodDate['PM'] = $pmDateCodDate;
            $CodDate['NOC'] = $nocDateCodDate;
        } else if ($currentShiftType == 'PM') {
            $shiftSort = array('NOC', 'AM', 'PM');
            $amDateCodDate = date('Y-m-d', strtotime('+1 day'));
            $pmDateCodDate = date('Y-m-d', strtotime('+1 day'));
            $nocDateCodDate = date('Y-m-d');
            $CodDate['AM'] = $amDateCodDate;
            $CodDate['PM'] = $pmDateCodDate;
            $CodDate['NOC'] = $nocDateCodDate;
        } else if ($currentShiftType == 'NOC') {
            $shiftSort = array('AM', 'PM', 'NOC');
            $amDateCodDate = date('Y-m-d', strtotime('+1 day'));
            $pmDateCodDate = date('Y-m-d', strtotime('+1 day'));
            $nocDateCodDate = date('Y-m-d', strtotime('+1 day'));
            $CodDate['AM'] = $amDateCodDate;
            $CodDate['PM'] = $pmDateCodDate;
            $CodDate['NOC'] = $nocDateCodDate;
        }

        $shiftData['AM'] = DB::table('scheduled_shift_data')
            ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
            ->join('users', 'nurses.user_id', '=', 'users.id')
            ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
            ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name')
            ->where('scheduled_shift_data.shift_id', 'AM')
            ->where('scheduled_shift_data.client_id', $client_id)
            ->whereIn('scheduled_shift_data.status', [1, 3])
            ->whereDate('scheduled_shift_data.shift_date', '>=', $amDateCodDate)
            ->orderBy('scheduled_shift_data.shift_date', 'ASC')
            ->limit(3)
            ->get();

        $shiftData['PM'] = DB::table('scheduled_shift_data')
            ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
            ->join('users', 'nurses.user_id', '=', 'users.id')
            ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
            ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name')
            ->where('scheduled_shift_data.shift_id', 'PM')
            ->where('scheduled_shift_data.client_id', $client_id)
            ->whereDate('scheduled_shift_data.shift_date', '>=', $pmDateCodDate)
            ->whereIn('scheduled_shift_data.status', [1, 3])
            ->orderBy('scheduled_shift_data.shift_date', 'ASC')
            ->limit(3)
            ->get();

        $shiftData['NOC'] = DB::table('scheduled_shift_data')
            ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
            ->join('users', 'nurses.user_id', '=', 'users.id')
            ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
            ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name')
            ->where('scheduled_shift_data.shift_id', 'NOC')
            ->where('scheduled_shift_data.client_id', $client_id)
            ->whereDate('scheduled_shift_data.shift_date', '>=', $nocDateCodDate)
            ->whereIn('scheduled_shift_data.status', [1, 3])
            ->orderBy('scheduled_shift_data.shift_date', 'ASC')
            ->limit(3)
            ->get();


        if ($total_nurses <= 0) {
            $total_cancel_nurses = 0;
            $total_shift = 0;
            $cancel_shifts = 0;
            $confirmed_shifts = 0;
            $notConfirmed_shifts = 0;
            $inProgress_shifts = 0;
        }

        return view('dashboard.client_dashboard', compact('client_count', 'nurse_count', 'total_shift', 'cancel_shifts', 'confirmed_shifts', 'notConfirmed_shifts', 'inProgress_shifts', 'activityLogs', 'next_am_shift', 'next_pm_shift', 'next_noc_shift', 'total_nurses', 'total_cancel_nurses', 'shiftData', 'shiftSort', 'CodDate'));
    }

    public function nurseRender(Request $request)
    {
        $dt = Carbon::now();

        $client_id = session('client_id');
        $client_count = DB::table('clients')->count();
        $nurse_count = DB::table('nurses')->count();
        $nurse_status = NurseTimer::where('nurse_id', \Auth::user()->id)->where('date', date('d-m-Y'))->latest()->first();

        $nurse_timer_status = $nurse_status->timer_status ?? '';
        $nurse_break_status = $nurse_status->break_status ?? '';

        $upcoming_holidays = DB::table('holidays')
            ->where('start_holiday', '>=', $dt->toDateString())
            ->where('is_deleted', 0)
            ->orderBy('start_holiday', 'asc')
            ->limit(3)
            ->get();

        // $upcoming_holidays = DB::select("select * from `holidays` where `is_deleted` = 0 and FIND_IN_SET(approved_by, $client_id) order by `start_holiday` asc limit 3");
        // dd($upcoming_holidays);

        $nurse_id = \Auth::user()->id;
        $current_time = date('A');
        $current_date = $dt->format('Y-m-d');

        $current_shift_type = $this->getCurrentShiftType();
        $am_pm_noc = $current_shift_type ?? $this->getTimePostfix();

        if ($am_pm_noc == "NOC") {
            $DateCodDate = date('Y-m-d', strtotime('+1 day'));
        } else {
            $DateCodDate = date('Y-m-d');
        }
        $next_nurse_shift = DB::table('scheduled_shift_data')
            ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
            ->join('users', 'scheduled_shift_data.client_id', '=', 'users.id')
            ->join('nurses_position', 'scheduled_shift_data.position_id', '=', 'nurses_position.id')
            ->where('nurses.user_id', $nurse_id)
            ->whereIn('scheduled_shift_data.shift_id', $this->getLeftShiftType($am_pm_noc))
            ->where('scheduled_shift_data.status', 1)
            ->whereDate('scheduled_shift_data.shift_date', '>=', $DateCodDate)
            ->select('scheduled_shift_data.*', 'users.name as user_name', 'users.avatar as avatar', 'users.status as status', 'nurses_position.position_name as nurses_position_name')
            ->orderBy('shift_date', 'ASC')
            ->limit(3)
            ->get();

        $current_shift = DB::table('scheduled_shift_data')
            ->join('nurses', 'nurses.id', '=', 'scheduled_shift_data.nurse_id')
            ->where('scheduled_shift_data.shift_id', $am_pm_noc)
            ->where('scheduled_shift_data.shift_date', $current_date)
            ->where('nurses.user_id', $nurse_id)
            ->get()->first();


        $finished_shift = DB::table('nurse_timer')
            ->where('nurse_id', $nurse_id)
            ->where('date', $dt->format('d-m-Y'))
            ->latest()->get()->first();

        if (!empty($finished_shift)) {

            $shift = DB::table('shifts')->where('client_id', 1 ?? $finished_shift->client_id)->where('shift_type', $finished_shift->shift_id)->where('nurse_position', $finished_shift->position_id)->get(['end_time'])->first();
            $shift_end_time = date('h:i:s', strtotime($shift->end_time));
        }

        $shift_data = null;
        $ontime_status = 0;
        $mail = false;
        $currentDate = date("d-m-Y");

        if (!empty($finished_shift) && empty($finished_shift->clock_out) && $finished_shift->shift_id != $current_shift->shift_id && $finished_shift->position_id != $current_shift->position_id) {
            $data = NurseTimer::find($finished_shift->id);
            $data->clock_out = $shift_end_time ?? '-';
            $data->comments = 'Automatic check-out';
            $data->timer_status = 4 ?? '-';
            if ($data->update()) {
                $mail = true;
            }
        } elseif (!empty($finished_shift) && empty($finished_shift->clock_out) && $finished_shift->shift_id != $am_pm_noc) {

            $data = NurseTimer::find($finished_shift->id);
            $data->clock_out = $shift_end_time ?? '-';
            $data->comments = 'Automatic check-out';
            $data->timer_status = 4 ?? '-';
            if ($data->update()) {
                $mail = true;
            }
        } else {
            false;
        }

        if ($mail) {
            $data = NurseTimer::where('id', $finished_shift->id)->get()->first();
            $client = User::where('id', $data->client_id)->get()->first();
            Session::forget('counted_total_time');

            $this->sendMail('mail.timer_mail', [
                'nurse_name' => auth()->user()->name,
                'shift_date' => $finished_shift->date,
                'arrived' => $data->clock_in,
                'departed' => $data->clock_out,
                'lunch' => 30,
            ], 'Time Sheet Status', [$client->email, 'test34@yopmail.com']);
        }

        if (!empty($current_shift)) {

            $shift_data = DB::table('shifts')
                ->where('client_id', $current_shift->client_id ?? 1)
                ->where('shift_type', $current_shift->shift_id)
                ->where('nurse_position', $current_shift->position_id)
                ->get()->first();

            $ontime_status = $this->handleOntimeStatus($shift_data, $current_shift->client_id);
        }

        return view('dashboard.nurse_dashboard', compact('client_count', 'nurse_count', 'nurse_timer_status', 'upcoming_holidays', 'next_nurse_shift', 'nurse_break_status', 'current_shift', 'shift_data', 'ontime_status'));
    }

    public function generatePDF(Request $request)
    {
        // $data = ['title' => 'Welcome to ItSolutionStuff.com'];
        // $pdf = PDF::loadView('payroll.salaryview', $data);
        // return $pdf->download('text.pdf');
        // selecting PDF view
        $pdf = PDF::loadView('payroll.salaryview');
        // download pdf file
        return $pdf->download('pdfview.pdf');
    }
    public function set_client_ssession(Request $request)
    {
        $client_id = $_POST['client_id'];
        Session::put('client_id', $client_id);
    }

    public function getTimePostfix()
    {
        $dt = Carbon::now();
        $postfix = $dt->format('A');
        $current_time = $dt->format('H:i a');
        $current_timestamp = strtotime("now");

        // $current_timestamp = strtotime($current_time);
        $nurse = DB::table('nurses')
            ->where('user_id', auth()->user()->id)
            ->get('position_id')->first();

        $shifts = DB::table('shifts')
            ->where('client_id', 1 ?? session('client_id'))
            ->where('nurse_position', $nurse->position_id)
            ->get()->toArray();
        foreach ($shifts as $shift) {

            if ($current_timestamp >= strtotime($shift->start_time) && $current_timestamp < strtotime($shift->end_time)) {
                $postfix = $dt->format('A');

                if ($shift->shift_type == "NOC") {
                    $postfix = "NOC";
                }
            }
        }
        return $postfix;
    }

    public function handleOntimeStatus($data, $client_id)
    {

        if ($data) {
            $checked_in = NurseTimer::where('nurse_id', \Auth::user()->id)
                ->where('date', date('d-m-Y'))
                ->where('client_id', $client_id)
                ->where('position_id', $data->nurse_position)
                ->where('shift_id', $data->shift_type)
                ->latest()->first();

            if (!empty($checked_in)) {
                $status = $checked_in->ontime_status;
            } else {
                $status = 0;
            }
        } else {
            $status = 0;
        }
        return $status;
    }

    public function getLeftShiftType($shift)
    {
        $shift_arr = ["AM", "PM", "NOC"];

        if ($shift == "AM") {
            $shift_arr = array_diff($shift_arr, ["AM"]);
        } elseif ($shift == "PM") {
            $shift_arr = array_diff($shift_arr, ["AM", "PM"]);
        } else {
            $shift_arr;
        }
        return $shift_arr;
    }

    public function getCurrentShiftType()
    {
        $nurse_id = auth()->user()->id;
        $current_timestamp = strtotime("now");
        $current_type = "AM";

        $todays_shifts = DB::table('scheduled_shift_data')
            ->join('nurses', 'scheduled_shift_data.nurse_id', '=', 'nurses.id')
            ->where('nurses.user_id', $nurse_id)
            ->where('scheduled_shift_data.shift_date', date('Y-m-d'))
            ->get(['scheduled_shift_data.client_id', 'scheduled_shift_data.position_id', 'scheduled_shift_data.shift_id'])->toArray();
        if (!empty($todays_shifts)) {

            foreach ($todays_shifts as $shift) {

                // dump($shift);
                $shift_data = DB::table('shifts')->where('client_id', $shift->client_id)->where('nurse_position', $shift->position_id)
                    ->where('shift_type', $shift->shift_id)->get(['shift_type', 'start_time', 'end_time'])->first();
                // dump($shift_data);

                if ($current_timestamp >= strtotime($shift_data->start_time) && $current_timestamp < strtotime($shift_data->end_time)) {
                    $current_type = $shift_data->shift_type;
                } else {
                    $current_type = "AM";
                }
            }
        }
        return $current_type;
    }
}
