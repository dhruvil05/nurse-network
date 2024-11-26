<?php

use App\Http\Controllers\NurseController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/** for side bar menu active */
function set_active($route)
{
    if (is_array($route)) {
        return in_array(Request::path(), $route) ? 'active' : '';
    }
    return Request::path() == $route ? 'active' : '';
}

Route::get('/', function () {
    return redirect('login');
});

// Route::group(['middleware'=>'auth'],function()
// {
//     Route::get('home',function()
//     {
//         return view('home');
//     });
//     Route::get('home',function()
//     {
//         return view('home');
//     });
// });

Auth::routes();

Route::group(['namespace' => 'App\Http\Controllers\Auth'], function () {
    // -----------------------------login----------------------------------------//
    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'login')->name('login');
        Route::post('/login', 'authenticate');
        Route::get('/logout', 'logout')->name('logout');
    });

    // ------------------------------ register ----------------------------------//
    Route::controller(RegisterController::class)->group(function () {
        Route::get('/register', 'register')->name('register');
        Route::post('/register', 'storeUser')->name('register');
    });

    // ----------------------------- forget password ----------------------------//
    Route::controller(ForgotPasswordController::class)->group(function () {
        Route::get('/forget-password', 'getEmail')->name('forget-password');
        Route::post('/forget-password', 'postEmail')->name('forget-password-post');
    });

    // ----------------------------- reset password -----------------------------//
    Route::controller(ResetPasswordController::class)->group(function () {
        Route::get('/reset-password/{token}', 'getPassword')->name('reset-password');
        Route::post('/reset-password', 'updatePassword')->name('reset-password-post');
    });
});

Route::group(['namespace' => 'App\Http\Controllers'], function () {
    // ----------------------------- main dashboard ------------------------------//
    Route::controller(HomeController::class)->middleware('role-check')->group(function () {
        Route::get('/home', 'index')->name('home');
        Route::get('/client-dashboard', 'clientRender')->name('dashboard.client_dashboard');
        Route::get('/nurse-dashboard', 'nurseRender')->name('dashboard.nurse_dashboard');
        Route::get('/home', 'index')->name('home');

        Route::get('em/dashboard', 'emDashboard')->name('em/dashboard');

        Route::get('/home/filter/{filterBy?}', 'index')->name('home.filter');
        Route::get('/client-dashboard/filter/{filterBy?}', 'clientRender')->name('dashboard.client_dashboard.filter');
        Route::get('/nurse-dashboard/filter/{filterBy?}', 'nurseRender')->name('dashboard.nurse_dashboard.filter');

        Route::post('home/set_client_ssession', 'set_client_ssession')->name('home/set_client_ssession');
    });

    // ----------------------------- lock screen --------------------------------//
    Route::controller(LockScreen::class)->group(function () {
        Route::get('lock_screen', 'lockScreen')->middleware('auth')->name('lock_screen');
        Route::post('unlock', 'unlock')->name('unlock');
    });

    // -----------------------------settings-------------------------------------//
    Route::controller(SettingController::class)->group(function () {
        Route::get('company/settings/page', 'companySettings')->middleware('auth')->name('company/settings/page');
        /** index page */
        Route::post('company/settings/save', 'saveRecord')->middleware('auth')->name('company/settings/save');
        /** save record or update */
        Route::get('roles/permissions/page', 'rolesPermissions')->middleware('auth')->name('roles/permissions/page');
        Route::post('roles/permissions/save', 'addRecord')->middleware('auth')->name('roles/permissions/save');
        Route::post('roles/permissions/update', 'editRolesPermissions')->middleware('auth')->name('roles/permissions/update');
        Route::post('roles/permissions/delete', 'deleteRolesPermissions')->middleware('auth')->name('roles/permissions/delete');
        Route::get('localization/page', 'localizationIndex')->middleware('auth')->name('localization/page');
        /** index page localization */
        Route::get('salary/settings/page', 'salarySettingsIndex')->middleware('auth')->name('salary/settings/page');
        /** index page salary settings */
        Route::get('email/settings/page', 'emailSettingsIndex')->middleware('auth')->name('email/settings/page');
        /** index page email settings */
    });

    // ----------------------------- manage users -------d-----------------------//
    Route::controller(UserManagementController::class)->group(function () {
        Route::get('profile_user', 'profile')->middleware('auth')->name('profile_user');
        Route::post('profile/information/save', 'profileInformation')->name('profile/information/save');
        Route::get('userManagement', 'index')->middleware('auth')->name('userManagement');
        Route::get('user/shift', 'shift')->middleware('auth')->name('user/shift');

        Route::post('user/add/save', 'addNewUserSave')->name('user/add/save');
        Route::post('update', 'update')->name('update');
        Route::post('user/delete', 'delete')->middleware('auth')->name('user/delete');
        Route::get('change/password', 'changePasswordView')->middleware('auth')->name('change/password');
        Route::post('change/password/db', 'changePasswordDB')->name('change/password/db');

        Route::post('user/profile/emergency/contact/save', 'emergencyContactSaveOrUpdate')->name('user/profile/emergency/contact/save');
        /** save or update emergency contact */
        Route::get('get-users-data', 'getUsersData')->name('get-users-data');
        /** get all data users */
    });

    // --------------------------------- job ---------------------------------//
    Route::controller(JobController::class)->group(function () {
        Route::get('form/job/list', 'jobList')->name('form/job/list');
        Route::get('form/job/view/{id}', 'jobView');
        Route::get('user/dashboard/index', 'userDashboard')->middleware('auth')->name('user/dashboard/index');
        Route::get('jobs/dashboard/index', 'jobsDashboard')->middleware('auth')->name('jobs/dashboard/index');
        Route::get('user/dashboard/all', 'userDashboardAll')->middleware('auth')->name('user/dashboard/all');
        Route::get('user/dashboard/save', 'userDashboardSave')->middleware('auth')->name('user/dashboard/save');
        Route::get('user/dashboard/applied/jobs', 'userDashboardApplied')->middleware('auth')->name('user/dashboard/applied/jobs');
        Route::get('user/dashboard/interviewing', 'userDashboardInterviewing')->middleware('auth')->name('user/dashboard/interviewing');
        Route::get('user/dashboard/offered/jobs', 'userDashboardOffered')->middleware('auth')->name('user/dashboard/offered/jobs');
        Route::get('user/dashboard/visited/jobs', 'userDashboardVisited')->middleware('auth')->name('user/dashboard/visited/jobs');
        Route::get('user/dashboard/archived/jobs', 'userDashboardArchived')->middleware('auth')->name('user/dashboard/archived/jobs');
        Route::get('jobs', 'Jobs')->middleware('auth')->name('jobs');
        Route::get('job/applicants/{job_title}', 'jobApplicants')->middleware('auth');
        Route::get('job/details/{id}', 'jobDetails')->middleware('auth');
        Route::get('cv/download/{id}', 'downloadCV')->middleware('auth');

        Route::post('form/jobs/save', 'JobsSaveRecord')->name('form/jobs/save');
        Route::post('form/apply/job/save', 'applyJobSaveRecord')->name('form/apply/job/save');
        Route::post('form/apply/job/update', 'applyJobUpdateRecord')->name('form/apply/job/update');

        Route::get('page/manage/resumes', 'manageResumesIndex')->middleware('auth')->name('page/manage/resumes');
        Route::get('page/shortlist/candidates', 'shortlistCandidatesIndex')->middleware('auth')->name('page/shortlist/candidates');
        Route::get('page/interview/questions', 'interviewQuestionsIndex')->middleware('auth')->name('page/interview/questions'); // view page
        Route::post('save/category', 'categorySave')->name('save/category'); // save record category
        Route::post('save/questions', 'questionSave')->name('save/questions'); // save record questions
        Route::post('questions/update', 'questionsUpdate')->name('questions/update'); // update question
        Route::post('questions/delete', 'questionsDelete')->middleware('auth')->name('questions/delete'); // delete question
        Route::get('page/offer/approvals', 'offerApprovalsIndex')->middleware('auth')->name('page/offer/approvals');
        Route::get('page/experience/level', 'experienceLevelIndex')->middleware('auth')->name('page/experience/level');
        Route::get('page/candidates', 'candidatesIndex')->middleware('auth')->name('page/candidates');
        Route::get('page/schedule/timing', 'scheduleTimingIndex')->middleware('auth')->name('page/schedule/timing');
        Route::get('page/aptitude/result', 'aptituderesultIndex')->middleware('auth')->name('page/aptitude/result');

        Route::post('jobtypestatus/update', 'jobTypeStatusUpdate')->name('jobtypestatus/update'); // update status job type ajax

    });

    // ---------------------------- form employee ---------------------------//
    Route::controller(EmployeeController::class)->group(function () {
        Route::get('all/employee/card', 'cardAllEmployee')->middleware('auth')->name('all/employee/card');
        Route::get('all/employee/list', 'listAllEmployee')->middleware('auth')->name('all/employee/list');
        Route::post('all/employee/save', 'saveRecord')->middleware('auth')->name('all/employee/save');
        Route::get('all/employee/view/edit/{employee_id}', 'viewRecord');
        Route::post('all/employee/update', 'updateRecord')->middleware('auth')->name('all/employee/update');
        Route::get('all/employee/delete/{employee_id}', 'deleteRecord')->middleware('auth');
        Route::post('all/employee/search', 'employeeSearch')->name('all/employee/search');
        Route::post('all/employee/list/search', 'employeeListSearch')->name('all/employee/list/search');

        Route::get('form/departments/page', 'index')->middleware('auth')->name('form/departments/page');
        Route::post('form/departments/save', 'saveRecordDepartment')->middleware('auth')->name('form/departments/save');
        Route::post('form/department/update', 'updateRecordDepartment')->middleware('auth')->name('form/department/update');
        Route::post('form/department/delete', 'deleteRecordDepartment')->middleware('auth')->name('form/department/delete');

        Route::get('form/designations/page', 'designationsIndex')->middleware('auth')->name('form/designations/page');
        Route::post('form/designations/save', 'saveRecordDesignations')->middleware('auth')->name('form/designations/save');
        Route::post('form/designations/update', 'updateRecordDesignations')->middleware('auth')->name('form/designations/update');
        Route::post('form/designations/delete', 'deleteRecordDesignations')->middleware('auth')->name('form/designations/delete');

        // Route::get('form/timesheet/page', 'timeSheetIndex')->middleware('auth')->name('form/timesheet/page');
        // Route::post('form/timesheet/save', 'saveRecordTimeSheets')->middleware('auth')->name('form/timesheet/save');
        // Route::post('form/timesheet/update', 'updateRecordTimeSheets')->middleware('auth')->name('form/timesheet/update');
        // Route::post('form/timesheet/delete', 'deleteRecordTimeSheets')->middleware('auth')->name('form/timesheet/delete');

        Route::get('form/overtime/page', 'overTimeIndex')->middleware('auth')->name('form/overtime/page');
        Route::post('form/overtime/save', 'saveRecordOverTime')->middleware('auth')->name('form/overtime/save');
        Route::post('form/overtime/update', 'updateRecordOverTime')->middleware('auth')->name('form/overtime/update');
        Route::post('form/overtime/delete', 'deleteRecordOverTime')->middleware('auth')->name('form/overtime/delete');
    });

    // ------------------------- profile employee --------------------------//
    Route::controller(EmployeeController::class)->group(function () {
        Route::get('employee/profile/{user_id}', 'profileEmployee')->middleware('auth');
    });

    // --------------------------- form holiday ---------------------------//
    Route::controller(HolidayController::class)->group(function () {
        Route::get('form/holidays/new', 'holiday')->middleware('auth')->name('form/holidays/new');
        Route::post('form/holidays/save', 'saveRecord')->middleware('auth')->name('form/holidays/save');
        Route::post('form/holidays/update', 'updateRecord')->middleware('auth')->name('form/holidays/update');
        Route::post('form/holidays/delete', 'deleteRecord')->middleware('auth')->name('form/holidays/delete');
        Route::post('form/holidays/status', 'updateHolidayStatus')->middleware('auth')->name('update-holiday-status');
    });

    // -------------------------- form leaves ----------------------------//
    Route::controller(LeavesController::class)->group(function () {
        Route::get('form/leaves/new', 'leaves')->middleware('auth')->name('form/leaves/new');
        Route::get('form/leavesemployee/new', 'leavesEmployee')->middleware('auth')->name('form/leavesemployee/new');
        Route::post('form/leaves/save', 'saveRecord')->middleware('auth')->name('form/leaves/save');
        Route::post('form/leaves/edit', 'editRecordLeave')->middleware('auth')->name('form/leaves/edit');
        Route::post('form/leaves/edit/delete', 'deleteLeave')->middleware('auth')->name('form/leaves/edit/delete');
    });

    // ------------------------ form attendance  -------------------------//
    Route::controller(LeavesController::class)->group(function () {
        Route::get('form/leavesettings/page', 'leaveSettings')->middleware('auth')->name('form/leavesettings/page');
        Route::get('attendance/page', 'attendanceIndex')->middleware('auth')->name('attendance/page');
        Route::get('attendance/employee/page', 'AttendanceEmployee')->middleware('auth')->name('attendance/employee/page');
        Route::get('form/shiftscheduling/page', 'shiftScheduLing')->middleware('auth')->name('form/shiftscheduling/page');
        Route::get('form/shiftscheduling/client', 'shiftScheduLingClient')->middleware('auth')->name('form/shiftscheduling/client');
        Route::get('form/shiftscheduling/client/create', 'schedule_request_create')->middleware('auth')->name('form/shiftscheduling/client/create');
        Route::post('form/shiftscheduling/add_client_nurse_request', 'add_client_nurse_request')->name('form/shiftscheduling/add_client_nurse_request');
        Route::post('form/shiftscheduling/edit_client_nurse_request', 'edit_client_nurse_request')->name('form/shiftscheduling/edit_client_nurse_request');
        Route::get('form/shiftscheduling/manage', 'shiftScheduLingManage')->middleware('auth')->name('form/shiftscheduling/manage');
        Route::post('form/shiftscheduling/cancel_nurse_request', 'cancel_nurse_request')->name('form/shiftscheduling/cancel_nurse_request');
        Route::post('form/shiftscheduling/confirm_nurse_request', 'confirm_nurse_request')->name('form/shiftscheduling/confirm_nurse_request');
        Route::get('form/shiftscheduling/late_call_list', 'late_call_list')->name('form/shiftscheduling/late_call_list');
        Route::post('form/shiftscheduling/request_late_call', 'request_late_call')->name('form/shiftscheduling/request_late_call');
        Route::get('form/shiftscheduling/nurse', 'shiftScheduLingNurse')->middleware('auth')->name('form/shiftscheduling/nurse');
        Route::get('form/shiftlist/page', 'shiftList')->middleware('auth')->name('form/shiftlist/page');
        Route::post('form/shiftscheduling/nursedata', 'getNurseData')->middleware('auth')->name('form/shiftscheduling/nursedata');
        Route::post('form/shiftscheduling/schedule_shift', 'scheduleShift')->middleware('auth')->name('form/shiftscheduling/schedule_shift');
    });

    // ------------------------ form payroll  ----------------------------//
    Route::controller(PayrollController::class)->group(function () {
        Route::get('form/salary/page', 'salary')->middleware('auth')->name('form/salary/page');
        Route::post('form/salary/save', 'saveRecord')->middleware('auth')->name('form/salary/save');
        Route::post('form/salary/update', 'updateRecord')->middleware('auth')->name('form/salary/update');
        Route::post('form/salary/delete', 'deleteRecord')->middleware('auth')->name('form/salary/delete');
        Route::get('form/salary/view/{user_id}', 'salaryView')->middleware('auth');
        Route::get('form/payroll/items', 'payrollItems')->middleware('auth')->name('form/payroll/items');
        Route::get('extra/report/pdf', 'reportPDF')->middleware('auth');
        Route::get('extra/report/excel', 'reportExcel')->middleware('auth');
    });

    // ---------------------------- reports  ----------------------------//
    Route::controller(ExpenseReportsController::class)->group(function () {
        Route::get('form/expense/reports/page', 'index')->middleware('auth')->name('form/expense/reports/page');
        Route::get('form/invoice/reports/page', 'invoiceReports')->middleware('auth')->name('form/invoice/reports/page');
        Route::get('form/daily/reports/page', 'dailyReport')->middleware('auth')->name('form/daily/reports/page');
        Route::get('form/leave/reports/page', 'leaveReport')->middleware('auth')->name('form/leave/reports/page');
        Route::get('form/payments/reports/page', 'paymentsReportIndex')->middleware('auth')->name('form/payments/reports/page');
        Route::get('form/employee/reports/page', 'employeeReportsIndex')->middleware('auth')->name('form/employee/reports/page');
    });

    // --------------------------- performance  -------------------------//
    Route::controller(PerformanceController::class)->group(function () {
        Route::get('form/performance/indicator/page', 'index')->middleware('auth')->name('form/performance/indicator/page');
        Route::get('form/performance/page', 'performance')->middleware('auth')->name('form/performance/page');
        Route::get('form/performance/appraisal/page', 'performanceAppraisal')->middleware('auth')->name('form/performance/appraisal/page');
        Route::post('form/performance/indicator/save', 'saveRecordIndicator')->middleware('auth')->name('form/performance/indicator/save');
        Route::post('form/performance/indicator/delete', 'deleteIndicator')->middleware('auth')->name('form/performance/indicator/delete');
        Route::post('form/performance/indicator/update', 'updateIndicator')->middleware('auth')->name('form/performance/indicator/update');
        Route::post('form/performance/appraisal/save', 'saveRecordAppraisal')->middleware('auth')->name('form/performance/appraisal/save');
        Route::post('form/performance/appraisal/update', 'updateAppraisal')->middleware('auth')->name('form/performance/appraisal/update');
        Route::post('form/performance/appraisal/delete', 'deleteAppraisal')->middleware('auth')->name('form/performance/appraisal/delete');
    });

    // --------------------------- training  ----------------------------//
    Route::controller(TrainingController::class)->group(function () {
        Route::get('form/training/list/page', 'index')->middleware('auth')->name('form/training/list/page');
        Route::post('form/training/save', 'addNewTraining')->middleware('auth')->name('form/training/save');
        Route::post('form/training/delete', 'deleteTraining')->middleware('auth')->name('form/training/delete');
        Route::post('form/training/update', 'updateTraining')->middleware('auth')->name('form/training/update');
    });

    // --------------------------- trainers  ----------------------------//
    Route::controller(TrainersController::class)->group(function () {
        Route::get('form/trainers/list/page', 'index')->middleware('auth')->name('form/trainers/list/page');
        Route::post('form/trainers/save', 'saveRecord')->middleware('auth')->name('form/trainers/save');
        Route::post('form/trainers/update', 'updateRecord')->middleware('auth')->name('form/trainers/update');
        Route::post('form/trainers/delete', 'deleteRecord')->middleware('auth')->name('form/trainers/delete');
    });

    // ------------------------- training type  -------------------------//
    Route::controller(TrainingTypeController::class)->group(function () {
        Route::get('form/training/type/list/page', 'index')->middleware('auth')->name('form/training/type/list/page');
        Route::post('form/training/type/save', 'saveRecord')->middleware('auth')->name('form/training/type/save');
        Route::post('form//training/type/update', 'updateRecord')->middleware('auth')->name('form//training/type/update');
        Route::post('form//training/type/delete', 'deleteTrainingType')->middleware('auth')->name('form//training/type/delete');
    });

    // ----------------------------- sales  ----------------------------//
    Route::controller(SalesController::class)->group(function () {

        // -------------------- estimate  -------------------//
        Route::get('form/estimates/page', 'estimatesIndex')->middleware('auth')->name('form/estimates/page');
        Route::get('create/estimate/page', 'createEstimateIndex')->middleware('auth')->name('create/estimate/page');
        Route::get('edit/estimate/{estimate_number}', 'editEstimateIndex')->middleware('auth');
        Route::get('estimate/view/{estimate_number}', 'viewEstimateIndex')->middleware('auth');

        Route::post('create/estimate/save', 'createEstimateSaveRecord')->middleware('auth')->name('create/estimate/save');
        Route::post('create/estimate/update', 'EstimateUpdateRecord')->middleware('auth')->name('create/estimate/update');
        Route::post('estimate_add/delete', 'EstimateAddDeleteRecord')->middleware('auth')->name('estimate_add/delete');
        Route::post('estimate/delete', 'EstimateDeleteRecord')->middleware('auth')->name('estimate/delete');
        // ---------------------- payments  ---------------//
        Route::get('payments', 'Payments')->middleware('auth')->name('payments');
        Route::get('expenses/page', 'Expenses')->middleware('auth')->name('expenses/page');
        Route::post('expenses/save', 'saveRecord')->middleware('auth')->name('expenses/save');
        Route::post('expenses/update', 'updateRecord')->middleware('auth')->name('expenses/update');
        Route::post('expenses/delete', 'deleteRecord')->middleware('auth')->name('expenses/delete');
        // ---------------------- search expenses  ---------------//
        Route::get('expenses/search', 'searchRecord')->middleware('auth')->name('expenses/search');
        Route::post('expenses/search', 'searchRecord')->middleware('auth')->name('expenses/search');
    });

    // ==================== user profile user ===========================//

    // ---------------------- personal information ----------------------//
    Route::controller(PersonalInformationController::class)->group(function () {
        Route::post('user/information/save', 'saveRecord')->middleware('auth')->name('user/information/save');
    });

    // ---------------------- bank information  -----------------------//
    Route::controller(BankInformationController::class)->group(function () {
        Route::post('bank/information/save', 'saveRecord')->middleware('auth')->name('bank/information/save');
    });


    // new routes create
    // ----------------------------- manage clients ------------------------------//
    Route::controller(ClientController::class)->middleware('role-check')->group(function () {
        Route::get('clientManagement', 'index')->name('clientManagement');

        Route::get('testClient', 'testClient')->name('testClient');

        Route::get('get-clients-data', 'getClientsData')->name('get-clients-data');
        Route::get('client/basic-information', 'basic_information_form')->name('client/basic-information');
        Route::post('client/basic-information/save', 'basic_information_save')->name('client/basic-information/save');
        Route::get('client/edit/{id?}', 'edit_clientform')->name('client/edit');
        Route::post('client/update/{id?}', 'update_clientform')->name('client/update');
        Route::post('client/delete', 'delete')->name('client/delete');

        Route::get('client/status/{id?}', 'mangeClientStatus')->name('update-client-status');

        // swagger api
        Route::get('company/client','companyClient')->name('company/client');
        Route::get('company/client/create', 'companyClientCreate_form')->name('company/client/create');
        Route::post('company/client/save', 'companyClient_save')->name('company/client/save');
        Route::get('company/client/edit/{id?}', 'companyClient_edit')->name('company/client/edit');
        Route::post('company/client/update/{id?}', 'companyClient_update')->name('company/client/update');
        Route::post('company/client/delete', 'companyClientDelete')->name('company/client/delete');
        Route::get('company/client/status/{id?}', 'companyClientInactive')->name('company/client/status');
    });

    // --------------------- manage nurses ---------------------------- //
    Route::controller(NurseController::class)->middleware('role-check')->group(function () {
        Route::get('nurses', 'getAllNurses')->name('nurses');
        Route::get('nurses/search/{search?}', 'getAllNurses')->name('nurses-search');
        Route::get('nurses/add', 'getAddNurseForm')->name('add-nurse');
        Route::post('nurses/add', 'storeAddNurseForm')->name('add-nurse-post');
        Route::get('nurses/update/{id?}', 'editNurseForm')->name('edit-nurse');
        Route::post('nurses/update/{id?}', 'storeEditNurseForm')->name('edit-nurse-post');
        Route::post('nurse/delete', 'nurseDelete')->name('delete-nurse');
        Route::post('nuses/check-unique-email', 'checkUniqueEmail')->name('check.unique.email');
        Route::get('nurse/status/{id?}', 'handleNurseStatus')->name('update-nurse-status');


        Route::get('nurses/show_nursePosition', 'show_nursePosition')->name('nurses/show_nursePosition');
        Route::post('nurses/add_nuresePosition', 'add_nuresePosition')->name('nurses/add_nuresePosition');
        Route::post('nurses/edit_nuresePosition', 'edit_nuresePosition')->name('nurses/edit_nuresePosition');
        Route::post('nurses/delete_nuresePosition', 'delete_nuresePosition')->name('nurses/delete_nuresePosition');

        // swagger-API
        Route::get('company/nurses', 'companyNurses')->name('company-nurses');
        Route::get('company/nurses/add', 'companyAddNurseForm')->name('company-add-nurse');
        Route::post('company/nurses/add', 'companyNursesCreate')->name('company-nurses-create');
        Route::get('company/nurses/{id?}', 'companyEditNurseForm')->name('company-edit-nurses');
        Route::post('company/nurses/{id?}', 'companyNursesEdit')->name('company-nurses-update');
        Route::post('company/nurses/delete', 'companyNursesDelete')->name('company-nurses-delete');
        Route::get('company/nurses/mark-as-inactive/{id?}', 'companyNursesInactive')->name('company-nurses-inactive');
    });

    Route::controller(ShiftController::class)->middleware('role-check')->group(function () {
        Route::post('shift/add', 'storeShift')->name('add-shift-post');
        Route::get('shift/update-data-id/{id?}', 'showEditShift')->name('edit-shift-form');
        Route::post('shift/update/{id?}', 'EditShift')->name('edit-shift-post');
        Route::post('shift/shift-delete', 'shiftDelete')->name('delete-shift');

        Route::get('/next-shifts', 'index')->name('next-shift');
        Route::get('/next-client-shifts', 'nextClientShift')->name('next-client-shift');
        Route::get('/Next-Nurse-shifts', 'nextNurseShift')->name('next-nurse-shift');
        Route::get('/Upcomming-Nurse-holidays', 'nextNurseHoliday')->name('next-nurse-holidays');
        Route::get('/weekly-shift-reminder', 'client_shift_data')->name('weekly-shift-reminder');
    });

    Route::controller(ClientUsersController::class)->middleware('role-check')->group(function () {
        Route::get('client-users', 'handleListingClientUsers')->name('listing_client_users');
        Route::get('client-users/search/{search?}', 'handleListingClientUsers')->name('client_user_search');
        Route::get('client-users/add', 'handleShowAddClientUser')->name('add_client_user');
        Route::post('client-users/add', 'handleAddClientUser')->name('add_client_user_post');
        Route::get('client-users/update/{id?}', 'handleShowEditClientUser')->name('edit_client_user');
        Route::post('client-users/update/{id?}', 'handleEditClientUser')->name('edit_client_user_post');
        Route::post('client-users/delete', 'handleDeleteClientUser')->name('delete_client_user');
        Route::get('client-user/status/{id?}', 'handleClientUserStatus')->name('update-client-user-status');
        
        Route::get('admin-client-users/{client_id}/', 'handleListingAdminClientUsers')->name('listing_admin_client_users');
        Route::get('admin-client-users/{client_id?}/search/{search?}', 'handleListingAdminClientUsers')->name('admin_client_user_search');
        Route::get('admin-client-users/{client_id}/add', 'handleShowAddAdminClientUser')->name('add_admin_client_user');
        Route::post('admin-client-users/{client_id}/add', 'handleAddAdminClientUser')->name('add_admin_client_user_post');
        Route::get('admin-client-users/{client_id}/update/{id?}', 'handleShowEditAdminClientUser')->name('edit_admin_client_user');
        Route::post('admin-client-users/{client_id}/update/{id?}', 'handleEditAdminClientUser')->name('edit_admin_client_user_post');
        Route::post('users-password_change/update/{id?}', 'handleUserPasswordChange')->name('users_password_change');
    });

    Route::controller(NurseTimerController::class)->middleware('role-check')->group(function () {
        Route::post('/clock-in', 'clockIn')->name('clockin');
        Route::post('/clock_out', 'clockOut')->name('clockout');
        Route::post('/validate-time', 'handleEarlyAndLateClockIn')->name('handleEarlyAndLateClockIn');
        Route::get('form/timesheet/page', 'timeSheetIndex')->name('form/timesheet/page');
        // Route::get('/timesheet-data-test', 'handleTimeSheetTest')->name('timesheet-data-test');
        Route::post('/timesheet-data', 'handleTimeSheet')->name('timesheet-data');
        Route::post('/form/timesheet/add-shift', 'handleAddShift')->name('form/timesheet/add-shift');
        Route::post('form/timesheet/update-shift', 'updateRecordTimeSheets')->name('form/timesheet/update-shift');
        Route::post('form/timesheet/delete-shift', 'deleteRecordTimeSheets')->name('form/timesheet/delete-shift');
        Route::post('nurse/timesheet/status', 'updateNurseTimeStatus')->name('update-nurse-time-status');
        // Route::post('timesheet/check-shift-time', 'validateTimeSheetShiftTime')->name('check.shift.time');
    });

    Route::controller(ActivityLogController::class)->middleware('role-check')->group(function () {
        Route::get('/activity-logs', 'index')->name('activity-logs');
        Route::get('/client-user/activity-logs', 'handleClientActivityLogs')->name('user-activity-logs');
        Route::post('/notifications', 'handleNotifications')->name('show-notifications');
        Route::post('/notifications/mark-all-read', 'markAllAsRead')->name('notifications-markAllAsRead');
        Route::get('/notifications/view-all-notifications', 'viewAllNotifications')->name('notifications-viewAllNotifications');
    });
});
