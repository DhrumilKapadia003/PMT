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
            id="first_name" name="first_name" placeholder="{{ trans('Enter The First Name') }}">
        <div v-if="errors.has('first_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('first_name') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('last_name'), 'has-success': fields.last_name && fields.last_name.valid }">
    <label for="last_name" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.customer.columns.last_name') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.last_name" v-validate="'required'" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('last_name'),
                'form-control-success': fields.last_name && fields
                    .last_name.valid
            }"
            id="last_name" name="last_name" placeholder="{{ trans('Enter The Last Name') }}">
        <div v-if="errors.has('last_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('last_name') }}</div>
    </div>
</div>

<div class="form-group row align-items-center">
    <!-- Phone Number -->
    <label for="phone_number" class="col-md-2 col-form-label text-md-right">{{ trans('Phone Number') }}</label>
    <div class="col-md-4">
        <input type="tel" v-model="form.phone_number" v-validate="'required|digits:10'" ref="phoneInput"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('phone_number'),
                'form-control-success': fields.phone_number && fields.phone_number.valid
            }"
            id="phone_number" name="phone_number" placeholder="Enter The Phone Number" style="width: 150%">


        <div v-if="errors.has('phone_number')" class="form-control-feedback form-text" style="color:red" v-cloak>
            @{{ errors.first('phone_number') }}
        </div>

        <div v-if="errors.has('country_code')" class="form-control-feedback form-text" style="color:red" v-cloak>
            @{{ errors.first('country_code') }}
        </div>
    </div>

    <!-- Gender -->
    <label class="col-md-2 col-form-label text-md-right">{{ trans('Gender :') }}</label>
    <div class="col-md-4">
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" v-model="form.gender" value="male" id="gender_male"
                v-validate="required">
            <label class="form-check-label mb-0" for="gender_male">Male</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" v-model="form.gender" value="female" id="gender_female">
            <label class="form-check-label mb-0" for="gender_female">Female</label>
        </div>
        <div v-if="errors.has('gender')" class="form-control-feedback form-text" style="color:red" v-cloak>
            @{{ errors.first('gender') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('provider'), 'has-success': fields.provider && fields.provider.valid }">
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="hidden" v-model="form.provider" v-validate="''" @input="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('provider'),
                'form-control-success': fields.provider && fields.provider
                    .valid
            }"
            id="provider" name="provider" placeholder="{{ trans('Provider is null') }}">
        <div v-if="errors.has('provider')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('provider') }}</div>
    </div>
</div>
{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('email'), 'has-success': fields.email && fields.email.valid }">
    <label for="email" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.customer.columns.email') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.email" v-validate="'required|email'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('email'), 'form-control-success': fields.email && fields.email.valid}" id="email" name="email" placeholder="{{ trans('admin.customer.columns.email') }}">
        <div v-if="errors.has('email')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('email') }}</div>
    </div>
</div> --}}

{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('password'), 'has-success': fields.password && fields.password.valid }">
    <label for="password" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.customer.columns.password') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="password" v-model="form.password" v-validate="'min:7'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('password'), 'form-control-success': fields.password && fields.password.valid}" id="password" name="password" placeholder="{{ trans('admin.customer.columns.password') }}" ref="password">
        <div v-if="errors.has('password')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('password') }}</div>
    </div>
</div> --}}



<div class="form-group row align-items-center">
    <!-- Address -->
    <label for="address" class="col-md-2 col-form-label text-md-right">
        {{ trans('Address Name') }}
    </label>
    <div class="col-md-4">
        <input type="text" v-model="form.address" v-validate="''" @input="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('address'),
                'form-control-success': fields.address && fields.address
                    .valid
            }"
            id="address" name="address" placeholder="Enter The Address">
        <div v-if="errors.has('address')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('address') }}
        </div>
    </div>

    <!-- SSN -->
    <label for="ssn" class="col-md-1 col-form-label text-md-right">
        {{ trans('SSN') }}
    </label>
    <div class="col-md-5" :class="{ 'has-danger': errors.has('ssn'), 'has-success': fields.ssn && fields.ssn.valid }">
        <input type="text" v-model="form.ssn" v-validate="''" @input="validate($event)" class="form-control"
            :class="{ 'form-control-danger': errors.has('ssn'), 'form-control-success': fields.ssn && fields.ssn.valid }"
            id="ssn" name="ssn" placeholder="Enter SSN Number" style="width: 55%">
        <div v-if="errors.has('ssn')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('ssn') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('address'), 'has-success': fields.address && fields.address.valid }">
    <label for="address_name" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Address ') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.address_name" v-validate="''" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('address_name'),
                'form-control-success': fields.address_name && fields
                    .address_name.valid
            }"
            id="address_name" name="address_name" placeholder="{{ trans('Enter The Address_name') }}"></input>
        <div v-if="errors.has('address_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('address_name') }}
        </div>
    </div>
</div>

{{--
<div class="form-group row align-items-center" :class="{'has-danger': errors.has('special_assistant_ids'), 'has-success': fields.special_assistant_ids && fields.special_assistant_ids.valid }">
    <label for="special_assistant_ids" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Special Assistant') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select type="text" v-model="form.special_assistant_ids" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('special_assistant_ids'), 'form-control-success': fields.special_assistant_ids && fields.special_assistant_ids.valid}" id="special_assistant_ids" name="special_assistant_ids" placeholder="{{ trans('admin.car.columns.special_assistant_ids') }}">
            <option selected disabled>Select a Special Assistant</option>
             @foreach ($specialassistants as $specialassistant)
                 <option value="{{ $specialassistant->id}}">{{$specialassistant->name}}</option>
             @endforeach
        </select>
        <div v-if="errors.has('special_assistant_ids')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('special_assistant_ids') }}</div>
    </div>
</div> --}}

<div class="form-group row align-items-center"
    :class="{
        'has-danger': errors.has('special_assistant_ids'),
        'has-success': fields.special_assistant_idss && fields
            .special_assistant_ids.valid
    }">
    <label for="special_assistant_ids" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Special Assistance') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <multiselect v-model="form.special_assistant_ids" placeholder="Select a Special Assistant" label="name"
            track-by="id" :options="special_assistant_ids" :multiple="true" open-direction="bottom">
        </multiselect>
        <div v-if="errors.has('special_assistant_ids')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('special_assistant_ids') }}</div>
    </div>
</div>

<div class="form-group row align-items-center">
    <!-- Date of Birth -->
    <label for="dob" class="col-md-2 col-form-label text-md-right">
        {{ trans('Date Of Birth') }}
    </label>
    <div class="col-md-2">
        <date-picker v-model="form.dob" v-validate="'required'"
            :config="{ ...datePickerConfig, maxDate: new Date() }" class="form-control"
            :class="{
                'form-control-danger': errors.has('dob'),
                'form-control-success': fields.dob && fields.dob.valid
            }"
            id="dob" name="dob">
        </date-picker>
        <div v-if="errors.has('dob')" class="form-control-feedback form-text text-danger" v-cloak>
            @{{ errors.first('dob') }}
        </div>
    </div>

    <!-- Insurance Plan -->
    <label for="insurance_plan" class="col-md-2 col-form-label text-md-right">
        {{ trans('Insurance Plan') }}
    </label>
    <div class="col-md-6">
        <input type="text" v-model="form.insurance_plan" v-validate="'required'" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('insurance_plan'),
                'form-control-success': fields.insurance_plan && fields.insurance_plan.valid
            }"
            id="insurance_plan" name="insurance_plan" placeholder="Enter Insurance Plan" style="width:65%">
        <div v-if="errors.has('insurance_plan')" class="form-control-feedback form-text text-danger" v-cloak>
            @{{ errors.first('insurance_plan') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('notes'), 'has-success': fields.notes && fields.notes.valid }">
    <label for="notes" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Notes') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.notes" v-validate="'required'" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('notes'),
                'form-control-success': fields.notes && fields
                    .notes.valid
            }"
            id="notes" name="notes" placeholder="{{ trans('Write Notes') }}">
        <div v-if="errors.has('notes')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('notes') }}
        </div>
    </div>
</div>
<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('weight'), 'has-success': fields.weight && fields.weight.valid }">
    <label for="weight" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Weight (lb)') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="number" step="0.01" min="0" v-model="form.weight"
            v-validate="'decimal:2|min_value:0'" @input="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('weight'),
                'form-control-success': fields.weight && fields.weight.valid
            }"
            id="weight" name="weight" placeholder="{{ trans('Enter weight in pounds') }}">
        <div v-if="errors.has('weight')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('weight') }}
        </div>
    </div>
</div>

@if ($customer)
    <div class="form-group row align-items-center"
        :class="{
            'has-danger': errors.has('excluded_driver_id'),
            'has-success': fields.excluded_driver_id && fields
                .excluded_driver_id.valid
        }">
        <label for="excluded_driver_id" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Exclude Drivers') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <multiselect v-model="form.excluded_driver_id" placeholder="Select a Exclude Drivers" label="first_name"
                track-by="id" :options="exclude_drivers" :multiple="true" open-direction="bottom">
            </multiselect>
            <div v-if="errors.has('excluded_driver_id')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('excluded_driver_id') }}
            </div>
        </div>
    </div>
@endif
{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('password_confirmation'), 'has-success': fields.password_confirmation && fields.password_confirmation.valid }">
    <label for="password_confirmation" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Confirm ') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="password" v-model="form.password_confirmation" v-validate="'confirmed:password|min:7'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('password_confirmation'), 'form-control-success': fields.password_confirmation && fields.password_confirmation.valid}" id="password_confirmation" name="password_confirmation" placeholder="{{ trans('admin.customer.columns.password') }}" data-vv-as="password">
        <div v-if="errors.has('password_confirmation')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('password_confirmation') }}</div>
    </div>
</div> --}}


{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('avatar'), 'has-success': fields.avatar && fields.avatar.valid }">
    <label for="avatar" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.customer.columns.avatar') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.avatar" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('avatar'), 'form-control-success': fields.avatar && fields.avatar.valid}" id="avatar" name="avatar" placeholder="{{ trans('admin.customer.columns.avatar') }}">
        <div v-if="errors.has('avatar')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('avatar') }}</div>
    </div>
</div> --}}

<div class="form-group">
    @if (isset($customer->id))
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\Customer::class)->getMediaCollection('image'),
            'media' => $customer->getThumbs200ForCollection('image'),
            'label' => 'Image',
        ])
        <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2" v-cloak>
            @{{ errors.first('image') }}</div>
    @else
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\Customer::class)->getMediaCollection('image'),
            'label' => 'Image',
        ])
        <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2" v-cloak>
            @{{ errors.first('image') }}</div>
    @endif
</div>


{{-- <div class="form-check row" :class="{'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
    <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">
        <input class="form-check-input" id="status" type="checkbox" v-model="form.status" v-validate="''" data-vv-name="status"  name="status_fake_element">
        <label class="form-check-label" for="status">
            {{ trans('admin.customer.columns.status') }} :- Active
        </label>
        <input type="hidden" name="status" :value="form.status">
        <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}</div>
    </div>
</div> --}}

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
    <label for="status" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vehicle.columns.status') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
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
