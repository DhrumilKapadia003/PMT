<div class="form-group row align-items-center" :class="{'has-danger': errors.has('account_holder_name'), 'has-success': fields.account_holder_name && fields.account_holder_name.valid }">
    <label for="account_holder_name" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.bank-detail.columns.account_holder_name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.account_holder_name"   @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('account_holder_name'), 'form-control-success': fields.account_holder_name && fields.account_holder_name.valid}" id="account_holder_name" name="account_holder_name" placeholder="{{ trans('admin.bank-detail.columns.account_holder_name') }}" value="{{ $bankDetail->account_holder_name}}" >
        <div v-if="errors.has('account_holder_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('account_holder_name') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('bank_name'), 'has-success': fields.bank_name && fields.bank_name.valid }">
    <label for="bank_name" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.bank-detail.columns.bank_name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.bank_name" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('bank_name'), 'form-control-success': fields.bank_name && fields.bank_name.valid}" id="bank_name" name="bank_name" placeholder="{{ trans('admin.bank-detail.columns.bank_name') }}">
        <div v-if="errors.has('bank_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('bank_name') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('bank_location'), 'has-success': fields.bank_location && fields.bank_location.valid }">
    <label for="bank_location" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.bank-detail.columns.bank_location') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.bank_location" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('bank_location'), 'form-control-success': fields.bank_location && fields.bank_location.valid}" id="bank_location" name="bank_location" placeholder="{{ trans('admin.bank-detail.columns.bank_location') }}">
        <div v-if="errors.has('bank_location')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('bank_location') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('bank_code'), 'has-success': fields.bank_code && fields.bank_code.valid }">
    <label for="bank_code" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.bank-detail.columns.bank_code') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.bank_code" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('bank_code'), 'form-control-success': fields.bank_code && fields.bank_code.valid}" id="bank_code" name="bank_code" placeholder="{{ trans('admin.bank-detail.columns.bank_code') }}">
        <div v-if="errors.has('bank_code')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('bank_code') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('bank_account_number'), 'has-success': fields.bank_account_number && fields.bank_account_number.valid }">
    <label for="bank_account_number" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.bank-detail.columns.bank_account_number') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.bank_account_number" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('bank_account_number'), 'form-control-success': fields.bank_account_number && fields.bank_account_number.valid}" id="bank_account_number" name="bank_account_number" placeholder="{{ trans('admin.bank-detail.columns.bank_account_number') }}">
        <div v-if="errors.has('bank_account_number')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('bank_account_number') }}</div>
    </div>
</div>


