@if ($inspectionForm === null)
    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('service_id'), 'has-success': fields.service_id && fields.service_id.valid }">
        <label for="service_id" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.inspection-form.service_label') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <multiselect v-model="form.service_id" :options="{{ $services->toJson() }}" :multiple="true"
                placeholder="Select Services" :close-on-select="false" :clear-on-select="false" :searchable="true"
                track-by="id" label="service_name">
            </multiselect>
            <div v-if="errors.has('service_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('service_id') }}
            </div>
        </div>
    </div>
@else
    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('service_id'), 'has-success': fields.service_id && fields.service_id.valid }">
        <label for="service_id" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.inspection-form.service_label') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <multiselect
            v-model="form.service_id"
            :options="{{ $services->toJson() }}"
            :multiple="false"
            placeholder="Select Services"
            :close-on-select="false"
            :clear-on-select="false"
            :searchable="false"
            track-by="id"
            label="service_name"
            :disabled="true">
        </multiselect>
            <div v-if="errors.has('service_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('service_id') }}
            </div>
        </div>
    </div>
@endif

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('questions'), 'has-success': fields.questions && fields.questions.valid }">
    <label for="questions" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.inspection-form.columns.questions') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.questions" v-validate="''" @input="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('questions'),
                'form-control-success': fields.questions && fields
                    .questions.valid
            }"
            id="questions" name="questions" placeholder="{{ trans('admin.inspection-form.columns.questions') }}">
        <div v-if="errors.has('questions')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('questions') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center">
    <label for="status_type" class="col-form-label text-md-right col-md-2">Select Option Type</label>
    <div class="col-md-9 col-xl-8">
        <select v-model="form.status_type" class="form-control">
            <option value="">Select Type</option>
            <option value="0">Text Box</option>
            <option value="1">Multiple Select</option>
            <option value="2">Single Select</option>
        </select>
    </div>
</div>

<div v-if="form.status_type == '1' || form.status_type == '2'" class="form-group row align-items-center">
    <label class="col-form-label text-md-right col-md-2">Check Box Questions</label>
    <div class="col-md-9 col-xl-8">
        <div v-for="(question, index) in form.checkbox_question" :key="index" class="d-flex mb-2">
            <input type="text" v-model="form.checkbox_question[index]" class="form-control mr-2"
                placeholder="Enter Check Box Question">
            <button type="button" class="btn btn-danger" @click="removeQuestion(index)">Remove</button>
            <div v-if="form.is_critical == '1'" class="form-check ml-2 d-flex align-items-center">
            <input 
                    class="form-check-input" 
                    type="checkbox" 
                    :id="'optionalCheckbox-' + index" 
                    v-model="selectedCheckboxes[index]" 
                    @change="selectedCheckboxes[index] = $event.target.checked ? 1 : 0"
                    true-value="1" 
                    false-value="0">
                <label class="ml-1" :for="'optionalCheckbox-' + index">Is Critical</label>
            </div>
        </div>
        <button type="button" class="btn btn-primary mt-2" @click="addQuestion">Add More</button>
        <div v-if="showCriticalError" class="text-danger mt-2" style="font-weight:bold">
            At least one checkbox must be selected when "Critical" is checked.
        </div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{
        'has-danger': errors.has('questions_type'),
        'has-success': fields.questions_type && fields.questions_type
            .valid
    }">
    <label for="questions_type" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Job Type') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select v-model="form.questions_type" v-validate="'required'" @input="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('questions_type'),
                'form-control-success': fields.questions_type && fields.questions_type.valid
            }"
            id="questions_type" name="questions_type">
            <option value="" disabled>Select {{ trans('admin.inspection-form.columns.questions_type') }}
            </option>
            <option value="pre job">Pre Job</option>
            <option value="post job">Post Job</option>
        </select>
        <div v-if="errors.has('questions_type')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('questions_type') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
    <label for="status" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.inspection-form.columns.status') }}</label>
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
<div v-if="form.status_type == '1' || form.status_type == '2'" class="form-group row align-items-center">
    <label for="is_critical" class="col-form-label text-md-right col-md-2"></label>
    <div class="col-md-9 col-xl-8">
        <div class="form-check d-flex align-items-center">
            <input class="form-check-input" type="checkbox" v-model="form.is_critical" id="is_critical" true-value="1" false-value="0">
            <label class="form-check-label ml-1" for="is_critical">Critical</label>
        </div>
    </div>
</div>