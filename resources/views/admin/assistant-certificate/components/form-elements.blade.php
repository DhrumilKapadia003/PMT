{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('assistant_id'), 'has-success': fields.assistant_id && fields.assistant_id.valid }">
    <label for="assistant_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.assistant_id" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('assistant_id'), 'form-control-success': fields.assistant_id && fields.assistant_id.valid}" id="assistant_id" name="assistant_id" placeholder="{{ trans('admin.assistant-certificate.columns.assistant_id') }}">
        <div v-if="errors.has('assistant_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('assistant_id') }}</div>
    </div>
</div> --}}


<div class="form-group row align-items-center" :class="{'has-danger': errors.has('certificate_id'), 'has-success': fields.certificate_id && fields.certificate_id.valid }">
    <label for="certificate_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.driver-proof.columns.document_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <select type="text" v-model="form.certificate_id" v-validate="'integer'" {{ isset($driverProof->id) ? 'disabled':''}}  @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('certificate_id'), 'form-control-success': fields.certificate_id && fields.certificate_id.valid}" id="certificate_id" name="certificate_id" placeholder="{{ trans('admin.car.columns.certificate_id') }}">
                   <option selected disabled>Select a Document</option>
                    @foreach($documents as $document)
                        <option value="{{ $document->id}}"  >{{ $document->document_name}}</option>
                    @endforeach
            </select>
        <div v-if="errors.has('certificate_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('certificate_id') }}</div>
    </div>
</div>

{{-- 
<div class="form-group row align-items-center" :class="{'has-danger': errors.has('name'), 'has-success': fields.name && fields.name.valid }">
    <label for="name" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.name" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('name'), 'form-control-success': fields.name && fields.name.valid}" id="name" name="name" placeholder="{{ trans('Name') }}">
        <div v-if="errors.has('name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('name') }}</div>
    </div>
</div> --}}


<div class="form-group row align-items-center" :class="{'has-danger': errors.has('issue_date'), 'has-success': fields.issue_date && fields.issue_date.valid }">
    <label for="issue_date" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Issue Date') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.issue_date" :config="datePickerConfig" v-validate="''" class="flatpickr" :class="{'form-control-danger': errors.has('issue_date'), 'form-control-success': fields.issue_date && fields.issue_date.valid}" id="issue_date" name="issue_date" placeholder="{{ trans('select a Issue Date') }}"></datetime>
        </div>
        <div v-if="errors.has('issue_date')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('issue_date') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('expiry_date'), 'has-success': fields.expiry_date && fields.expiry_date.valid }">
    <label for="expiry_date" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Expiry Date') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.expiry_date" :config="datePickerConfig" v-validate="''" class="flatpickr" :class="{'form-control-danger': errors.has('expiry_date'), 'form-control-success': fields.expiry_date && fields.expiry_date.valid}" id="expiry_date" name="expiry_date" placeholder="{{ trans('select Expiry Date') }}"></datetime>
        </div>
        <div v-if="errors.has('expiry_date')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('expiry_date') }}</div>
    </div>
</div>

<div class="form-group">
    @if(isset($assistantCertificate->id))
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\AssistantCertificate::class)->getMediaCollection('document'),
            'media' => $assistantCertificate->getThumbs200ForCollection('document'),
            'label' => 'Document'
        ])
    @else
        @include('brackets/admin-ui::admin.includes.media-uploader', [
            'mediaCollection' => app(App\Models\AssistantCertificate::class)->getMediaCollection('document'),
            'label' => 'Document'
        ])
    @endif
</div>
