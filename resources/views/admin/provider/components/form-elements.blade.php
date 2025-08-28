<div class="form-group row align-items-center" :class="{'has-danger': errors.has('name'), 'has-success': fields.name && fields.name.valid }">
    <label for="name" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.name" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('name'), 'form-control-success': fields.name && fields.name.valid}" id="name" name="name" placeholder="{{ trans('Name') }}">
        <div v-if="errors.has('name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('name') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('email'), 'has-success': fields.email && fields.email.valid }">
    <label for="email" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Email') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.email" v-validate="'email'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('email'), 'form-control-success': fields.email && fields.email.valid}" id="email" name="email" placeholder="{{ trans('Email') }}">
        <div v-if="errors.has('email')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('email') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('password'), 'has-success': fields.password && fields.password.valid }">
    <label for="password" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.admin-user.columns.password') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="password" v-model="form.password" v-validate="'min:7'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('password'), 'form-control-success': fields.password && fields.password.valid}" id="password" name="password" placeholder="{{ trans('admin.admin-user.columns.password') }}" ref="password">
        <div v-if="errors.has('password')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('password') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('phone'), 'has-success': fields.phone && fields.phone.valid }">
    <label for="phone" class="col-md-2 col-form-label text-md-right">{{ trans('Phone Number') }}</label>
    <div class="col-md-4">
        <input type="number" v-model="form.phone" v-validate="'required|digits:10'" class="form-control"
            :class="{
                'form-control-danger': errors.has('phone'),
                'form-control-success': fields.phone && fields.phone.valid
            }"
            id="phone" name="phone" placeholder="Enter The Phone Number" style="width: 294%">
        <div v-if="errors.has('phone')" class="form-control-feedback form-text" style="color:red" v-cloak>
            @{{ errors.first('phone') }}
        </div>

        <div v-if="errors.has('country_code')" class="form-control-feedback form-text" style="color:red" v-cloak>
            @{{ errors.first('country_code') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('vendor_id'), 'has-success': fields.vendor_id && fields.vendor_id.valid }">
    <label for="vendor_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Vendor') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            {{-- <select type="text" v-model="form.vendor_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('vendor_id'), 'form-control-success': fields.vendor_id && fields.vendor_id.valid}" id="vendor_id" name="vendor_id" placeholder="{{ trans('admin.car.columns.vendor_id') }}">
                <option selected disabled>Select a Vendor</option>
                 @foreach($vendors as $vendor)
                     <option value="{{ $vendor->id}}">{{$vendor->name}} </option>
                 @endforeach
            </select>  --}}
            <multiselect v-model="form.vendor_id" placeholder="Select a Vendor" label="name" track-by="id" :options="{{ $vendors->toJson() }}" open-direction="bottom"></multiselect>
        {{-- <input type="text" v-model="form.vendor_id" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('vendor_id'), 'form-control-success': fields.vendor_id && fields.vendor_id.valid}" id="vendor_id" name="vendor_id" placeholder="{{ trans('vendor') }}"> --}}
        <div v-if="errors.has('vendor_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('vendor_id') }}</div>
    </div>
</div>

{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('vehicle_id'), 'has-success': fields.vehicle_id && fields.vehicle_id.valid }">
    <label for="vehicle_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Vehicle') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <select type="text" v-model="form.vehicle_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('vehicle_id'), 'form-control-success': fields.vehicle_id && fields.vehicle_id.valid}" id="vehicle_id" name="vehicle_id" placeholder="{{ trans('admin.car.columns.vehicle_id') }}">
                <option selected disabled>Select a Vehicle</option>
                 @foreach($vehicles as $vehicle)
                     <option value="{{ $vehicle->id}}">{{$vehicle->name}} </option>
                 @endforeach
            </select>
        <div v-if="errors.has('vehicle_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('vehicle_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('driver_id'), 'has-success': fields.driver_id && fields.driver_id.valid }">
    <label for="driver_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Driver') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select type="text" v-model="form.driver_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('driver_id'), 'form-control-success': fields.driver_id && fields.driver_id.valid}" id="driver_id" name="driver_id" placeholder="{{ trans('admin.car.columns.driver_id') }}">
            <option selected disabled>Select a Driver</option>
             @foreach($drivers as $driver)
                 <option value="{{ $driver->id}}">{{$driver->first_name}} {{$driver->middle_name}} {{$driver->last_name}} </option>
             @endforeach
        </select>
        <div v-if="errors.has('driver_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('driver_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('assistant_id'), 'has-success': fields.assistant_id && fields.assistant_id.valid }">
    <label for="assistant_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Assistant') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select type="text" v-model="form.assistant_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('assistant_id'), 'form-control-success': fields.assistant_id && fields.assistant_id.valid}" id="assistant_id" name="assistant_id" placeholder="{{ trans('admin.car.columns.assistant_id') }}">
            <option selected disabled>Select a Assistant</option>
             @foreach($assistants as $assistant)
                 <option value="{{ $assistant->id}}">{{$assistant->first_name}} {{$assistant->middle_name}} {{$assistant->last_name}} </option>
             @endforeach
        </select>
        <div v-if="errors.has('assistant_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('assistant_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('special_assistant_id'), 'has-success': fields.special_assistant_id && fields.special_assistant_id.valid }">
    <label for="special_assistant_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Special Assistant') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select type="text" v-model="form.special_assistant_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('special_assistant_id'), 'form-control-success': fields.special_assistant_id && fields.special_assistant_id.valid}" id="special_assistant_id" name="special_assistant_id" placeholder="{{ trans('admin.car.columns.special_assistant_id') }}">
            <option selected disabled>Select a Special Assistant</option>
             @foreach($specialassistants as $assistant)
                 <option value="{{ $assistant->id}}">{{$assistant->name}} </option>
             @endforeach
        </select>
        <div v-if="errors.has('special_assistant_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('special_assistant_id') }}</div>
    </div>
</div> --}}

