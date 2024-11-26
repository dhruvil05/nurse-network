<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\Holiday;
use App\Models\ActivityLog;
use App\Models\User;
use Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use DB;

class HolidayController extends Controller
{
    public function checkUserRoleIsAdmin($id) {
        $user = User::find($id);
        return $user->role_name == "Admin" ? true : false; 

    }
    
    /** holidays page */
    public function holiday(Request $request)
    {
        $client_id = session('client_id');
        $status = $request->status;

        if (Auth::user()->role_id == 1) {
            if($this->checkUserRoleIsAdmin($client_id)) {
                $holiday = Holiday::where('is_deleted', 0)->latest('start_holiday')->get();
            }else{
                $holiday = DB::select("SELECT * FROM holidays where is_deleted = 0 and FIND_IN_SET($client_id, `approved_by`) order by start_holiday desc");
            }
            return view('employees.holidays', compact('holiday'));
        } else {
            if ($status == 'approved') {
                $holiday = DB::select("SELECT * FROM holidays where is_deleted = 0 and FIND_IN_SET($client_id, `approved_by`) order by start_holiday desc");
                // dd($holiday);
                return view('employees.holidays', compact('holiday', 'status'));
            } else {
                $holiday = DB::select("SELECT * FROM holidays where is_deleted = 0 and (NOT FIND_IN_SET($client_id, `approved_by`) OR approved_by IS NULL) order by start_holiday desc");
                return view('employees.holidays', compact('holiday', 'status'));
            }
        }
    }

    public function dateFormat($date)
    {
        $carbonDate = Carbon::createFromFormat('m/d/Y', $date);
        $formattedDate = $carbonDate->format('Y-m-d');

        return $formattedDate;
    }

    /** save record */
    public function saveRecord(Request $request)
    {
        // dd(json_decode($request->set_shifts));
        DB::beginTransaction();
        try {
            $shifts = json_decode($request->set_shifts);
            $client_id = Session::get('client_id');


            if (!empty($shifts)) {

                foreach ($shifts as $key => $value) {
                    $holiday = new Holiday;
                    $holiday->client_id = $client_id;
                    $holiday->name_holiday = $request->nameHoliday;
                    $holiday->start_holiday  = $this->dateFormat($key);
                    $holiday->end_holiday  =  $this->dateFormat($key);
                    $holiday->shift_name  = isset($value) && is_array($value) ? implode(',', $value) : NULL;
                    $holiday->save();
                }
            } else {
                // $shift_name = ["AM","PM","NOC"];

                $holiday = new Holiday;
                $holiday->client_id = $client_id;
                $holiday->name_holiday = $request->nameHoliday;
                $holiday->start_holiday  = $request->holiday_startDate;
                $holiday->end_holiday  = $request->holiday_endDate;
                $holiday->shift_name  = isset($shift_name) && is_array($shift_name) ? implode(',', $shift_name) : NULL;
                $holiday->save();
            }
            // $holiday->holiday_startTime  = $request->holiday_startTime;
            // $holiday->holiday_endTime  = $request->holiday_endTime;
            // $holiday->save();

            $activityMsg = "user has added holiday for $holiday->name_holiday for $holiday->start_holiday";
            $activity = new ActivityLog();
            $activity->activityLogs(Auth::user()->id, $activityMsg, $holiday, true);

            DB::commit();
            Toastr::success('Create new holiday successfully :)', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Add Holiday fail :)', 'Error');
            return redirect()->back();
        }
    }

    /** update record */
    public function updateRecord(Request $request)
    {
        DB::beginTransaction();
        try {
            $id           = $request->id;
            $holidayName  = $request->holidayName;
            $holidayStartDate  = $request->holidayStartDate;
            $holidayEndDate  = $request->holidayEndDate;
            $shiftName  = isset($request->shiftName) && is_array($request->shiftName) ? implode(',', $request->shiftName) : NULL;
            // $holidayStartTime  = $request->holidayStartTime;
            // $holidayEndTime  = $request->holidayEndTime;

            $update = [

                'id'           => $id,
                'name_holiday' => $holidayName,
                'start_holiday' => $holidayStartDate,
                'end_holiday' => $holidayEndDate,
                'shift_name' => $shiftName,
                // 'holiday_startTime' => $holidayStartTime,
                // 'holiday_endTime' => $holidayEndTime,
            ];

            Holiday::where('id', $request->id)->update($update);

            $activityMsg = "user has updated holiday $holidayName";
            $activity = new ActivityLog();
            $activity->activityLogs(Auth::user()->id, $activityMsg, $update, true);

            DB::commit();
            Toastr::success('Holiday updated successfully :)', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Something went wrong, please try again', 'Error');
            return redirect()->back();
        }
    }

    public function deleteRecord(Request $request)
    {
        $id = $request->user_id;
        $holiday = DB::table('holidays')->where('id', $id)->update(['is_deleted' => 1]);
        if ($holiday) {

            $activityMsg = "user has Deleted Holiday";
            $activity = new ActivityLog();
            $activity->activityLogs(Auth::user()->id, $activityMsg, $holiday);

            Toastr::success('Holiday deleted successfully', 'Success');
            return redirect()->back();
        } else {
            Toastr::error('Something went wrong, please try again', 'Error');
            return redirect()->back();
        }
    }

    public function updateHolidayStatus(Request $request)
    {
        $id = $request->id;
        $status = $request->status;
        $client_id = session('client_id');

        if ($status == 'Approve') {
            $holiday = Holiday::where('id', $id)->first();
            // dd($holiday);
            $holiday_declined = $holiday->decline_by;
            $array_data = explode(',', $holiday_declined);
            if (in_array($client_id, $array_data)) {

                $data = array_diff($array_data, [$client_id]);

                $new_array = implode(',', $data);

                $holiday->decline_by = $new_array;
            }

            if (!empty($holiday->approved_by)) {
                $holiday->approved_by = $holiday->approved_by . ',' . $client_id;
            } else {
                $holiday->approved_by = $client_id;
            }

            if ($holiday->update()) {
                $activityMsg = "user has approve holiday for $holiday->name_holiday for $holiday->start_holiday";
                $activity = new ActivityLog();
                $activity->activityLogs(Auth::user()->id, $activityMsg, $holiday, true);
                return response()->json(['status' => 1, 'message' => 'Holiday is approve successfully']);
            } else {
                return response()->json(['status' => 0, 'message' => 'Holiday is decline successfully :)']);
            }
        } else {
            $holiday = Holiday::where('id', $id)->first();

            $holiday_approved = $holiday->approved_by;
            $array_data = explode(',', $holiday_approved);
            if (in_array($client_id, $array_data)) {
                $data = array_diff($array_data, [$client_id]);
                $new_array = implode(',', $data);
                $holiday->approved_by = $new_array;
                // dd($new_array);
            }
            // dd($array_data);

            if (!empty($holiday->decline_by)) {
                $holiday->decline_by = $holiday->decline_by . ',' . $client_id;
            } else {
                $holiday->decline_by = $client_id;
            }

            if ($holiday->update()) {
                $activityMsg = "user has decline holiday for $holiday->name_holiday for $holiday->start_holiday";
                $activity = new ActivityLog();
                $activity->activityLogs(Auth::user()->id, $activityMsg, $holiday, true);
                return response()->json(['status' => 1, 'message' => 'Holiday is decline successfully :)']);
            } else {
                return response()->json(['status' => 0, 'message' => 'Failed to update holiday status:)']);
            }
        }
    }
}
