<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('vehicle_id'), 'has-success': fields.vehicle_id && fields.vehicle_id.valid }">
    <label for="vehicle_id" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Vehicle') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-validate="'required|integer'" @input="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('vehicle_id'),
                'form-control-success': fields.vehicle_id && fields
                    .vehicle_id.valid
            }"
            id="vehicle_id" name="vehicle_id" placeholder="{{ trans('Vehicle') }}" value="{{ $vehicle->name }}" disabled>
        <div v-if="errors.has('vehicle_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('vehicle_id') }}
        </div>
    </div>
</div>
{{-- {{  }} --}}
<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('document_id'), 'has-success': fields.document_id && fields.document_id.valid }">
    <label for="document_id" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vehicle-proof.columns.document_id') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select type="text" v-model="form.document_id" v-validate="'integer'"
            {{ isset($vehicleProof->id) ? 'disabled' : '' }} @input="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('document_id'),
                'form-control-success': fields.document_id && fields
                    .document_id.valid
            }"
            id="document_id" name="document_id" placeholder="{{ trans('admin.car.columns.document_id') }}">
            <option selected disabled>Select a Document</option>
            @foreach ($documents as $document)
                <option value="{{ $document->id }}">{{ $document->document_name }}</option>
            @endforeach
        </select>
        <div v-if="errors.has('document_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('document_id') }}
        </div>
    </div>
</div>

{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('document_id'), 'has-success': fields.car_type_id && fields.car_type_id.valid }">
    <label for="car_type_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.car.columns.car_type_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select type="text" v-model="form.car_type_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('car_type_id'), 'form-control-success': fields.car_type_id && fields.car_type_id.valid}" id="car_type_id" name="car_type_id" placeholder="{{ trans('admin.car.columns.car_type_id') }}">
            @foreach ($caretypes as $caretype)
                <option value="{{ $caretype->id}}">{{$caretype->name}}</option>
            @endforeach
        </select>
        <div v-if="errors.has('car_type_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('car_type_id') }}</div>
    </div>
</div> --}}

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('issue_date'), 'has-success': fields.issue_date && fields.issue_date.valid }"
    v-if="showExpiryFields">
    <label for="issue_date" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Issue Date') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
        {{-- <div class="input-group input-group--custom">
                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                <div class="form-group">
                    <datetime v-model="form.issue_date" :config="{ format: 'DD.MM.YYYY' }" input-class="form-control">
                    </datetime>
                </div>

            </div> --}}

        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.issue_date" :config="{ ...datePickerConfig, maxDate: new Date() }"
                input-class="form-control">
            </datetime>
        </div>
        <div v-if="errors.has('issue_date')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('issue_date') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('expiry_date'), 'has-success': fields.expiry_date && fields.expiry_date.valid }"
    v-if="showExpiryFields">
    <label for="expiry_date" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Select the Expiry Date') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.expiry_date" :config="{ ...datePickerConfig, minDate: new Date() }"
            input-class="form-control">
        </datetime>
        </div>
        <div v-if="errors.has('expiry_date')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('expiry_date') }}
        </div>
    </div>
</div>


    {{-- <div class="form-check row" :class="{'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
    <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">
        <input class="form-check-input" id="status" type="checkbox" v-model="form.status" v-validate="''" data-vv-name="status"  name="status_fake_element">
        <label class="form-check-label" for="status">
            {{ trans('admin.vehicle-proof.columns.status') }}
        </label>
        <input type="hidden" name="status" :value="form.status">
        <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}</div>
    </div>
</div> --}}

    <div class="form-group row align-items-center mb-0"
        :class="{ 'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
        <label for="status" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vehicle.columns.status') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            {{-- <input class="form-check-input" id="status" type="checkbox" v-model="form.status" v-validate="''" data-vv-name="status"  name="status_fake_element">
            <label class="form-check-label" for="status">
                {{ trans('status') }}
            </label>
            <input type="hidden" name="status" :value="form.status"> --}}
            <div class="form-check form-check-inline align-items-center">
                <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status"
                    name="status" id="statusYes" value="1">
                <label class="form-check-label" for="statusYes">Approved</label>
            </div>
            <div class="form-check form-check-inline align-items-center">
                <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status"
                    name="status" id="statusNo" value="0">
                <label class="form-check-label" for="statusNo">Pending</label>
            </div>
            <div class="form-check form-check-inline align-items-center">
                <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status"
                    name="status" id="statusReject" value="2">
                <label class="form-check-label" for="statusReject">Rejected</label>
            </div>
            <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}
            </div>
        </div>
    </div>


    <div class="form-group">
        @if (isset($vehicleProof->id))
            @include('brackets/admin-ui::admin.includes.media-uploader', [
                'mediaCollection' => app(App\Models\VehicleProof::class)->getMediaCollection('image'),
                'media' => $vehicleProof->getThumbs200ForCollection('image'),
                'label' => 'Image',
            ])
            <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2" v-cloak>
                @{{ errors.first('image') }}</div>
        @else
            @include('brackets/admin-ui::admin.includes.media-uploader', [
                'mediaCollection' => app(App\Models\VehicleProof::class)->getMediaCollection('image'),
                'label' => 'Image',
            ])
            <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2" v-cloak>
                @{{ errors.first('image') }}</div>
        @endif
    </div>
