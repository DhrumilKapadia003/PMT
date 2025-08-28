<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('employee_type'), 'has-success': fields.employee_type && fields.employee_type.valid }">
    <label for="employee_type" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">
        {{ trans('Select Employee Type') }}
    </label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select v-model="form.employee_type" v-validate="'required'" @change="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('employee_type'),
                'form-control-success': fields.employee_type && fields
                    .employee_type.valid
            }"
            id="employee_type" name="employee_type">
            <option disabled value="">{{ trans('Select Employee Type') }}</option>
            <option value="0">{{ trans('Driver') }}</option>
            <option value="1">{{ trans('Assistant') }}</option>
            <option value="2">{{ trans('Job Applicant') }}</option>
        </select>
        <div v-if="errors.has('employee_type')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('employee_type') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center"
    v-if="form.prefer_type !== null && form.prefer_type !== ''"
    :class="{ 'has-danger': errors.has('prefer_type'), 'has-success': fields.prefer_type && fields.prefer_type.valid }">
    
    <label for="prefer_type" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">
        {{ trans('Preferred Type') }}
    </label>

    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select v-model="form.prefer_type" disabled v-validate="'required'" @change="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('prefer_type'),
                'form-control-success': fields.prefer_type && fields.prefer_type.valid
            }"
            id="prefer_type" name="prefer_type">
            
            <option disabled value="">{{ trans('Select Preferred Type') }}</option>
            <option value="0">{{ trans('Driver') }}</option>
            <option value="1">{{ trans('Assistant') }}</option>
        </select>

        <div v-if="errors.has('prefer_type')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('prefer_type') }}
        </div>
    </div>
</div>


<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('first_name'), 'has-success': fields.first_name && fields.first_name.valid }">
    <label for="first_name" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('First Name') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.first_name" v-validate="'required'" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('first_name'),
                'form-control-success': fields.first_name && fields
                    .first_name.valid
            }"
            id="first_name" name="first_name" placeholder="{{ trans('Enter the First Name') }}">
        <div v-if="errors.has('first_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('first_name') }}
        </div>
    </div>
</div>

<!-- <div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('provider_id'), 'has-success': fields.provider_id && fields.provider_id.valid }">
    <label for="provider_id" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Provider') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select type="text" v-model="form.provider_id" v-validate="'integer'" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('provider_id'),
                'form-control-success': fields.provider_id && fields
                    .provider_id.valid
            }"
            id="provider_id" name="provider_id" placeholder="{{ trans('admin.car.columns.provider_id') }}">
            <option selected disabled>Select a Provider</option>
            @foreach ($providers as $provider)
<option value="{{ $provider->id }}">{{ $provider->name }} </option>
@endforeach
        </select>
        <div v-if="errors.has('provider_id')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('provider_id') }}</div>
    </div>
</div> -->


<div v-if="form.employee_type !== '2' || (form.prefer_type !== null && form.prefer_type !== '')">
    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('middle_name'), 'has-success': fields.middle_name && fields.middle_name.valid }">
        <label for="middle_name" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Middle Name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.middle_name" v-validate="''" @input="validate($event)"
                class="form-control"
                :class="{
                    'form-control-danger': errors.has('middle_name'),
                    'form-control-success': fields.middle_name && fields
                        .middle_name.valid
                }"
                id="middle_name" name="middle_name" placeholder="{{ trans('Enter the Middle name') }}">
            <div v-if="errors.has('middle_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('middle_name') }}
            </div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('last_name'), 'has-success': fields.last_name && fields.last_name.valid }">
        <label for="last_name" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Last Name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.last_name" v-validate="'required'" @input="validate($event)"
                class="form-control"
                :class="{
                    'form-control-danger': errors.has('last_name'),
                    'form-control-success': fields.last_name && fields
                        .last_name.valid
                }"
                id="last_name" name="last_name" placeholder="{{ trans('Enter the Last Name') }}">
            <div v-if="errors.has('last_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('last_name') }}
            </div>
        </div>
    </div>

    @if (auth()->user()->hasRole('Provider'))
        <div class="form-group row align-items-center d-none"
            :class="{ 'has-danger': errors.has('password'), 'has-success': fields.password && fields.password.valid }">
            <label for="password" class="col-form-label text-md-right"
                :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.driver.columns.password') }}</label>
            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <input type="password" v-model="form.password" v-validate="'min:7'" @input="validate($event)"
                    class="form-control"
                    :class="{
                        'form-control-danger': errors.has('password'),
                        'form-control-success': fields.password && fields
                            .password.valid
                    }"
                    id="password" name="password" placeholder="{{ trans('admin.driver.columns.password') }}"
                    ref="password">
                <div v-if="errors.has('password')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('password') }}
                </div>
            </div>
        </div>
    @endif

    {{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('ssn'), 'has-success': fields.ssn && fields.ssn.valid }">
    <label for="ssn" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Social Security Number ') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.ssn" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('ssn'), 'form-control-success': fields.ssn && fields.ssn.valid}" id="ssn" name="ssn" placeholder="{{ trans('Social Security Number ') }}">
        <div v-if="errors.has('ssn')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('ssn') }}</div>
    </div>
</div> --}}

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('email'), 'has-success': fields.email && fields.email.valid }">
        <label for="email" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Email') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.email" v-validate="'required|email'" @input="validate($event)"
                class="form-control"
                :class="{
                    'form-control-danger': errors.has('email'),
                    'form-control-success': fields.email && fields.email
                        .valid
                }"
                id="email" name="email" placeholder="{{ trans('Enter the Email') }}">
            <div v-if="errors.has('email')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('email') }}</div>
        </div>
    </div>
</div>


{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('phone_number'), 'has-success': fields.phone_number && fields.phone_number.valid }">
    <label for="phone_number" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Phone Number') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.phone_number" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('phone_number'), 'form-control-success': fields.phone_number && fields.phone_number.valid}" id="phone_number" name="phone_number" placeholder="{{ trans('Enter the Phone Number') }}">
        <div v-if="errors.has('phone_number')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('phone_number') }}</div>
    </div>
</div> --}}

{{--
<div class="form-group row align-items-center"
    :class="{'has-danger': errors.has('phone_number'), 'has-success': fields.phone_number && fields.phone_number.valid }">
    <label for="phone_number" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Phone Number') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text"
            v-model="form.phone_number"
            v-validate="'required'"
            @input="validate($event)"
            class="form-control"
            :class="{'form-control-danger': errors.has('phone_number'), 'form-control-success': fields.phone_number && fields.phone_number.valid}"
            id="phone_number"
            name="phone_number"
            placeholder="{{ trans('Enter the Phone Number') }}">
        <div v-if="errors.has('phone_number')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('phone_number') }}</div>
    </div>
</div> --}}

<div class="form-group row align-items-center"
    :class="{
        'has-danger': errors.has('phone_number'),
        'has-success': fields.phone_number && fields.phone_number.valid
    }">
    <!-- Phone Number Label -->
    <label for="phone_number" class="col-form-label text-md-right col-md-3" style="margin-left: -96px;">
        {{ trans('Phone Number') }}
    </label>

    <!-- Phone Number Input -->
    <div class="col-md-5">
        <div class="input-group">
            <input type="text" v-model="form.phone_number" v-validate="'required|numeric|digits:10'"
                @input="validate($event)" class="form-control"
                :class="{
                    'form-control-danger': errors.has('phone_number'),
                    'form-control-success': fields.phone_number && fields.phone_number.valid
                }"
                id="phone_number" name="phone_number" placeholder="{{ trans('Enter the Phone Number') }}" />
        </div>
        <div v-if="errors.has('phone_number')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('phone_number') }}
        </div>
        <div v-if="errors.has('country_code')" style="color: #FE3F61; font-weight: 500"
            class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('country_code') }}
        </div>
    </div>

    <!-- Gender Label -->
    <label class="col-form-label text-md-right col-md-1" for="gender_male">
        {{ trans('Gender') }}:
    </label>

    <!-- Gender Radios -->
    <div class="col-md-3">
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" v-model="form.gender" value="male" id="gender_male"
                name="gender" v-validate="'required'" data-vv-name="gender" />
            <label class="form-check-label mb-0" for="gender_male">Male</label>
        </div>
        <div class="form-check form-check-inline ms-3">
            <input class="form-check-input" type="radio" v-model="form.gender" value="female" id="gender_female"
                name="gender" />
            <label class="form-check-label mb-0" for="gender_female">Female</label>
            <span v-show="errors.has('gender')" class="text-danger" style="text-align: end">
                @{{ errors.first('gender') }}
            </span>
        </div>
    </div>
</div>

<div v-if="form.employee_type !== '2' || (form.prefer_type !== null && form.prefer_type !== '')" class="form-group row align-items-center"
    :class="{
        'has-danger': errors.has('geo_location_id'),
        'has-success': fields.geo_location_id && fields.geo_location_id
            .valid
    }">
    <label for="geo_location_id" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Geo Location') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select type="text" v-model="form.geo_location_id" v-validate="'integer'" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('geo_location_id'),
                'form-control-success': fields.geo_location_id && fields
                    .geo_location_id.valid
            }"
            id="geo_location_id" name="geo_location_id"
            placeholder="{{ trans('admin.car.columns.geo_location_id') }}">
            <option selected disabled>Select a Geo Location</option>
            @foreach ($geo_locations as $geo_location)
                <option value={{ $geo_location->id }}>{{ $geo_location->location_name }} </option>
            @endforeach
        </select>
        <div v-if="errors.has('geo_location_id')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('geo_location_id') }}</div>
    </div>
</div>

<div v-if="form.employee_type !== '2' || (form.prefer_type !== null && form.prefer_type !== '')">
    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('birth_date'), 'has-success': fields.birth_date && fields.birth_date.valid }">
        <label for="birth_date" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Birthday') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
            <div class="input-group input-group--custom">
                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                <datetime v-model="form.birth_date" :config="datePickerConfig" v-validate="'required'"
                    class="flatpickr"
                    :class="{
                        'form-control-danger': errors.has('birth_date'),
                        'form-control-success': fields.birth_date && fields
                            .birth_date.valid
                    }"
                    id="birth_date" name="birth_date" placeholder="{{ trans('Select the BirthDate') }}"></datetime>
            </div>
            <div v-if="errors.has('birth_date')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('birth_date') }}
            </div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('age'), 'has-success': fields.age && fields.age.valid }">
        <label for="age" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Age') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.age" v-validate="'required'" @input="validate($event)"
                class="form-control"
                :class="{ 'form-control-danger': errors.has('age'), 'form-control-success': fields.age && fields.age.valid }"
                id="age" name="age" placeholder="{{ trans('Enter the Age') }}" disabled>
            <div v-if="errors.has('age')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('age') }}
            </div>
        </div>
    </div>


    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('driver_pin'), 'has-success': fields.driver_pin && fields.driver_pin.valid }">
        <label for="driver_pin" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">
            {{ trans('Driver PIN') }}
        </label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.driver_pin" v-validate="'required'" @change="validate($event)"
                class="form-control"
                :class="{
                    'form-control-danger': errors.has('driver_pin'),
                    'form-control-success': fields.driver_pin && fields
                        .driver_pin.valid
                }"
                id="driver_pin" name="driver_pin">
            <div v-if="errors.has('driver_pin')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('driver_pin') }}
            </div>
        </div>
    </div>
    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('ssn'), 'has-success': fields.ssn && fields.ssn.valid }">
        <label for="ssn" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('SSN (Social Security Number)') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <div class="input-group">
                <input type="text" v-model="form.ssn" v-validate="''" @input="validate($event)"
                    class="form-control"
                    :class="{
                        'form-control-danger': errors.has('ssn'),
                        'form-control-success': fields.ssn && fields.ssn.valid
                    }"
                    id="ssn" name="ssn" placeholder="{{ trans('Enter the SSN') }}">
            </div>
            <div v-if="errors.has('ssn')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('ssn') }}
            </div>
        </div>
    </div>


    <!-- <div class="form-group row align-items-center"
        :class="{
            'has-danger': errors.has('license_number'),
            'has-success': fields.license_number && fields.license_number
                .valid
        }">
        <label for="license_number" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('License Number') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.license_number" v-validate="'required'" @input="validate($event)"
                class="form-control"
                :class="{
                    'form-control-danger': errors.has('license_number'),
                    'form-control-success': fields.license_number &&
                        fields.license_number.valid
                }"
                id="license_number" name="license_number" placeholder="{{ trans('Enter the License Number') }}">
            <div v-if="errors.has('license_number')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('license_number') }}</div>
        </div>
    </div>


    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('expiry_date'), 'has-success': fields.license_number && fields.license_number.valid }">
        <label for="license_number" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('License Expiry Date') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            {{-- <input type="text" v-model="form.license_number" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('license_number'), 'form-control-success': fields.license_number && fields.license_number.valid}" id="license_number" name="license_number" placeholder="{{ trans('License Number') }}"> --}}
            <datetime v-model="form.expiry_date" :config="datePickerConfig" v-validate="'required'"
                class="flatpickr"
                :class="{
                    'form-control-danger': errors.has('expiry_date'),
                    'form-control-success': fields.expiry_date && fields
                        .expiry_date.valid
                }"
                id="expiry_date" name="expiry_date" placeholder="{{ trans('Select the License Expiry Date') }}">
            </datetime>
            <div v-if="errors.has('expiry_date')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('expiry_date') }}
            </div>
        </div>
    </div> -->

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('address'), 'has-success': fields.address && fields.address.valid }">
        <label for="address" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.driver.columns.address') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <textarea v-model="form.address" v-validate="''" @input="validate($event)" class="form-control"
                :class="{
                    'form-control-danger': errors.has('address'),
                    'form-control-success': fields.address && fields.address
                        .valid
                }"
                id="address" name="address" placeholder="{{ trans('Enter the Address') }}"></textarea>
            <div v-if="errors.has('address')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('address') }}
            </div>
        </div>
    </div>


    <div class="form-group row align-items-center"
        :class="{
            'has-danger': errors.has('payroll_number'),
            'has-success': fields.payroll_number && fields.payroll_number
                .valid
        }">
        <label for="payroll_number" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Payroll Number') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.payroll_number" v-validate="'required'" @input="validate($event)"
                class="form-control"
                :class="{
                    'form-control-danger': errors.has('payroll_number'),
                    'form-control-success': fields.payroll_number &&
                        fields.payroll_number.valid
                }"
                id="payroll_number" name="payroll_number" placeholder="{{ trans('Enter the Payroll Number') }}">
            <div v-if="errors.has('payroll_number')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('payroll_number') }}</div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{
            'has-danger': errors.has('contract_start_date'),
            'has-success': fields.contract_start_date && fields
                .contract_start_date.valid
        }">
        <label for="contract_start_date" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Hired Date') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
            <div class="input-group input-group--custom">
                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                <datetime v-model="form.contract_start_date" :config="datePickerConfig" v-validate="''"
                    class="flatpickr"
                    :class="{
                        'form-control-danger': errors.has('contract_start_date'),
                        'form-control-success': fields
                            .contract_start_date && fields.contract_start_date.valid
                    }"
                    id="contract_start_date" name="contract_start_date"
                    placeholder="{{ trans('Select the Hired Date Date') }}"></datetime>
            </div>
            <div v-if="errors.has('contract_start_date')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('contract_start_date') }}</div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{
            'has-danger': errors.has('contract_end_date'),
            'has-success': fields.contract_end_date && fields.contract_end_date
                .valid
        }">
        <label for="contract_end_date" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Termination Date') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
            <div class="input-group input-group--custom">
                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                <datetime v-model="form.contract_end_date" :config="datePickerConfig" v-validate="''"
                    class="flatpickr"
                    :class="{
                        'form-control-danger': errors.has('contract_end_date'),
                        'form-control-success': fields
                            .contract_end_date && fields.contract_end_date.valid
                    }"
                    id="contract_end_date" name="contract_end_date"
                    placeholder="{{ trans('Select the Termination Date') }}"></datetime>
            </div>
            <div v-if="errors.has('contract_end_date')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('contract_end_date') }}</div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('salary_type'), 'has-success': fields.salary_type && fields.salary_type.valid }">
        <label for="salary_type" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant.columns.salary_type') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <div class="form-check form-check-inline align-items-center">
                <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio"
                    v-model="form.salary_type" name="salary_type" id="salary_typeYes" value="1"
                    v-validate="'required'">
                <label class="form-check-label" for="salary_typeYes">Hourly</label>
            </div>
            <div class="form-check form-check-inline align-items-center">
                <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio"
                    v-model="form.salary_type" name="salary_type" id="salary_typeNo" value="0"
                    v-validate="'required'">
                <label class="form-check-label" for="salary_typeNo">Fixed</label>
            </div>
            <div v-if="errors.has('salary_type')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('salary_type') }}
            </div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('salary'), 'has-success': fields.salary && fields.salary.valid }">
        <label for="salary" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant.columns.salary') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.salary" v-validate="'required|decimal'" @input="validate($event)"
                class="form-control"
                :class="{
                    'form-control-danger': errors.has('salary'),
                    'form-control-success': fields.salary && fields.salary
                        .valid
                }"
                id="salary" name="salary" placeholder="{{ trans('Enter the Rate') }}">
            <div v-if="errors.has('salary')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('salary') }}
            </div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('working_hours'), 'has-success': fields.working_hours && fields.working_hours.valid }">
        <label for="working_hours" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Working Hours') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.working_hours" v-validate="'required'" @input="validate($event)"
                class="form-control"
                :class="{
                    'form-control-danger': errors.has('working_hours'),
                    'form-control-success': fields.working_hours && fields
                        .working_hours.valid
                }"
                id="working_hours" name="working_hours" placeholder="{{ trans('Enter the Working Hours') }}">
            <div v-if="errors.has('working_hours')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('working_hours') }}</div>
        </div>
    </div>

    <!-- <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('service_ids'), 'has-success': fields.service_ids && fields.service_ids.valid }">
        <label for="service_ids" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Services Category') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <multiselect v-model="form.service_ids" placeholder="Select a Service Categories" label="category_name"
                track-by="id" :options="servicecategories" :multiple="true" open-direction="bottom">
            </multiselect>
            <div v-if="errors.has('service_ids')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('service_ids') }}
            </div>
        </div>
    </div>   -->
    <?php
    // echo "<PRE>";print_r($service);exit;
    ?>
    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('service_ids'), 'has-success': fields.service_ids && fields.service_ids.valid }">
        <label for="service_ids" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Services') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <multiselect v-model="form.service_ids" placeholder="Select a Service Categories" label="service_name"
                track-by="id" :options="service" :multiple="true" open-direction="bottom">
            </multiselect>
            <div v-if="errors.has('service_ids')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('service_ids') }}
            </div>
        </div>
    </div>
    @if (isset($driver) && $driver->exists)
        @if (isset($expired_services) && $expired_services->isNotEmpty())
            <div class="form-group row align-items-center">
                <label class="col-form-label text-md-right">
                    {{ trans('Expired Services') }}
                </label>
                <div class="col-md-9 col-xl-8">
                    <ul class="list-group">
                        @foreach ($expired_services as $service)
                            <li class="list-group-item disabled" style="background-color: #e4e7ea; opacity: 1;">
                                {{ $service->service_name }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    @endif


    <?php
    // dd($providerid);
    ?>

    <div v-if="form.employee_type !== '2' || (form.prefer_type !== null && form.prefer_type !== '')" class="form-group row align-items-center"
        :class="{
            'has-danger': errors.has('special_assistant_ids'),
            'has-success': fields.special_assistant_ids && fields
                .special_assistant_ids.valid
        }">
        <label for="special_assistant_ids" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">
            {{ trans('Special Assistance') }}
        </label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <multiselect v-model="form.special_assistant_ids" placeholder="Select a Special Assistant" label="name"
                track-by="id" :options="specialassistants" :multiple="true" open-direction="bottom">
            </multiselect>
            <div v-if="errors.has('special_assistant_ids')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('special_assistant_ids') }}
            </div>
        </div>
    </div>
</div>
{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('special_assistant_id'), 'has-success': fields.special_assistant_id && fields.special_assistant_id.valid }">
    <label for="special_assistant_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Special Assistant') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select type="text" v-model="form.special_assistant_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('special_assistant_id'), 'form-control-success': fields.special_assistant_id && fields.special_assistant_id.valid}" id="special_assistant_id" name="special_assistant_id" placeholder="{{ trans('admin.car.columns.special_assistant_id') }}">
            <option selected disabled>Select a Special Assistant</option>
             @foreach ($specialassistants as $specialassistant)
                 <option value="{{ $specialassistant->id}}">{{$specialassistant->name}}</option>
             @endforeach
        </select>
        <div v-if="errors.has('special_assistant_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('special_assistant_id') }}</div>
    </div>
</div> --}}
@if (auth()->user()->hasRole('Provider'))
    <input type="hidden" v-model="form.provider_id" name="provider_id">

    <div v-if="errors.has('provider_id')" class="form-control-feedback form-text" v-cloak>
        @{{ errors.first('provider_id') }}
    </div>
@endif


@if (auth()->user()->hasRole('Administrator'))
    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('provider_id'), 'has-success': fields.provider_id && fields.provider_id.valid }">
        <label for="provider_id" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Provider') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <select type="text" v-model="form.provider_id" v-validate="'integer'" @input="validate($event)"
                class="form-control"
                :class="{
                    'form-control-danger': errors.has('provider_id'),
                    'form-control-success': fields.provider_id && fields
                        .provider_id.valid
                }"
                id="provider_id" name="provider_id" placeholder="{{ trans('admin.car.columns.provider_id') }}">
                <option selected disabled>Select a Provider</option>
                @foreach ($providers as $provider)
                    <option value="{{ $provider->id }}">{{ $provider->name }} </option>
                @endforeach
            </select>
            <div v-if="errors.has('provider_id')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('provider_id') }}</div>
        </div>
    </div>
@endif

{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('provider_id'), 'has-success': fields.provider_id && fields.provider_id.valid }">
    <label for="provider_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Provider') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <!-- Conditionally hide the select if provider_id is non-zero or non-null -->
        <select v-show="form.provider_id === null || form.provider_id === 0" v-model="form.provider_id" v-validate="'integer'" class="form-control" :class="{'form-control-danger': errors.has('provider_id'), 'form-control-success': fields.provider_id && fields.provider_id.valid}" id="provider_id" name="provider_id">
            <option selected disabled>{{ trans('Select a Provider') }}</option>
            @foreach ($providers as $provider)
                <option value="{{ $provider->id }}" :selected="form.provider_id == {{ $provider->id }}">{{ $provider->name }}</option>
            @endforeach
        </select>

        <!-- Hidden input to submit the selected provider_id -->
        <input type="hidden" v-model="form.provider_id" />

        <div v-if="errors.has('provider_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('provider_id') }}</div>
    </div>
</div> --}}


{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('provider_id'), 'has-success': fields.provider_id && fields.provider_id.valid }">
    <label for="provider_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Provider') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select v-model="form.provider_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('provider_id'), 'form-control-success': fields.provider_id && fields.provider_id.valid}" id="provider_id" name="provider_id" placeholder="{{ trans('admin.car.columns.provider_id') }}">
            <option selected disabled>{{ trans('Select a Provider') }}</option>
            @foreach ($providers as $provider)
                <option value="{{ $provider->id }}" :selected="form.provider_id == {{ $provider->id }}">{{ $provider->name }}</option>
            @endforeach
        </select>
        <div v-if="errors.has('provider_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('provider_id') }}</div>
    </div>
</div> --}}


<div v-if="form.employee_type !== '2' || (form.prefer_type !== null && form.prefer_type !== '')">
    <div class="form-group row"
        :class="{
            'has-danger': errors.has('is_service_kids'),
            'has-success': fields.is_service_kids && fields.is_service_kids
                .valid
        }">
        <label for="provider_id" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('') }}</label>

        <div class="" :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input class="form-check-input" id="is_service_kids" type="checkbox" v-model="form.is_service_kids"
                v-validate="''" data-vv-name="is_service_kids" name="is_service_kids_fake_element">
            <label class="form-check-label" for="is_service_kids">
                {{ trans('Can Serve Kids') }}
            </label>
            <input type="hidden" name="is_service_kids" :value="form.is_service_kids">
            <div v-if="errors.has('is_service_kids')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('is_service_kids') }}</div>
        </div>
    </div>

    <div class="form-group">
        @if (isset($driver->id))
            @include('brackets/admin-ui::admin.includes.media-uploader', [
                'mediaCollection' => app(App\Models\Driver::class)->getMediaCollection('image'),
                'media' => $driver->getThumbs200ForCollection('image'),
                'label' => 'Image',
            ])
            <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2" v-cloak>
                @{{ errors.first('image') }}</div>
        @else
            @include('brackets/admin-ui::admin.includes.media-uploader', [
                'mediaCollection' => app(App\Models\Driver::class)->getMediaCollection('image'),
                'label' => 'Image',
            ])
            <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2" v-cloak>
                @{{ errors.first('image') }}</div>
        @endif

    </div>

</div>

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
    <label for="status" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.driver.columns.status') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        {{-- <input class="form-check-input" id="status" type="checkbox" v-model="form.status" v-validate="''" data-vv-name="status"  name="status_fake_element">
            <label class="form-check-label" for="status">
                {{ trans('status') }}
            </label>
            <input type="hidden" name="status" :value="form.status"> --}}
        <div class="form-check form-check-inline align-items-center">
            <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status"
                name="status" id="statusYes" value="1">
            <label class="form-check-label" for="statusYes">Active</label>
        </div>
        <div class="form-check form-check-inline align-items-center">
            <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status"
                name="status" id="statusNo" value="0">
            <label class="form-check-label" for="statusNo">In-active</label>
        </div>
        <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}</div>
    </div>
</div>
