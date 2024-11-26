<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nurse;
use App\Models\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use App\Traits\SendMail;

class NurseController extends Controller
{
    use SendMail;
    protected $id;
    protected $search;
    protected $states = [];

    public function checkUniqueEmail(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if ($user) {
            echo 'false';
        } else {
            echo 'true';
        }
    }

    public function getAllNurses(Request $request)
    {
        $client_id = Session::get('client_id');

        if (Route::currentRouteName() == 'nurses-search') {
            $this->search = $request->get('search');
            $states = $request->states;
            if (empty($this->search) && empty($states)) {
                return redirect()->route('nurses');
            }
            $nurses = Nurse::with('user')
                ->join('nurses_position', 'nurses_position.id', '=', 'nurses.position_id')
                ->whereHas('user', function ($query) {
                    $query->where('is_deleted', 0)->where('name', 'like', '%' . $this->search . '%');
                })
                ->where(function ($query) use ($states) {
                    if (!empty($states)) {
                        $query->whereIn('nurses.position_id', $states);
                    }
                })
                ->get()->toArray();
        } else {
            $nurses = Nurse::with('user')->whereHas('user', function ($query) {
                $query->where('is_deleted', 0);
            })->join('nurses_position', 'nurses_position.id', '=', 'nurses.position_id')->get()->toArray();
        }

        $nurse_positions = DB::select('select id, position_name from nurses_position where is_delete = 0');

        return view('nurse.allNurses')->with(['nurses' => $nurses, 'search' => $this->search ?? '', 'nurse_positions' => $nurse_positions, 'selected_pos' => $states ?? []]);
    }

    public function getAddNurseForm()
    {
        $client_id = Session::get('client_id');

        $client_id = 1 ?? $client_id;

        $positions = DB::select("select * from nurses_position where is_delete = 0 ORDER BY id DESC");

        return view('nurse.addNurse', compact('positions'));
    }

    public function storeAddNurseForm(Request $request)
    {

        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|string|email|max:255|unique:users',
            'phone_number' => 'required',
            'location'  => 'required',
            'nurse_position' => 'required',
            // 'gender' => 'required',
            // 'date_of_birth' => 'required',
        ]);

        $client_id = Session::get('client_id');

        $getDate = new \DateTime($request->join_date);
        $date = $getDate->format('d-m-Y');

        // $getDateOfBirth = new \DateTime($request->date_of_birth);
        // $dateofbirth = $getDateOfBirth->format('d-m-Y');

        $allowedfileExtension = ['jpg', 'png', 'jpeg'];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $profile = time() . "image_$client_id." . $image->getClientOriginalExtension();
            $extension = $image->getClientOriginalExtension();
            $check = in_array($extension, $allowedfileExtension);
            if ($check) {
                $image->move(public_path('images/nurse_profile'), $profile);
                $ProfileImagePath = "images/nurse_profile/$profile";
            }
        }
        $user = new User();
        $user->name = $request->name ?? NULL;
        $user->email = $request->email ?? NULL;
        $user->phone_number = $request->phone_number ?? NULL;
        $user->join_date = $date ?? NULL;
        // $user->gender = $request->gender ?? NULL;
        // $user->date_of_birth = $dateofbirth ?? NULL;
        $user->role_name = "Nurse";
        $user->role_id = 3;
        $user->avatar = $ProfileImagePath ?? "images/nurse_profile/photo_defaults.jpg";
        $user->status = "Pending";

        if (!$user->save()) {
            Toastr::error('Something went wrong, try again', 'Error');
            return redirect()->back();
        } else {
            $userId = $user->id;
            $destinationPath = 'images/nurse_document';
            $allowedfileExtension = ['jpg', 'png', 'jpeg'];

            if ($request->hasFile('certificates_from_nursing_schools')) {
                $image = $request->file('certificates_from_nursing_schools');
                $NursingSchoolImagePath = time() . "_certificates_from_nursing_schools_$client_id." . $image->getClientOriginalExtension();
                $extension = $image->getClientOriginalExtension();
                $check = in_array($extension, $allowedfileExtension);
                if ($check) {
                    $image->move(public_path($destinationPath), $NursingSchoolImagePath);
                    $NursingSchoolImagePath = "images/nurse_document/$NursingSchoolImagePath";
                }
            }
            if ($request->hasFile('professional_certification_document')) {
                $image = $request->file('professional_certification_document');
                $ProfessionalImagePath = time() . "_professional_certification_document_$client_id." . $image->getClientOriginalExtension();
                $extension = $image->getClientOriginalExtension();
                $check = in_array($extension, $allowedfileExtension);
                if ($check) {
                    $image->move(public_path($destinationPath), $ProfessionalImagePath);
                    $ProfessionalImagePath = "images/nurse_document/$ProfessionalImagePath";
                }
            }
            if ($request->hasFile('nursing_license_certification')) {
                $image = $request->file('nursing_license_certification');
                $NursingLicenseImagePath = time() . "_nursing_license_certification_$client_id." . $image->getClientOriginalExtension();
                $extension = $image->getClientOriginalExtension();
                $check = in_array($extension, $allowedfileExtension);
                if ($check) {
                    $image->move(public_path($destinationPath), $NursingLicenseImagePath);
                    $NursingLicenseImagePath = "images/nurse_document/$NursingLicenseImagePath";
                }
            }
            if ($request->hasFile('driving_licence')) {
                $image = $request->file('driving_licence');
                $DrivingLicenceImagePath = time() . "_driving_licence_$client_id." . $image->getClientOriginalExtension();
                $extension = $image->getClientOriginalExtension();
                $check = in_array($extension, $allowedfileExtension);
                if ($check) {
                    $image->move(public_path($destinationPath), $DrivingLicenceImagePath);
                    $DrivingLicenceImagePath = "images/nurse_document/$DrivingLicenceImagePath";
                }
            }
            if ($request->hasFile('passport')) {
                $image = $request->file('passport');
                $PassportImagePath = time() . "_passport_$client_id." . $image->getClientOriginalExtension();
                $extension = $image->getClientOriginalExtension();
                $check = in_array($extension, $allowedfileExtension);
                if ($check) {
                    $image->move(public_path($destinationPath), $PassportImagePath);
                    $PassportImagePath = "images/nurse_document/$PassportImagePath";
                }
            }
            if ($request->hasFile('immunization_records')) {
                $image = $request->file('immunization_records');
                $ImmunizationImagePath = time() . "_immunization_records_$client_id." . $image->getClientOriginalExtension();
                $extension = $image->getClientOriginalExtension();
                $check = in_array($extension, $allowedfileExtension);
                if ($check) {
                    $image->move(public_path($destinationPath), $ImmunizationImagePath);
                    $ImmunizationImagePath = "images/nurse_document/$ImmunizationImagePath";
                }
            }
            if ($request->hasFile('work_contract_aggrement')) {
                $image = $request->file('work_contract_aggrement');
                $WorContractImagePath = time() . "_work_contract_aggrement_$client_id." . $image->getClientOriginalExtension();
                $extension = $image->getClientOriginalExtension();
                $check = in_array($extension, $allowedfileExtension);
                if ($check) {
                    $image->move(public_path($destinationPath), $WorContractImagePath);
                    $WorContractImagePath = "images/nurse_document/$WorContractImagePath";
                }
            }

            $nurse = new Nurse();
            $nurse->user_id = $userId;
            $nurse->client_id = $client_id;
            $nurse->position_id = $request->nurse_position;
            $nurse->insurance_policy_number = $request->insurance_policy_number ?? NULL;
            $nurse->agreement = $request->agreement ?? NULL;
            $nurse->location = $request->location ?? NULL;
            $nurse->certificates_from_nursing_schools = $NursingSchoolImagePath ?? NULL;
            $nurse->professional_certification_document = $ProfessionalImagePath ?? NULL;
            $nurse->nursing_license_certification = $NursingLicenseImagePath ?? NULL;
            $nurse->driving_licence = $DrivingLicenceImagePath ?? NULL;
            $nurse->passport = $PassportImagePath ?? NULL;
            $nurse->immunization_records = $ImmunizationImagePath ?? NULL;
            $nurse->work_contract_aggrement = $WorContractImagePath ?? NULL;
            if ($nurse->save()) {

                $activityMsg = "user has added New nurse $user->name";
                $data = ['user' => $user, 'nurse' => $nurse];
                $activity = new ActivityLog();
                $activity->activityLogs(Auth::user()->id, $activityMsg, $data, true);

                $token = Str::random(60);
                \DB::table('password_resets')->insert(
                    ['email' => $request->email, 'token' => $token, 'created_at' => Carbon::now()]
                );

                $this->sendMail('mail.generate_password', ['token' => $token], 'Generate Password', $request->email);

                // if (!$mail) {
                //     \DB::rollback();
                //     Toastr::error('Something went wrong, try again', 'Error');
                //     return redirect()->route('nurses');
                // }
                // \Mail::send('auth.verify', ['token' => $token], function ($message) use ($request) {
                //     $message->from(env('MAIL_FROM_ADDRESS'));
                //     $message->to($request->email);
                //     /** input your email to send */
                //     $message->subject('Generate Password Notification');
                // });
                Toastr::success('Nurse has been stored,Please Check Mail', 'Success');
                return redirect()->route('nurses');
            } else {
                Toastr::error('Something went wrong, try again', 'Error');
                return redirect()->back();
            }
        }
    }

    public function editNurseForm($id)
    {
        if (!empty($id)) {;
            $client_id = Session::get('client_id');

            $this->id = $id;
            $nurse = Nurse::with('user')->whereHas('user', function ($query) {
                $query->where('id', $this->id)->where('is_deleted', 0);
            })->get()->first();

            // $positions = DB::select("select * from nurses_position where client_id = '$client_id' AND is_delete = 0 ORDER BY id DESC");
            $positions = DB::select("select * from nurses_position where is_delete = 0 ORDER BY id DESC");

            if (!empty($nurse)) {
                return view('nurse.editNurse', compact('positions'))->with(['nurse' => $nurse]);
            } else {
                Toastr::error('Nurse Not Found', 'Error');
                return redirect()->back();
            }
        } else {
            Toastr::error('Try again', 'Error');
            return redirect()->back();
        }
    }

    public function storeEditNurseForm(Request $request, $id)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'phone_number' => 'required',
            'location'  => 'required',
            'nurse_position' => 'required',
            // 'gender' => 'required',
            // 'date_of_birth' => 'required',
        ]);

        if (!empty($id)) {
            $client_id = Session::get('client_id');

            $this->id = $id;
            $allowedfileExtension = ['jpg', 'png', 'jpeg'];

            $getDate = new \DateTime($request->join_date);
            $date = $getDate->format('d-m-Y');

            // $getDateOfBirth = new \DateTime($request->date_of_birth);
            // $dateofbirth = $getDateOfBirth->format('d-m-Y');

            $nurse = Nurse::with('user')->whereHas('user', function ($query) {
                $query->where('id', $this->id)->where('is_deleted', 0);
            })->get()->first();

            $user = User::where('id', $this->id)->get()->first();

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $profile = time() . "image_$client_id." . $image->getClientOriginalExtension();
                $extension = $image->getClientOriginalExtension();
                $check = in_array($extension, $allowedfileExtension);
                if ($check) {
                    $image->move(public_path('images/nurse_profile'), $profile);
                    $ProfileImagePath = "images/nurse_profile/$profile";
                }
            }

            $user->name = $request->name;
            $user->phone_number = $request->phone_number;
            $user->join_date = $date;
            // $user->gender = $request->gender;
            // $user->date_of_birth = $dateofbirth;
            $user->role_name = "Nurse";
            $user->role_id = 3;
            $user->avatar = $ProfileImagePath ?? "images/nurse_profile/photo_defaults.jpg";
            $user->status = "Active";

            if (!$user->update()) {
                Toastr::error('Something went wrong, try again', 'Error');
                return redirect()->back();
            } else {
                $destinationPath = 'images/nurse_document';
                $allowedfileExtension = ['jpg', 'png', 'jpeg'];

                if ($request->hasFile('certificates_from_nursing_schools')) {
                    $image = $request->file('certificates_from_nursing_schools');
                    $NursingSchoolImagePath = time() . "_certificates_from_nursing_schools_$client_id." . $image->getClientOriginalExtension();
                    $extension = $image->getClientOriginalExtension();
                    $check = in_array($extension, $allowedfileExtension);
                    if ($check) {
                        $image->move(public_path($destinationPath), $NursingSchoolImagePath);
                        if (\File::exists(public_path($nurse->certificates_from_nursing_schools))) {
                            \File::delete(public_path($nurse->certificates_from_nursing_schools));
                        }
                        $NursingSchoolImagePath = "images/nurse_document/$NursingSchoolImagePath";
                    }
                }
                if ($request->hasFile('professional_certification_document')) {
                    $image = $request->file('professional_certification_document');
                    $ProfessionalImagePath = time() . "_professional_certification_document_$client_id." . $image->getClientOriginalExtension();
                    $extension = $image->getClientOriginalExtension();
                    $check = in_array($extension, $allowedfileExtension);
                    if ($check) {
                        $image->move(public_path($destinationPath), $ProfessionalImagePath);
                        if (\File::exists(public_path($nurse->professional_certification_document))) {
                            \File::delete(public_path($nurse->professional_certification_document));
                        }
                        $ProfessionalImagePath = "images/nurse_document/$ProfessionalImagePath";
                    }
                }
                if ($request->hasFile('nursing_license_certification')) {
                    $image = $request->file('nursing_license_certification');
                    $NursingLicenseImagePath = time() . "_nursing_license_certification_$client_id." . $image->getClientOriginalExtension();
                    $extension = $image->getClientOriginalExtension();
                    $check = in_array($extension, $allowedfileExtension);
                    if ($check) {
                        $image->move(public_path($destinationPath), $NursingLicenseImagePath);
                        if (\File::exists(public_path($nurse->nursing_license_certification))) {
                            \File::delete(public_path($nurse->nursing_license_certification));
                        }
                        $NursingLicenseImagePath = "images/nurse_document/$NursingLicenseImagePath";
                    }
                }
                if ($request->hasFile('driving_licence')) {
                    $image = $request->file('driving_licence');
                    $DrivingLicenceImagePath = time() . "_driving_licence_$client_id." . $image->getClientOriginalExtension();
                    $extension = $image->getClientOriginalExtension();
                    $check = in_array($extension, $allowedfileExtension);
                    if ($check) {
                        $image->move(public_path($destinationPath), $DrivingLicenceImagePath);
                        if (\File::exists(public_path($nurse->driving_licence))) {
                            \File::delete(public_path($nurse->driving_licence));
                        }
                        $DrivingLicenceImagePath = "images/nurse_document/$DrivingLicenceImagePath";
                    }
                }
                if ($request->hasFile('passport')) {
                    $image = $request->file('passport');
                    $PassportImagePath = time() . "_passport_$client_id." . $image->getClientOriginalExtension();
                    $extension = $image->getClientOriginalExtension();
                    $check = in_array($extension, $allowedfileExtension);
                    if ($check) {
                        $image->move(public_path($destinationPath), $PassportImagePath);
                        if (\File::exists(public_path($nurse->passport))) {
                            \File::delete(public_path($nurse->passport));
                        }
                        $PassportImagePath = "images/nurse_document/$PassportImagePath";
                    }
                }
                if ($request->hasFile('immunization_records')) {
                    $image = $request->file('immunization_records');
                    $ImmunizationImagePath = time() . "_immunization_records_$client_id." . $image->getClientOriginalExtension();
                    $extension = $image->getClientOriginalExtension();
                    $check = in_array($extension, $allowedfileExtension);
                    if ($check) {
                        $image->move(public_path($destinationPath), $ImmunizationImagePath);
                        if (\File::exists(public_path($nurse->immunization_records))) {
                            \File::delete(public_path($nurse->immunization_records));
                        }
                        $ImmunizationImagePath = "images/nurse_document/$ImmunizationImagePath";
                    }
                }
                if ($request->hasFile('work_contract_aggrement')) {
                    $image = $request->file('work_contract_aggrement');
                    $WorContractImagePath = time() . "_work_contract_aggrement_$client_id." . $image->getClientOriginalExtension();
                    $extension = $image->getClientOriginalExtension();
                    $check = in_array($extension, $allowedfileExtension);
                    if ($check) {
                        $image->move(public_path($destinationPath), $WorContractImagePath);
                        if (\File::exists(public_path($nurse->work_contract_aggrement))) {
                            \File::delete(public_path($nurse->work_contract_aggrement));
                        }
                        $WorContractImagePath = "images/nurse_document/$WorContractImagePath";
                    }
                }
                $nurse->position_id = $request->nurse_position;
                $nurse->insurance_policy_number = $request->insurance_policy_number;
                $nurse->agreement = $request->agreement;
                $nurse->location = $request->location;
                $nurse->certificates_from_nursing_schools = $NursingSchoolImagePath ?? $nurse->certificates_from_nursing_schools;
                $nurse->professional_certification_document = $ProfessionalImagePath ?? $nurse->professional_certification_document;
                $nurse->nursing_license_certification = $NursingLicenseImagePath ?? $nurse->nursing_license_certification;
                $nurse->driving_licence = $DrivingLicenceImagePath ?? $nurse->driving_licence;
                $nurse->passport = $PassportImagePath ?? $nurse->passport;
                $nurse->immunization_records = $ImmunizationImagePath ?? $nurse->immunization_records;
                $nurse->work_contract_aggrement = $WorContractImagePath ?? $nurse->work_contract_aggrement;
                if ($nurse->update()) {

                    $activityMsg = "user has upated nurse $user->name";
                    $data = ['user' => $user, 'nurse' => $nurse];
                    $activity = new ActivityLog();
                    $activity->activityLogs(Auth::user()->id, $activityMsg, $data, true);

                    Toastr::success('Nurse has been updated', 'Success');
                    return redirect()->route('nurses');
                } else {
                    Toastr::error('Something went wrong, try again', 'Error');
                    return redirect()->back();
                }
            }
        } else {
            Toastr::error('Something went wrong, try again', 'Error');
            return redirect()->back();
        }
    }

    public function getEditForm(Request $request)
    {

        return view('nurse.editNurse');
    }

    public function nurseDelete(Request $request)
    {
        if (!empty($request->id)) {
            $isDeleted = User::where('id', $request->id)->update(['is_deleted' => 1]);
            if ($isDeleted) {

                $activityMsg = "user has deleted Nurse";
                $activity = new ActivityLog();
                $activity->activityLogs(Auth::user()->id, $activityMsg, $isDeleted, true);

                Toastr::success('Nurse has been deleted', 'Success');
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
    public function show_nursePosition()
    {
        $client_id = Session::get('client_id');
        $positions = DB::select("select * from nurses_position where  is_delete = 0 ");
        return view('nurse.show_nursePosition', compact('positions'));
    }
    public function add_nuresePosition(Request $request)
    {
        $request->validate([
            'nurse_position' => 'required|string|max:255',
        ]);

        $client_id = Session::get('client_id');
        $nurse_position = $request->get('nurse_position') ? $request->get('nurse_position') : '';
        $date = date('Y-m-d H:i:s');

        $update = DB::insert("INSERT INTO nurses_position (position_name,client_id,created_at)
                    VALUES ('$nurse_position','1','$date')");

        if ($update) {

            $activityMsg = "user has created nurse position $nurse_position";
            $activity = new ActivityLog();
            $activity->activityLogs(Auth::user()->id, $activityMsg, $update, true);

            Toastr::success('Nurse Position added Successfully.', 'Success');
            // Session::flash('alert', ['success', 'Nurse Position added Successfully.']);
            return redirect()->route('nurses/show_nursePosition');
        } else {
            Toastr::error('Something went wrong.Please try again.', 'Success');
            // Session::flash('alert', ['error', 'Something went wrong.Please try again.']);
            return redirect()->route('nurses/show_nursePosition');
        }
    }
    public function edit_nuresePosition(Request $request)
    {
        $np_id = $request->get('np_id') ? $request->get('np_id') : '';
        $np_name = $request->get('np_name') ? $request->get('np_name') : '';

        $date = date('Y-m-d H:i:s');

        $update = DB::update("UPDATE nurses_position set position_name='$np_name', updated_at='$date' where id= '$np_id' ");
        if ($update) {

            $activityMsg = "user has updated Nurse position to $np_name";
            $activity = new ActivityLog();
            $activity->activityLogs(Auth::user()->id, $activityMsg, $update, true);

            Toastr::success('Nurse Position updated Successfully.', 'Success');
            // Session::flash('alert', ['success', 'Nurse Position updated Successfully.']);
            return redirect()->route('nurses/show_nursePosition');
        } else {
            Toastr::error('Something went wrong.Please try again.', 'Success');
            // Session::flash('alert', ['error', 'Something went wrong.Please try again.']);
            return redirect()->route('nurses/show_nursePosition');
        }
    }
    public function delete_nuresePosition()
    {
        $id = $_POST['id'];
        $delete = DB::delete("UPDATE nurses_position set is_delete = 1 where id = '$id'");
        if ($delete) :

            $activityMsg = 'user has deleted Nurse position';
            $activity = new ActivityLog();
            $activity->activityLogs(Auth::user()->id, $activityMsg, $delete, true);

            $response['status'] = 1;
        // $response['msg'] = 'Nurse Position Deleted Successfully.';
        else :
            $response['status'] = 0;
            $response['msg'] = 'Something went wrong! please try again.';
        endif;
        echo json_encode($response);
        die;
    }

    public function handleNurseStatus(Request $request, $id)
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

                // Toastr::success('User status updated', 'Success');
                // return redirect()->route('nurses');

                return response()->json(['status' => 1, 'message' => "status has been change."]);
            } else {
                // Toastr::error('Please, Try Again :)', 'error');
                // return redirect()->route('nurses');
                return response()->json(['status' => 0, 'message' => "Please, Try Again :)"]);
            }
        }
        // Toastr::error('Please, Try Again :)', 'error');
        // return redirect()->route('nurses');
        return response()->json(['status' => 0, 'message' => "Please, Try Again :)"]);
    }

    // Swagger-API

    public function companyNurses() {

        try {
            $company_name = "training";
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://api-training.tn-networks.com/$company_name/nurses");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer your_token',
                'Content-Type: application/json',
            ]);

            $nurses = curl_exec($ch);

            if (curl_errno($ch)) {
                echo 'Error:' . curl_error($ch);
            } else {
                $data = json_decode($nurses, true);
            }

            curl_close($ch);
            return view('nurse.api_nurses_listing')->with(['nurses' => $data]);
        } catch (Exception $err) {
            Toastr::error('Something went wrong, try again.', 'Error');
            $activityMsg = "Nurse Listing";
            $activity = new ActivityLog();
            $activity->activityLogs(Auth::user()->id, $activityMsg, $err, true);
            return view('nurse.api_nurses_listing')->with(['nurses' => $data]);

        }
        
    }

    public function companyEditNurseForm($id) {
        try {
            if(empty($id)){
                Toastr::error('Something went wrong, try again.', 'Error');

                return redirect()->route('company-nurses');
            }

            $company_name = "training";
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, "https://api-training.tn-networks.com/$company_name/nurses/$id");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer your_token',
                'Content-Type: application/json',
            ]);

            $nurse = curl_exec($ch);

            if (curl_errno($ch)) {
                echo 'Error:' . curl_error($ch);
            } else {
                $data = json_decode($nurse, true);
            }
            curl_close($ch);
            return view('nurse.api_edit_nurse')->with(['nurse' => $data]);

        } catch (Exception $err) {
            Toastr::error('Something went wrong, try again.', 'Error');
            $activityMsg = "Nurse Listing";
            $activity = new ActivityLog();
            $activity->activityLogs(Auth::user()->id, $activityMsg, $err, true);
            return redirect()->route('company-nurses');
        }
    }

    public function companyNursesEdit(Request $request) {
        try {
            if(empty($request->nurse_id)){
                return response()->json(['status' => 0, 'message' => "Please, Try Again :)"]);

            };

            $company_name = $request->company ?? "training";
            $url = "https://api-training.tn-networks.com/$company_name/nurses";
            $data = [
                "EmployeeId" =>  $request->nurse_id,
                "LastName" => $request->lastname,
                "FirstName" =>  $request->firstname,
                "Status" => 1,
                "City" =>  $request->city,
                "EmailAddress" =>  $request->email,
                "EmpAddedDate" =>  $request->hiredate,
                "EmployeeStatus"=> [
                    "EmployeeStatusId" => 1,
                    "Code" => "A",
                    "Description" => "Active",
                    "Active" => 0,
                    "ViewOnWeb" => 0
                ]
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer your_token',
                'Content-Type: application/json',
            ]);

            $response = curl_exec($ch);
            if (curl_errno($ch)) {
                // echo 'Error:' . curl_error($ch)
                
                return response()->json(['status' => 0, 'message' => "Please, Try Again :)", 'error'=> curl_error($ch)]);

            } else {
                $data = json_decode($response, true);
                $activityMsg = "user has Updated Nurse";
                $activity = new ActivityLog();
                $activity->activityLogs(Auth::user()->id, $activityMsg, $data, true);

                return response()->json(['status' => 1, 'message' => "Nurse has been Updated :)", 'response'=>$response]);

            }
            curl_close($ch);

        } catch (Exception $err) {
            $activityMsg = "Nurse update";
            $activity = new ActivityLog();
            $activity->activityLogs(Auth::user()->id, $activityMsg, $err, true);
            return response()->json(['status' => 0, 'message' => "Please, Try Again :)"]);

        }
    }

    public function companyAddNurseForm() {
        return view('nurse.api_add_nurse');
    }

    public function companyNursesCreate(Request $request) {
        try {
            $company_name = $request->company ?? "training";
            $url = "https://api-training.tn-networks.com/$company_name/nurses";
            $data = [
                "EmployeeId" =>  0,
                "LastName" => $request->lastname,
                "FirstName" =>  $request->firstname,
                "City" =>  $request->city,
                "EmailAddress" =>  $request->email,
                "EmpAddedDate" =>  $request->hiredate,
                "EmployeeStatus"=> [
                    "EmployeeStatusId" => 0,
                    "Active" => 0,
                    "ViewOnWeb" => 0
                ]
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer your_token',
                'Content-Type: application/json',
            ]);

            $response = curl_exec($ch);
            if (curl_errno($ch)) {
                // echo 'Error:' . curl_error($ch);
                return response()->json(['status' => 0, 'message' => "Please, Try Again :)", 'error'=> curl_error($ch)]);

            } else {
                $data = json_decode($response, true);
                $activityMsg = "user has added Nurse";
                $activity = new ActivityLog();
                $activity->activityLogs(Auth::user()->id, $activityMsg, $data, true);

                return response()->json(['status' => 1, 'message' => "Nurse has been added :)", 'response'=>$response]);

            }

            curl_close($ch);
        } catch (Exception $err) {
            $activityMsg = "Nurse add";
            $activity = new ActivityLog();
            $activity->activityLogs(Auth::user()->id, $activityMsg, $err, true);
            return response()->json(['status' => 0, 'message' => "Please, Try Again :)"]);

        }
    }

    public function companyNursesDelete(Request $request) {
        $id = $request->id ?? '';
        
        if(empty($id)){
            Toastr::error('Try again', 'Error');

            return redirect()->back();
        }
        try {
            $company_name = "training";
            $url = "https://api-training.tn-networks.com/$company_name/nurses/$id";
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer your_token',
                'Content-Type: application/json',
            ]);

            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                echo 'Error:' . curl_error($ch);
            } else {
                $data = json_decode($response, true);
                $activityMsg = "user has deleted Nurse";
                $activity = new ActivityLog();
                $activity->activityLogs(Auth::user()->id, $activityMsg, $data, true);

                Toastr::success('Nurse has been deleted', 'Success');

                return redirect()->back();
            }

            curl_close($ch);
        } catch (Exception $err) {
            Toastr::error('Something went wrong, try again.', 'Error');
            $activityMsg = "Nurse deletion";
            $activity = new ActivityLog();
            $activity->activityLogs(Auth::user()->id, $activityMsg, $err, true);
            return redirect()->back();
        }
        
    }

    public function companyNursesInactive($id) {
        try {
            if(empty($id)){
                return response()->json(['status' => 0, 'message' => "Please, Try Again :)"]);
            }
            $company_name = "training";
            $url = "https://api-training.tn-networks.com/$company_name/nurses/MarkAsInactive/$id";
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer your_token',
                'Content-Type: application/json',
            ]);
            
            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                echo 'Error:' . curl_error($ch);
            } else {
                $data = json_decode($response, true);
                $activityMsg = "user has changed nurse status successfully.";
                $activity = new ActivityLog();
                $activity->activityLogs(Auth::user()->id, $activityMsg, $data, true);

                return response()->json(['status' => 1, 'message' => "Status has changed successfully :)"]);
            }
            curl_close($ch);

        } catch (Exception $err) {
            $activityMsg = "Nurse Status change";
            $activity = new ActivityLog();
            $activity->activityLogs(Auth::user()->id, $activityMsg, $err, true);
            return response()->json(['status' => 0, 'message' => "Please, Try Again :)"]);

        }
    }
}
