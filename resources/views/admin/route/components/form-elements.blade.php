
<div class="form-group row align-items-center" :class="{'has-danger': errors.has('name'), 'has-success': fields.name && fields.name.valid }">
    <label for="name" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Route Name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.name" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('name'), 'form-control-success': fields.name && fields.name.valid}" id="name" name="name" placeholder="{{ trans('Enter the Route Name') }}">
        <div v-if="errors.has('name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('name') }}</div>
    </div>
</div>

{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('driver_id'), 'has-success': fields.driver_id && fields.driver_id.valid }">
    <label for="driver_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Driver') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select type="text" v-model="form.driver_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('driver_id'), 'form-control-success': fields.driver_id && fields.driver_id.valid}" id="driver_id" name="driver_id" placeholder="{{ trans('admin.car.columns.driver_id') }}">
            <option>Select a Driver</option>
             @foreach($drivers as $driver)
                 <option value="{{ $driver->id}}">{{$driver->first_name}} {{$driver->middle_name}} {{$driver->last_name}} </option>
             @endforeach
        </select>
        <div v-if="errors.has('driver_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('driver_id') }}</div>
    </div>
</div> --}}
@if(auth()->user()->hasRole('Provider'))

{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('provider_id'), 'has-success': fields.provider_id && fields.provider_id.valid }">
    <label for="provider_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Provider') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select type="text" v-model="form.provider_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('provider_id'), 'form-control-success': fields.provider_id && fields.provider_id.valid}" id="provider_id" name="provider_id" placeholder="{{ trans('admin.car.columns.provider_id') }}" disabled>
            <option disabled value="">Select a Provider</option>
             @foreach($providers as $provider)
                 <option value="{{ $provider->id}}">{{$provider->name}} </option>
             @endforeach
        </select>
        <div v-if="errors.has('provider_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('provider_id') }}</div>
    </div>
</div> --}}



{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('provider_id'), 'has-success': fields.provider_id && fields.provider_id.valid }">
    <label for="provider_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Provider') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select
            v-model="form.provider_id"
            v-validate="'integer'"
            class="form-control"
            :class="{'form-control-danger': errors.has('provider_id'), 'form-control-success': fields.provider_id && fields.provider_id.valid}"
            id="provider_id"
            name="provider_id" disabled>
            <option  value="">Select a Provider</option>
             @foreach($providers as $provider)
                 <option value="{{ $provider->id}}">{{$provider->name}} </option>
             @endforeach
        </select>
        <div v-if="errors.has('provider_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('provider_id') }}</div>
    </div>
</div> --}}
<input type="hidden" v-model="form.provider_id" name="provider_id">

<div v-if="errors.has('provider_id')" class="form-control-feedback form-text" v-cloak>
    @{{ errors.first('provider_id') }}
</div>






@endif

@if(auth()->user()->hasRole('Administrator'))

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('provider_id'), 'has-success': fields.provider_id && fields.provider_id.valid }">
    <label for="provider_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Provider') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select type="text" v-model="form.provider_id" v-validate="'required|integer'" @change="fetchProviderData(form.provider_id)" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('provider_id'), 'form-control-success': fields.provider_id && fields.provider_id.valid}" id="provider_id" name="provider_id" placeholder="{{ trans('admin.car.columns.provider_id') }}" >
            <option  value="">Select a Provider</option>
             @foreach($providers as $provider)
                 <option value="{{ $provider->id }}">{{$provider->name}} </option>
             @endforeach
        </select>
        <div v-if="errors.has('provider_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('provider_id') }}</div>
    </div>
</div>

@endif
{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('driver_id'), 'has-success': fields.driver_id && fields.driver_id.valid }">
    <label for="driver_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Driver') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select
            v-model="form.driver_id"
            v-validate="'integer'"
            class="form-control"
            :class="{'form-control-danger': errors.has('driver_id'), 'form-control-success': fields.driver_id && fields.driver_id.valid}"
            id="driver_id"
            name="driver_id">
            <option disabled value="">Select a Driver</option>
            @foreach($drivers as $driver)
                <option :value="{{ $driver->id }}">{{ $driver->first_name }} {{ $driver->middle_name }} {{ $driver->last_name }}</option>
            @endforeach
        </select>
        <div v-if="errors.has('driver_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('driver_id') }}</div>
    </div>
</div> --}}

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('driver_id'), 'has-success': fields.driver_id && fields.driver_id.valid }">
    <label for="driver_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Driver') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select
            v-model="form.driver_id"
            v-validate="'required|integer'"
            class="form-control"
            :class="{'form-control-danger': errors.has('driver_id'), 'form-control-success': fields.driver_id && fields.driver_id.valid}"
            id="driver_id"
            name="driver_id">
            <option value="" disabled>Select a Driver</option>
            <option v-for="driver in drivers" :key="driver.id" :value="driver.id">
                @{{ driver.first_name }} @{{ driver.middle_name }} @{{ driver.last_name }}
            </option>
        </select>
        <div v-if="errors.has('driver_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('driver_id') }}</div>
    </div>
</div>
 <?php
//  echo "<PRE>";print_r($assistants);exit;
//  ?>
<div class="form-group row align-items-center" :class="{'has-danger': errors.has('assistant_id'), 'has-success': fields.assistant_id && fields.assistant_id.valid }">
    <label for="assistant_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Assistant') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select
            v-model="form.assistant_id"
            v-validate="'integer'"
            class="form-control"
            :class="{'form-control-danger': errors.has('assistant_id'), 'form-control-success': fields.assistant_id && fields.assistant_id.valid}"
            id="assistant_id"
            name="assistant_id">
            <option selected  :value="null">Select an Assistant</option>
            <option v-for="assistant in assistants" :key="assistant.id" :value="assistant.id">
                @{{ assistant.first_name }} @{{ assistant.middle_name }} @{{ assistant.last_name }}
            </option>
        </select>
        <div v-if="errors.has('assistant_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('assistant_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('vehicle_id'), 'has-success': fields.vehicle_id && fields.vehicle_id.valid }">
    <label for="vehicle_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Vehicle') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select
            v-model="form.vehicle_id"
            v-validate="''"
            class="form-control"
            :class="{'form-control-danger': errors.has('vehicle_id'), 'form-control-success': fields.vehicle_id && fields.vehicle_id.valid}"
            id="vehicle_id"
            name="vehicle_id">
            <option selected value="">Select a Vehicle</option>
            <option v-for="vehicle in vehicles" :key="vehicle.id" :value="vehicle.id">
                @{{ vehicle.name }}
            </option>
        </select>
        <div v-if="errors.has('vehicle_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('vehicle_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('pincode'), 'has-success': fields.pincode && fields.pincode.valid }">
    <label for="pincode" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('pincode') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.pincode" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('pincode'), 'form-control-success': fields.pincode && fields.pincode.valid}" id="pincode" name="pincode" placeholder="{{ trans('pincode') }}">
        <div v-if="errors.has('pincode')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('pincode') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('description'), 'has-success': fields.description && fields.description.valid }">
    <label for="description" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('description') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <textarea  v-model="form.description" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('description'), 'form-control-success': fields.description && fields.description.valid}" id="description" name="description" placeholder="{{ trans('description') }}"></textarea>
        <div v-if="errors.has('description')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('description') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
    <label for="status" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.driver.columns.status') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            {{-- <input class="form-check-input" id="status" type="checkbox" v-model="form.status" v-validate="''" data-vv-name="status"  name="status_fake_element">
            <label class="form-check-label" for="status">
                {{ trans('status') }}
            </label>
            <input type="hidden" name="status" :value="form.status"> --}}
            <div class="form-check form-check-inline align-items-center">
                <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status" name="status" id="statusYes" value="1">
                <label class="form-check-label" for="statusYes">Active</label>
            </div>
            <div class="form-check form-check-inline align-items-center">
                <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status" name="status" id="statusNo" value="0">
                <label class="form-check-label" for="statusNo">In-active</label>
            </div>
        <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}</div>
    </div>
</div>
