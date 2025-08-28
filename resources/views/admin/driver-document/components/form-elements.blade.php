<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('document_name'), 'has-success': fields.document_name && fields.document_name.valid }">
    <label for="document_name" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.driver-document.columns.document_name') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.document_name" v-validate="'required'" @input="validate($event)"
            class="form-control"
            :class="{ 'form-control-danger': errors.has('document_name'), 'form-control-success': fields.document_name && fields
                    .document_name.valid }"
            id="document_name" name="document_name"
            placeholder="{{ trans('admin.driver-document.columns.document_name') }}">
        <div v-if="errors.has('document_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('document_name') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center">
    <label for="expire_date_check" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">
        {{-- {{ trans('admin.driver-document.columns.expire_date_check') }} --}}
    </label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div class="form-checkx d-flex align-items-center">
            <!-- Expire Date Checkbox -->
            <div class="mr-3">
                <input class="form-check-input" type="checkbox" v-model="form.expire_date_check" id="expire_date_check"
                    true-value="1" false-value="0">
                <label class="form-check-label" for="expire_date_check">
                    Check Expiry Date
                </label>
            </div>

            <!-- New General Document Checkbox -->
            <div>
                <input class="form-check-input" type="checkbox" v-model="form.is_general" id="is_general" true-value="1"
                    false-value="0">
                <label class="form-check-label" for="is_general">
                    General Document
                </label>
            </div>
        </div>

        <div v-if="errors.has('expire_date_check')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('expire_date_check') }}
        </div>
        <div v-if="errors.has('is_general')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('is_general') }}
        </div>
    </div>
</div>



<div class="form-group row align-items-center" style="display:none"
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


<div class="form-group">
    @if (isset($driverDocument->id))
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\DriverDocument::class)->getMediaCollection('image'),
            'media' => $driverDocument->getThumbs200ForCollection('image'),
            'label' => 'Image',
        ])
        <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2" v-cloak>
            @{{ errors.first('image') }}</div>
    @else
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\DriverDocument::class)->getMediaCollection('image'),
            'label' => 'Image',
        ])
        <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2" v-cloak>
            @{{ errors.first('image') }}</div>
    @endif
</div>
