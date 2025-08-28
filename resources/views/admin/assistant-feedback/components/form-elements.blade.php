<div class="form-group row align-items-center" :class="{'has-danger': errors.has('from_id'), 'has-success': fields.from_id && fields.from_id.valid }">
    <label for="from_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant-feedback.columns.from_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.from_id" v-validate="'required|integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('from_id'), 'form-control-success': fields.from_id && fields.from_id.valid}" id="from_id" name="from_id" placeholder="{{ trans('admin.assistant-feedback.columns.from_id') }}">
        <div v-if="errors.has('from_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('from_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('to_id'), 'has-success': fields.to_id && fields.to_id.valid }">
    <label for="to_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant-feedback.columns.to_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.to_id" v-validate="'required|integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('to_id'), 'form-control-success': fields.to_id && fields.to_id.valid}" id="to_id" name="to_id" placeholder="{{ trans('admin.assistant-feedback.columns.to_id') }}">
        <div v-if="errors.has('to_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('to_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('job_id'), 'has-success': fields.job_id && fields.job_id.valid }">
    <label for="job_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant-feedback.columns.job_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.job_id" v-validate="'required|integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('job_id'), 'form-control-success': fields.job_id && fields.job_id.valid}" id="job_id" name="job_id" placeholder="{{ trans('admin.assistant-feedback.columns.job_id') }}">
        <div v-if="errors.has('job_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('job_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('rating'), 'has-success': fields.rating && fields.rating.valid }">
    <label for="rating" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant-feedback.columns.rating') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.rating" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('rating'), 'form-control-success': fields.rating && fields.rating.valid}" id="rating" name="rating" placeholder="{{ trans('admin.assistant-feedback.columns.rating') }}">
        <div v-if="errors.has('rating')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('rating') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('feedback'), 'has-success': fields.feedback && fields.feedback.valid }">
    <label for="feedback" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant-feedback.columns.feedback') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.feedback" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('feedback'), 'form-control-success': fields.feedback && fields.feedback.valid}" id="feedback" name="feedback" placeholder="{{ trans('admin.assistant-feedback.columns.feedback') }}">
        <div v-if="errors.has('feedback')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('feedback') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
    <label for="status" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant-feedback.columns.status') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.status" v-validate="'required|integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('status'), 'form-control-success': fields.status && fields.status.valid}" id="status" name="status" placeholder="{{ trans('admin.assistant-feedback.columns.status') }}">
        <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}</div>
    </div>
</div>


