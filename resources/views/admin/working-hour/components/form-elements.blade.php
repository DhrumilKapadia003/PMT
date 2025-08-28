<h2 class="mb-3 ml-3 mb-4">{{ trans('admin.working-hour.title') }}</h2>
<hr>

<div class="row ml-2">
    @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
        <div class="col-md-4">
            <h3>{{ $day }}</h3>
            @php
                $workingHoursCollection = collect($workingHour);
                $currentWorkingHour = $workingHoursCollection->firstWhere('day', $day);
                $start_time = $currentWorkingHour ? $currentWorkingHour->start_time : 'Not Set';
                $end_time = $currentWorkingHour ? $currentWorkingHour->end_time : 'Not Set';
            @endphp
            <!-- <p style="font-size: 15px">Start Time: {{ $currentWorkingHour ? $currentWorkingHour->start_time : 'Not Set' }}</p>
            <p style="font-size: 15px">End Time: {{ $currentWorkingHour ? $currentWorkingHour->end_time : 'Not Set' }}</p> -->
            <p style="font-size: 15px">
                <!-- Start Time: <span v-text="formatPunchTime('{{ $start_time }}') || 'Not Set'"></span> -->
                Start Time: {{ $start_time ?? 'Not Set' }}
            </p>
            <p style="font-size: 15px">
                <!-- End Time: <span v-text="formatPunchTime('{{ $end_time }}') || 'Not Set'"></span> -->
                End Time: {{ $end_time ?? 'Not Set' }}
            </p>
            @php
                $formattedStart = $currentWorkingHour
                    ? \Carbon\Carbon::parse($currentWorkingHour->start_time)->format('H:i')
                    : '';
                $formattedEnd = $currentWorkingHour
                    ? \Carbon\Carbon::parse($currentWorkingHour->end_time)->format('H:i')
                    : '';
            @endphp

            <button type="button" class="btn btn-primary mb-5" data-toggle="modal" data-target="#editModal"
                data-day="{{ $day }}" data-start-time="{{ $formattedStart }}"
                data-end-time="{{ $formattedEnd }}">
                Edit
            </button>

        </div>
    @endforeach
</div>

{{-- Bootstrap modal --}}
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Working Hours</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editWorkingHourForm" @submit.prevent="submitForm">
                    <input type="hidden" name="day" v-model="form.day">

                    <!-- Start Time -->
                    <div class="form-group">
                        <label for="start_time">{{ trans('admin.working-hour.columns.start_time') }}</label>
                        <Timepicker v-model="form.start_time" :key="'start-' + timepickerKey" :format="user_timeformat"
                            :minute-interval="1" class="form-controlx" />
                    </div>

                    <!-- End Time -->
                    <div class="form-group">
                        <label for="end_time">{{ trans('admin.working-hour.columns.end_time') }}</label>
                        <Timepicker v-model="form.end_time" :key="'end-' + timepickerKey" :format="user_timeformat"
                            :minute-interval="1" class="form-controlx" />
                    </div>

                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>

        </div>
    </div>
</div>
