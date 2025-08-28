<div class="form-group row align-items-center" :class="{'has-danger': errors.has('coupon_code'), 'has-success': fields.coupon_code && fields.coupon_code.valid }">
    <label for="coupon_code" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.promocode.columns.coupon_code') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.coupon_code" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('coupon_code'), 'form-control-success': fields.coupon_code && fields.coupon_code.valid}" id="coupon_code" name="coupon_code" placeholder="{{ trans('admin.promocode.columns.coupon_code') }}">
        <div v-if="errors.has('coupon_code')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('coupon_code') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('description'), 'has-success': fields.description && fields.description.valid }">
    <label for="description" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.promocode.columns.description') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div>
            <wysiwyg v-model="form.description" v-validate="'required'" id="description" name="description" :config="mediaWysiwygConfig"></wysiwyg>
        </div>
        <div v-if="errors.has('description')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('description') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('discount'), 'has-success': fields.discount && fields.discount.valid }">
    <label for="discount" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.promocode.columns.discount') }} %</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.discount" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('discount'), 'form-control-success': fields.discount && fields.discount.valid}" id="discount" name="discount" placeholder="{{ trans('admin.promocode.columns.discount') }} %">
        <div v-if="errors.has('discount')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('discount') }}</div>
    </div>
</div>

{{-- <div class="form-check row" :class="{'has-danger': errors.has('discount_type'), 'has-success': fields.discount_type && fields.discount_type.valid }">
    <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">
        <input  class="form-check-input" id="discount_type" type="checkbox" v-model="form.discount_type" v-validate="''" data-vv-name="discount_type"  name="discount_type_fake_element">
        <label class="form-check-label" for="discount_type">
            {{ trans('admin.promocode.columns.discount_type') }}
        </label>
        <input type="hidden" name="discount_type" :value="form.discount_type">
        <div v-if="errors.has('discount_type')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('discount_type') }}</div>
    </div>
</div> --}}

{{-- <div class="form-check row" :class="{'has-danger': errors.has('validity'), 'has-success': fields.validity && fields.validity.valid }">
    <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">
        <input class="form-check-input" id="validity" type="checkbox" v-model="form.validity" v-validate="''" data-vv-name="validity"  name="validity_fake_element">
        <label class="form-check-label" for="validity">
            {{ trans('admin.promocode.columns.validity') }}
        </label>
        <input type="hidden" name="validity" :value="form.validity">
        <div v-if="errors.has('validity')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('validity') }}</div>
    </div>
</div> --}}

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('activation_date'), 'has-success': fields.activation_date && fields.activation_date.valid }">
    <label for="activation_date" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.promocode.columns.activation_date') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.activation_date" :config="datePickerConfig" v-validate="'date_format:yyyy-MM-dd HH:mm:ss'" class="flatpickr" :class="{'form-control-danger': errors.has('activation_date'), 'form-control-success': fields.activation_date && fields.activation_date.valid}" id="activation_date" name="activation_date" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_date') }}"></datetime>
        </div>
        <div v-if="errors.has('activation_date')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('activation_date') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('expiry_date'), 'has-success': fields.expiry_date && fields.expiry_date.valid }">
    <label for="expiry_date" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.promocode.columns.expiry_date') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.expiry_date" :config="datePickerConfig" v-validate="'date_format:yyyy-MM-dd HH:mm:ss'" class="flatpickr" :class="{'form-control-danger': errors.has('expiry_date'), 'form-control-success': fields.expiry_date && fields.expiry_date.valid}" id="expiry_date" name="expiry_date" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_date') }}"></datetime>
        </div>
        <div v-if="errors.has('expiry_date')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('expiry_date') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('usage_limit'), 'has-success': fields.usage_limit && fields.usage_limit.valid }">
    <label for="usage_limit" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.promocode.columns.usage_limit') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.usage_limit" v-validate="'required|integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('usage_limit'), 'form-control-success': fields.usage_limit && fields.usage_limit.valid}" id="usage_limit" name="usage_limit" placeholder="{{ trans('admin.promocode.columns.usage_limit') }}">
        <div v-if="errors.has('usage_limit')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('usage_limit') }}</div>
    </div>
</div>

{{-- <div class="form-check row" :class="{'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
    <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">
        <input class="form-check-input" id="status" type="checkbox" v-model="form.status" v-validate="''" data-vv-name="status"  name="status_fake_element">
        <label class="form-check-label" for="status">
            {{ trans('admin.promocode.columns.status') }}
        </label>
        <input type="hidden" name="status" :value="form.status">
        <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}</div>
    </div>
</div> --}}

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
    <label for="status" class="col-form-label text-md-right" :class="isFormLocalized? 'col-md-4' : 'col-md-2'">{{ trans('admin.vehicle.columns.status') }}</label>
    <div :class="isFormLocalized? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div class="form-check form-check-inline align-items-center">
            <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status" name="status" id="statusYes" value="1">
            <label class="form-check-label" for="statusYes">Active</label>
        </div>
        <div class="form-check form-check-inline align-items-center">
            <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status" name="status" id="statusNo" value="0">
            <label class="form-check-label" for="statusNo">In-active</label>
        </div>
        <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}</div>
    </div>
</div>


