<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('category_id'), 'has-success': fields.category_id && fields.category_id.valid }">
    <label for="category_id" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Service Category') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select v-model="form.category_id" v-validate="'integer'" class="form-control"
            :class="{
                'form-control-danger': errors.has('category_id'),
                'form-control-success': fields.category_id && fields
                    .category_id.valid
            }"
            id="category_id" name="category_id">
            <option selected disabled>Select a Service Category</option>
            @foreach ($Category as $servicecategory)
                <option value="{{ $servicecategory->id }}">{{ $servicecategory->category_name }}</option>
            @endforeach
        </select>
        <div v-if="errors.has('category_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('category_id') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('service_name'), 'has-success': fields.service_name && fields.service_name.valid }">
    <label for="service_name" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.service.columns.service_name') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.service_name" v-validate="''" @input="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('service_name'),
                'form-control-success': fields.service_name && fields
                    .service_name.valid
            }"
            id="service_name" name="service_name" placeholder="{{ trans('admin.service.columns.service_name') }}">
        <div v-if="errors.has('service_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('service_name') }}
        </div>
    </div>
</div>

{{-- <div class="form-group row align-items-center">
    <label for="document_name" class="col-form-label text-md-right col-md-2">
        {{ trans('Required Document') }}
    </label>
    <div class="col-md-4">
        <select v-model="form.document_name" v-validate="'required'" class="form-control"
            :class="{
                'form-control-danger': errors.has('document_name'),
                'form-control-success': fields.document_name && fields.document_name.valid
            }"
            id="document_name" name="document_name">
            <option value="">{{ trans('Select Document') }}</option>
            @foreach ($documents as $document)
                <option value="{{ $document->id }}">{{ $document->document_name }}</option>
            @endforeach
        </select>
        <div v-if="errors.has('document_name')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('document_name') }}
        </div>
    </div>

    <!-- Radio buttons in the same row -->
    <div class="col-md-6 d-flex align-items-center">
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" v-model="form.document_need_for" name="document_need_for"
                id="document_need_for_driver" value="0">
            <label class="form-check-label" for="document_need_for_driver">Driver</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" v-model="form.document_need_for" name="document_need_for"
                id="document_need_for_assistance" value="1">
            <label class="form-check-label" for="document_need_for_assistance">Assistance</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" v-model="form.document_need_for" name="document_need_for"
                id="document_need_for_both" value="2">
            <label class="form-check-label" for="document_need_for_both">Both</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" v-model="form.document_need_for" name="document_need_for"
                id="document_need_for_none" value="3">
            <label class="form-check-label" for="document_need_for_none">None</label>
        </div>
        <div v-if="errors.has('document_need_for')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('document_need_for') }}
        </div>
    </div>
</div> --}}

<div class="form-group row align-items-center">
    <label for="document_id" class="col-form-label text-md-right col-md-2">
        {{ trans('Required Document') }}
    </label>
    <div class="col-md-10">
        <div v-for="(document, index) in form.documents" :key="index" class="row align-items-center mb-2">
            <div class="col-md-4">
                <select v-model="document.document_id" @change="handleDocumentChange(index)" v-validate="'required'"
                    class="form-control"
                    :class="{
                        'form-control-danger': errors.has(`document_id_${index}`),
                        'form-control-success': fields[`document_id_${index}`] && fields[`document_id_${index}`].valid
                    }"
                    :id="'document_id_' + index" :name="'documents[' + index + '][document_id]'">
                    <option value="">{{ trans('Select Document') }}</option>
                    @foreach ($documents as $document)
                        <option value="{{ $document->id }}">{{ $document->document_name }}</option>
                    @endforeach
                </select>

                <div v-if="errors.has(`document_id_${index}`)" class="form-control-feedback form-text text-danger" v-cloak>
                    @{{ errors.first(`document_id_${index}`) }}
                </div>
            </div>

            <!-- Radio buttons -->
            <div class="col-md-6 d-flex align-items-center">
                <div class="form-check form-check-inline" v-for="type in ['driver', 'assistance', 'both', 'none']" :key="type">
                    <input class="form-check-input" type="radio" v-model="document.document_need_for"
                        :name="'documents[' + index + '][document_need_for]'"
                        :id="'document_need_for_' + type + '_' + index" :value="type">
                    <label class="form-check-label mb-0" :for="'document_need_for_' + type + '_' + index">
                        @{{ type.charAt(0).toUpperCase() + type.slice(1) }}
                    </label>
                </div>

                <button type="button" class="btn btn-danger btn-sm ml-5" @click="removeDocument(index)">Remove</button>
            </div>
        </div>

        <button type="button" class="btn btn-primary mt-2 mb-3" @click="addDocument">New Certificates</button>
    </div>
</div>



<div v-if="form.amount_type == '2'" class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('price_per_km'), 'has-success': fields.price_per_km && fields.price_per_km.valid }">
    <label for="price_per_km" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.service.columns.price_per_km') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.price_per_km" v-validate="'required|decimal'" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('price_per_km'),
                'form-control-success': fields.price_per_mi && fields
                    .price_per_mi.valid
            }"
            id="price_per_km" name="price_per_km" placeholder="{{ trans('admin.service.columns.price_per_km') }}">
        <div v-if="errors.has('price_per_km')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price_per_km ') }}
        </div>
    </div>
</div>


<div class="form-group row align-items-center"
    :class="{
        'has-danger': errors.has('verification_type'),
        'has-success': fields.verification_type && fields.verification_type
            .valid
    }">
    <label for="verification_type" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Verification Type') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div class="form-check form-check-inline align-items-center">
            <input class="form-check-input" style="margin-bottom: 0.5rem;" type="checkbox"
                v-model="form.verification_typeotp" name="verification_type" id="verification_typeotp" value="1">
            <label class="form-check-label" for="verification_typeotp">Otp</label>
        </div>
        <div class="form-check form-check-inline align-items-center">
            <input class="form-check-input" style="margin-bottom: 0.5rem;" type="checkbox"
                v-model="form.verification_typesignature" name="verification_type" id="verification_typesignature"
                value="2">
            <label class="form-check-label" for="verification_typesignature">Signature</label>
        </div>

        <div class="form-check form-check-inline align-items-center">
            <input class="form-check-input" style="margin-bottom: 0.5rem;" type="checkbox"
                v-model="form.verification_typedocument" name="verification_type" id="verification_typedocument"
                value="4">
            <label class="form-check-label" for="verification_typedocument">Document</label>
        </div>
        <div v-if="errors.has('verification_type')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('verification_type') }}</div>
    </div>
</div>

<div class="d-none">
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
            <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}
            </div>
        </div>
    </div>

</div>



<div class="form-group row align-items-center"
    :class="{
        'has-danger': errors.has('driver_signature'),
        'has-success': fields.driver_signature && fields.driver_signature
            .valid
    }">
    <label for="driver_signature" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Driver   Signature') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <!-- Hidden input to ensure a value is always sent -->
        <input type="hidden" name="driver_signature" :value="form.driver_signature ? '1' : '0'">

        <div class="form-check form-check-inline align-items-center">
            <input class="form-check-input" style="margin-bottom: 1.5rem;" v-validate="''" type="checkbox"
                v-model="form.driver_signature" name="driver_signature" id="driver_signatureYes" value="1">
            <label class="form-check-label" for="driver_signatureYes">Signature</label>
        </div>
        <div v-if="errors.has('driver_signature')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('driver_signature') }}</div>
    </div>
</div>

<div class="">
    @if (isset($service->id))
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\Service::class)->getMediaCollection('image'),
            'media' => $service->getThumbs200ForCollection('image'),
            'label' => 'Image',
        ])
        <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2" v-cloak>
            @{{ errors.first('image') }}</div>
    @else
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\Service::class)->getMediaCollection('image'),
            'label' => 'Image',
        ])
        <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2" v-cloak>
            @{{ errors.first('image') }}</div>
    @endif
</div>
