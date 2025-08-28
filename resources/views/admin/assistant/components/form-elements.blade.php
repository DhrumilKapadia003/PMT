<div class="form-group row align-items-center" :class="{'has-danger': errors.has('first_name'), 'has-success': fields.first_name && fields.first_name.valid }">
    <label for="first_name" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('First Name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.first_name" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('first_name'), 'form-control-success': fields.first_name && fields.first_name.valid}" id="first_name" name="first_name" placeholder="{{ trans('Enter your First Name') }}">
        <div v-if="errors.has('first_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('first_name') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('middle_name'), 'has-success': fields.middle_name && fields.middle_name.valid }">
    <label for="middle_name" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Middle Name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.middle_name" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('middle_name'), 'form-control-success': fields.middle_name && fields.middle_name.valid}" id="middle_name" name="middle_name" placeholder="{{ trans('Enter your Middle Name') }}">
        <div v-if="errors.has('middle_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('middle_name') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('last_name'), 'has-success': fields.last_name && fields.last_name.valid }">
    <label for="last_name" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Last Name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.last_name" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('last_name'), 'form-control-success': fields.last_name && fields.last_name.valid}" id="last_name" name="last_name" placeholder="{{ trans('Enter your Last Name') }}">
        <div v-if="errors.has('last_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('last_name') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('password'), 'has-success': fields.password && fields.password.valid }">
    <label for="password" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.driver.columns.password') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="password" v-model="form.password" v-validate="'min:7'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('password'), 'form-control-success': fields.password && fields.password.valid}" id="password" name="password" placeholder="{{ trans('admin.driver.columns.password') }}" ref="password">
        <div v-if="errors.has('password')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('password') }}</div>
    </div>
</div>
{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('ssn'), 'has-success': fields.ssn && fields.ssn.valid }">
    <label for="ssn" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant.columns.ssn') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.ssn" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('ssn'), 'form-control-success': fields.ssn && fields.ssn.valid}" id="ssn" name="ssn" placeholder="{{ trans('Enter ') }}">
        <div v-if="errors.has('ssn')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('ssn') }}</div>
    </div>
</div> --}}

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('dob'), 'has-success': fields.dob && fields.dob.valid }">
    <label for="dob" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Birthday') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.dob" :config="datePickerConfig" v-validate="'required'" class="flatpickr" :class="{'form-control-danger': errors.has('dob'), 'form-control-success': fields.dob && fields.dob.valid}" id="dob" name="dob" placeholder="{{ trans('Select the BirthDate') }}"></datetime>
        </div>
        <div v-if="errors.has('dob')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('dob') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('age'), 'has-success': fields.age && fields.age.valid }">
    <label for="age" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Age') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.age" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('age'), 'form-control-success': fields.age && fields.age.valid}" id="age" name="age" placeholder="{{ trans('Enter your Age') }}" disabled>
        <div v-if="errors.has('age')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('age') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('assistant_pin'), 'has-success': fields.assistant_pin && fields.assistant_pin.valid }">
    <label for="assistant_pin" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Assistant Pin') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="numbers" v-model="form.assistant_pin" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('assistant_pin'), 'form-control-success': fields.assistant_pin && fields.assistant_pin.valid}" id="assistant_pin" name="assistant_pin" placeholder="{{ trans('Enter Assistant Pin Number') }}">
        <div v-if="errors.has('assistant_pin')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('assistant_pin') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('driver_license_number'), 'has-success': fields.driver_license_number && fields.driver_license_number.valid }">
    <label for="driver_license_number" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Driver License Number') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.driver_license_number" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('driver_license_number'), 'form-control-success': fields.driver_license_number && fields.driver_license_number.valid}" id="driver_license_number" name="driver_license_number" placeholder="{{ trans('Enter your Driver License Number') }}">
        <div v-if="errors.has('driver_license_number')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('driver_license_number') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('home_address'), 'has-success': fields.home_address && fields.home_address.valid }">
    <label for="home_address" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Address') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.home_address" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('home_address'), 'form-control-success': fields.home_address && fields.home_address.valid}" id="home_address" name="home_address" placeholder="{{ trans('Enter your Address') }}">
        <div v-if="errors.has('home_address')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('home_address') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('payroll_number'), 'has-success': fields.payroll_number && fields.payroll_number.valid }">
    <label for="payroll_number" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Payroll Number') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.payroll_number" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('payroll_number'), 'form-control-success': fields.payroll_number && fields.payroll_number.valid}" id="payroll_number" name="payroll_number" placeholder="{{ trans('Enter your Payroll Number') }}">
        <div v-if="errors.has('payroll_number')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('payroll_number') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('phone_number'), 'has-success': fields.phone_number && fields.phone_number.valid }">
    <label for="phone_number" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Phone Number') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.phone_number" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('phone_number'), 'form-control-success': fields.phone_number && fields.phone_number.valid}" id="phone_number" name="phone_number" placeholder="{{ trans('Enter your Phone Number') }}">
        <div v-if="errors.has('phone_number')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('phone_number') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('email'), 'has-success': fields.email && fields.email.valid }">
    <label for="email" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Email') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.email" v-validate="'required|email'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('email'), 'form-control-success': fields.email && fields.email.valid}" id="email" name="email" placeholder="{{ trans('Enter your Email') }}">
        <div v-if="errors.has('email')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('email') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('contract_start_date'), 'has-success': fields.contract_start_date && fields.contract_start_date.valid }">
    <label for="contract_start_date" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Contract Start Date') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.contract_start_date" :config="datePickerConfig" v-validate="''" class="flatpickr" :class="{'form-control-danger': errors.has('contract_start_date'), 'form-control-success': fields.contract_start_date && fields.contract_start_date.valid}" id="contract_start_date" name="contract_start_date" placeholder="{{ trans('Select the Contract Start Date') }}"></datetime>
        </div>
        <div v-if="errors.has('contract_start_date')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('contract_start_date') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('contract_end_date'), 'has-success': fields.contract_end_date && fields.contract_end_date.valid }">
    <label for="contract_end_date" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Contract End Date') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.contract_end_date" :config="datePickerConfig" v-validate="''" class="flatpickr" :class="{'form-control-danger': errors.has('contract_end_date'), 'form-control-success': fields.contract_end_date && fields.contract_end_date.valid}" id="contract_end_date" name="contract_end_date" placeholder="{{ trans('Select the Contract End Date') }}"></datetime>
        </div>
        <div v-if="errors.has('contract_end_date')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('contract_end_date') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('salary_type'), 'has-success': fields.salary_type && fields.salary_type.valid }">
    <label for="salary_type" class="col-form-label text-md-right" :class="isFormLocalized? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant.columns.salary_type') }}</label>
    <div :class="isFormLocalized? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div class="form-check form-check-inline align-items-center">
            <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.salary_type" name="salary_type" id="salary_typeYes" value="1">
            <label class="form-check-label" for="salary_typeYes">Hourly</label>
        </div>
        <div class="form-check form-check-inline align-items-center">
            <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.salary_type" name="salary_type" id="salary_typeNo" value="0">
            <label class="form-check-label" for="salary_typeNo">Fixed</label>
        </div>
        <div v-if="errors.has('salary_type')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('salary_type') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('salary'), 'has-success': fields.salary && fields.salary.valid }">
    <label for="salary" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant.columns.salary') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.salary" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('salary'), 'form-control-success': fields.salary && fields.salary.valid}" id="salary" name="salary" placeholder="{{ trans('Enter the salary') }}">
        <div v-if="errors.has('salary')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('salary') }}</div>
    </div>
</div>

{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('services_provided'), 'has-success': fields.services_provided && fields.services_provided.valid }">
    <label for="services_provided" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant.columns.services_provided') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
              <multiselect v-model="form.services_provided" :selected="selectedServices" placeholder="Select a Service Categories" label="category_name" track-by="id" :options="{{ $servicecategories->toJson() }}" :multiple="true"  open-direction="bottom"></multiselect>
         <div v-if="errors.has('services_provided')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('services_provided') }}</div>
    </div>
</div> --}}

@if(isset($assistant->id))

<!-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('services_provided'), 'has-success': fields.services_provided && fields.services_provided.valid }">
    <label for="services_provided" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Service Category') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <multiselect v-model="form.services_provided" :multiple="true" placeholder="Select a Service Categories" label="category_name" track-by="id" :options="{{ $servicecategories->toJson() }}"   open-direction="bottom"></multiselect>

        <div v-if="errors.has('services_provided')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('services_provided') }}</div>
    </div>
</div> -->

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('services_provided'), 'has-success': fields.services_provided && fields.services_provided.valid }">
    <label for="services_provided" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Services') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <multiselect v-model="form.services_provided" :multiple="true" placeholder="Select a Service Categories" label="service_name" track-by="id" :options="{{ $service->toJson() }}"   open-direction="bottom"></multiselect>

        <div v-if="errors.has('services_provided')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('services_provided') }}</div>
    </div>
</div>

@else

<!-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('services_provided'), 'has-success': fields.services_provided && fields.services_provided.valid }">
    <label for="services_provided" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Service Category') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        {{-- <multiselect v-model="form.services_provided" :selected="selectedServices" placeholder="Select a Service Categories" label="name" track-by="id" :options="{{ $servicecategories->toJson() }}"   open-direction="bottom"></multiselect> --}}

        <multiselect v-model="form.services_provided" :multiple="true" placeholder="Select a Service Categories" label="category_name" track-by="id" :options="{{ $servicecategories->toJson() }}"   open-direction="bottom"></multiselect>

        <div v-if="errors.has('services_provided')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('services_provided') }}</div>
    </div>
</div> --> 

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('services_provided'), 'has-success': fields.services_provided && fields.services_provided.valid }">
    <label for="services_provided" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Services') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        {{-- <multiselect v-model="form.services_provided" :selected="selectedServices" placeholder="Select a Service Categories" label="name" track-by="id" :options="{{ $servicecategories->toJson() }}"   open-direction="bottom"></multiselect> --}}

        <multiselect v-model="form.services_provided" :multiple="true" placeholder="Select a Service" label="service_name" track-by="id" :options="{{ $service->toJson() }}"   open-direction="bottom"></multiselect>

        <div v-if="errors.has('services_provided')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('services_provided') }}</div>
    </div>
</div>

@endif

{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('special_assistant_id'), 'has-success': fields.special_assistant_id && fields.special_assistant_id.valid }">
    <label for="special_assistant_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Special Assistance') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <multiselect v-model="form.special_assistant_id" placeholder="Select a Special Assistant" label="name" track-by="id" :options="{{ $specialassistants->toJson() }}" open-direction="bottom"></multiselect>
        <div v-if="errors.has('special_assistant_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('special_assistant_id') }}</div>
    </div>
</div> --}}

{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('special_assistant_id'), 'has-success': fields.special_assistant_id && fields.special_assistant_id.valid }">
    <label for="special_assistant_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">
        {{ trans('Special Assistance') }}
    </label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <multiselect
            v-model="form.special_assistant_id"
            placeholder="Select Special Assistants"
            label="name"
            track-by="id"
            :options="{{ $specialassistants->toJson() }}"

            open-direction="bottom">
        </multiselect>
        <div v-if="errors.has('special_assistant_id')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('special_assistant_id') }}
        </div>
    </div>
</div> --}}

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('special_assistant_ids'), 'has-success': fields.special_assistant_idss && fields.special_assistant_ids.valid }">
    <label for="special_assistant_ids" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Special Assistance') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <multiselect v-model="form.special_assistant_ids" placeholder="Select a Special Assistant" label="name" track-by="id" :options="special_assistant_ids" :multiple="true"  open-direction="bottom"></multiselect>
        <div v-if="errors.has('special_assistant_ids')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('special_assistant_ids') }}</div>
    </div>
</div>

{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('special_assistant_id'), 'has-success': fields.special_assistant_id && fields.special_assistant_id.valid }">
    <label for="special_assistant_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">
        {{ trans('Special Assistance') }}
    </label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <multiselect
            v-model="form.special_assistant_id"  <!-- Bind to form data -->
            placeholder="Select Special Assistants"
            label="name"
            track-by="id"
            :options="{{ $specialassistants->toJson() }}" <!-- All available options -->
            :multiple="true"
            :value="{{ json_encode($selectedIds) }}" <!-- Pass only the selected IDs for pre-selection -->
            open-direction="bottom">
        </multiselect>

        <div v-if="errors.has('special_assistant_id')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('special_assistant_id') }}
        </div>
    </div>
</div> --}}



{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('special_assistant_id'), 'has-success': fields.special_assistant_id && fields.special_assistant_id.valid }">
    <label for="special_assistant_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Special Assistance') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <multiselect v-model="form.special_assistant_id" placeholder="Select a Special Assistant" label="name" track-by="id" :options="special_assistant_id" :multiple="true"  open-direction="bottom"></multiselect>
        <div v-if="errors.has('special_assistant_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('special_assistant_id') }}</div>
    </div>
</div> --}}


<div class="form-group">
    @if(isset($assistant->id))
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\Assistant::class)->getMediaCollection('assistant_image'),
            'media' => $assistant->getThumbs200ForCollection('assistant_image'),
            'label' => 'Image'
        ])
    @else
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\Assistant::class)->getMediaCollection('assistant_image'),
            'label' => 'Image'
        ])
    @endif
</div>

{{-- <div class="form-group">
    @if(isset($assistant->id))
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\Assistant::class)->getMediaCollection('assistant_document'),
            'media' => $assistant->getThumbs200ForCollection('assistant_document'),
            'label' => 'Document',
            'accept' => '.pdf'
        ])
    @else
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\Assistant::class)->getMediaCollection('assistant_document'),
            'label' => 'Image'
        ])
    @endif
</div> --}}

<div class="form-group">
    @if(isset($assistant->id))
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\Assistant::class)->getMediaCollection('hr_document'),
            'media' => $assistant->getThumbs200ForCollection('hr_document'),
            'label' => 'HR Document',
            'accept' => '.pdf'
        ])
    @else
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\Assistant::class)->getMediaCollection('hr_document'),
            'label' => 'HR Document',
            'accept' => '.pdf'
        ])
    @endif
</div>

<div class="form-group">
    @if(isset($assistant->id))
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\Assistant::class)->getMediaCollection('contract_document'),
            'media' => $assistant->getThumbs200ForCollection('contract_document'),
            'label' => 'Contract Document',
            'accept' => '.pdf'
        ])
    @else
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\Assistant::class)->getMediaCollection('contract_document'),
            'label' => 'Contract Document',
            'accept' => '.pdf'
        ])
    @endif
</div>



{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('schedule'), 'has-success': fields.schedule && fields.schedule.valid }">
    <label for="schedule" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant.columns.schedule') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.schedule" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('schedule'), 'form-control-success': fields.schedule && fields.schedule.valid}" id="schedule" name="schedule" placeholder="{{ trans('admin.assistant.columns.schedule') }}">
        <div v-if="errors.has('schedule')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('schedule') }}</div>
    </div>
</div> --}}
