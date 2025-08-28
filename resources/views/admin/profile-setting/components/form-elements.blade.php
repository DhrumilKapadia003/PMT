<h2 class="mb-3 ml-3">{{ trans('admin.profile-setting.tab_1_heading') }}</h2>
<hr>

<div class="row">
    <div class="col-6">
        <div class="form-group"
            :class="{
                'has-danger': errors.has('provider_name'),
                'has-success': fields.provider_name && fields.provider_name
                    .valid
            }">

            {{-- @if ($role = auth()->user()?->roles->first()?->name === 'Provider')
                <label for="provider_name" class="col-form-label font-weight-bold text-dark"
                    :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">{{ trans('admin.profile-setting.columns.provider_name') }}</label>
            @else
                <label for="provider_name" class="col-form-label font-weight-bold text-dark"
                    :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">{{ trans('Vendor Name') }}</label>
            @endif --}}

            <?php
            $roles = auth()->user()->getRoleNames()->first();
            ?>

            @if ($roles == 'Provider')
                <label for="provider_name" class="col-form-label font-weight-bold text-dark"
                    :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">{{ trans('Provider') }}</label>
            @else
                <label for="provider_name" class="col-form-label font-weight-bold text-dark"
                    :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">{{ trans('Vendor') }}</label>
            @endif



            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <input type="text" v-model="form.provider_name" v-validate="'required'" @input="validate($event)"
                    class="form-control"
                    :class="{
                        'form-control-danger': errors.has('provider_name'),
                        'form-control-success': fields
                            .provider_name && fields.provider_name.valid
                    }"
                    id="provider_name" name="provider_name" placeholder="Enter {{ trans('Provider') }}">
                <div v-if="errors.has('provider_name')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('provider_name') }}</div>
            </div>
        </div>

        <div class="form-group"
            :class="{
                'has-danger': errors.has('primary_phone_number'),
                'has-success': fields.primary_phone_number && fields
                    .primary_phone_number.valid
            }">
            <label for="primary_phone_number" class="col-form-label font-weight-bold text-dark"
                :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">{{ trans('admin.profile-setting.columns.primary_phone_number') }}</label>

            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <input type="text" v-model="form.primary_phone_number" v-validate="'required'"
                    @input="validate($event)" class="form-control"
                    :class="{
                        'form-control-danger': errors.has('primary_phone_number'),
                        'form-control-success': fields
                            .primary_phone_number && fields.primary_phone_number.valid
                    }"
                    id="primary_phone_number" name="primary_phone_number"
                    placeholder="{{ trans('Fill with country code e.g.+1 xxxxxxxxxx') }}">
                <div v-if="errors.has('primary_phone_number')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('primary_phone_number') }}</div>
            </div>
        </div>

        <div class="form-group"
            :class="{
                'has-danger': errors.has('secondary_phone_number'),
                'has-success': fields.secondary_phone_number && fields
                    .secondary_phone_number.valid
            }">
            <label for="secondary_phone_number" class="col-form-label font-weight-bold text-dark"
                :class="isFormLocalized ? 'col-md-8' : 'col-md-6'">{{ trans('admin.profile-setting.columns.secondary_phone_number') }}</label>

            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <input type="text" v-model="form.secondary_phone_number" v-validate="" @input="validate($event)"
                    class="form-control"
                    :class="{
                        'form-control-danger': errors.has('secondary_phone_number'),
                        'form-control-success': fields
                            .secondary_phone_number && fields.secondary_phone_number.valid
                    }"
                    id="secondary_phone_number" name="secondary_phone_number"
                    placeholder="{{ trans('Fill with country code e.g.+1 xxxxxxxxxx ') }}">
                <div v-if="errors.has('secondary_phone_number')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('secondary_phone_number') }}</div>
            </div>
        </div>

        <div class="form-group"
            :class="{
                'has-danger': errors.has('primary_voice_number'),
                'has-success': fields.primary_voice_number && fields
                    .primary_voice_number.valid
            }">
            <label for="primary_voice_number" class="col-form-label font-weight-bold text-dark"
                :class="isFormLocalized ? 'col-md-8' : 'col-md-6'">{{ trans('admin.profile-setting.columns.primary_voice_number') }}</label>

            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <input type="text" v-model="form.primary_voice_number" v-validate="" @input="validate($event)"
                    class="form-control"
                    :class="{
                        'form-control-danger': errors.has('primary_voice_number'),
                        'form-control-success': fields
                            .primary_voice_number && fields.primary_voice_number.valid
                    }"
                    id="primary_voice_number" name="primary_voice_number"
                    placeholder="{{ trans('Fill with country code e.g.+1 xxxxxxxxxx ') }}">
                <div v-if="errors.has('primary_voice_number')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('primary_voice_number') }}</div>
            </div>
        </div>

        <div class="form-group"
            :class="{
                'has-danger': errors.has('secondary_voice_number'),
                'has-success': fields.secondary_voice_number && fields
                    .secondary_voice_number.valid
            }">
            <label for="secondary_voice_number" class="col-form-label font-weight-bold text-dark"
                :class="isFormLocalized ? 'col-md-8' : 'col-md-6'">{{ trans('admin.profile-setting.columns.secondary_voice_number') }}</label>

            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <input type="text" v-model="form.secondary_voice_number" v-validate="" @input="validate($event)"
                    class="form-control"
                    :class="{
                        'form-control-danger': errors.has('secondary_voice_number'),
                        'form-control-success': fields
                            .secondary_voice_number && fields.secondary_voice_number.valid
                    }"
                    id="secondary_voice_number" name="secondary_voice_number"
                    placeholder="{{ trans('Fill with country code e.g.+1 xxxxxxxxxx') }}">
                <div v-if="errors.has('secondary_voice_number')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('secondary_voice_number') }}</div>
            </div>
        </div>

        @php
            $role = auth()->user()?->roles->first()?->name;
        @endphp
        @if ($role === 'Provider')
            <div class="form-group"
                :class="{
                    'has-danger': errors.has('medicaid_id'),
                    'has-success': fields.medicaid_id && fields.medicaid_id
                        .valid
                }">
                <label for="medicaid_id" class="col-form-label font-weight-bold text-dark"
                    :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">{{ trans('admin.profile-setting.columns.medicaid_id') }}</label>

                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                    <input type="text" v-model="form.medicaid_id" v-validate="''" @input="validate($event)"
                        class="form-control"
                        :class="{
                            'form-control-danger': errors.has('medicaid_id'),
                            'form-control-success': fields.medicaid_id &&
                                fields.medicaid_id.valid
                        }"
                        id="medicaid_id" name="medicaid_id"
                        placeholder="{{ trans('admin.profile-setting.columns.medicaid_id') }}">
                    <div v-if="errors.has('medicaid_id')" class="form-control-feedback form-text" v-cloak>
                        @{{ errors.first('medicaid_id') }}</div>
                </div>
            </div>

            <div class="form-group"
                :class="{ 'has-danger': errors.has('tax_id'), 'has-success': fields.tax_id && fields.tax_id.valid }">
                <label for="tax_id" class="col-form-label font-weight-bold text-dark"
                    :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">{{ trans('admin.profile-setting.columns.tax_id') }}</label>

                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                    <input type="text" v-model="form.tax_id" id="tax_id" name="tax_id"
                        placeholder="{{ trans('admin.profile-setting.columns.tax_id') }}"v-validate="'required'"
                        @input="validate($event)" class="form-control"
                        :class="{
                            'form-control-danger': errors.has('tax_id'),
                            'form-control-success': fields.tax_id && fields
                                .tax_id.valid
                        }">
                    <div v-if="errors.has('tax_id')" class="form-control-feedback form-text" v-cloak>
                        @{{ errors.first('tax_id') }}
                    </div>
                </div>
            </div>
        @else
            <div class="form-group d-none"
                :class="{
                    'has-danger': errors.has('medicaid_id'),
                    'has-success': fields.medicaid_id && fields.medicaid_id
                        .valid
                }">
                <label for="medicaid_id" class="col-form-label font-weight-bold text-dark"
                    :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">{{ trans('admin.profile-setting.columns.medicaid_id') }}</label>

                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                    <input type="text" v-model="form.medicaid_id" v-validate="''" @input="validate($event)"
                        class="form-control"
                        :class="{
                            'form-control-danger': errors.has('medicaid_id'),
                            'form-control-success': fields.medicaid_id &&
                                fields.medicaid_id.valid
                        }"
                        id="medicaid_id" name="medicaid_id"
                        placeholder="{{ trans('admin.profile-setting.columns.medicaid_id') }}">
                    <div v-if="errors.has('medicaid_id')" class="form-control-feedback form-text" v-cloak>
                        @{{ errors.first('medicaid_id') }}</div>
                </div>
            </div>

            <div class="form-group d-none"
                :class="{ 'has-danger': errors.has('tax_id'), 'has-success': fields.tax_id && fields.tax_id.valid }">
                <label for="tax_id" class="col-form-label font-weight-bold text-dark"
                    :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">{{ trans('admin.profile-setting.columns.tax_id') }}</label>

                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                    <input type="text" v-model="form.tax_id" id="tax_id" name="tax_id"
                        placeholder="{{ trans('admin.profile-setting.columns.tax_id') }}">
                    <div v-if="errors.has('tax_id')" class="form-control-feedback form-text" v-cloak>
                        @{{ errors.first('tax_id') }}
                    </div>
                </div>
            </div>
        @endif

    </div>

    <div class="col-6">
        <div class="form-group"
            :class="{
                'has-danger': errors.has('primary_email_address'),
                'has-success': fields.primary_email_address && fields
                    .primary_email_address.valid
            }">
            <label for="primary_email_address" class="col-form-label font-weight-bold text-dark"
                :class="isFormLocalized ? 'col-md-8' : 'col-md-6'">{{ trans('admin.profile-setting.columns.primary_email_address') }}</label>

            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <input type="email" v-model="form.primary_email_address" v-validate="'required'"
                    @input="validate($event)" class="form-control"
                    :class="{
                        'form-control-danger': errors.has('primary_email_address'),
                        'form-control-success': fields
                            .primary_email_address && fields.primary_email_address.valid
                    }"
                    id="primary_email_address" name="primary_email_address"
                    placeholder="{{ trans('admin.profile-setting.columns.primary_email_address') }}">
                <div v-if="errors.has('primary_email_address')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('primary_email_address') }}</div>
            </div>
        </div>

        <div class="form-group"
            :class="{
                'has-danger': errors.has('secondary_email_address'),
                'has-success': fields.secondary_email_address &&
                    fields.secondary_email_address.valid
            }">
            <label for="secondary_email_address" class="col-form-label font-weight-bold text-dark"
                :class="isFormLocalized ? 'col-md-8' : 'col-md-6'">{{ trans('admin.profile-setting.columns.secondary_email_address') }}</label>

            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <input type="email" v-model="form.secondary_email_address" v-validate="''"
                    @input="validate($event)" class="form-control"
                    :class="{
                        'form-control-danger': errors.has('secondary_email_address'),
                        'form-control-success': fields
                            .secondary_email_address && fields.secondary_email_address.valid
                    }"
                    id="secondary_email_address" name="secondary_email_address"
                    placeholder="{{ trans('admin.profile-setting.columns.secondary_email_address') }}">
                <div v-if="errors.has('secondary_email_address')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('secondary_email_address') }}</div>
            </div>
        </div>

        <div class="form-group"
            :class="{ 'has-danger': errors.has('fax_number'), 'has-success': fields.fax_number && fields.fax_number.valid }">
            <label for="fax_number" class="col-form-label font-weight-bold text-dark"
                :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">{{ trans('admin.profile-setting.columns.fax_number') }}</label>

            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <input type="number" v-model="form.fax_number" v-validate="'integer'" @input="validate($event)"
                    class="form-control"
                    :class="{
                        'form-control-danger': errors.has('fax_number'),
                        'form-control-success': fields.fax_number &&
                            fields.fax_number.valid
                    }"
                    id="fax_number" name="fax_number"
                    placeholder="{{ trans('admin.profile-setting.columns.fax_number') }}">
                <div v-if="errors.has('fax_number')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('fax_number') }}</div>
            </div>
        </div>

        <div class="form-group row align-items-center ml-2"
            :class="{ 'has-danger': errors.has('logo'), 'has-success': fields.logo && fields.logo.valid }">
            <label for="fax_number" class="col-form-label font-weight-bold text-dark"
                :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">{{ trans('admin.profile-setting.columns.logo') }}</label>

            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">

            </div>

            <div class="form-group ml-3" style="width:60%">
                @if (isset($profileSetting->id))
                    {{--  {{ dd( $profileSetting->getThumbs200ForCollection('image'));}}  --}}
                    {{-- @include('brackets/admin-ui::admin.includes.media-uploader', [
                        'mediaCollection' => app(App\Models\ProfileSetting::class)->getMediaCollection('image'),
                        'media' => $profileSetting->getThumbs200ForCollection('image'),
                        'label' => 'Image',
                    ]) --}}


                    <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2"
                        v-cloak>@{{ errors.first('image') }}</div>
                @else
                    {{-- @include('brackets/admin-ui::admin.includes.media-uploader', [
                        'mediaCollection' => app(App\Models\ProfileSetting::class)->getMediaCollection('image'),
                        'label' => 'Image',
                    ]) --}}
                    {{-- <div class="col-md-4 text-center"> --}}
                    {{-- <div class="avatar-upload"> --}}
                    @include('brackets/admin-ui::admin.includes.avatar-uploader', [
                        'mediaCollection' => app(\Brackets\AdminAuth\Models\AdminUser::class)->getMediaCollection(
                            'avatar'),
                        'media' => $adminUser->getThumbs200ForCollection('avatar'),
                    ])
                    {{-- </div> --}}
                    {{-- </div> --}}
                    <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2"
                        v-cloak>@{{ errors.first('image') }}</div>
                @endif
            </div>
        </div>

        @php
            $role = auth()->user()?->roles->first()?->name;
        @endphp
        @if ($role === 'Provider')
            <div class="form-group"
                :class="{ 'has-danger': errors.has('npi_number'), 'has-success': fields.npi_number && fields.npi_number.valid }">
                <label for="npi_number" class="col-form-label font-weight-bold text-dark"
                    :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">{{ trans('admin.profile-setting.columns.npi_number') }}</label>

                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                    <input type="text" v-model="form.npi_number" id="npi_number" name="npi_number"
                        placeholder="{{ trans('admin.profile-setting.columns.npi_number') }}" v-validate="'required'"
                        @input="validate($event)" class="form-control"
                        :class="{
                            'form-control-danger': errors.has('tax_id'),
                            'form-control-success': fields.tax_id && fields
                                .tax_id.valid
                        }">
                    <div v-if="errors.has('npi_number')" class="form-control-feedback form-text" v-cloak>
                        @{{ errors.first('npi_number') }}
                    </div>
                </div>
            </div>
        @else
            <div class="form-group d-none"
                :class="{ 'has-danger': errors.has('npi_number'), 'has-success': fields.npi_number && fields.npi_number.valid }">
                <label for="npi_number" class="col-form-label font-weight-bold text-dark"
                    :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">{{ trans('admin.profile-setting.columns.npi_number') }}</label>

                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                    <input type="text" v-model="form.npi_number" id="npi_number" name="npi_number"
                        placeholder="{{ trans('admin.profile-setting.columns.npi_number') }}">
                    <div v-if="errors.has('npi_number')" class="form-control-feedback form-text" v-cloak>
                        @{{ errors.first('npi_number') }}
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>

<div class="form-group"
    :class="{ 'has-danger': errors.has('description'), 'has-success': fields.description && fields.description.valid }">
    <label for="description" class="col-form-label font-weight-bold text-dark"
        :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">
        {{ trans('admin.profile-setting.columns.description') }}
    </label>

    <div :class="isFormLocalized ? 'col-md-12' : 'col-md-12 col-xl-12'">
        <div>
            <wysiwyg v-model="form.description" v-validate="''" id="description" name="description"
                :config="mediaWysiwygConfig"></wysiwyg>
        </div>
        <div v-if="errors.has('description')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('description') }}
        </div>
    </div>
</div>

<div class="row form-inline" style="padding-bottom: 10px;" v-cloak>

    <div class="col text-center"
        :class="{ 'language-mobile': onSmallScreen, 'has-error': !isFormLocalized && showLocalizedValidationError }"
        v-if="isFormLocalized || onSmallScreen" v-cloak>
        <small>{{ trans('brackets/admin-ui::admin.forms.choose_translation_to_edit') }}
            <select class="form-control" v-model="currentLocale">
                <option :value="defaultLocale" v-if="onSmallScreen">@{{ defaultLocale.toUpperCase() }}</option>
                <option v-for="locale in otherLocales" :value="locale">@{{ locale.toUpperCase() }}</option>
            </select>
            <i class="localization-error" v-if="isFormLocalized && showLocalizedValidationError"></i>
            <span>|</span>
            <a href="#"
                @click.prevent="hideLocalization">{{ trans('brackets/admin-ui::admin.forms.hide') }}</a>
        </small>
    </div>
</div>

@php
    $role = auth()->user()?->roles->first()?->name;
@endphp
@if ($role === 'Provider')
    <div class="form-group"
        :class="{
            'has-danger': errors.has('business_type'),
            'has-success': fields.business_type && fields.business_type.valid
        }"
        style="margin-left: 20px;">
        <label
            class="col-form-label font-weight-bold text-dark">{{ trans('admin.profile-setting.columns.business_type') }}</label>

        <div class="mt-3">
            <div class="form-check">
                <input type="checkbox" value="1" v-model="form.business_type" class="form-check-input"
                    id="minority_owned">
                <label class="form-check-label" for="minority_owned">Minority Owned</label>
            </div>
            <div class="form-check">
                <input type="checkbox" value="2" v-model="form.business_type" class="form-check-input"
                    id="woman_owned">
                <label class="form-check-label" for="woman_owned">Woman Owned</label>
            </div>
            <div class="form-check">
                <input type="checkbox" value="3" v-model="form.business_type" class="form-check-input"
                    id="disadvantage_owned">
                <label class="form-check-label" for="disadvantage_owned">Disadvantage Owned</label>
            </div>
            <div class="form-check">
                <input type="checkbox" value="4" v-model="form.business_type" class="form-check-input"
                    id="veteran_owned">
                <label class="form-check-label" for="veteran_owned">Veteran Owned</label>
            </div>
        </div>
        <div v-if="errors.has('business_type')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('business_type') }}</div>
    </div>
@else
    <div class="form-group d-none"
        :class="{
            'has-danger': errors.has('business_type'),
            'has-success': fields.business_type && fields.business_type.valid
        }"
        style="margin-left: 20px;">
        <label
            class="col-form-label font-weight-bold text-dark">{{ trans('admin.profile-setting.columns.business_type') }}</label>

        <div class="mt-3">
            <div class="form-check">
                <input type="checkbox" value="1" v-model="form.business_type" class="form-check-input"
                    id="minority_owned">
                <label class="form-check-label" for="minority_owned">Minority Owned</label>
            </div>
            <div class="form-check">
                <input type="checkbox" value="2" v-model="form.business_type" class="form-check-input"
                    id="woman_owned">
                <label class="form-check-label" for="woman_owned">Woman Owned</label>
            </div>
            <div class="form-check">
                <input type="checkbox" value="3" v-model="form.business_type" class="form-check-input"
                    id="disadvantage_owned">
                <label class="form-check-label" for="disadvantage_owned">Disadvantage Owned</label>
            </div>
            <div class="form-check">
                <input type="checkbox" value="4" v-model="form.business_type" class="form-check-input"
                    id="veteran_owned">
                <label class="form-check-label" for="veteran_owned">Veteran Owned</label>
            </div>
        </div>
        <div v-if="errors.has('business_type')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('business_type') }}</div>
    </div>
@endif

<div class="form-group row align-items-center d-none"
    :class="{ 'has-danger': errors.has('provider_id'), 'has-success': fields.provider_id && fields.provider_id.valid }">
    <label for="provider_id" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.profile-setting.columns.provider_id') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.provider_id" v-validate="'integer'" @input="validate($event)"
            class="form-control"
            :class="{
                'form-control-danger': errors.has('provider_id'),
                'form-control-success': fields.provider_id && fields
                    .provider_id.valid
            }"
            id="provider_id" name="provider_id"
            placeholder="{{ trans('admin.profile-setting.columns.provider_id') }}">
        <div v-if="errors.has('provider_id')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('provider_id') }}
        </div>
    </div>
</div>
