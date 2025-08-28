@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.daily-attendance.actions.index'))

@section('body')
    <!-- <div class="card-header" id="app">  -->
    <div class="card">
        <div class="card-header">
            <i class="fa fa-align-justify"></i>Daily Attendance Calendar
        </div>
        <attendance-calendar></attendance-calendar>
    </div>
@endsection
<style>
/* Apply flexbox to the event container to center vertically */
.fc-event {
    display: flex;
    flex-direction: column;
    justify-content: center;  
    align-items: center;      
    height: 100%;
    padding: 0;               
    margin-bottom: 10px;
}

/* Ensure the punch-time div is centered */
.fc-event .punch-time {
    display: flex;
    flex-direction: column;
    justify-content: center;  
    text-align: center;
}

/* Optional: Adjust the size of the font for readability */
.fc-event b {
    font-size: 1em; 
}
#attendance-calendar {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji" !important;
}

.fc-col-header-cell {
    color: #104ef9;
}

.fc-daygrid-day-number {
    color: #104ef9 !important;
}
.fc-event-past{
    color: #104ef9 !important;
}
.fc .fc-daygrid-body-unbalanced .fc-daygrid-day-events {
    min-height: 6em;
    position: relative;
}
.total_hours{
    font-weight: bolder;
    margin-top: 5px;
    color: #23282c;
}
.fc-disabled-date {
    pointer-events: none; 
    opacity: 0.6; 
    background-color: #f5f5f5;
    color: #666; 
    cursor: not-allowed; 
}

.fc-disabled-date .fc-daygrid-day-number {
    color: #666 !important; 
    font-weight: 500; 
    opacity: 1; 
}

.fc-disabled-date:hover {
    background-color: #f5f5f5; 
}


</style>