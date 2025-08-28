<!-- resources/views/admin/daily-attendance/component/form-element.blade.php -->
<daily-attendance-form :action="'{{ url('admin/daily-attendances') }}'"
    :provider_time_format="'{{ $provider_time_format }}'" v-cloak inline-template>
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
                            {{-- <input type="date" class="form-control" id="attendanceDate" name="date"
                                :min="attendanceForm.date" :max="attendanceForm.date" v-model="attendanceForm.date"
                                :config="datePickerConfig" required disabled> --}}

                            <datetime v-model="attendanceForm.date" :config="datePickerConfig" class="form-control"
                                id="attendanceDate" name="date" required disabled>
                            </datetime>

                            <div v-if="errors.has('date')" class="form-control-feedback form-text" v-cloak>
                                @{{ errors.first('date') }}</div>
                        </div>
                        <div class="form-group">
                            <label for="punchIn">Punch In</label>
                            <div v-if="form.provider_time_format == 'hh:mm A'">
                                {{-- <input type="time" class="form-control" id="punchIn" name="punch_in"
                                    v-model="attendanceForm.punch_in"> --}}
                                <Timepicker v-model="attendanceForm.punch_in" format="hh:mm A" :minute-interval="1"
                                    style="width:450px !important" placeholder="Select Time" :key="timePickerKey"
                                    id="punch_in" name="punch_in" @change="validate($event)" />
                            </div>

                            <div v-else="form.provider_time_format == 'hh:mm'">
                                <Timepicker v-model="attendanceForm.punch_in" format="HH:mm" :minute-interval="1"
                                    :key="timePickerKey" style="width:450px !important" placeholder="Select Time"
                                    id="punchIn" name="punchIn" @change="validate($event)" />
                                {{-- <input type="time" class="form-control" id="punchIn" name="punch_in"
                                    v-model="attendanceForm.punch_in"> --}}
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="punch_out">Punch Out</label>
                            <div v-if="form.provider_time_format == 'hh:mm A'">
                                {{-- <input type="time" class="form-control" id="punchIn" name="punch_in"
                                    v-model="attendanceForm.punch_in"> --}}
                                <Timepicker v-model="attendanceForm.punch_out" format="hh:mm A" :minute-interval="1"
                                    style="width:450px !important" placeholder="Select Time" :key="timePickerKey"
                                    id="punch_out" name="punch_out" @change="validate($event)" />
                            </div>

                            <div v-else="form.provider_time_format == 'hh:mm'">
                                <Timepicker v-model="attendanceForm.punch_out" format="HH:mm" :minute-interval="1"
                                    :key="timePickerKey" style="width:450px !important" placeholder="Select Time"
                                    id="punchIn" name="punchIn" @change="validate($event)" />
                                {{-- <input type="time" class="form-control" id="punchIn" name="punch_in"
                                    v-model="attendanceForm.punch_in"> --}}
                                {{-- </div>
                            <div v-if="form.provider_time_format == 'hh:mm A'"> --}}
                                {{-- <p>HELLO</p> --}}
                                {{-- <input type="time" class="form-control" id="punch_out" name="punch_out"
                                    v-model="attendanceForm.punch_out">
                            </div> --}}
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mt-5" :disabled="saving">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</daily-attendance-form>
