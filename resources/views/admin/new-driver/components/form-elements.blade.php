<div class="row form-inline" style="padding-bottom: 10px;" v-cloak>
    <div :class="{'col-xl-10 col-md-11 text-right': !isFormLocalized, 'col text-center': isFormLocalized, 'hidden': onSmallScreen }">
        <small>{{ trans('brackets/admin-ui::admin.forms.currently_editing_translation') }}<span v-if="!isFormLocalized && otherLocales.length > 1"> {{ trans('brackets/admin-ui::admin.forms.more_can_be_managed') }}</span><span v-if="!isFormLocalized"> | <a href="#" @click.prevent="showLocalization">{{ trans('brackets/admin-ui::admin.forms.manage_translations') }}</a></span></small>
        <i class="localization-error" v-if="!isFormLocalized && showLocalizedValidationError"></i>
    </div>

    <div class="col text-center" :class="{'language-mobile': onSmallScreen, 'has-error': !isFormLocalized && showLocalizedValidationError}" v-if="isFormLocalized || onSmallScreen" v-cloak>
        <small>{{ trans('brackets/admin-ui::admin.forms.choose_translation_to_edit') }}
            <select class="form-control" v-model="currentLocale">
                <option :value="defaultLocale" v-if="onSmallScreen">@{{defaultLocale.toUpperCase()}}</option>
                <option v-for="locale in otherLocales" :value="locale">@{{locale.toUpperCase()}}</option>
            </select>
            <i class="localization-error" v-if="isFormLocalized && showLocalizedValidationError"></i>
            <span>|</span>
            <a href="#" @click.prevent="hideLocalization">{{ trans('brackets/admin-ui::admin.forms.hide') }}</a>
        </small>
    </div>
</div>

<div class="row">
    @foreach($locales as $locale)
        <div class="col-md" v-show="shouldShowLangGroup('{{ $locale }}')" v-cloak>
            <div class="form-group row align-items-center" :class="{'has-danger': errors.has('service_ids_{{ $locale }}'), 'has-success': fields.service_ids_{{ $locale }} && fields.service_ids_{{ $locale }}.valid }">
                <label for="service_ids_{{ $locale }}" class="col-md-2 col-form-label text-md-right">{{ trans('admin.new-driver.columns.service_ids') }}</label>
                <div class="col-md-9" :class="{'col-xl-8': !isFormLocalized }">
                    <input type="text" v-model="form.service_ids.{{ $locale }}" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('service_ids_{{ $locale }}'), 'form-control-success': fields.service_ids_{{ $locale }} && fields.service_ids_{{ $locale }}.valid }" id="service_ids_{{ $locale }}" name="service_ids_{{ $locale }}" placeholder="{{ trans('admin.new-driver.columns.service_ids') }}">
                    <div v-if="errors.has('service_ids_{{ $locale }}')" class="form-control-feedback form-text" v-cloak>{{'{{'}} errors.first('service_ids_{{ $locale }}') }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row">
    @foreach($locales as $locale)
        <div class="col-md" v-show="shouldShowLangGroup('{{ $locale }}')" v-cloak>
            <div class="form-group row align-items-center" :class="{'has-danger': errors.has('availble_slots_{{ $locale }}'), 'has-success': fields.availble_slots_{{ $locale }} && fields.availble_slots_{{ $locale }}.valid }">
                <label for="availble_slots_{{ $locale }}" class="col-md-2 col-form-label text-md-right">{{ trans('admin.new-driver.columns.availble_slots') }}</label>
                <div class="col-md-9" :class="{'col-xl-8': !isFormLocalized }">
                    <input type="text" v-model="form.availble_slots.{{ $locale }}" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('availble_slots_{{ $locale }}'), 'form-control-success': fields.availble_slots_{{ $locale }} && fields.availble_slots_{{ $locale }}.valid }" id="availble_slots_{{ $locale }}" name="availble_slots_{{ $locale }}" placeholder="{{ trans('admin.new-driver.columns.availble_slots') }}">
                    <div v-if="errors.has('availble_slots_{{ $locale }}')" class="form-control-feedback form-text" v-cloak>{{'{{'}} errors.first('availble_slots_{{ $locale }}') }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row">
    @foreach($locales as $locale)
        <div class="col-md" v-show="shouldShowLangGroup('{{ $locale }}')" v-cloak>
            <div class="form-group row align-items-center" :class="{'has-danger': errors.has('special_assistant_ids_{{ $locale }}'), 'has-success': fields.special_assistant_ids_{{ $locale }} && fields.special_assistant_ids_{{ $locale }}.valid }">
                <label for="special_assistant_ids_{{ $locale }}" class="col-md-2 col-form-label text-md-right">{{ trans('admin.new-driver.columns.special_assistant_ids') }}</label>
                <div class="col-md-9" :class="{'col-xl-8': !isFormLocalized }">
                    <input type="text" v-model="form.special_assistant_ids.{{ $locale }}" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('special_assistant_ids_{{ $locale }}'), 'form-control-success': fields.special_assistant_ids_{{ $locale }} && fields.special_assistant_ids_{{ $locale }}.valid }" id="special_assistant_ids_{{ $locale }}" name="special_assistant_ids_{{ $locale }}" placeholder="{{ trans('admin.new-driver.columns.special_assistant_ids') }}">
                    <div v-if="errors.has('special_assistant_ids_{{ $locale }}')" class="form-control-feedback form-text" v-cloak>{{'{{'}} errors.first('special_assistant_ids_{{ $locale }}') }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('employee_type'), 'has-success': fields.employee_type && fields.employee_type.valid }">
    <label for="employee_type" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.employee_type') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.employee_type" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('employee_type'), 'form-control-success': fields.employee_type && fields.employee_type.valid}" id="employee_type" name="employee_type" placeholder="{{ trans('admin.new-driver.columns.employee_type') }}">
        <div v-if="errors.has('employee_type')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('employee_type') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('first_name'), 'has-success': fields.first_name && fields.first_name.valid }">
    <label for="first_name" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.first_name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.first_name" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('first_name'), 'form-control-success': fields.first_name && fields.first_name.valid}" id="first_name" name="first_name" placeholder="{{ trans('admin.new-driver.columns.first_name') }}">
        <div v-if="errors.has('first_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('first_name') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('last_name'), 'has-success': fields.last_name && fields.last_name.valid }">
    <label for="last_name" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.last_name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.last_name" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('last_name'), 'form-control-success': fields.last_name && fields.last_name.valid}" id="last_name" name="last_name" placeholder="{{ trans('admin.new-driver.columns.last_name') }}">
        <div v-if="errors.has('last_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('last_name') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('middle_name'), 'has-success': fields.middle_name && fields.middle_name.valid }">
    <label for="middle_name" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.middle_name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.middle_name" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('middle_name'), 'form-control-success': fields.middle_name && fields.middle_name.valid}" id="middle_name" name="middle_name" placeholder="{{ trans('admin.new-driver.columns.middle_name') }}">
        <div v-if="errors.has('middle_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('middle_name') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('password'), 'has-success': fields.password && fields.password.valid }">
    <label for="password" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.password') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="password" v-model="form.password" v-validate="'min:7'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('password'), 'form-control-success': fields.password && fields.password.valid}" id="password" name="password" placeholder="{{ trans('admin.new-driver.columns.password') }}" ref="password">
        <div v-if="errors.has('password')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('password') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('password_confirmation'), 'has-success': fields.password_confirmation && fields.password_confirmation.valid }">
    <label for="password_confirmation" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.password_repeat') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="password" v-model="form.password_confirmation" v-validate="'confirmed:password|min:7'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('password_confirmation'), 'form-control-success': fields.password_confirmation && fields.password_confirmation.valid}" id="password_confirmation" name="password_confirmation" placeholder="{{ trans('admin.new-driver.columns.password') }}" data-vv-as="password">
        <div v-if="errors.has('password_confirmation')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('password_confirmation') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('business_name'), 'has-success': fields.business_name && fields.business_name.valid }">
    <label for="business_name" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.business_name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.business_name" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('business_name'), 'form-control-success': fields.business_name && fields.business_name.valid}" id="business_name" name="business_name" placeholder="{{ trans('admin.new-driver.columns.business_name') }}">
        <div v-if="errors.has('business_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('business_name') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('business_address'), 'has-success': fields.business_address && fields.business_address.valid }">
    <label for="business_address" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.business_address') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div>
            <textarea class="form-control" v-model="form.business_address" v-validate="''" id="business_address" name="business_address"></textarea>
        </div>
        <div v-if="errors.has('business_address')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('business_address') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('main_line_phone'), 'has-success': fields.main_line_phone && fields.main_line_phone.valid }">
    <label for="main_line_phone" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.main_line_phone') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.main_line_phone" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('main_line_phone'), 'form-control-success': fields.main_line_phone && fields.main_line_phone.valid}" id="main_line_phone" name="main_line_phone" placeholder="{{ trans('admin.new-driver.columns.main_line_phone') }}">
        <div v-if="errors.has('main_line_phone')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('main_line_phone') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('business_tdlr'), 'has-success': fields.business_tdlr && fields.business_tdlr.valid }">
    <label for="business_tdlr" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.business_tdlr') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.business_tdlr" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('business_tdlr'), 'form-control-success': fields.business_tdlr && fields.business_tdlr.valid}" id="business_tdlr" name="business_tdlr" placeholder="{{ trans('admin.new-driver.columns.business_tdlr') }}">
        <div v-if="errors.has('business_tdlr')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('business_tdlr') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('business_ein'), 'has-success': fields.business_ein && fields.business_ein.valid }">
    <label for="business_ein" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.business_ein') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.business_ein" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('business_ein'), 'form-control-success': fields.business_ein && fields.business_ein.valid}" id="business_ein" name="business_ein" placeholder="{{ trans('admin.new-driver.columns.business_ein') }}">
        <div v-if="errors.has('business_ein')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('business_ein') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('agent_contact_info'), 'has-success': fields.agent_contact_info && fields.agent_contact_info.valid }">
    <label for="agent_contact_info" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.agent_contact_info') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div>
            <textarea class="form-control" v-model="form.agent_contact_info" v-validate="''" id="agent_contact_info" name="agent_contact_info"></textarea>
        </div>
        <div v-if="errors.has('agent_contact_info')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('agent_contact_info') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('hear_about_tug'), 'has-success': fields.hear_about_tug && fields.hear_about_tug.valid }">
    <label for="hear_about_tug" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.hear_about_tug') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.hear_about_tug" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('hear_about_tug'), 'form-control-success': fields.hear_about_tug && fields.hear_about_tug.valid}" id="hear_about_tug" name="hear_about_tug" placeholder="{{ trans('admin.new-driver.columns.hear_about_tug') }}">
        <div v-if="errors.has('hear_about_tug')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('hear_about_tug') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('request_territory'), 'has-success': fields.request_territory && fields.request_territory.valid }">
    <label for="request_territory" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.request_territory') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.request_territory" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('request_territory'), 'form-control-success': fields.request_territory && fields.request_territory.valid}" id="request_territory" name="request_territory" placeholder="{{ trans('admin.new-driver.columns.request_territory') }}">
        <div v-if="errors.has('request_territory')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('request_territory') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('dispatch_system'), 'has-success': fields.dispatch_system && fields.dispatch_system.valid }">
    <label for="dispatch_system" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.dispatch_system') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.dispatch_system" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('dispatch_system'), 'form-control-success': fields.dispatch_system && fields.dispatch_system.valid}" id="dispatch_system" name="dispatch_system" placeholder="{{ trans('admin.new-driver.columns.dispatch_system') }}">
        <div v-if="errors.has('dispatch_system')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('dispatch_system') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('year_business'), 'has-success': fields.year_business && fields.year_business.valid }">
    <label for="year_business" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.year_business') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.year_business" :config="datePickerConfig" v-validate="'date_format:yyyy-MM-dd HH:mm:ss'" class="flatpickr" :class="{'form-control-danger': errors.has('year_business'), 'form-control-success': fields.year_business && fields.year_business.valid}" id="year_business" name="year_business" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_date') }}"></datetime>
        </div>
        <div v-if="errors.has('year_business')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('year_business') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('electronic_signature'), 'has-success': fields.electronic_signature && fields.electronic_signature.valid }">
    <label for="electronic_signature" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.electronic_signature') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div>
            <textarea class="form-control" v-model="form.electronic_signature" v-validate="''" id="electronic_signature" name="electronic_signature"></textarea>
        </div>
        <div v-if="errors.has('electronic_signature')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('electronic_signature') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('social_id'), 'has-success': fields.social_id && fields.social_id.valid }">
    <label for="social_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.social_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.social_id" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('social_id'), 'form-control-success': fields.social_id && fields.social_id.valid}" id="social_id" name="social_id" placeholder="{{ trans('admin.new-driver.columns.social_id') }}">
        <div v-if="errors.has('social_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('social_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('social_type'), 'has-success': fields.social_type && fields.social_type.valid }">
    <label for="social_type" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.social_type') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.social_type" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('social_type'), 'form-control-success': fields.social_type && fields.social_type.valid}" id="social_type" name="social_type" placeholder="{{ trans('admin.new-driver.columns.social_type') }}">
        <div v-if="errors.has('social_type')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('social_type') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('email'), 'has-success': fields.email && fields.email.valid }">
    <label for="email" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.email') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.email" v-validate="'email'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('email'), 'form-control-success': fields.email && fields.email.valid}" id="email" name="email" placeholder="{{ trans('admin.new-driver.columns.email') }}">
        <div v-if="errors.has('email')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('email') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('country_code'), 'has-success': fields.country_code && fields.country_code.valid }">
    <label for="country_code" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.country_code') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.country_code" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('country_code'), 'form-control-success': fields.country_code && fields.country_code.valid}" id="country_code" name="country_code" placeholder="{{ trans('admin.new-driver.columns.country_code') }}">
        <div v-if="errors.has('country_code')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('country_code') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('phone_number'), 'has-success': fields.phone_number && fields.phone_number.valid }">
    <label for="phone_number" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.phone_number') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.phone_number" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('phone_number'), 'form-control-success': fields.phone_number && fields.phone_number.valid}" id="phone_number" name="phone_number" placeholder="{{ trans('admin.new-driver.columns.phone_number') }}">
        <div v-if="errors.has('phone_number')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('phone_number') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('birth_date'), 'has-success': fields.birth_date && fields.birth_date.valid }">
    <label for="birth_date" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.birth_date') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.birth_date" :config="datePickerConfig" v-validate="'date_format:yyyy-MM-dd HH:mm:ss'" class="flatpickr" :class="{'form-control-danger': errors.has('birth_date'), 'form-control-success': fields.birth_date && fields.birth_date.valid}" id="birth_date" name="birth_date" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_date') }}"></datetime>
        </div>
        <div v-if="errors.has('birth_date')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('birth_date') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('gender'), 'has-success': fields.gender && fields.gender.valid }">
    <label for="gender" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.gender') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.gender" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('gender'), 'form-control-success': fields.gender && fields.gender.valid}" id="gender" name="gender" placeholder="{{ trans('admin.new-driver.columns.gender') }}">
        <div v-if="errors.has('gender')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('gender') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('driver_certificate'), 'has-success': fields.driver_certificate && fields.driver_certificate.valid }">
    <label for="driver_certificate" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.driver_certificate') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.driver_certificate" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('driver_certificate'), 'form-control-success': fields.driver_certificate && fields.driver_certificate.valid}" id="driver_certificate" name="driver_certificate" placeholder="{{ trans('admin.new-driver.columns.driver_certificate') }}">
        <div v-if="errors.has('driver_certificate')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('driver_certificate') }}</div>
    </div>
</div>

<div class="form-check row" :class="{'has-danger': errors.has('phone_verified'), 'has-success': fields.phone_verified && fields.phone_verified.valid }">
    <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">
        <input class="form-check-input" id="phone_verified" type="checkbox" v-model="form.phone_verified" v-validate="''" data-vv-name="phone_verified"  name="phone_verified_fake_element">
        <label class="form-check-label" for="phone_verified">
            {{ trans('admin.new-driver.columns.phone_verified') }}
        </label>
        <input type="hidden" name="phone_verified" :value="form.phone_verified">
        <div v-if="errors.has('phone_verified')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('phone_verified') }}</div>
    </div>
</div>

<div class="form-check row" :class="{'has-danger': errors.has('email_verified'), 'has-success': fields.email_verified && fields.email_verified.valid }">
    <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">
        <input class="form-check-input" id="email_verified" type="checkbox" v-model="form.email_verified" v-validate="''" data-vv-name="email_verified"  name="email_verified_fake_element">
        <label class="form-check-label" for="email_verified">
            {{ trans('admin.new-driver.columns.email_verified') }}
        </label>
        <input type="hidden" name="email_verified" :value="form.email_verified">
        <div v-if="errors.has('email_verified')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('email_verified') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('address'), 'has-success': fields.address && fields.address.valid }">
    <label for="address" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.address') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div>
            <textarea class="form-control" v-model="form.address" v-validate="''" id="address" name="address"></textarea>
        </div>
        <div v-if="errors.has('address')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('address') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('city'), 'has-success': fields.city && fields.city.valid }">
    <label for="city" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.city') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.city" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('city'), 'form-control-success': fields.city && fields.city.valid}" id="city" name="city" placeholder="{{ trans('admin.new-driver.columns.city') }}">
        <div v-if="errors.has('city')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('city') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('state_id'), 'has-success': fields.state_id && fields.state_id.valid }">
    <label for="state_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.state_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.state_id" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('state_id'), 'form-control-success': fields.state_id && fields.state_id.valid}" id="state_id" name="state_id" placeholder="{{ trans('admin.new-driver.columns.state_id') }}">
        <div v-if="errors.has('state_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('state_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('country_id'), 'has-success': fields.country_id && fields.country_id.valid }">
    <label for="country_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.country_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.country_id" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('country_id'), 'form-control-success': fields.country_id && fields.country_id.valid}" id="country_id" name="country_id" placeholder="{{ trans('admin.new-driver.columns.country_id') }}">
        <div v-if="errors.has('country_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('country_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('postal_code'), 'has-success': fields.postal_code && fields.postal_code.valid }">
    <label for="postal_code" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.postal_code') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.postal_code" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('postal_code'), 'form-control-success': fields.postal_code && fields.postal_code.valid}" id="postal_code" name="postal_code" placeholder="{{ trans('admin.new-driver.columns.postal_code') }}">
        <div v-if="errors.has('postal_code')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('postal_code') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('device_type'), 'has-success': fields.device_type && fields.device_type.valid }">
    <label for="device_type" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.device_type') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.device_type" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('device_type'), 'form-control-success': fields.device_type && fields.device_type.valid}" id="device_type" name="device_type" placeholder="{{ trans('admin.new-driver.columns.device_type') }}">
        <div v-if="errors.has('device_type')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('device_type') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('device_token'), 'has-success': fields.device_token && fields.device_token.valid }">
    <label for="device_token" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.device_token') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div>
            <textarea class="form-control" v-model="form.device_token" v-validate="''" id="device_token" name="device_token"></textarea>
        </div>
        <div v-if="errors.has('device_token')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('device_token') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('login_token'), 'has-success': fields.login_token && fields.login_token.valid }">
    <label for="login_token" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.login_token') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div>
            <textarea class="form-control" v-model="form.login_token" v-validate="''" id="login_token" name="login_token"></textarea>
        </div>
        <div v-if="errors.has('login_token')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('login_token') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('reset_pass_token'), 'has-success': fields.reset_pass_token && fields.reset_pass_token.valid }">
    <label for="reset_pass_token" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.reset_pass_token') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div>
            <textarea class="form-control" v-model="form.reset_pass_token" v-validate="''" id="reset_pass_token" name="reset_pass_token"></textarea>
        </div>
        <div v-if="errors.has('reset_pass_token')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('reset_pass_token') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('language'), 'has-success': fields.language && fields.language.valid }">
    <label for="language" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.language') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.language" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('language'), 'form-control-success': fields.language && fields.language.valid}" id="language" name="language" placeholder="{{ trans('admin.new-driver.columns.language') }}">
        <div v-if="errors.has('language')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('language') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('service_description'), 'has-success': fields.service_description && fields.service_description.valid }">
    <label for="service_description" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.service_description') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div>
            <textarea class="form-control" v-model="form.service_description" v-validate="''" id="service_description" name="service_description"></textarea>
        </div>
        <div v-if="errors.has('service_description')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('service_description') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('currency'), 'has-success': fields.currency && fields.currency.valid }">
    <label for="currency" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.currency') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.currency" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('currency'), 'form-control-success': fields.currency && fields.currency.valid}" id="currency" name="currency" placeholder="{{ trans('admin.new-driver.columns.currency') }}">
        <div v-if="errors.has('currency')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('currency') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('wallet_balance'), 'has-success': fields.wallet_balance && fields.wallet_balance.valid }">
    <label for="wallet_balance" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.wallet_balance') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.wallet_balance" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('wallet_balance'), 'form-control-success': fields.wallet_balance && fields.wallet_balance.valid}" id="wallet_balance" name="wallet_balance" placeholder="{{ trans('admin.new-driver.columns.wallet_balance') }}">
        <div v-if="errors.has('wallet_balance')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('wallet_balance') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('last_seen'), 'has-success': fields.last_seen && fields.last_seen.valid }">
    <label for="last_seen" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.last_seen') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.last_seen" :config="datetimePickerConfig" v-validate="'date_format:yyyy-MM-dd HH:mm:ss'" class="flatpickr" :class="{'form-control-danger': errors.has('last_seen'), 'form-control-success': fields.last_seen && fields.last_seen.valid}" id="last_seen" name="last_seen" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_date_and_time') }}"></datetime>
        </div>
        <div v-if="errors.has('last_seen')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('last_seen') }}</div>
    </div>
</div>

<div class="form-check row" :class="{'has-danger': errors.has('login_status'), 'has-success': fields.login_status && fields.login_status.valid }">
    <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">
        <input class="form-check-input" id="login_status" type="checkbox" v-model="form.login_status" v-validate="''" data-vv-name="login_status"  name="login_status_fake_element">
        <label class="form-check-label" for="login_status">
            {{ trans('admin.new-driver.columns.login_status') }}
        </label>
        <input type="hidden" name="login_status" :value="form.login_status">
        <div v-if="errors.has('login_status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('login_status') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('payment_email'), 'has-success': fields.payment_email && fields.payment_email.valid }">
    <label for="payment_email" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.payment_email') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.payment_email" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('payment_email'), 'form-control-success': fields.payment_email && fields.payment_email.valid}" id="payment_email" name="payment_email" placeholder="{{ trans('admin.new-driver.columns.payment_email') }}">
        <div v-if="errors.has('payment_email')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('payment_email') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('account_holder_name'), 'has-success': fields.account_holder_name && fields.account_holder_name.valid }">
    <label for="account_holder_name" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.account_holder_name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.account_holder_name" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('account_holder_name'), 'form-control-success': fields.account_holder_name && fields.account_holder_name.valid}" id="account_holder_name" name="account_holder_name" placeholder="{{ trans('admin.new-driver.columns.account_holder_name') }}">
        <div v-if="errors.has('account_holder_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('account_holder_name') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('bank_name'), 'has-success': fields.bank_name && fields.bank_name.valid }">
    <label for="bank_name" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.bank_name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.bank_name" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('bank_name'), 'form-control-success': fields.bank_name && fields.bank_name.valid}" id="bank_name" name="bank_name" placeholder="{{ trans('admin.new-driver.columns.bank_name') }}">
        <div v-if="errors.has('bank_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('bank_name') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('bank_location'), 'has-success': fields.bank_location && fields.bank_location.valid }">
    <label for="bank_location" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.bank_location') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.bank_location" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('bank_location'), 'form-control-success': fields.bank_location && fields.bank_location.valid}" id="bank_location" name="bank_location" placeholder="{{ trans('admin.new-driver.columns.bank_location') }}">
        <div v-if="errors.has('bank_location')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('bank_location') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('bank_code'), 'has-success': fields.bank_code && fields.bank_code.valid }">
    <label for="bank_code" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.bank_code') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.bank_code" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('bank_code'), 'form-control-success': fields.bank_code && fields.bank_code.valid}" id="bank_code" name="bank_code" placeholder="{{ trans('admin.new-driver.columns.bank_code') }}">
        <div v-if="errors.has('bank_code')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('bank_code') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('bank_account_number'), 'has-success': fields.bank_account_number && fields.bank_account_number.valid }">
    <label for="bank_account_number" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.bank_account_number') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.bank_account_number" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('bank_account_number'), 'form-control-success': fields.bank_account_number && fields.bank_account_number.valid}" id="bank_account_number" name="bank_account_number" placeholder="{{ trans('admin.new-driver.columns.bank_account_number') }}">
        <div v-if="errors.has('bank_account_number')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('bank_account_number') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('profile_description'), 'has-success': fields.profile_description && fields.profile_description.valid }">
    <label for="profile_description" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.profile_description') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div>
            <textarea class="form-control" v-model="form.profile_description" v-validate="''" id="profile_description" name="profile_description"></textarea>
        </div>
        <div v-if="errors.has('profile_description')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('profile_description') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
    <label for="status" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.status') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.status" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('status'), 'form-control-success': fields.status && fields.status.valid}" id="status" name="status" placeholder="{{ trans('admin.new-driver.columns.status') }}">
        <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}</div>
    </div>
</div>

<div class="form-check row" :class="{'has-danger': errors.has('check_all'), 'has-success': fields.check_all && fields.check_all.valid }">
    <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">
        <input class="form-check-input" id="check_all" type="checkbox" v-model="form.check_all" v-validate="''" data-vv-name="check_all"  name="check_all_fake_element">
        <label class="form-check-label" for="check_all">
            {{ trans('admin.new-driver.columns.check_all') }}
        </label>
        <input type="hidden" name="check_all" :value="form.check_all">
        <div v-if="errors.has('check_all')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('check_all') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('bank_state_id'), 'has-success': fields.bank_state_id && fields.bank_state_id.valid }">
    <label for="bank_state_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.bank_state_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.bank_state_id" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('bank_state_id'), 'form-control-success': fields.bank_state_id && fields.bank_state_id.valid}" id="bank_state_id" name="bank_state_id" placeholder="{{ trans('admin.new-driver.columns.bank_state_id') }}">
        <div v-if="errors.has('bank_state_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('bank_state_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('referral_code'), 'has-success': fields.referral_code && fields.referral_code.valid }">
    <label for="referral_code" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.referral_code') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.referral_code" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('referral_code'), 'form-control-success': fields.referral_code && fields.referral_code.valid}" id="referral_code" name="referral_code" placeholder="{{ trans('admin.new-driver.columns.referral_code') }}">
        <div v-if="errors.has('referral_code')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('referral_code') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('invite_code'), 'has-success': fields.invite_code && fields.invite_code.valid }">
    <label for="invite_code" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.invite_code') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.invite_code" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('invite_code'), 'form-control-success': fields.invite_code && fields.invite_code.valid}" id="invite_code" name="invite_code" placeholder="{{ trans('admin.new-driver.columns.invite_code') }}">
        <div v-if="errors.has('invite_code')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('invite_code') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('salt'), 'has-success': fields.salt && fields.salt.valid }">
    <label for="salt" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.salt') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.salt" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('salt'), 'form-control-success': fields.salt && fields.salt.valid}" id="salt" name="salt" placeholder="{{ trans('admin.new-driver.columns.salt') }}">
        <div v-if="errors.has('salt')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('salt') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('otp'), 'has-success': fields.otp && fields.otp.valid }">
    <label for="otp" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.otp') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.otp" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('otp'), 'form-control-success': fields.otp && fields.otp.valid}" id="otp" name="otp" placeholder="{{ trans('admin.new-driver.columns.otp') }}">
        <div v-if="errors.has('otp')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('otp') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('ssn'), 'has-success': fields.ssn && fields.ssn.valid }">
    <label for="ssn" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.ssn') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.ssn" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('ssn'), 'form-control-success': fields.ssn && fields.ssn.valid}" id="ssn" name="ssn" placeholder="{{ trans('admin.new-driver.columns.ssn') }}">
        <div v-if="errors.has('ssn')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('ssn') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('age'), 'has-success': fields.age && fields.age.valid }">
    <label for="age" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.age') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.age" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('age'), 'form-control-success': fields.age && fields.age.valid}" id="age" name="age" placeholder="{{ trans('admin.new-driver.columns.age') }}">
        <div v-if="errors.has('age')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('age') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('driver_pin'), 'has-success': fields.driver_pin && fields.driver_pin.valid }">
    <label for="driver_pin" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.driver_pin') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.driver_pin" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('driver_pin'), 'form-control-success': fields.driver_pin && fields.driver_pin.valid}" id="driver_pin" name="driver_pin" placeholder="{{ trans('admin.new-driver.columns.driver_pin') }}">
        <div v-if="errors.has('driver_pin')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('driver_pin') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('license_number'), 'has-success': fields.license_number && fields.license_number.valid }">
    <label for="license_number" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.license_number') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.license_number" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('license_number'), 'form-control-success': fields.license_number && fields.license_number.valid}" id="license_number" name="license_number" placeholder="{{ trans('admin.new-driver.columns.license_number') }}">
        <div v-if="errors.has('license_number')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('license_number') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('expiry_date'), 'has-success': fields.expiry_date && fields.expiry_date.valid }">
    <label for="expiry_date" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.expiry_date') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.expiry_date" :config="datePickerConfig" v-validate="'date_format:yyyy-MM-dd HH:mm:ss'" class="flatpickr" :class="{'form-control-danger': errors.has('expiry_date'), 'form-control-success': fields.expiry_date && fields.expiry_date.valid}" id="expiry_date" name="expiry_date" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_date') }}"></datetime>
        </div>
        <div v-if="errors.has('expiry_date')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('expiry_date') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('payroll_number'), 'has-success': fields.payroll_number && fields.payroll_number.valid }">
    <label for="payroll_number" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.payroll_number') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.payroll_number" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('payroll_number'), 'form-control-success': fields.payroll_number && fields.payroll_number.valid}" id="payroll_number" name="payroll_number" placeholder="{{ trans('admin.new-driver.columns.payroll_number') }}">
        <div v-if="errors.has('payroll_number')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('payroll_number') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('contract_start_date'), 'has-success': fields.contract_start_date && fields.contract_start_date.valid }">
    <label for="contract_start_date" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.contract_start_date') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.contract_start_date" :config="datePickerConfig" v-validate="'date_format:yyyy-MM-dd HH:mm:ss'" class="flatpickr" :class="{'form-control-danger': errors.has('contract_start_date'), 'form-control-success': fields.contract_start_date && fields.contract_start_date.valid}" id="contract_start_date" name="contract_start_date" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_date') }}"></datetime>
        </div>
        <div v-if="errors.has('contract_start_date')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('contract_start_date') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('contract_end_date'), 'has-success': fields.contract_end_date && fields.contract_end_date.valid }">
    <label for="contract_end_date" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.contract_end_date') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
        <div class="input-group input-group--custom">
            <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
            <datetime v-model="form.contract_end_date" :config="datePickerConfig" v-validate="'date_format:yyyy-MM-dd HH:mm:ss'" class="flatpickr" :class="{'form-control-danger': errors.has('contract_end_date'), 'form-control-success': fields.contract_end_date && fields.contract_end_date.valid}" id="contract_end_date" name="contract_end_date" placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_date') }}"></datetime>
        </div>
        <div v-if="errors.has('contract_end_date')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('contract_end_date') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('working_hours'), 'has-success': fields.working_hours && fields.working_hours.valid }">
    <label for="working_hours" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.working_hours') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.working_hours" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('working_hours'), 'form-control-success': fields.working_hours && fields.working_hours.valid}" id="working_hours" name="working_hours" placeholder="{{ trans('admin.new-driver.columns.working_hours') }}">
        <div v-if="errors.has('working_hours')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('working_hours') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('salary'), 'has-success': fields.salary && fields.salary.valid }">
    <label for="salary" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.salary') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.salary" v-validate="'decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('salary'), 'form-control-success': fields.salary && fields.salary.valid}" id="salary" name="salary" placeholder="{{ trans('admin.new-driver.columns.salary') }}">
        <div v-if="errors.has('salary')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('salary') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('service_id'), 'has-success': fields.service_id && fields.service_id.valid }">
    <label for="service_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.service_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.service_id" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('service_id'), 'form-control-success': fields.service_id && fields.service_id.valid}" id="service_id" name="service_id" placeholder="{{ trans('admin.new-driver.columns.service_id') }}">
        <div v-if="errors.has('service_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('service_id') }}</div>
    </div>
</div>

<div class="form-check row" :class="{'has-danger': errors.has('is_service_kids'), 'has-success': fields.is_service_kids && fields.is_service_kids.valid }">
    <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">
        <input class="form-check-input" id="is_service_kids" type="checkbox" v-model="form.is_service_kids" v-validate="''" data-vv-name="is_service_kids"  name="is_service_kids_fake_element">
        <label class="form-check-label" for="is_service_kids">
            {{ trans('admin.new-driver.columns.is_service_kids') }}
        </label>
        <input type="hidden" name="is_service_kids" :value="form.is_service_kids">
        <div v-if="errors.has('is_service_kids')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('is_service_kids') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('salary_type'), 'has-success': fields.salary_type && fields.salary_type.valid }">
    <label for="salary_type" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.salary_type') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.salary_type" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('salary_type'), 'form-control-success': fields.salary_type && fields.salary_type.valid}" id="salary_type" name="salary_type" placeholder="{{ trans('admin.new-driver.columns.salary_type') }}">
        <div v-if="errors.has('salary_type')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('salary_type') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('special_assistant_id'), 'has-success': fields.special_assistant_id && fields.special_assistant_id.valid }">
    <label for="special_assistant_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.special_assistant_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.special_assistant_id" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('special_assistant_id'), 'form-control-success': fields.special_assistant_id && fields.special_assistant_id.valid}" id="special_assistant_id" name="special_assistant_id" placeholder="{{ trans('admin.new-driver.columns.special_assistant_id') }}">
        <div v-if="errors.has('special_assistant_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('special_assistant_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('provider_id'), 'has-success': fields.provider_id && fields.provider_id.valid }">
    <label for="provider_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.provider_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.provider_id" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('provider_id'), 'form-control-success': fields.provider_id && fields.provider_id.valid}" id="provider_id" name="provider_id" placeholder="{{ trans('admin.new-driver.columns.provider_id') }}">
        <div v-if="errors.has('provider_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('provider_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('created_by'), 'has-success': fields.created_by && fields.created_by.valid }">
    <label for="created_by" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.created_by') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.created_by" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('created_by'), 'form-control-success': fields.created_by && fields.created_by.valid}" id="created_by" name="created_by" placeholder="{{ trans('admin.new-driver.columns.created_by') }}">
        <div v-if="errors.has('created_by')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('created_by') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('role_id'), 'has-success': fields.role_id && fields.role_id.valid }">
    <label for="role_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.role_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.role_id" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('role_id'), 'form-control-success': fields.role_id && fields.role_id.valid}" id="role_id" name="role_id" placeholder="{{ trans('admin.new-driver.columns.role_id') }}">
        <div v-if="errors.has('role_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('role_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('fcm_token'), 'has-success': fields.fcm_token && fields.fcm_token.valid }">
    <label for="fcm_token" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.fcm_token') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div>
            <textarea class="form-control" v-model="form.fcm_token" v-validate="''" id="fcm_token" name="fcm_token"></textarea>
        </div>
        <div v-if="errors.has('fcm_token')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('fcm_token') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('token'), 'has-success': fields.token && fields.token.valid }">
    <label for="token" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.token') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div>
            <textarea class="form-control" v-model="form.token" v-validate="''" id="token" name="token"></textarea>
        </div>
        <div v-if="errors.has('token')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('token') }}</div>
    </div>
</div>

<div class="form-check row" :class="{'has-danger': errors.has('is_driver_online'), 'has-success': fields.is_driver_online && fields.is_driver_online.valid }">
    <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">
        <input class="form-check-input" id="is_driver_online" type="checkbox" v-model="form.is_driver_online" v-validate="''" data-vv-name="is_driver_online"  name="is_driver_online_fake_element">
        <label class="form-check-label" for="is_driver_online">
            {{ trans('admin.new-driver.columns.is_driver_online') }}
        </label>
        <input type="hidden" name="is_driver_online" :value="form.is_driver_online">
        <div v-if="errors.has('is_driver_online')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('is_driver_online') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('latitude'), 'has-success': fields.latitude && fields.latitude.valid }">
    <label for="latitude" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.latitude') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.latitude" v-validate="'decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('latitude'), 'form-control-success': fields.latitude && fields.latitude.valid}" id="latitude" name="latitude" placeholder="{{ trans('admin.new-driver.columns.latitude') }}">
        <div v-if="errors.has('latitude')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('latitude') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('longitude'), 'has-success': fields.longitude && fields.longitude.valid }">
    <label for="longitude" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.longitude') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.longitude" v-validate="'decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('longitude'), 'form-control-success': fields.longitude && fields.longitude.valid}" id="longitude" name="longitude" placeholder="{{ trans('admin.new-driver.columns.longitude') }}">
        <div v-if="errors.has('longitude')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('longitude') }}</div>
    </div>
</div>

<div class="form-check row" :class="{'has-danger': errors.has('is_on_special_assistance'), 'has-success': fields.is_on_special_assistance && fields.is_on_special_assistance.valid }">
    <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">
        <input class="form-check-input" id="is_on_special_assistance" type="checkbox" v-model="form.is_on_special_assistance" v-validate="''" data-vv-name="is_on_special_assistance"  name="is_on_special_assistance_fake_element">
        <label class="form-check-label" for="is_on_special_assistance">
            {{ trans('admin.new-driver.columns.is_on_special_assistance') }}
        </label>
        <input type="hidden" name="is_on_special_assistance" :value="form.is_on_special_assistance">
        <div v-if="errors.has('is_on_special_assistance')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('is_on_special_assistance') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('is_created_from'), 'has-success': fields.is_created_from && fields.is_created_from.valid }">
    <label for="is_created_from" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.is_created_from') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.is_created_from" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('is_created_from'), 'form-control-success': fields.is_created_from && fields.is_created_from.valid}" id="is_created_from" name="is_created_from" placeholder="{{ trans('admin.new-driver.columns.is_created_from') }}">
        <div v-if="errors.has('is_created_from')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('is_created_from') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('geo_location_id'), 'has-success': fields.geo_location_id && fields.geo_location_id.valid }">
    <label for="geo_location_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.geo_location_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.geo_location_id" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('geo_location_id'), 'form-control-success': fields.geo_location_id && fields.geo_location_id.valid}" id="geo_location_id" name="geo_location_id" placeholder="{{ trans('admin.new-driver.columns.geo_location_id') }}">
        <div v-if="errors.has('geo_location_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('geo_location_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('assistant_pin'), 'has-success': fields.assistant_pin && fields.assistant_pin.valid }">
    <label for="assistant_pin" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.new-driver.columns.assistant_pin') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.assistant_pin" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('assistant_pin'), 'form-control-success': fields.assistant_pin && fields.assistant_pin.valid}" id="assistant_pin" name="assistant_pin" placeholder="{{ trans('admin.new-driver.columns.assistant_pin') }}">
        <div v-if="errors.has('assistant_pin')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('assistant_pin') }}</div>
    </div>
</div>

<div class="form-check row" :class="{'has-danger': errors.has('is_job_applicant'), 'has-success': fields.is_job_applicant && fields.is_job_applicant.valid }">
    <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">
        <input class="form-check-input" id="is_job_applicant" type="checkbox" v-model="form.is_job_applicant" v-validate="''" data-vv-name="is_job_applicant"  name="is_job_applicant_fake_element">
        <label class="form-check-label" for="is_job_applicant">
            {{ trans('admin.new-driver.columns.is_job_applicant') }}
        </label>
        <input type="hidden" name="is_job_applicant" :value="form.is_job_applicant">
        <div v-if="errors.has('is_job_applicant')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('is_job_applicant') }}</div>
    </div>
</div>


