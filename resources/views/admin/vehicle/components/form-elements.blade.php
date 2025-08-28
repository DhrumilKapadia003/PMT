{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('category_id'), 'has-success': fields.category_id && fields.category_id.valid }">
    <label for="category_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vehicle.columns.category_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.category_id" v-validate="'required|integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('category_id'), 'form-control-success': fields.category_id && fields.category_id.valid}" id="category_id" name="category_id" placeholder="{{ trans('admin.vehicle.columns.category_id') }}">
        <div v-if="errors.has('category_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('category_id') }}</div>
    </div>
</div> --}}

{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('category_id'), 'has-success': fields.category_id && fields.category_id.valid }">
    <label for="category_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.service.columns.category_id') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select type="text" v-model="form.category_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('category_id'), 'form-control-success': fields.category_id && fields.category_id.valid}" id="category_id" name="category_id" placeholder="Select Category">
           <option selected disabled>Select a Category</option>
            @foreach ($categories as $cat)
                <option value={{ $cat->id}}>{{$cat->category_name}}</option>
            @endforeach
    </select>
    <div v-if="errors.has('category_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('category_id') }}</div></div>
</div> --}}
<div class="row">
    <div class="col-md-12">
        <div
            v-for="(vehicle, index) in form.vehicles"
            :key="index"
            class="form-group row align-items-center mb-3"
            :class="{
                'has-danger': errors.has(`vehicles_${index}_service_id`) || errors.has(`vehicles_${index}_service_capacity`)
            }"
        >
            <!-- Service Select -->
            <label class="col-md-2 col-form-label text-md-right">Service</label>
            <div class="col-md-4">
                <select
                    v-model="vehicle.service_id"
                    :name="`vehicles_${index}_service_id`"
                    v-validate="'required'"
                    :data-vv-name="`vehicles_${index}_service_id`"
                    class="form-control"
                    :class="{
                        'form-control-danger': errors.has(`vehicles_${index}_service_id`),
                        'form-control-success': fields[`vehicles_${index}_service_id`] && fields[`vehicles_${index}_service_id`].valid
                    }"
                >
                    <option selected disabled value="">Select a Service</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}">{{ $service->service_name }}</option>
                    @endforeach
                </select>
                <div
                    v-if="errors.has(`vehicles_${index}_service_id`)"
                    class="form-control-feedback form-text text-danger"
                    v-cloak
                >
                    @{{ errors.first(`vehicles_${index}_service_id`) }}
                </div>
            </div>

            <!-- Service Capacity Input -->
            <label class="col-md-2 col-form-label text-md-right">Service Capacity</label>
            <div class="col-md-3">
                <input
                    type="text"
                    v-model="vehicle.service_capacity"
                    :name="`vehicles_${index}_service_capacity`"
                    v-validate="'required|numeric'"
                    :data-vv-name="`vehicles_${index}_service_capacity`"
                    placeholder="Enter the Service Capacity"
                    class="form-control"
                    :class="{
                        'form-control-danger': errors.has(`vehicles_${index}_service_capacity`),
                        'form-control-success': fields[`vehicles_${index}_service_capacity`] && fields[`vehicles_${index}_service_capacity`].valid
                    }"
                />
                <div
                    v-if="errors.has(`vehicles_${index}_service_capacity`)"
                    class="form-control-feedback form-text text-danger"
                    v-cloak
                >
                    @{{ errors.first(`vehicles_${index}_service_capacity`) }}
                </div>
            </div>

            <!-- Remove Icon -->
            <div class="col-md-1 text-right">
                <i
                    class="fa fa-trash text-danger"
                    @click="removeServiceCategory(index)"
                    v-if="form.vehicles.length > 1"
                    style="font-size: 1.2rem; cursor: pointer;"
                    title="Remove"
                ></i>
            </div>
        </div>

        <!-- Add Button -->
        <div class="form-group row">
            <div class="col-md-12 text-start">
                <button type="button" class="btn btn-primary" @click="addServiceCategory()">
                    Add Service
                </button>
            </div>
        </div>
    </div>
</div>

<div class="form-group row align-items-center">
    <label for="name" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-2' : 'col-md-2'">{{ trans('admin.vehicle.columns.name') }}</label>
    <div :class="isFormLocalized ? 'col-md-3' : 'col-md-3'">
        <input type="text" v-model="form.name" v-validate="'required'" @input="validate($event)" class="form-control"
            :class="{ 'form-control-danger': errors.has('name'), 'form-control-success': fields.name && fields.name.valid }"
            id="name" name="name" placeholder="{{ trans('Enter the Vehicle Name') }}">
        <div v-if="errors.has('name')" style = "color: #FE3F61;font-weight: 500;" class="form-control-feedback form-text" v-cloak>@{{ errors.first('name') }}</div>
    </div>

    <label for="number" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-2' : 'col-md-2'">{{ trans('Number') }}</label>
    <div :class="isFormLocalized ? 'col-md-3' : 'col-md-3'">
        <input type="number" v-model="form.number" v-validate="''" @input="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('number'),
                'form-control-success': fields.number && fields.number
                    .valid
            }"
            id="number" name="number" placeholder="{{ trans('Enter the Number') }}">
        <div v-if="errors.has('number')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('number') }}</div>
    </div>
</div>



<div class="form-group row align-items-center"
    :class="{
        'has-danger': errors.has('transport_capacity'),
        'has-success': fields.transport_capacity && fields
            .transport_capacity.valid
    }">
    <label for="transport_capacity" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vehicle.columns.transport_capacity') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.transport_capacity" v-validate="'required'" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('transport_capacity'),
                'form-control-success': fields
                    .transport_capacity && fields.transport_capacity.valid
            }"
            id="transport_capacity" name="transport_capacity" placeholder="{{ trans('Enter the Transport Capacity') }}">
        <div v-if="errors.has('transport_capacity')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('transport_capacity') }}</div>
    </div>
</div>



<div class="form-group row align-items-center">
    <label for="make" class="col-form-label text-md-right col-md-2"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Make') }}</label>
    <div :class="isFormLocalized ? 'col-md-3' : 'col-md-3'">
        <input type="text" v-model="form.make"  v-validate="'required'" @input="validate($event)" class="form-control"
            :class="{ 'form-control-danger': errors.has('make'), 'form-control-success': fields.make && fields.make.valid }"
            id="make" name="make" placeholder="{{ trans('Enter the Make') }}">
        <div v-if="errors.has('make')" class="form-control-feedback form-text" style = "color: #FE3F61;font-weight: 500;" v-cloak>
            @{{ errors.first('make') }}</div>
    </div>

    <label for="year_of_make" class="col-form-label text-md-right col-md-2"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Year of Make') }}</label>
    <div :class="isFormLocalized ? 'col-md-3' : 'col-md-3'">
        <input type="number" v-model="form.year_of_make"     v-validate="'integer|min_value:1900|max_value:' + new Date().getFullYear()"
         @input="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('year_of_make'),
                'form-control-success': fields.year_of_make && fields
                    .year_of_make.valid
            }"
            id="year_of_make" name="year_of_make" placeholder="{{ trans('Enter the Year of Make') }}">
        <div v-if="errors.has('year_of_make')" style = "color: #FE3F61;font-weight: 500;" class="form-control-feedback form-text" v-cloak>@{{ errors.first('year_of_make') }}
        </div>
    </div>
</div>



<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('model'), 'has-success': fields.model && fields.model.valid }">
    <label for="model" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Model') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.model" v-validate="'required'" @input="validate($event)" class="form-control"
            :class="{ 'form-control-danger': errors.has('model'), 'form-control-success': fields.model && fields.model.valid }"
            id="model" name="model" placeholder="{{ trans('Enter the Model') }}">
        <div v-if="errors.has('model')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('model') }}</div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{
        'has-danger': errors.has('license_plate_number'),
        'has-success': fields.license_plate_number && fields
            .license_plate_number.valid
    }">
    <label for="license_plate_number" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Licence Plate Number') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.license_plate_number" v-validate="'required'" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('license_plate_number'),
                'form-control-success': fields
                    .license_plate_number && fields.license_plate_number.valid
            }"
            id="license_plate_number" name="license_plate_number"
            placeholder="{{ trans('Enter the Licence Plate Number') }}">
        <div v-if="errors.has('license_plate_number')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('license_plate_number') }}</div>
    </div>
</div>

<!-- <div class="form-group row align-items-center"
    :class="{
        'has-danger': errors.has('license_expiry_date'),
        'has-success': fields.license_expiry_date && fields
            .license_expiry_date.valid
    }">
    <label for="license_expiry_date" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Licence Expiry Date') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        {{-- <input type="date" v-model="form.license_expiry_date" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('license_expiry_date'), 'form-control-success': fields.license_expiry_date && fields.license_expiry_date.valid}" id="<datetime v-model="form.license_expiry_date" :config="datePickerConfig" v-validate="'required|date_format:yyyy-MM-dd HH:mm:ss'" class="flatpickr" :class="{'form-control-danger': errors.has('dob'), 'form-control-success': fields.dob && fields.dob.valid}" id="dob" name="dob" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_date') }}"></datetime><datetime v-model="form.dob" :config="datePickerConfig" v-validate="'required|date_format:yyyy-MM-dd HH:mm:ss'" class="flatpickr" :class="{'form-control-danger': errors.has('dob'), 'form-control-success': fields.dob && fields.dob.valid}" id="dob" name="dob" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_date') }}"></datetime>" name="license_expiry_date" placeholder="{{ trans('Licence Expiry Date') }}"> --}}
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.license_expiry_date" :config="datePickerConfig" v-validate="'required'"
                class="flatpickr"
                :class="{
                    'form-control-danger': errors.has('license_expiry_date'),
                    'form-control-success': fields
                        .license_expiry_date && fields.license_expiry_date.valid
                }"
                id="license_expiry_date" name="license_expiry_date"
                placeholder="{{ trans('Select the License Expiry Date') }}"></datetime>
        </div>
        <div v-if="errors.has('license_expiry_date')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('license_expiry_date') }}</div>
    </div>
</div> -->


{{-- <div class="form-group row align-items-center">
    <label for="garaging_site" class="col-form-label text-md-right">{{ trans('Garaging Site') }}</label>
    <div class="col-md-9">
        <input type="text" v-model="form.garaging_site" id="garaging_site" name="garaging_site"
            class="form-control" placeholder="{{ trans('Enter Garaging Site') }}">
        <button type="button" class="btn btn-sm btn-dark mt-2" @click="openLocationPopup">
            Set Garaging Site on Map
        </button>
        <div v-if="errors.has('garaging_site')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('garaging_site') }}
        </div>
    </div>
</div>

<!-- Modal for Map -->
<div class="modal fade" id="locationModal" tabindex="-1" role="dialog" aria-labelledby="locationModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="locationModalLabel">Set Garaging Site on Map</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="closePopup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-center align-items-center">
                    <div id="map" style="height: 300px; width: 100%; margin: 10px;"></div>
                </div>
            </div>
            <div class="modal-footer d-flex">
                <button type="button" class="btn btn-outline-success" data-dismiss="modal" @click="setGaragingSite">Set</button>
                <button type="button" class="btn btn-outline-danger" data-dismiss="modal" @click="closePopup">Cancel</button>
            </div>
        </div>
    </div>
</div> --}}

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('garaging_site'), 'has-success': fields.garaging_site && fields.garaging_site.valid }">
    <label for="garaging_site" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Garaging Site Geo-Location ') }}</label>
    {{-- <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.garaging_site" v-validate="''" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('garaging_site'),
                'form-control-success': fields.garaging_site && fields
                    .garaging_site.valid
            }"
            id="garaging_site" name="garaging_site" placeholder="{{ trans('Enter the Garaging Site') }}">
        <div v-if="errors.has('garaging_site')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('garaging_site') }}</div>
    </div> --}}

    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select type="text" v-model="form.garaging_site" v-validate="'integer'" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('garaging_site'),
                'form-control-success': fields.garaging_site && fields
                    .garaging_site.valid
            }"
            id="garaging_site" name="garaging_site" placeholder="{{ trans('admin.car.columns.garaging_site') }}">
            <option selected disabled>Select a Geo Location</option>
            @foreach ($geo_locations as $geo_location)
                <option value={{ $geo_location->id }}>{{ $geo_location->location_name }} </option>
            @endforeach
        </select>
        <div v-if="errors.has('garaging_site')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('garaging_site') }}</div>
    </div>
</div>



<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('vehicle_type'), 'has-success': fields.vehicle_type && fields.vehicle_type.valid }">
    <label for="vehicle_type" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Vehicle Type') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select v-model="form.vehicle_type" v-validate="''" @input="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('vehicle_type'),
                'form-control-success': fields.vehicle_type && fields.vehicle_type.valid
            }"
            id="vehicle_type" name="vehicle_type">
            <option value="" disabled>{{ trans('Select Vehicle Type') }}</option>
            <option value="Car">{{ trans('Car') }}</option>
            <option value="Truck">{{ trans('Truck') }}</option>
            <option value="Motorcycle">{{ trans('Motorcycle') }}</option>
            <option value="Sedan">{{ trans('Sedan') }}</option>
            <option value="Hatchback">{{ trans('Hatchback') }}</option>
            <option value="Coupe">{{ trans('Coupe') }}</option>
            <option value="Convertible">{{ trans('Convertible') }}</option>
            <option value="SUV">{{ trans('SUV') }}</option>
            <option value="Crossover">{{ trans('Crossover') }}</option>
            <option value="Minivan">{{ trans('Minivan') }}</option>
            <option value="Pickup Truck">{{ trans('Pickup Truck') }}</option>
            <option value="Basic Ambulance">{{ trans('Basic Ambulance') }}</option>
            <option value="Advanced Life Support Ambulance">{{ trans('Advanced Life Support Ambulance') }}</option>
            <option value="Rescue Ambulance">{{ trans('Rescue Ambulance') }}</option>
            <option value="Bus">{{ trans('Bus') }}</option>
            <option value="Delivery Van">{{ trans('Delivery Van') }}</option>
            <option value="Box Truck">{{ trans('Box Truck') }}</option>
            <option value="Flatbed Truck">{{ trans('Flatbed Truck') }}</option>
            <option value="Refrigerated Truck">{{ trans('Refrigerated Truck') }}</option>
            <option value="Tanker Truck">{{ trans('Tanker Truck') }}</option>
            <option value="Dump Truck">{{ trans('Dump Truck') }}</option>
            <option value="Tow Truck">{{ trans('Tow Truck') }}</option>
            <option value="Tractor">{{ trans('Tractor') }}</option>
            <option value="Trailer">{{ trans('Trailer') }}</option>
            <option value="Scooter">{{ trans('Scooter') }}</option>
            <option value="Electric Car">{{ trans('Electric Car') }}</option>
            <option value="Hybrid Car">{{ trans('Hybrid Car') }}</option>
            <option value="Limousine">{{ trans('Limousine') }}</option>
            <option value="Golf Cart">{{ trans('Golf Cart') }}</option>
            <option value="Fire Truck">{{ trans('Fire Truck') }}</option>
            <option value="Police Car">{{ trans('Police Car') }}</option>
            <option value="Garbage Truck">{{ trans('Garbage Truck') }}</option>
            <option value="Armored Vehicle">{{ trans('Armored Vehicle') }}</option>
            <option value="Crane Truck">{{ trans('Crane Truck') }}</option>
            <option value="Forklift">{{ trans('Forklift') }}</option>
            <option value="Passenger Van">{{ trans('Passenger Van') }}</option>
            <option value="Utility Vehicle">{{ trans('Utility Vehicle') }}</option>
            <option value="All-Terrain Vehicle">{{ trans('All-Terrain Vehicle') }}</option>
            <option value="All-Terrain Vehicle">{{ trans('Other') }}</option>
        </select>

        <div v-if="errors.has('vehicle_type')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('vehicle_type') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('vin_number'), 'has-success': fields.vin_number && fields.vin_number.valid }">
    <label for="vin_number" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('VIN Number') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.vin_number" v-validate="''" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('vin_number'),
                'form-control-success': fields.vin_number && fields
                    .vin_number.valid
            }"
            id="vin_number" name="vin_number" placeholder="{{ trans('Enter the VIN Number') }}">
        <div v-if="errors.has('vin_number')" class="form-control-feedback form-text text-danger" v-cloak>@{{ errors.first('vin_number') }}
        </div>
    </div>
</div>


{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
    <label for="status" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vehicle.columns.status') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.status" v-validate="'required|integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('status'), 'form-control-success': fields.status && fields.status.valid}" id="status" name="status" placeholder="{{ trans('admin.vehicle.columns.status') }}">
        <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}</div>
    </div>
</div> --}}


{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('provider_id'), 'has-success': fields.provider_id && fields.provider_id.valid }">
    <label for="provider_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Provider') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <select type="text" v-model="form.provider_id" v-validate="'integer'" @change="validateField('provider_id')"  @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('provider_id'), 'form-control-success': fields.provider_id && fields.provider_id.valid}" id="provider_id" name="provider_id" placeholder="{{ trans('admin.car.columns.provider_id') }}">
                <option disabled value="">Select a Provider</option>
                 @foreach ($providers as $provider)
                     <option value="{{ $provider->id}}">{{$provider->name}} </option>
                 @endforeach
            </select>
            <div v-if="errors.has('provider_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('provider_id') }}</div>
        </div>
</div> --}}

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('provider_id'), 'has-success': fields.provider_id && fields.provider_id.valid }">
    <label for="provider_id" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Provider') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select v-model="form.provider_id" v-validate="'integer'" {{-- @change="validateField('provider_id')"   --}} class="form-control"
            :class="{
                'form-control-danger': errors.has('provider_id'),
                'form-control-success': fields.provider_id && fields
                    .provider_id.valid
            }"
            id="provider_id" name="provider_id">
            <option disabled value="">Select a Provider</option>
            @foreach ($providers as $provider)
                <option :value="{{ $provider->id }}">{{ $provider->name }}</option>
            @endforeach
        </select>
        <div v-if="errors.has('provider_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('provider_id') }}
        </div>
    </div>
</div>


{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('vendors_id'), 'has-success': fields.vendors_id && fields.vendors_id.valid }">
    <label for="vendors_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Vendor') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select type="text" v-model="form.vendors_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('vendors_id'), 'form-control-success': fields.vendors_id && fields.vendors_id.valid}" id="vendors_id" name="vendors_id" placeholder="Select Category">
           <option selected disabled>Select a Vendor</option>
            @foreach ($vendors as $vendor)
                <option value={{ $vendor->id}}>{{$vendor->name}}</option>
            @endforeach
    </select>
    <div v-if="errors.has('vendors_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('vendors_id') }}</div></div>
</div> --}}


<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('active_time'), 'has-success': fields.active_time && fields.active_time.valid }">
    <label for="active_time" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Active Time') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="time" v-model="form.active_time" v-validate="'required'" class="form-control" id="active_time" name="active_time"
            placeholder="{{ trans('Select Active Time') }}">
        <div v-if="errors.has('active_time')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('active_time') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('password'), 'has-success': fields.password && fields.password.valid }">
    <label for="password" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.driver.columns.password') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="password" v-model="form.password" v-validate="''" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('password'),
                'form-control-success': fields.password && fields.password
                    .valid
            }"
            id="password" name="password" placeholder="{{ trans('admin.driver.columns.password') }}"
            ref="password">
        <div v-if="errors.has('password')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('password') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
    <label for="status" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Status') }}</label>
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

<div class="form-group">
    @if (isset($vehicle->id))
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\Vehicle::class)->getMediaCollection('image'),
            'media' => $vehicle->getThumbs200ForCollection('image'),
            'label' => 'Image',
        ])
    @else
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\Vehicle::class)->getMediaCollection('image'),
            'label' => 'Image',
        ])
    @endif
</div>

{{-- <pre>{{ print_r($vehicle->getThumbs200ForCollection('image'), true) }}</pre> --}}
