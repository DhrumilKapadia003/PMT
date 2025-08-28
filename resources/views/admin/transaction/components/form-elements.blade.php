<div class="form-group row align-items-center" :class="{'has-danger': errors.has('transaction_token'), 'has-success': fields.transaction_token && fields.transaction_token.valid }">
    <label for="transaction_token" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.transaction.columns.transaction_token') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.transaction_token" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('transaction_token'), 'form-control-success': fields.transaction_token && fields.transaction_token.valid}" id="transaction_token" name="transaction_token" placeholder="{{ trans('admin.transaction.columns.transaction_token') }}">
        <div v-if="errors.has('transaction_token')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('transaction_token') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('customer_id'), 'has-success': fields.customer_id && fields.customer_id.valid }">
    <label for="customer_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.transaction.columns.customer_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.customer_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('customer_id'), 'form-control-success': fields.customer_id && fields.customer_id.valid}" id="customer_id" name="customer_id" placeholder="{{ trans('admin.transaction.columns.customer_id') }}">
        <div v-if="errors.has('customer_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('customer_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('driver_id'), 'has-success': fields.driver_id && fields.driver_id.valid }">
    <label for="driver_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.transaction.columns.driver_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.driver_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('driver_id'), 'form-control-success': fields.driver_id && fields.driver_id.valid}" id="driver_id" name="driver_id" placeholder="{{ trans('admin.transaction.columns.driver_id') }}">
        <div v-if="errors.has('driver_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('driver_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('transaction_type'), 'has-success': fields.transaction_type && fields.transaction_type.valid }">
    <label for="transaction_type" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.transaction.columns.transaction_type') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.transaction_type" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('transaction_type'), 'form-control-success': fields.transaction_type && fields.transaction_type.valid}" id="transaction_type" name="transaction_type" placeholder="{{ trans('admin.transaction.columns.transaction_type') }}">
        <div v-if="errors.has('transaction_type')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('transaction_type') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('transaction_date'), 'has-success': fields.transaction_date && fields.transaction_date.valid }">
    <label for="transaction_date" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.transaction.columns.transaction_date') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.transaction_date" :config="datetimePickerConfig" v-validate="'date_format:yyyy-MM-dd HH:mm:ss'" class="flatpickr" :class="{'form-control-danger': errors.has('transaction_date'), 'form-control-success': fields.transaction_date && fields.transaction_date.valid}" id="transaction_date" name="transaction_date" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_date_and_time') }}"></datetime>
        </div>
        <div v-if="errors.has('transaction_date')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('transaction_date') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('transaction_amount'), 'has-success': fields.transaction_amount && fields.transaction_amount.valid }">
    <label for="transaction_amount" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.transaction.columns.transaction_amount') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.transaction_amount" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('transaction_amount'), 'form-control-success': fields.transaction_amount && fields.transaction_amount.valid}" id="transaction_amount" name="transaction_amount" placeholder="{{ trans('admin.transaction.columns.transaction_amount') }}">
        <div v-if="errors.has('transaction_amount')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('transaction_amount') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('transaction_mode'), 'has-success': fields.transaction_mode && fields.transaction_mode.valid }">
    <label for="transaction_mode" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.transaction.columns.transaction_mode') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.transaction_mode" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('transaction_mode'), 'form-control-success': fields.transaction_mode && fields.transaction_mode.valid}" id="transaction_mode" name="transaction_mode" placeholder="{{ trans('admin.transaction.columns.transaction_mode') }}">
        <div v-if="errors.has('transaction_mode')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('transaction_mode') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('card_number'), 'has-success': fields.card_number && fields.card_number.valid }">
    <label for="card_number" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.transaction.columns.card_number') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.card_number" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('card_number'), 'form-control-success': fields.card_number && fields.card_number.valid}" id="card_number" name="card_number" placeholder="{{ trans('admin.transaction.columns.card_number') }}">
        <div v-if="errors.has('card_number')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('card_number') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('transaction_notes'), 'has-success': fields.transaction_notes && fields.transaction_notes.valid }">
    <label for="transaction_notes" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.transaction.columns.transaction_notes') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div>
            <textarea class="form-control" v-model="form.transaction_notes" v-validate="''" id="transaction_notes" name="transaction_notes"></textarea>
        </div>
        <div v-if="errors.has('transaction_notes')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('transaction_notes') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('transaction_notes_ar'), 'has-success': fields.transaction_notes_ar && fields.transaction_notes_ar.valid }">
    <label for="transaction_notes_ar" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.transaction.columns.transaction_notes_ar') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div>
            <textarea class="form-control" v-model="form.transaction_notes_ar" v-validate="''" id="transaction_notes_ar" name="transaction_notes_ar"></textarea>
        </div>
        <div v-if="errors.has('transaction_notes_ar')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('transaction_notes_ar') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('strip_response'), 'has-success': fields.strip_response && fields.strip_response.valid }">
    <label for="strip_response" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.transaction.columns.strip_response') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div>
            <textarea class="form-control" v-model="form.strip_response" v-validate="'required'" id="strip_response" name="strip_response"></textarea>
        </div>
        <div v-if="errors.has('strip_response')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('strip_response') }}</div>
    </div>
</div>

<div class="form-check row" :class="{'has-danger': errors.has('transaction_status'), 'has-success': fields.transaction_status && fields.transaction_status.valid }">
    <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">
        <input class="form-check-input" id="transaction_status" type="checkbox" v-model="form.transaction_status" v-validate="''" data-vv-name="transaction_status"  name="transaction_status_fake_element">
        <label class="form-check-label" for="transaction_status">
            {{ trans('admin.transaction.columns.transaction_status') }}
        </label>
        <input type="hidden" name="transaction_status" :value="form.transaction_status">
        <div v-if="errors.has('transaction_status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('transaction_status') }}</div>
    </div>
</div>


