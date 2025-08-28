@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif


<div class="form-group row align-items-center d-none"
    :class="{ 'has-danger': errors.has('provider_id'), 'has-success': fields.provider_id && fields.provider_id.valid }">
    <label for="provider_id" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.cancellation-policy.columns.provider_id') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.provider_id" v-validate="'integer'" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('provider_id'),
                'form-control-success': fields.provider_id && fields
                    .provider_id.valid
            }"
            id="provider_id" name="provider_id"
            placeholder="{{ trans('admin.cancellation-policy.columns.provider_id') }}">
        <div v-if="errors.has('provider_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('provider_id') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center d-none"
    :class="{ 'has-danger': errors.has('job_id'), 'has-success': fields.job_id && fields.job_id.valid }">
    <label for="job_id" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.cancellation-policy.columns.job_id') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.job_id" v-validate="''" @input="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('job_id'),
                'form-control-success': fields.job_id && fields.job_id
                    .valid
            }"
            id="job_id" name="job_id" placeholder="{{ trans('admin.cancellation-policy.columns.job_id') }}">
        <div v-if="errors.has('job_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('job_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{
        'has-danger': errors.has('service_id'),
        'has-success': fields.service_ids && fields
            .service_id.valid
    }">
    <label for="service_id" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Service') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <multiselect v-model="form.service_id" v-validate="'required'" placeholder="Select a Service"
            label="service_name" track-by="id" :options="services" :multiple="true" open-direction="bottom">
        </multiselect>

        <div v-if="errors.has('service_id')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('service_id') }}</div>
    </div>
</div>



<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('type'), 'has-success': fields.type && fields.type.valid }">
    <label for="type" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.cancellation-policy.columns.type') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select v-model="form.type" v-validate="'required'" @change="validate($event)" class="form-control"
            :class="{ 'form-control-danger': errors.has('type'), 'form-control-success': fields.type && fields.type.valid }"
            id="type" name="type">
            <option value="">{{ trans('Select Type') }}</option>
            <option value="time_based">{{ trans('Time-Based') }}</option>
            <option value="fixed_amount">{{ trans('Fixed Amount') }}</option>
            <option value="job_start_fees">{{ trans('Job Start Fees') }}</option>
            <option value="no_show_fees">{{ trans('No-Show Fees') }}</option>
        </select>
        <div v-if="errors.has('type')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('type') }}</div>
    </div>
</div>


<div v-if="form.type === 'time_based'">
    <div class="form-group row align-items-center">
        <label for="time_base_hour" class="col-form-label text-md-right col-md-2">
            {{ trans('admin.cancellation-policy.columns.time_base_hour') }}
        </label>
        <div class="col-md-9 col-xl-8">
            <input type="text" v-model="form.time_base_hour" v-validate="'numeric|max_value:24'"
                @input="validate($event)" class="form-control"
                :class="{
                    'form-control-danger': errors.has('time_base_hour'),
                    'form-control-success': fields.time_base_hour && fields.time_base_hour.valid
                }"
                id="time_base_hour" name="time_base_hour" />

            <div v-if="errors.has('time_base_hour')" class="form-control-feedback form-text text-danger">
                @{{ errors.first('time_base_hour') }}
            </div>
        </div>
    </div>

    <div class="form-group row align-items-center">
        <label for="time_base_minutes" class="col-form-label text-md-right col-md-2">
            {{ trans('admin.cancellation-policy.columns.time_base_minutes') }}
        </label>
        <div class="col-md-9 col-xl-8">
            <input type="text" v-model="form.time_base_minutes" v-validate="'numeric|max_value:60'"
                @input="validate($event)" class="form-control"
                :class="{
                    'form-control-danger': errors.has('time_base_minutes'),
                    'form-control-success': fields
                        .time_base_minutes && fields.time_base_minutes.valid
                }"
                id="time_base_minutes" name="time_base_minutes">
            <div v-if="errors.has('time_base_minutes')" class="form-control-feedback form-text text-danger">@{{ errors.first('time_base_minutes') }}
            </div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{
            'has-danger': errors.has('percentage_fee'),
            'has-success': fields.percentage_fee && fields.percentage_fee
                .valid
        }">
        <label for="percentage_fee" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.cancellation-policy.columns.percentage_fee') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.percentage_fee" v-validate="'numeric|max_value:100'" @input="validate($event)"
                class="form-control"
                :class="{
                    'form-control-danger': errors.has('percentage_fee'),
                    'form-control-success': fields.percentage_fee &&
                        fields.percentage_fee.valid
                }"
                id="percentage_fee" name="percentage_fee"
                placeholder="{{ trans('admin.cancellation-policy.columns.percentage_fee') }}">
            <div v-if="errors.has('percentage_fee')" class="form-control-feedback form-text text-danger" v-cloak>
                @{{ errors.first('percentage_fee') }}
            </div>
        </div>
    </div>

</div>

<div v-if="form.type === 'fixed_amount'">
    <div class="form-group row align-items-center">
        <label for="fixed_amount_hour" class="col-form-label text-md-right col-md-2">
            {{ trans('admin.cancellation-policy.columns.fixed_amount_hour') }}
        </label>
        <div class="col-md-9 col-xl-8">
            <input type="number" v-model="form.fixed_amount_hour" v-validate="'numeric|max_value:24'"
                @input="validate($event)" class="form-control"
                :class="{
                    'form-control-danger': errors.has('fixed_amount_hour'),
                    'form-control-success': fields
                        .fixed_amount_hour && fields.fixed_amount_hour.valid
                }"
                id="fixed_amount_hour" name="fixed_amount_hour">
            <div v-if="errors.has('fixed_amount_hour')" class="form-control-feedback form-text">@{{ errors.first('fixed_amount_hour') }}
            </div>
        </div>
    </div>

    <div class="form-group row align-items-center">
        <label for="fixed_amount_minutes" class="col-form-label text-md-right col-md-2">
            {{ trans('admin.cancellation-policy.columns.fixed_amount_minutes') }}
        </label>
        <div class="col-md-9 col-xl-8">
            <input type="number" v-model="form.fixed_amount_minutes" v-validate="'numeric|max_value:60'"
                @input="validate($event)" class="form-control"
                :class="{
                    'form-control-danger': errors.has('fixed_amount_minutes'),
                    'form-control-success': fields
                        .fixed_amount_minutes && fields.fixed_amount_minutes.valid
                }"
                id="fixed_amount_minutes" name="fixed_amount_minutes">
            <div v-if="errors.has('fixed_amount_minutes')" class="form-control-feedback form-text text-danger">
                @{{ errors.first('fixed_amount_minutes') }}
            </div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('fixed_fee'), 'has-success': fields.fixed_fee && fields.fixed_fee.valid }">
        <label for="fixed_fee" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.cancellation-policy.columns.fixed_fee') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.fixed_fee" v-validate="''" @input="validate($event)"
                class="form-control"
                :class="{
                    'form-control-danger': errors.has('fixed_fee'),
                    'form-control-success': fields.fixed_fee && fields
                        .fixed_fee.valid
                }"
                id="fixed_fee" name="fixed_fee"
                placeholder="{{ trans('admin.cancellation-policy.columns.fixed_fee') }}">
            <div v-if="errors.has('fixed_fee')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('fixed_fee') }}
            </div>
        </div>
    </div>
</div>



<div v-if="form.type === 'job_start_fees'" class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('fixed_fee'), 'has-success': fields.fixed_fee && fields.fixed_fee.valid }">
    {{-- <label for="fixed_fee" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.cancellation-policy.columns.fixed_fee') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.fixed_fee" v-validate="''" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('fixed_fee'),
                'form-control-success': fields.fixed_fee && fields
                    .fixed_fee.valid
            }"
            id="fixed_fee" name="fixed_fee"
            placeholder="{{ trans('admin.cancellation-policy.columns.fixed_fee') }}">
        <div v-if="errors.has('fixed_fee')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('fixed_fee') }}
        </div>
    </div> --}}

    <label for="percentage_fee" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.cancellation-policy.columns.percentage_fee') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.percentage_fee" v-validate="''" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('percentage_fee'),
                'form-control-success': fields.percentage_fee &&
                    fields.percentage_fee.valid
            }"
            id="percentage_fee" name="percentage_fee"
            placeholder="{{ trans('admin.cancellation-policy.columns.percentage_fee') }}">
        <div v-if="errors.has('percentage_fee')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('percentage_fee') }}
        </div>
    </div>
</div>


<div v-if="form.type === 'no_show_fees'" class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('fixed_fee'), 'has-success': fields.fixed_fee && fields.fixed_fee.valid }">
    <label for="fixed_fee" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.cancellation-policy.columns.fixed_fee') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.fixed_fee" v-validate="''" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('fixed_fee'),
                'form-control-success': fields.fixed_fee && fields
                    .fixed_fee.valid
            }"
            id="fixed_fee" name="fixed_fee"
            placeholder="{{ trans('admin.cancellation-policy.columns.fixed_fee') }}">
        <div v-if="errors.has('fixed_fee')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('fixed_fee') }}
        </div>
    </div>
</div>


{{-- <div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('cancelled_by'), 'has-success': fields.cancelled_by && fields.cancelled_by.valid }">
    <label for="cancelled_by" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.cancellation-policy.columns.cancelled_by') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.cancelled_by" v-validate="'required|integer'" @input="validate($event)"
            class="form-control"
            :class="{ 'form-control-danger': errors.has('cancelled_by'), 'form-control-success': fields.cancelled_by && fields
                    .cancelled_by.valid }"
            id="cancelled_by" name="cancelled_by"
            placeholder="{{ trans('admin.cancellation-policy.columns.cancelled_by') }}">
        <div v-if="errors.has('cancelled_by')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('cancelled_by') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('cancelled_by_id'), 'has-success': fields.cancelled_by_id && fields.cancelled_by_id
        .valid }">
    <label for="cancelled_by_id" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.cancellation-policy.columns.cancelled_by_id') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.cancelled_by_id" v-validate="'required|integer'"
            @input="validate($event)" class="form-control"
            :class="{ 'form-control-danger': errors.has('cancelled_by_id'), 'form-control-success': fields.cancelled_by_id &&
                    fields.cancelled_by_id.valid }"
            id="cancelled_by_id" name="cancelled_by_id"
            placeholder="{{ trans('admin.cancellation-policy.columns.cancelled_by_id') }}">
        <div v-if="errors.has('cancelled_by_id')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('cancelled_by_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('notes'), 'has-success': fields.notes && fields.notes.valid }">
    <label for="notes" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.cancellation-policy.columns.notes') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.notes" v-validate="''" @input="validate($event)" class="form-control"
            :class="{ 'form-control-danger': errors.has('notes'), 'form-control-success': fields.notes && fields.notes.valid }"
            id="notes" name="notes" placeholder="{{ trans('admin.cancellation-policy.columns.notes') }}">
        <div v-if="errors.has('notes')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('notes') }}</div>
    </div>
</div> --}}
