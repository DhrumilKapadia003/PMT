{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('assistant_id'), 'has-success': fields.assistant_id && fields.assistant_id.valid }">
    <label for="assistant_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant-availbility.columns.assistant_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.assistant_id" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('assistant_id'), 'form-control-success': fields.assistant_id && fields.assistant_id.valid}" id="assistant_id" name="assistant_id" placeholder="{{ trans('admin.assistant-availbility.columns.assistant_id') }}">
        <div v-if="errors.has('assistant_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('assistant_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('days'), 'has-success': fields.days && fields.days.valid }">
    <label for="days" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant-availbility.columns.days') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.days" v-validate="'required|integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('days'), 'form-control-success': fields.days && fields.days.valid}" id="days" name="days" placeholder="{{ trans('admin.assistant-availbility.columns.days') }}">
        <div v-if="errors.has('days')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('days') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('start_time'), 'has-success': fields.start_time && fields.start_time.valid }">
    <label for="start_time" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant-availbility.columns.start_time') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-clock-o"></i></div>
            <datetime v-model="form.start_time" :config="timePickerConfig" v-validate="'required|date_format:HH:mm:ss'" class="flatpickr" :class="{'form-control-danger': errors.has('start_time'), 'form-control-success': fields.start_time && fields.start_time.valid}" id="start_time" name="start_time" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_time') }}"></datetime>
        </div>
        <div v-if="errors.has('start_time')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('start_time') }}</div>
    </div>
</div>


<div class="form-group row align-items-center" :class="{'has-danger': errors.has('end_time'), 'has-success': fields.end_time && fields.end_time.valid }">
    <label for="end_time" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant-availbility.columns.end_time') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-clock-o"></i></div>
            <datetime v-model="form.end_time" :config="timePickerConfig" v-validate="'required|date_format:HH:mm:ss'" class="flatpickr" :class="{'form-control-danger': errors.has('end_time'), 'form-control-success': fields.end_time && fields.end_time.valid}" id="end_time" name="end_time" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_time') }}"></datetime>
        </div>
        <div v-if="errors.has('end_time')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('end_time') }}</div>
    </div>
</div>
 --}}

 {{-- {{ dd($assistants) }} --}}

@if(!isset($assistantAvailbility))

<div v-for="(form, index) in form" :key="index" class="form-entry row">
    <div class="col-md-3">
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has(`form[${index}].assistant_id`), 'has-success': fields[`form[${index}].assistant_id`] && fields[`form[${index}].assistant_id`].valid }">
            <label :for="`assistant_id_${index}`" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'" style="margin-top: -8px;">{{ trans('Assistant') }}</label>
                <div class="col-md-8">

                    <p class="mt-2">{{ $assistant_name->first_name }} {{ $assistant_name->middle_name }} {{ $assistant_name->last_name }}</p>
                    <select v-model="form.assistant_id" v-validate="'required|integer'" class="form-control d-none" :class="{'form-control-danger': errors.has(`form[${index}].assistant_id`), 'form-control-success': fields[`form[${index}].assistant_id`] && fields[`form[${index}].assistant_id`].valid}" :id="`assistant_id_${index}`" :name="`assistant_id_${index}`" placeholder="{{ trans('admin.car.columns.assistant_id') }}" disabled>
                        <option selected disabled>Select a Assistant</option>
                        @foreach($assistants as $assistant)
                            <option :value="{{ $assistant->id }}">{{ $assistant->first_name }} {{ $assistant->middle_name }} {{ $assistant->last_name }}</option>
                        @endforeach
                    </select>
                    <div v-if="errors.has(`form[${index}].assistant_id`)" class="form-control-feedback form-text" v-cloak>@{{ errors.first(`form[${index}].assistant_id`) }}</div>
                </div>
        </div>
    </div>


    {{--  <h1>Create Availability for {{ $assistant_name }}</h1>  --}}




    <div class="col-md-2.8s">
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has(`form[${index}].days`), 'has-success': fields[`form[${index}].days`] && fields[`form[${index}].days`].valid }">
            <label :for="`days_${index}`" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Day') }}</label>
            <div class="col-xl-8">
                <select v-model="form.days" v-validate="'required'" class="form-control" :class="{'form-control-danger': errors.has(`form[${index}].days`), 'form-control-success': fields[`form[${index}].days`] && fields[`form[${index}].days`].valid}" :id="`days_${index}`" :name="`days_${index}`" placeholder="{{ trans('admin.service-request.columns.days') }}">
                    @foreach($days as $key => $day)
                        <option :value="{{ $key }}">{{ $day }}</option>
                    @endforeach
                </select>
                <div v-if="errors.has(`form[${index}].days`)" class="form-control-feedback form-text" v-cloak>@{{ errors.first(`form[${index}].days`) }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has(`start_time_${index}`), 'has-success': fields[`start_time_${index}`] && fields[`start_time_${index}`].valid }">
            <label :for="`start_time_${index}`" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Start Time') }}</label>
            <div class="col-xl-8">
                <div class="input-group input-group--custom">
                    <div class="input-group-addon"><i class="fa fa-clock-o"></i></div>
                    <datetime v-model="form.start_time" :config="timePickerConfig" v-validate="'required'" class="flatpickr" :class="{'form-control-danger': errors.has(`start_time_${index}`), 'form-control-success': fields[`start_time_${index}`] && fields[`start_time_${index}`].valid}" :id="`start_time_${index}`" :name="`start_time_${index}`" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_time') }}"></datetime>
                </div>
                <div v-if="errors.has(`start_time_${index}`)" class="form-control-feedback form-text" v-cloak>@{{ errors.first(`start_time_${index}`) }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has(`end_time_${index}`), 'has-success': fields[`end_time_${index}`] && fields[`end_time_${index}`].valid }">
            <label :for="`end_time_${index}`" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('End Time') }}</label>
            <div class="col-xl-8">
                <div class="input-group input-group--custom">
                    <div class="input-group-addon"><i class="fa fa-clock-o"></i></div>
                    <datetime v-model="form.end_time" :config="timePickerConfig"   v-validate="'required'"  class="flatpickr" :class="{'form-control-danger': errors.has(`end_time_${index}`), 'form-control-success': fields[`end_time_${index}`] && fields[`end_time_${index}`].valid}" :id="`end_time_${index}`" :name="`end_time_${index}`" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_time') }}"></datetime>
                </div>
                <div v-if="errors.has(`end_time_${index}`)" class="form-control-feedback form-text" v-cloak>@{{ errors.first(`end_time_${index}`) }}</div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end h-40" style="height:40px;margin-top:-3px;">
        <button v-if="index >= 1" type="button" class="btn btn-danger" @click="clearForm(index)">
            <i class="fa fa-trash"></i>
        </button>
    </div>
    <hr>
</div>


<button type="button" class="btn btn-primary" @click="addNewForm">
    {{ trans('Add Another Availability') }}
</button>

@endif

@if(isset($assistantAvailbility))
<div class="form-entry row">
    <div class="col-md-3">
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has(`form.assistant_id`), 'has-success': fields[`form.assistant_id`] && fields[`form.assistant_id`].valid }">
            <label :for="`assistant_id`" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Assistant') }}</label>
                <div class="col-md-8">
                    <p class="mt-2">{{ $assistant_name->first_name }} {{ $assistant_name->middle_name }} {{ $assistant_name->last_name }}</p>
                    <select v-model="form.assistant_id" v-validate="'required|integer'"  class="form-control d-none" :class="{'form-control-danger': errors.has(`form.assistant_id`), 'form-control-success': fields[`form.assistant_id`] && fields[`form.assistant_id`].valid}" :id="`assistant_id`" :name="`assistant_id`" placeholder="{{ trans('admin.car.columns.assistant_id') }}" disabled>
                        <option selected disabled>Select a Assistant</option>
                        @foreach($assistants as $assistant)
                            <option :value="{{ $assistant->id }}">{{ $assistant->first_name }} {{ $assistant->middle_name }} {{ $assistant->last_name }}</option>
                        @endforeach
                    </select>
                    <div v-if="errors.has(`form.assistant_id`)" class="form-control-feedback form-text" v-cloak>@{{ errors.first(`form.assistant_id`) }}</div>
                </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has(`form.days`), 'has-success': fields[`form.days`] && fields[`form.days`].valid }">
            <label :for="`days`" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Day') }}</label>
            <div class="col-xl-8">
                <select v-model="form.days"  :config="timePickerConfig" v-validate="'required'"  class="form-control" :class="{'form-control-danger': errors.has(`form.days`), 'form-control-success': fields[`form.days`] && fields[`form.days`].valid}" :id="`days`" :name="`days`" placeholder="{{ trans('admin.service-request.columns.days') }}">
                    @foreach($days as $key => $day)
                        <option :value="{{ $key }}">{{ $day }}</option>
                    @endforeach
                </select>
                <div v-if="errors.has(`form.days`)" class="form-control-feedback form-text" v-cloak>@{{ errors.first(`form.days`) }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has(`start_time`), 'has-success': fields[`start_time`] && fields[`start_time`].valid }">
            <label :for="`start_time`" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Start Time') }}</label>
            <div class="col-xl-8">
                <div class="input-group input-group--custom">
                    <div class="input-group-addon"><i class="fa fa-clock-o"></i></div>
                    <datetime v-model="form.start_time" :config="timePickerConfig" v-validate="'required'" class="flatpickr" :class="{'form-control-danger': errors.has(`start_time`), 'form-control-success': fields[`start_time`] && fields[`start_time`].valid}" :id="`start_time`" :name="`start_time`" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_time') }}"></datetime>
                </div>
                <div v-if="errors.has(`start_time`)" class="form-control-feedback form-text" v-cloak>@{{ errors.first(`start_time`) }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has(`end_time`), 'has-success': fields[`end_time`] && fields[`end_time`].valid }">
            <label :for="`end_time`" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('End Time') }}</label>
            <div class="col-xl-8">
                <div class="input-group input-group--custom">
                    <div class="input-group-addon"><i class="fa fa-clock-o"></i></div>
                    <datetime v-model="form.end_time" :config="timePickerConfig" v-validate="'required'" class="flatpickr" :class="{'form-control-danger': errors.has(`end_time`), 'form-control-success': fields[`end_time`] && fields[`end_time`].valid}" :id="`end_time`" :name="`end_time`" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_time') }}"></datetime>
                </div>
                <div v-if="errors.has(`end_time`)" class="form-control-feedback form-text" v-cloak>@{{ errors.first(`end_time`) }}</div>
            </div>
        </div>
    </div>

    {{-- <div class="col-md-3" v-for="(item, index) in form" :key="index">
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has(`start_time_${index}`), 'has-success': fields[`start_time_${index}`] && fields[`start_time_${index}`].valid }">
            <label :for="`start_time_${index}`" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Start Time') }}</label>
            <div class="col-xl-8">
                <div class="input-group input-group--custom">
                    <div class="input-group-addon"><i class="fa fa-clock-o"></i></div>
                    <datetime
                        v-model="form[index].start_time"
                        :config="timePickerConfig"
                        v-validate="'required'"
                        class="flatpickr"
                        :class="{'form-control-danger': errors.has(`start_time_${index}`), 'form-control-success': fields[`start_time_${index}`] && fields[`start_time_${index}`].valid}"
                        :id="`start_time_${index}`"
                        :name="`start_time_${index}`"
                        placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_time') }}">
                    </datetime>
                </div>
                <div v-if="errors.has(`start_time_${index}`)" class="form-control-feedback form-text" v-cloak>@{{ errors.first(`start_time_${index}`) }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has(`end_time_${index}`), 'has-success': fields[`end_time_${index}`] && fields[`end_time_${index}`].valid }">
            <label :for="`end_time_${index}`" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('End Time') }}</label>
            <div class="col-xl-8">
                <div class="input-group input-group--custom">
                    <div class="input-group-addon"><i class="fa fa-clock-o"></i></div>
                    <datetime
                        v-model="form[index].end_time"
                        :config="timePickerConfig"
                        v-validate="'required|date_format:H:i'"
                        class="flatpickr"
                        :class="{'form-control-danger': errors.has(`end_time_${index}`), 'form-control-success': fields[`end_time_${index}`] && fields[`end_time_${index}`].valid}"
                        :id="`end_time_${index}`"
                        :name="`end_time_${index}`"
                        placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_time') }}">
                    </datetime>
                </div>
                <div v-if="errors.has(`end_time_${index}`)" class="form-control-feedback form-text" v-cloak>@{{ errors.first(`end_time_${index}`) }}</div>
            </div>
        </div>
    </div> --}}

    {{-- <div class="d-flex justify-content-end" >
        <button v-if="index >= 1" type="button" class="btn btn-danger" @click="clearForm(index)">
            <i class="fa fa-trash"></i>
        </button>
    </div> --}}

    <hr>
</div>

{{-- @if(isset($driverAvailiblity) && !$id)
    <button type="button" class="btn btn-primary" @click="addNewForm">
        {{ trans('Add Another Availability') }}
    </button>
@endif --}}

@endif
