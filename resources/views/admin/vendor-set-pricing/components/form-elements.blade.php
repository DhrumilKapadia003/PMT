<div class="form-group row align-items-center" :class="{'has-danger': errors.has('provider_id'), 'has-success': fields.provider_id && fields.provider_id.valid }">
    <label for="provider_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vendor-set-pricing.columns.provider_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.provider_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('provider_id'), 'form-control-success': fields.provider_id && fields.provider_id.valid}" id="provider_id" name="provider_id" placeholder="{{ trans('admin.vendor-set-pricing.columns.provider_id') }}">
        <div v-if="errors.has('provider_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('provider_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('created_by'), 'has-success': fields.created_by && fields.created_by.valid }">
    <label for="created_by" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vendor-set-pricing.columns.created_by') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.created_by" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('created_by'), 'form-control-success': fields.created_by && fields.created_by.valid}" id="created_by" name="created_by" placeholder="{{ trans('admin.vendor-set-pricing.columns.created_by') }}">
        <div v-if="errors.has('created_by')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('created_by') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('city'), 'has-success': fields.city && fields.city.valid }">
    <label for="city" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vendor-set-pricing.columns.city') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.city" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('city'), 'form-control-success': fields.city && fields.city.valid}" id="city" name="city" placeholder="{{ trans('admin.vendor-set-pricing.columns.city') }}">
        <div v-if="errors.has('city')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('city') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('service_id'), 'has-success': fields.service_id && fields.service_id.valid }">
    <label for="service_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vendor-set-pricing.columns.service_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.service_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('service_id'), 'form-control-success': fields.service_id && fields.service_id.valid}" id="service_id" name="service_id" placeholder="{{ trans('admin.vendor-set-pricing.columns.service_id') }}">
        <div v-if="errors.has('service_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('service_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('price_type'), 'has-success': fields.price_type && fields.price_type.valid }">
    <label for="price_type" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vendor-set-pricing.columns.price_type') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.price_type" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('price_type'), 'form-control-success': fields.price_type && fields.price_type.valid}" id="price_type" name="price_type" placeholder="{{ trans('admin.vendor-set-pricing.columns.price_type') }}">
        <div v-if="errors.has('price_type')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price_type') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('from'), 'has-success': fields.from && fields.from.valid }">
    <label for="from" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vendor-set-pricing.columns.from') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.from" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('from'), 'form-control-success': fields.from && fields.from.valid}" id="from" name="from" placeholder="{{ trans('admin.vendor-set-pricing.columns.from') }}">
        <div v-if="errors.has('from')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('from') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('to'), 'has-success': fields.to && fields.to.valid }">
    <label for="to" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vendor-set-pricing.columns.to') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.to" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('to'), 'form-control-success': fields.to && fields.to.valid}" id="to" name="to" placeholder="{{ trans('admin.vendor-set-pricing.columns.to') }}">
        <div v-if="errors.has('to')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('to') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('price'), 'has-success': fields.price && fields.price.valid }">
    <label for="price" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vendor-set-pricing.columns.price') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.price" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('price'), 'form-control-success': fields.price && fields.price.valid}" id="price" name="price" placeholder="{{ trans('admin.vendor-set-pricing.columns.price') }}">
        <div v-if="errors.has('price')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('base_price'), 'has-success': fields.base_price && fields.base_price.valid }">
    <label for="base_price" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vendor-set-pricing.columns.base_price') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.base_price" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('base_price'), 'form-control-success': fields.base_price && fields.base_price.valid}" id="base_price" name="base_price" placeholder="{{ trans('admin.vendor-set-pricing.columns.base_price') }}">
        <div v-if="errors.has('base_price')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('base_price') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('visit_price'), 'has-success': fields.visit_price && fields.visit_price.valid }">
    <label for="visit_price" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vendor-set-pricing.columns.visit_price') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.visit_price" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('visit_price'), 'form-control-success': fields.visit_price && fields.visit_price.valid}" id="visit_price" name="visit_price" placeholder="{{ trans('admin.vendor-set-pricing.columns.visit_price') }}">
        <div v-if="errors.has('visit_price')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('visit_price') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('price_per_mile'), 'has-success': fields.price_per_mile && fields.price_per_mile.valid }">
    <label for="price_per_mile" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vendor-set-pricing.columns.price_per_mile') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.price_per_mile" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('price_per_mile'), 'form-control-success': fields.price_per_mile && fields.price_per_mile.valid}" id="price_per_mile" name="price_per_mile" placeholder="{{ trans('admin.vendor-set-pricing.columns.price_per_mile') }}">
        <div v-if="errors.has('price_per_mile')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price_per_mile') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('fixed_price'), 'has-success': fields.fixed_price && fields.fixed_price.valid }">
    <label for="fixed_price" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vendor-set-pricing.columns.fixed_price') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.fixed_price" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('fixed_price'), 'form-control-success': fields.fixed_price && fields.fixed_price.valid}" id="fixed_price" name="fixed_price" placeholder="{{ trans('admin.vendor-set-pricing.columns.fixed_price') }}">
        <div v-if="errors.has('fixed_price')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('fixed_price') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
    <label for="status" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vendor-set-pricing.columns.status') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.status" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('status'), 'form-control-success': fields.status && fields.status.valid}" id="status" name="status" placeholder="{{ trans('admin.vendor-set-pricing.columns.status') }}">
        <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}</div>
    </div>
</div>


