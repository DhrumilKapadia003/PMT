
{{--
<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('vendor_id'), 'has-success': fields.vendor_id && fields.vendor_id.valid }">
    <label for="vendor_id" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.company.columns.vendor_id') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select v-model="form.vendor_id" v-validate="'required'" @input="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('vendor_id'),
                'form-control-success': fields.vendor_id && fields
                    .vendor_id.valid
            }"
            id="vendor_id" name="vendor_id">
            <option value="" disabled>Select Vendor</option>
            <option v-for="vendor in vendors" :key="vendor.id" :value="vendor.id">@{{ vendor.name }}
            </option>
        </select>
        <div v-if="errors.has('vendor_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('vendor_id') }}</div>
    </div>
</div> --}}

{{--  <div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('provider_id'), 'has-success': fields.provider_id && fields.provider_id.valid }">
    <label for="provider_id" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.company.columns.provider_id') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select v-model="form.provider_id" v-validate="'integer'" @input="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('provider_id'),
                'form-control-success': fields.provider_id && fields
                    .provider_id.valid
            }"
            id="provider_id" name="provider_id">
            <option value="" disabled>Select Provider</option>
            <option v-for="provider in providers" :key="provider.id" :value="provider.id">
                @{{ provider.name }}
            </option>
        </select>
        <div v-if="errors.has('provider_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('provider_id') }}
        </div>
    </div>
</div>  --}}

<div class="form-group row align-items-center"
    :class="{
        'has-danger': errors.has('address_for_the_business'),
        'has-success': fields.address_for_the_business && fields
            .address_for_the_business.valid
    }">
    <label for="address_for_the_business" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.company.columns.address_for_the_business') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.address_for_the_business" v-validate="''" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('address_for_the_business'),
                'form-control-success': fields
                    .address_for_the_business && fields.address_for_the_business.valid
            }"
            id="address_for_the_business" name="address_for_the_business"
            placeholder="{{ trans('admin.company.columns.address_for_the_business') }}">
        <div v-if="errors.has('address_for_the_business')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('address_for_the_business') }}</div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('address_line_2'), 'has-success': fields.address_line_2 && fields.address_line_2.valid }">
    <label for="address_line_2" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.company.columns.address_line_2') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.address_line_2" v-validate="''" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('address_line_2'),
                'form-control-success': fields.address_line_2 &&
                    fields.address_line_2.valid
            }"
            id="address_line_2" name="address_line_2" placeholder="{{ trans('admin.company.columns.address_line_2') }}">
        <div v-if="errors.has('address_line_2')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('address_line_2') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('phone_number'), 'has-success': fields.phone_number && fields.phone_number.valid }">
    <label for="phone_number" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.company.columns.phone_number') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.phone_number" v-validate="''" @input="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('phone_number'),
                'form-control-success': fields.phone_number && fields
                    .phone_number.valid
            }"
            id="phone_number" name="phone_number" placeholder="{{ trans('admin.company.columns.phone_number') }}">
        <div v-if="errors.has('phone_number')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('phone_number') }}
        </div>
    </div>
</div>

{{-- <div class="form-group row align-items-center"
    :class="{
        'has-danger': errors.has('vendor_account_manager'),
        'has-success': fields.vendor_account_manager && fields
            .vendor_account_manager.valid
    }">
    <label for="vendor_account_manager" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.company.columns.vendor_account_manager') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.vendor_account_manager" v-validate="''" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('vendor_account_manager'),
                'form-control-success': fields
                    .vendor_account_manager && fields.vendor_account_manager.valid
            }"
            id="vendor_account_manager" name="vendor_account_manager"
            placeholder="{{ trans('admin.company.columns.vendor_account_manager') }}">
        <div v-if="errors.has('vendor_account_manager')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('vendor_account_manager') }}</div>
    </div>
</div> --}}

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('email_address'), 'has-success': fields.email_address && fields.email_address.valid }">
    <label for="email_address" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.company.columns.email_address') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.email_address" v-validate="''" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('email_address'),
                'form-control-success': fields.email_address && fields
                    .email_address.valid
            }"
            id="email_address" name="email_address" placeholder="{{ trans('admin.company.columns.email_address') }}">
        <div v-if="errors.has('email_address')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('email_address') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('fax_number'), 'has-success': fields.fax_number && fields.fax_number.valid }">
    <label for="fax_number" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.company.columns.fax_number') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.fax_number" v-validate="''" @input="validate($event)" class="form-control"
            :class="{
                'form-control-danger': errors.has('fax_number'),
                'form-control-success': fields.fax_number && fields
                    .fax_number.valid
            }"
            id="fax_number" name="fax_number" placeholder="{{ trans('admin.company.columns.fax_number') }}">
        <div v-if="errors.has('fax_number')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('fax_number') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{
        'has-danger': errors.has('state_of_operation'),
        'has-success': fields.state_of_operation && fields
            .state_of_operation.valid
    }">
    <label for="state_of_operation" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.company.columns.state_of_operation') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.state_of_operation" v-validate="''" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('state_of_operation'),
                'form-control-success': fields
                    .state_of_operation && fields.state_of_operation.valid
            }"
            id="state_of_operation" name="state_of_operation"
            placeholder="{{ trans('admin.company.columns.state_of_operation') }}">
        <div v-if="errors.has('state_of_operation')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('state_of_operation') }}</div>
    </div>
</div>

<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
    <label for="status" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.company.columns.status') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div class="form-check form-check-inline align-items-center">
            <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status"
                name="status" id="statusActive" value="1">
            <label class="form-check-label" for="statusActive">Active</label>
        </div>
        <div class="form-check form-check-inline align-items-center">
            <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status"
                name="status" id="statusInactive" value="0">
            <label class="form-check-label" for="statusInactive">In-active</label>
        </div>
        <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('status') }}
        </div>
    </div>
</div>
