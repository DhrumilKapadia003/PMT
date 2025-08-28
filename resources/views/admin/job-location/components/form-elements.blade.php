<div class="form-group row align-items-center" :class="{'has-danger': errors.has('job_id'), 'has-success': fields.job_id && fields.job_id.valid }">
    <label for="job_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.job-location.columns.job_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.job_id" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('job_id'), 'form-control-success': fields.job_id && fields.job_id.valid}" id="job_id" name="job_id" placeholder="{{ trans('admin.job-location.columns.job_id') }}">
        <div v-if="errors.has('job_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('job_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('pickup_address'), 'has-success': fields.pickup_address && fields.pickup_address.valid }">
    <label for="pickup_address" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.job-location.columns.pickup_address') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.pickup_address" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('pickup_address'), 'form-control-success': fields.pickup_address && fields.pickup_address.valid}" id="pickup_address" name="pickup_address" placeholder="{{ trans('admin.job-location.columns.pickup_address') }}">
        <div v-if="errors.has('pickup_address')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('pickup_address') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('drop_address'), 'has-success': fields.drop_address && fields.drop_address.valid }">
    <label for="drop_address" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.job-location.columns.drop_address') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.drop_address" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('drop_address'), 'form-control-success': fields.drop_address && fields.drop_address.valid}" id="drop_address" name="drop_address" placeholder="{{ trans('admin.job-location.columns.drop_address') }}">
        <div v-if="errors.has('drop_address')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('drop_address') }}</div>
    </div>
</div>


