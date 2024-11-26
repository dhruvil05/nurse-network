@extends('layouts.master')
@section('content')
<style>
/* public/css/calendar.css */

.calendar {
    max-width: 400px;
    margin: auto;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.calendar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px;
    background-color: #f0f0f0;
    border-bottom: 1px solid #ccc;
}

.prev-month-btn,
.next-month-btn {
    font-size: 20px;
    background: none;
    border: none;
    cursor: pointer;
}

.calendar-body table {
    width: 100%;
    border-collapse: collapse;
}

.calendar-body th,
.calendar-body td {
    text-align: center;
    padding: 10px;
    border: 1px solid #ccc;
}

.calendar-weekdays th {
    background-color: #f0f0f0;
}
</style>

    <!-- Page Wrapper -->
    <div class="page-wrapper">
        <!-- Page Content -->
        <div class="content container-fluid">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">Shift Management</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">shift</li>
                        </ul>
                    </div>
                    <div class="col-auto float-right ml-auto">
                        <a href="#" class="btn add-btn" data-toggle="modal" data-target="#add_user"><i class="fa fa-plus"></i> Add shift</a>
                    </div>
                </div>
            </div>
			<!-- /Page Header -->

            <!-- Search Filter -->
            

            {{-- message --}}
            {!! Toastr::message() !!}

            <!-- /Page Header -->
            <div class="row">
                <div class="col-md-12">
                    
                    <div id="calendar"></div>
                    
                    <div class="calendar">
                        <div class="calendar-header">
                            <button class="prev-month-btn" onclick="prevMonth()">❮</button>
                            <h2 id="month-year"></h2>
                            <button class="next-month-btn" onclick="nextMonth()">❯</button>
                        </div>
                        <div class="calendar-body">
                            <div class="calendar-weekdays"></div>
                            <div class="calendar-days"></div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        <!-- /Page Content -->

        <!-- Add User Modal -->
        
        <!-- /Add User Modal -->
				
        <!-- Edit User Modal -->
        
        <!-- /Edit Salary Modal -->
				
        <!-- Delete User Modal -->
        
        <!-- /Delete User Modal -->
    </div>
    <!-- /Page Wrapper -->
    @section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.11/index.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.11/index.global.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
      var calendarEl = document.getElementById('calendar');
    
      var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 650,
      });
    
      calendar.render();
    });
    </script>
    <script type="text/javascript">
        // public/js/calendar.js

        var monthIndex = new Date().getMonth();
        var year = new Date().getFullYear();
        
        var months = [
            "January", "February", "March",
            "April", "May", "June",
            "July", "August", "September",
            "October", "November", "December"
        ];
        
        var weekdays = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
        
        function renderCalendar() {
            var firstDayOfMonth = new Date(year, monthIndex, 1);
            var lastDayOfMonth = new Date(year, monthIndex + 1, 0);
            var daysInMonth = lastDayOfMonth.getDate();
        
            document.getElementById("month-year").innerText = months[monthIndex] + " " + year;
        
            var calendarDays = document.querySelector(".calendar-days");
        
            // Clear existing days
            calendarDays.innerHTML = "";
        
            // Render days
            var firstDayOfMonthIndex = firstDayOfMonth.getDay();
            for (var i = 0; i < firstDayOfMonthIndex; i++) {
                var prevMonthLastDay = new Date(year, monthIndex, 0).getDate();
                var day = document.createElement("td");
                day.textContent = prevMonthLastDay - firstDayOfMonthIndex + i + 1;
                day.className = "prev-month";
                calendarDays.appendChild(day);
            }
            for (var i = 1; i <= daysInMonth; i++) {
                var day = document.createElement("td");
                day.textContent = i;
                calendarDays.appendChild(day);
            }
            for (var i = lastDayOfMonth.getDay() + 1; i < 7; i++) {
                var day = document.createElement("td");
                day.textContent = i - lastDayOfMonth.getDay();
                day.className = "next-month";
                calendarDays.appendChild(day);
            }
        }
        
        function prevMonth() {
            monthIndex--;
            if (monthIndex < 0) {
                monthIndex = 11;
                year--;
            }
            renderCalendar();
        }
        
        function nextMonth() {
            monthIndex++;
            if (monthIndex > 11) {
                monthIndex = 0;
                year++;
            }
            renderCalendar();
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            renderCalendar();
        });
    </script>

    @endsection

@endsection
