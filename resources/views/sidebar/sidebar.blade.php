
<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <?php
                $user_id = Auth::user()->id;
                $client_users_rules =  DB::select("select * from client_users_rules where user_id = '$user_id' ");
                $visibility = !empty($client_users_rules) ? unserialize($client_users_rules[0]->visibility) : [];
                $parent_id = session('parent_id');
                ?>
                @if (Auth::user()->role_id == 1)
                    <li class="{{ (request()->is('home')) ? 'active' : '' }} sidebar_icon"> <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> <span>Dashboard</span></a>
                    </li>
                @elseif(Auth::user()->role_id == 2)
                    <li class="{{ (request()->is('client-dashboard')) ? 'active' : '' }} sidebar_icon"> <a href="{{ route('dashboard.client_dashboard') }}"><i class="fa-solid fa-house"></i>
 <span>Dashboard</span></a>
                    </li>
                @else
                    <li class="{{ (request()->is('nurse-dashboard')) ? 'active' : '' }} sidebar_icon"> <a href="{{ route('dashboard.nurse_dashboard') }}"><i class="fa-solid fa-house"></i> <span>Dashboard</span></a>
                    </li>
                @endif
                {{--
                @if (Auth::user()->role_id == 1)
                    <li class="menu-title"> <span>Authentication</span> </li>
                    <li class="{{set_active(['search/user/list','userManagement','activity/log','activity/login/logout'])}} submenu">
                        <a href="#" class="{{ set_active(['search/user/list','userManagement','activity/log','activity/login/logout']) ? 'noti-dot' : '' }}">
                            <i class="la la-user-secret"></i> <span> User Controller</span> <span class="menu-arrow"></span>
                        </a>
                        <ul style="{{ request()->is('/*') ? 'display: block;' : 'display: none;' }}">
                            <li><a class="{{set_active(['search/user/list','userManagement'])}}" href="{{ route('userManagement') }}">All User</a></li>
                        </ul>
                    </li>
                @endif
                --}}

                
                @if (Auth::user()->role_id == 1)
                    <li class="{{set_active(['clientManagement', 'get-clients-data', 'form/shiftlist/page','activity/log','activity/login/logout'])}} submenu sidebar_icon">
                        <a href="#" class="{{ set_active(['clientManagement', 'get-clients-data', 'form/shiftlist/page','activity/log','activity/login/logout']) ? 'noti-dot' : '' }}">
                            <i class="fa-solid fa-user-tie"></i> <span> Clients </span> <span class="menu-arrow"></span>
                        </a>
                        <ul style="{{ request()->is('/*') ? 'display: block;' : 'display: none;' }}">
                            @if(in_array('show_client',$visibility) || empty($parent_id))<li>
                                <a class="{{set_active(['clientManagement', 'get-clients-data'])}}" href="{{route('clientManagement')}}">All Clients</a></li>  
                            @endif
                            {{-- @if (in_array('show_admin_client_users', $visibility) || empty($parent_id))
                            <li><a class="{{set_active(['admin-client-users'])}}" href="{{route('listing_admin_client_users')}}">All Clients Users</a></li>
                            @endif                                                             --}}
                            {{-- Swagger API --}}
                            {{-- @if(in_array('show_client',$visibility) || empty($parent_id))<li>
                                <a class="{{set_active(['company/client', 'company/client'])}}" href="{{route('company/client')}}">API Clients</a></li>  
                            @endif --}}
                            @if (in_array('show_shift_type', $visibility) || empty($parent_id))
                            <li><a class="{{ (request()->is('form/shiftlist/page')) ? 'active' : '' }}" href="{{route('form/shiftlist/page')}}">Shift Type</a></li>
                            @endif                                

                        </ul>
                    </li>
                @endif

                @if (Auth::user()->role_id == 2)
                    <li class="{{set_active(['client-users','form/holidays/new','form/shiftlist/page','activity/log','activity/login/logout'])}} submenu sidebar_icon">
                        <a href="#" class="{{ set_active(['client-users','form/holidays/new','form/shiftlist/page']) ? 'noti-dot' : '' }}">
                            <i class="fa-solid fa-user-group"></i> <span> Users </span> <span class="menu-arrow"></span>
                        </a>
                        <ul style="{{ request()->is('/*') ? 'display: block;' : 'display: none;' }}">
                            @if (in_array('show_client_users', $visibility) || empty($parent_id))
                                <li><a class="{{set_active(['client-users'])}}" href="{{route('listing_client_users')}}">All Users</a></li>
                            @endif

                            @if (in_array('show_holiday', $visibility) || empty($parent_id))
                                <li class="{{set_active(['form/holidays/new'],'approved')}} submenu">
                                    <a class="{{set_active(['form/holidays/new'],'approved') ? 'noti-dot' : ''}}" href="#">
                                        <span>Holidays</span>
                                        <span class="menu-arrow side_arrow"></span>
                                    </a>
                                    <ul style="{{ request()->is('/*') ? 'display: block;' : 'display: none;' }}">
                                        @if (in_array('approve_holiday', $visibility) || empty($parent_id))
                                            <li><a class="{{set_active(['form/holidays/new'],'approved')}}" href="{{ route('form/holidays/new', ['status' => 'approved']) }}">Approve</a></li>
                                        @endif
                                        @if (in_array('pending_holiday', $visibility) || empty($parent_id))
                                            <li><a class="{{set_active(['form/holidays/new'])}}" href="{{ route('form/holidays/new') }}">Pending</a></li>
                                        @endif
                                    </ul>
                                </li>
                            @endif

                            @if (in_array('show_shift_type', $visibility) || empty($parent_id))                        
                                <li><a class="{{ (request()->is('form/shiftlist/page')) ? 'active' : '' }}" href="{{route('form/shiftlist/page')}}">Shift Type</a></li>
                            @endif

                        </ul>
                    </li>
                @endif
                
                @if (Auth::user()->role_id == 1)
                    <li class="{{set_active(['client-users'])}} submenu sidebar_icon">
                        <a href="#" class="{{ set_active(['client-users']) ? 'noti-dot' : '' }}">
                            <i class="fa-solid fa-user-group"></i> <span> Users </span> <span class="menu-arrow"></span>
                        </a>
                        <ul style="{{ request()->is('/*') ? 'display: block;' : 'display: none;' }}">
                            <li><a class="{{set_active(['client-users'])}}" href="{{route('listing_client_users')}}">All Users</a></li>
                        </ul>
                    </li>
                @endif

                @if (Auth::user()->role_id == 1)
                    @if(in_array('show_nurse',$visibility) || empty($parent_id))
                    <li class="{{set_active(['nurses', 'nurses/add','activity/log','activity/login/logout'])}} submenu sidebar_icon">
                        <a href="#" class="{{ set_active(['nurses', 'nurses/add','activity/log','activity/login/logout']) ? 'noti-dot' : '' }}">
                            <i class="fa-thin fa-user-nurse font_awesome"></i> <span> Nurses </span> <span class="menu-arrow"></span>
                        </a>
                        <ul style="{{ request()->is('/*') ? 'display: block;' : 'display: none;' }}">
                            <li><a class="{{set_active(['nurses', 'nurses/add'])}}" href="{{route('nurses')}}">All Nurses</a></li>
                            {{-- Swagger API --}}

                            {{-- <li><a class="{{set_active(['nurses', 'company/nurses'])}}" href="{{route('company-nurses')}}">API Nurses</a></li> --}}
                        </ul>
                    </li>
                    @endif
                @endif

                @if (Auth::user()->role_id == 1)
                    @if(in_array('show_nurse_position',$visibility) || empty($parent_id))
                    <li class="{{ (request()->is('nurses/show_nursePosition')) ? 'active' : '' }} sidebar_icon"> <a href="{{route('nurses/show_nursePosition')}}"><i class="fa-solid fa-address-book">
                        </i> <span>Nurse Classification</span></a>
                    </li>
                    @endif
                @endif

                @if (Auth::user()->role_id == 1)
                    @if (in_array('show_admin_holidays', $visibility) || empty($parent_id))
                        <li class="{{ (request()->is('form/holidays/new')) ? 'active' : '' }} sidebar_icon">
                            <a class="{{set_active(['form/holidays/new'])}}" href="{{ route('form/holidays/new') }}"><i class="fa-solid fa-calendar-day">
                            </i><span>Holidays</span></a>
                        </li>
                    @endif
                @endif 

                {{--
                @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 3)
                <li class="menu-title"> <span>Employees</span> </li>
                <li class="{{set_active(['all/employee/list','all/employee/list','all/employee/card','form/holidays/new','form/leaves/new',
                    'form/leavesemployee/new','form/leavesettings/page','attendance/page',
                    'attendance/employee/page','form/departments/page','form/designations/page',
                    'form/timesheet/page','form/shiftscheduling/page','form/overtime/page'])}} submenu">
                    <a href="#" class="{{ set_active(['all/employee/list','all/employee/card','form/holidays/new','form/leaves/new',
                    'form/leavesemployee/new','form/leavesettings/page','attendance/page',
                    'attendance/employee/page','form/departments/page','form/designations/page',
                    'form/timesheet/page','form/shiftscheduling/page','form/overtime/page']) ? 'noti-dot' : '' }}">
                        <i class="la la-user"></i> <span> Employees</span> <span class="menu-arrow"></span>
                    </a>
                    <ul style="{{ request()->is('/*') ? 'display: block;' : 'display: none;' }}">
                        <li><a class="{{set_active(['all/employee/list','all/employee/card'])}} {{ request()->is('all/employee/view/edit/*','employee/profile/*') ? 'active' : '' }}" href="{{ route('all/employee/card') }}">All Employees</a></li>
                        <li><a class="{{set_active(['form/holidays/new'])}}" href="{{ route('form/holidays/new') }}">Holidays</a></li>
                        <li><a class="{{set_active(['form/leaves/new'])}}" href="{{ route('form/leaves/new') }}">Leaves (Admin) 
                            <span class="badge badge-pill bg-primary float-right">1</span></a>
                        </li>
                        <li><a class="{{set_active(['form/leavesemployee/new'])}}" href="{{route('form/leavesemployee/new')}}">Leaves (Employee)</a></li>
                        <li><a class="{{set_active(['form/leavesettings/page'])}}" href="{{ route('form/leavesettings/page') }}">Leave Settings</a></li>
                        <li><a class="{{set_active(['attendance/page'])}}" href="{{ route('attendance/page') }}">Attendance (Admin)</a></li>
                        <li><a class="{{set_active(['attendance/employee/page'])}}" href="{{ route('attendance/employee/page') }}">Attendance (Employee)</a></li>
                        <li><a class="{{set_active(['form/departments/page'])}}" href="{{ route('form/departments/page') }}">Departments</a></li>
                        <li><a class="{{set_active(['form/designations/page'])}}" href="{{ route('form/designations/page') }}">Designations</a></li>
                        <li><a class="{{set_active(['form/timesheet/page'])}}" href="{{ route('form/timesheet/page') }}">Timesheet</a></li>
                        <li><a class="{{set_active(['form/shiftscheduling/page'])}}" href="{{ route('form/shiftscheduling/page') }}">Shift & Schedule</a></li>
                        <li><a class="{{set_active(['form/overtime/page'])}}" href="{{ route('form/overtime/page') }}">Overtime</a></li>
                    </ul>
                </li>
                @endif --}}
                
                @if (Auth::user()->role_id == 1 )
                    @if(in_array('show_shift_schedule',$visibility) || empty($parent_id))
                    <li class="{{ (request()->is('form/shiftscheduling/page')) ? 'active' : '' }} sidebar_icon"> <a href="{{ route('form/shiftscheduling/page') }}"><i class="fa-regular fa-calendar-days"></i> <span>Shifts & Schedule</span></a>
                    </li>
                    @endif
                @elseif (Auth::user()->role_id == 2)
                    @if(in_array('show_shift_schedule',$visibility) || empty($parent_id))
                        <li class="{{ (request()->is('form/shiftscheduling/client')) ? 'active' : '' }} sidebar_icon"> <a href="{{ route('form/shiftscheduling/client') }}"><i class="fa-regular fa-calendar-days"></i> <span>Shifts & Schedule</span></a>
                        </li>
                    @endif
                @elseif (Auth::user()->role_id == 3)
                    <li class="{{ (request()->is('form/shiftscheduling/nurse')) ? 'active' : '' }} sidebar_icon"> <a href="{{ route('form/shiftscheduling/nurse') }}"><i class="fa-regular fa-calendar-days"></i> <span>Shifts & Schedule</span></a>
                    </li>
                @endif 
                
                
                @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 3) 
                    @if(in_array('show_shift_request',$visibility) || empty($parent_id))
                    <li class="{{ (request()->is('form/shiftscheduling/manage')) ? 'active' : '' }} sidebar_icon"> <a href="{{ route('form/shiftscheduling/manage') }}"><i class="fa-solid fa-clock-rotate-left"></i> <span>Shift Request</span></a>
                    </li>
                    @endif
                @endif

                @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 2) 
                    @if(in_array('show_late_call',$visibility) || empty($parent_id))
                    <li class="{{ (request()->is('form/shiftscheduling/late_call_list')) ? 'active' : '' }} sidebar_icon"> <a href="{{ route('form/shiftscheduling/late_call_list') }}"><i class="fa-solid fa-circle-exclamation">
                        </i> <span>Late Call</span></a>
                    </li>
                    @endif
                @endif
                
                @if(in_array('show_timesheet',$visibility) || empty($parent_id))
                <li class="{{ (request()->is('form/timesheet/page')) ? 'active' : '' }} sidebar_icon"> <a href="{{ route('form/timesheet/page') }}"><i class="fa-solid fa-file-lines">
                    </i> <span>Timesheet</span></a>
                </li>
                @endif
                
                {{--
                <li class="menu-title"> <span>HR</span> </li>
                <li class="{{set_active(['create/estimate/page','form/estimates/page','payments','expenses/page'])}} submenu">
                    <a href="#" class="{{ set_active(['create/estimate/page','form/estimates/page','payments','expenses/page']) ? 'noti-dot' : '' }}">
                        <i class="la la-files-o"></i>
                        <span> Sales </span> 
                        <span class="menu-arrow"></span>
                    </a>
                    <ul style="{{ request()->is('/*') ? 'display: block;' : 'display: none;' }}">
                        <li><a class="{{set_active(['create/estimate/page','form/estimates/page'])}} {{ request()->is('edit/estimate/*') ? 'active' : '' }}{{ request()->is('estimate/view/*') ? 'active' : '' }}" href="{{ route('form/estimates/page') }}">Estimates</a></li>
                        <li><a class="{{set_active(['payments'])}}" href="{{ route('payments') }}">Payments</a></li>
                        <li><a class="{{set_active(['expenses/page'])}}" href="{{ route('expenses/page') }}">Expenses</a></li>
                    </ul>
                </li>
                <li class="{{set_active(['form/salary/page','form/payroll/items'])}} submenu">
                    <a href="#" class="{{ set_active(['form/salary/page','form/payroll/items']) ? 'noti-dot' : '' }}"><i class="la la-money"></i>
                    <span> Payroll </span> <span class="menu-arrow"></span></a>
                    <ul style="{{ request()->is('/*') ? 'display: block;' : 'display: none;' }}">
                        <li><a class="{{set_active(['form/salary/page'])}}" href="{{ route('form/salary/page') }}"> Employee Salary </a></li>
                        <li><a href="{{ route('form/salary/page') }}"> Payslip </a></li>
                        <li><a class="{{set_active(['form/payroll/items'])}}" href="{{ route('form/payroll/items') }}"> Payroll Items </a></li>
                    </ul>
                </li>
                <li class="{{set_active(['form/expense/reports/page','form/invoice/reports/page','form/leave/reports/page','form/daily/reports/page','form/payments/reports/page','form/employee/reports/page'])}} submenu">
                    <a href="#" class="{{ set_active(['form/expense/reports/page','form/invoice/reports/page','form/leave/reports/page','form/daily/reports/page','form/payments/reports/page','form/employee/reports/page']) ? 'noti-dot' : '' }}"><i class="la la-pie-chart"></i>
                    <span> Reports </span> <span class="menu-arrow"></span></a>
                    <ul style="{{ request()->is('/*') ? 'display: block;' : 'display: none;' }}">
                        <li><a class="{{set_active(['form/expense/reports/page'])}}" href="{{ route('form/expense/reports/page') }}"> Expense Report </a></li>
                        <li><a class="{{set_active(['form/invoice/reports/page'])}}" href="{{ route('form/invoice/reports/page') }}"> Invoice Report </a></li>
                        <li><a class="{{set_active(['form/payments/reports/page'])}}" href="{{ route('form/payments/reports/page') }}"> Payments Report </a></li>
                        <li><a class="{{set_active(['form/employee/reports/page'])}}" href="{{ route('form/employee/reports/page') }}"> Employee Report </a></li>
                        <li><a class="{{set_active([''])}}" href="payslip-reports.html"> Payslip Report </a></li>
                        <li><a class="{{set_active([''])}}" href="attendance-reports.html"> Attendance Report </a></li>
                        <li><a class="{{set_active(['form/leave/reports/page'])}}" href="{{ route('form/leave/reports/page') }}"> Leave Report </a></li>
                        <li><a class="{{set_active(['form/daily/reports/page'])}}" href="{{ route('form/daily/reports/page') }}"> Daily Report </a></li>
                    </ul>
                </li>
                <li class="menu-title"> <span>Performance</span> </li>
                <li class="{{set_active(['form/performance/indicator/page','form/performance/page','form/performance/appraisal/page'])}} submenu">
                    <a href="#" class="{{ set_active(['form/performance/indicator/page','form/performance/page','form/performance/appraisal/page']) ? 'noti-dot' : '' }}"><i class="la la-graduation-cap"></i>
                    <span> Performance </span> <span class="menu-arrow"></span></a>
                    <ul style="{{ request()->is('/*') ? 'display: block;' : 'display: none;' }}">
                        <li><a class="{{set_active(['form/performance/indicator/page'])}}" href="{{ route('form/performance/indicator/page') }}"> Performance Indicator </a></li>
                        <li><a class="{{set_active(['form/performance/page'])}}" href="{{ route('form/performance/page') }}"> Performance Review </a></li>
                        <li><a class="{{set_active(['form/performance/appraisal/page'])}}" href="{{ route('form/performance/appraisal/page') }}"> Performance Appraisal </a></li>
                    </ul>
                </li>
                <li class="{{set_active(['form/training/list/page','form/trainers/list/page'])}} submenu"> 
                    <a href="#" class="{{ set_active(['form/training/list/page','form/trainers/list/page']) ? 'noti-dot' : '' }}"><i class="la la-edit"></i>
                    <span> Training </span> <span class="menu-arrow"></span></a>
                    <ul style="{{ request()->is('/*') ? 'display: block;' : 'display: none;' }}">
                        <li><a class="{{set_active(['form/training/list/page'])}}" href="{{ route('form/training/list/page') }}"> Training List </a></li>
                        <li><a class="{{set_active(['form/trainers/list/page'])}}" href="{{ route('form/trainers/list/page') }}"> Trainers</a></li>
                        <li><a class="{{set_active(['form/training/type/list/page'])}}" href="{{ route('form/training/type/list/page') }}"> Training Type </a></li>
                    </ul>
                </li>
                <li class="menu-title"> <span>Administration</span> </li>
                <li> <a href="assets.html"><i class="la la-object-ungroup">
                    </i> <span>Assets</span></a>
                </li>
                <li class="{{set_active(['user/dashboard/index','jobs/dashboard/index','user/dashboard/all','user/dashboard/applied/jobs','user/dashboard/interviewing','user/dashboard/offered/jobs','user/dashboard/visited/jobs','user/dashboard/archived/jobs','user/dashboard/save','jobs','job/applicants','job/details','page/manage/resumes','page/shortlist/candidates','page/interview/questions','page/offer/approvals','page/experience/level','page/candidates','page/schedule/timing','page/aptitude/result'])}} submenu">
                    <a href="#" class="{{ set_active(['user/dashboard/index','jobs/dashboard/index','user/dashboard/all','user/dashboard/save','jobs','job/applicants','job/details']) ? 'noti-dot' : '' }}"><i class="la la-briefcase"></i>
                        <span> Jobs </span> <span class="menu-arrow"></span>
                    </a>
                    <ul style="{{ request()->is('/*') ? 'display: block;' : 'display: none;' }} {{ (request()->is('job/applicants/*')) ? 'display: block;' : 'display: none;' }}">
                        <li><a class="{{set_active(['user/dashboard/index','user/dashboard/all','user/dashboard/applied/jobs','user/dashboard/interviewing','user/dashboard/offered/jobs','user/dashboard/visited/jobs','user/dashboard/archived/jobs','user/dashboard/save'])}}" href="{{ route('user/dashboard/index') }}"> User Dasboard </a></li>
                        <li><a class="{{set_active(['jobs/dashboard/index'])}}" href="{{ route('jobs/dashboard/index') }}"> Jobs Dasboard </a></li>
                        <li><a class="{{set_active(['jobs','job/applicants','job/details'])}} {{ (request()->is('job/applicants/*','job/details/*')) ? 'active' : '' }}" href="{{ route('jobs') }} "> Manage Jobs </a></li>
                        <li><a class="{{set_active(['page/manage/resumes'])}}" href="{{ route('page/manage/resumes') }}"> Manage Resumes </a></li>
                        <li><a class="{{set_active(['page/shortlist/candidates'])}}" href="{{ route('page/shortlist/candidates') }}"> Shortlist Candidates </a></li>
                        <li><a class="{{set_active(['page/interview/questions'])}}" href="{{ route('page/interview/questions') }}"> Interview Questions </a></li>
                        <li><a class="{{set_active(['page/offer/approvals'])}}" href="{{ route('page/offer/approvals') }}"> Offer Approvals </a></li>
                        <li><a class="{{set_active(['page/experience/level'])}}" href="{{ route('page/experience/level') }}"> Experience Level </a></li>
                        <li><a class="{{set_active(['page/candidates'])}}" href="{{ route('page/candidates') }}"> Candidates List </a></li>
                        <li><a class="{{set_active(['page/schedule/timing'])}}" href="{{ route('page/schedule/timing') }}"> Schedule timing </a></li>
                        <li><a class="{{set_active(['page/aptitude/result'])}}" href="{{ route('page/aptitude/result') }}"> Aptitude Results </a></li>
                    </ul>
                </li>
                
                --}}
            </ul>
        </div>
    </div>
</div>
<!-- /Sidebar -->