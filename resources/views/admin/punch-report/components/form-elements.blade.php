<!-- <div class="form-group row align-items-center" :class="{ 'has-danger': errors.has('driver_id'), 'has-success': fields.driver_id && fields.driver_id.valid }">
    <label for="driver_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.punch-report.columns.driver_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.driver_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{
            'form-control-danger': errors.has('driver_id'),
            'form-control-success': fields.driver_id && fields.driver_id
                .valid
        }" id="driver_id" name="driver_id" placeholder="{{ trans('admin.punch-report.columns.driver_id') }}">
        <div v-if="errors.has('driver_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('driver_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{ 'has-danger': errors.has('punch_in'), 'has-success': fields.punch_in && fields.punch_in.valid }">
    <label for="punch_in" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.punch-report.columns.punch_in') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.punch_in" :config="datetimePickerConfig" v-validate="'date_format:yyyy-MM-dd HH:mm:ss'" class="flatpickr" :class="{
                'form-control-danger': errors.has('punch_in'),
                'form-control-success': fields.punch_in && fields.punch_in
                    .valid
            }" id="punch_in" name="punch_in" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_date_and_time') }}"></datetime>
        </div>
        <div v-if="errors.has('punch_in')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('punch_in') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{ 'has-danger': errors.has('punch_out'), 'has-success': fields.punch_out && fields.punch_out.valid }">
    <label for="punch_out" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.punch-report.columns.punch_out') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.punch_out" :config="datetimePickerConfig" v-validate="'date_format:yyyy-MM-dd HH:mm:ss'" class="flatpickr" :class="{
                'form-control-danger': errors.has('punch_out'),
                'form-control-success': fields.punch_out && fields
                    .punch_out.valid
            }" id="punch_out" name="punch_out" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_date_and_time') }}"></datetime>
        </div>
        <div v-if="errors.has('punch_out')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('punch_out') }}</div>
    </div>
</div>

 -->
<!-- resources/views/admin/daily-attendance/component/form-element.blade.php -->

<punch-attendance-form :action="'{{ url('admin/punch-report') }}'" v-cloak inline-template>
    <div class="modal fade" id="attendanceModal" tabindex="-1" role="dialog" aria-labelledby="attendanceModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="attendanceModalLabel">Attendance</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="attendanceForm" @submit.prevent="saveAttendance">
                        <input type="hidden" name="driver_id" v-model="attendanceForm.driver_id" />
                        <div class="form-group">
                            <label for="attendanceDate">Date</label>
                            {{-- <input type="date" class="form-control" id="attendanceDate" name="date" :min="attendanceForm.date"
                  :max="attendanceForm.date" v-model="attendanceForm.date" required  disabled/> --}}
                            <datetime v-model="attendanceForm.date" :config="datePickerConfig" class="form-control"
                                id="attendanceDate" name="date" required disabled>
                            </datetime>
                        </div>
                        <div class="form-group">
                            <label for="punchIn">Punch In</label>

                            <div v-if="userTimeFormat === 'hh:mm A'">
                                <Timepicker v-model="attendanceForm.punch_in" format="hh:mm A" :minute-interval="1"
                                    class="timepicker-container" style="width: 460px !important;"
                                    placeholder="Select Time" :key="'12-punch-in'" id="punch_in" name="punch_in" />
                            </div>

                            <div v-else>
                                <Timepicker v-model="attendanceForm.punch_in" format="HH:mm" :minute-interval="1"
                                    class="timepicker-container" style="width: 460px !important;"
                                    placeholder="Select Time" :key="'24-punch-in'" id="punch_in" name="punch_in" />
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="punchOut">Punch Out</label>

                            <div v-if="userTimeFormat === 'hh:mm A'">
                                <Timepicker v-model="attendanceForm.punch_out" format="hh:mm A" :minute-interval="1"
                                    class="timepicker-container" style="width: 460px !important;"
                                    placeholder="Select Time" :key="'12-punch-out'" id="punch_out" name="punch_out" />
                            </div>

                            <div v-else>
                                <Timepicker v-model="attendanceForm.punch_out" format="HH:mm" :minute-interval="1"
                                    class="timepicker-container" style="width: 460px !important;"
                                    placeholder="Select Time" :key="'24-punch-out'" id="punch_out"
                                    name="punch_out" />
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary" :disabled="saving">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</punch-attendance-form>
