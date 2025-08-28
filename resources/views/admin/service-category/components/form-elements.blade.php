{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('service_category_id'), 'has-success': fields.service_category_id && fields.service_category_id.valid }">
    <label for="service_category_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.service-category.columns.service_category_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.service_category_id" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('service_category_id'), 'form-control-success': fields.service_category_id && fields.service_category_id.valid}" id="service_category_id" name="service_category_id" placeholder="{{ trans('admin.service-category.columns.service_category_id') }}">
        <div v-if="errors.has('service_category_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('service_category_id') }}</div>
    </div>
</div> --}}

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('category_name'), 'has-success': fields.category_name && fields.category_name.valid }">
    <label for="category_name" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.service-category.columns.category_name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.category_name" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('category_name'), 'form-control-success': fields.category_name && fields.category_name.valid}" id="category_name" name="category_name" placeholder="{{ trans('admin.service-category.columns.category_name') }}">
        <div v-if="errors.has('category_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('category_name') }}</div>
    </div>
</div>


<div class="form-group">
    @if(isset($serviceCategory->id))
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\ServiceCategory::class)->getMediaCollection('category_image'),
            'media' => $serviceCategory->getThumbs200ForCollection('category_image'),
            'label' => 'Image'
        ])
        <div v-if="errors.has('category_image')" class="form-control-feedback form-text alert alert-danger mt-2" v-cloak>@{{ errors.first('category_image') }}</div>
    @else
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\ServiceCategory::class)->getMediaCollection('category_image'),
            'label' => 'Image'
        ])
        <div v-if="errors.has('category_image')" class="form-control-feedback form-text alert alert-danger mt-2" v-cloak>@{{ errors.first('category_image') }}</div>
    @endif
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('category_type'), 'has-success': fields.category_type && fields.category_type.valid}">
    <label for="category_type" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">Destination needed ?</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <div class="row col-md-9 col-xl-8">
                <div class="form-check"  style="margin-right: 10px;">
                    <input type="radio" id="category_type_no" v-model="form.category_type" value=0 v-validate="'integer'" @input="validate($event)" class="form-check-input" :class="{'form-control-danger': errors.has('category_type'), 'form-control-success': fields.category_type && fields.category_type.valid}" name="category_type">
                    <label for="category_type_no" class="form-check-label">No</label>
                </div>
                <div class="form-check"  style="margin-right: 10px;">
                    <input type="radio" id="category_type_yes" v-model="form.category_type" value=1 v-validate="'integer'" @input="validate($event)" class="form-check-input" :class="{'form-control-danger': errors.has('category_type'), 'form-control-success': fields.category_type && fields.category_type.valid}" name="category_type">
                    <label for="category_type_yes" class="form-check-label">Yes</label>
                </div>
                <div v-if="errors.has('category_type')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('category_type') }}</div>
            </div>
        </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('priority'), 'has-success': fields.priority && fields.priority.valid }">
    <label for="priority" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.service-category.columns.priority') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="number" v-model="form.priority" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('priority'), 'form-control-success': fields.priority && fields.priority.valid}" id="priority" name="priority" placeholder="{{ trans('admin.service-category.columns.priority') }}">
        <div v-if="errors.has('priority')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('priority') }}</div>
    </div>
</div>

{{-- <div class="form-check row" :class="{'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
    <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">
        <input class="form-check-input" id="status" type="checkbox" v-model="form.status" v-validate="''" data-vv-name="status"  name="status_fake_element">
        <label class="form-check-label" for="status">
            {{ trans('admin.customer.columns.status') }}
        </label>
        <input type="hidden" name="status" :value="form.status">
        <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}</div>
    </div>
</div> --}}

<div class="d-none">
    <div class="form-group row align-items-center" :class="{'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
        <label for="status" class="col-form-label text-md-right" :class="isFormLocalized? 'col-md-4' : 'col-md-2'">{{ trans('admin.vehicle.columns.status') }}</label>
        <div :class="isFormLocalized? 'col-md-4' : 'col-md-9 col-xl-8'">
            <div class="form-check form-check-inline align-items-center">
                <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status" name="status" id="statusYes" value=1>
                <label class="form-check-label" for="statusYes">Active</label>
            </div>
            <div class="form-check form-check-inline align-items-center">
                <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status" name="status" id="statusNo" value=0>
                <label class="form-check-label" for="statusNo">In-active</label>
            </div>
            <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}</div>
        </div>
    </div>

</div>


