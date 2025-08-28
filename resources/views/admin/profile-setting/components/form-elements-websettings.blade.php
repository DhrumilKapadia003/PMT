<h2 class="mb-3 ml-3">{{ trans('admin.profile-setting.tab_2_heading') }}</h2>
<hr>
<div class="row">
    <div class="col-6">
        <div class="form-group"
            :class="{
                'has-danger': errors.has('payment_method'),
                'has-success': fields.payment_method && fields.payment_method.valid
            }">
            <label for="payment_method" class="col-form-label font-weight-bold text-dark"
                :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">{{ trans('admin.profile-setting.web-setting-column.payment_method') }}</label>

            <div :class="isFormLocalized ? 'col-md-6' : 'col-md-11 col-xl-11'">
                <multiselect v-model="form.payment_method" :options="paymentOptions" :multiple="true"
                    placeholder="Select Payment Methods" :close-on-select="false" :clear-on-select="false"
                    :searchable="true">
                </multiselect>
                <div v-if="errors.has('payment_method')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('payment_method') }}
                </div>
            </div>
        </div>

        <div class="form-group"
            :class="{
                'has-danger': errors.has('tax_rate'),
                'has-success': fields.tax_rate && fields.tax_rate.valid
            }">
            <label for="tax_rate" class="col-form-label font-weight-bold text-dark"
                :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">{{ trans('admin.profile-setting.web-setting-column.tax_rate') }}</label>

            <div :class="isFormLocalized ? 'col-md-6' : 'col-md-11 col-xl-11'">
                <input type="text" id="tax_rate" name="tax_rate" v-model="form.tax_rate" v-validate=""
                    @input="validate($event)" class="form-control"
                    :class="{
                        'form-control-danger': errors.has('tax_rate'),
                        'form-control-success': fields.tax_rate && fields.tax_rate.valid
                    }"
                    placeholder="Enter Tax Rate">
                <div v-if="errors.has('tax_rate')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('tax_rate') }}
                </div>
            </div>
        </div>

        <div class="form-group"
            :class="{
                'has-danger': errors.has('zipcode'),
                'has-success': fields.zipcode && fields.zipcode.valid
            }">
            <label for="zipcode" class="col-form-label font-weight-bold text-dark"
                :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">{{ trans('admin.profile-setting.web-setting-column.zip_code') }}</label>

            <div :class="isFormLocalized ? 'col-md-6' : 'col-md-11 col-xl-11'">
                <input type="number" id="zipcode" name="zipcode" v-model="form.zipcode" v-validate=""
                    @input="validate($event)" class="form-control"
                    :class="{
                        'form-control-danger': errors.has('zipcode'),
                        'form-control-success': fields.zipcode && fields.zipcode.valid
                    }"
                    placeholder="Enter Zipcode">
                <div v-if="errors.has('zipcode')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('zipcode') }}
                </div>
            </div>
        </div>

        <div class="form-group"
            :class="{
                'has-danger': errors.has('date_format'),
                'has-success': fields.date_format && fields.date_format.valid
            }">
            <label for="date_format" class="col-form-label font-weight-bold text-dark"
                :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">
                {{ trans('admin.profile-setting.web-setting-column.date_format') }}
            </label>

            <div :class="isFormLocalized ? 'col-md-6' : 'col-md-11 col-xl-11'">
                <select id="date_format" name="date_format" v-model="form.date_format" v-validate=""
                    @input="validate($event)" class="form-control"
                    :class="{
                        'form-control-danger': errors.has('date_format'),
                        'form-control-success': fields.date_format && fields.date_format.valid
                    }">
                    <option value="" disabled>Select Date Format</option>
                    <option value="DD/MM/YYYY">DD/MM/YYYY</option>
                    <option value="MM/DD/YYYY">MM/DD/YYYY</option>
                </select>
                <div v-if="errors.has('date_format')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('date_format') }}
                </div>
            </div>
        </div>


        <div class="form-group"
            :class="{
                'has-danger': errors.has('time_format'),
                'has-success': fields.time_format && fields.time_format.valid
            }">
            <label for="time_format" class="col-form-label font-weight-bold text-dark"
                :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">
                {{ trans('admin.profile-setting.web-setting-column.time_format') }}
            </label>

            <div :class="isFormLocalized ? 'col-md-6' : 'col-md-11 col-xl-11'">
                <select id="time_format" name="time_format" v-model="form.time_format" v-validate=""
                    @input="validate($event)" class="form-control"
                    :class="{
                        'form-control-danger': errors.has('time_format'),
                        'form-control-success': fields.time_format && fields.time_format.valid
                    }">
                    <option value="" disabled>Select Time Format</option>
                    <option value="HH:mm">HH:MM (24-hour format)</option>
                    <option value="hh:mm A">HH:MM (12-hour format)</option>
                </select>
                <div v-if="errors.has('time_format')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('time_format') }}
                </div>
            </div>
        </div>


        <div class="form-group"
            :class="{
                'has-danger': errors.has('time_zone'),
                'has-success': fields.time_zone && fields.time_zone.valid
            }">
            <label for="time_zone" class="col-form-label font-weight-bold text-dark"
                :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">
                {{ trans('admin.profile-setting.web-setting-column.time_zone') }}
            </label>

            <div :class="isFormLocalized ? 'col-md-6' : 'col-md-11 col-xl-11'">
                <select id="time_zone" name="time_zone" v-model="form.time_zone" v-validate=""
                    @input="validate($event)" class="form-control"
                    :class="{
                        'form-control-danger': errors.has('time_zone'),
                        'form-control-success': fields.time_zone && fields.time_zone.valid
                    }">
                    <option value="">Select Timezone</option>
                    <option value="UTC">UTC (UTC 00:00)</option>
                    <option value="Africa/Casablanca">Africa/Casablanca (UTC+01:00)</option>
                    <option value="Africa/Johannesburg">Africa/Johannesburg (UTC+02:00)</option>
                    <option value="America/Adak">America/Adak (UTC-10:00)</option>
                    <option value="America/Anchorage">America/Anchorage (UTC-09:00)</option>
                    <option value="America/Chicago">America/Chicago (UTC-06:00)</option>
                    <option value="America/Denver">America/Denver (UTC-07:00)</option>
                    <option value="America/Los_Angeles">America/Los_Angeles (UTC-08:00)</option>
                    {{-- <option value="America/New_York">America/New_York (UTC-05:00)</option> --}}
                    <option value="America/Sao_Paulo">America/Sao_Paulo (UTC-03:00)</option>
                    <option value="America/Toronto">America/Toronto (UTC-05:00)</option>
                    <option value="Asia/Amman">Asia/Amman (UTC+02:00)</option>
                    <option value="Asia/Baghdad">Asia/Baghdad (UTC+03:00)</option>
                    <option value="Asia/Bangkok">Asia/Bangkok (UTC+07:00)</option>
                    <option value="Asia/Beirut">Asia/Beirut (UTC+02:00)</option>
                    <option value="Asia/Dhaka">Asia/Dhaka (UTC+06:00)</option>
                    <option value="Asia/Dubai">Asia/Dubai (UTC+04:00)</option>
                    <option value="Asia/Jakarta">Asia/Jakarta (UTC+07:00)</option>
                    <option value="Asia/Jerusalem">Asia/Jerusalem (UTC+02:00)</option>
                    <option value="Asia/Kabul">Asia/Kabul (UTC+04:30)</option>
                    <option value="Asia/Karachi">Asia/Karachi (UTC+05:00)</option>
                    <option value="Asia/Kolkata">Asia/Kolkata (UTC+05:30)</option>
                    <option value="Asia/Muscat">Asia/Muscat (UTC+04:00)</option>
                    <option value="Asia/Riyadh">Asia/Riyadh (UTC+03:00)</option>
                    <option value="Asia/Seoul">Asia/Seoul (UTC+09:00)</option>
                    <option value="Asia/Shanghai">Asia/Shanghai (UTC+08:00)</option>
                    <option value="Asia/Singapore">Asia/Singapore (UTC+08:00)</option>
                    <option value="Asia/Taipei">Asia/Taipei (UTC+08:00)</option>
                    <option value="Asia/Tehran">Asia/Tehran (UTC+03:30)</option>
                    <option value="Asia/Tokyo">Asia/Tokyo (UTC+09:00)</option>
                    <option value="Asia/Yangon">Asia/Yangon (UTC+06:30)</option>
                    <option value="Atlantic/Azores">Atlantic/Azores (UTC-01:00)</option>
                    <option value="Australia/Brisbane">Australia/Brisbane (UTC+10:00)</option>
                    <option value="Australia/Sydney">Australia/Sydney (UTC+10:00)</option>
                    <option value="Europe/Amsterdam">Europe/Amsterdam (UTC+01:00)</option>
                    <option value="Europe/Athens">Europe/Athens (UTC+02:00)</option>
                    <option value="Europe/Berlin">Europe/Berlin (UTC+01:00)</option>
                    <option value="Europe/Bucharest">Europe/Bucharest (UTC+02:00)</option>
                    <option value="Europe/Dublin">Europe/Dublin (UTC+00:00)</option>
                    <option value="Europe/Helsinki">Europe/Helsinki (UTC+02:00)</option>
                    <option value="Europe/Lisbon">Europe/Lisbon (UTC+00:00)</option>
                    <option value="Europe/London">Europe/London (UTC+00:00)</option>
                    <option value="Europe/Madrid">Europe/Madrid (UTC+01:00)</option>
                    <option value="Europe/Paris">Europe/Paris (UTC+01:00)</option>
                    <option value="Europe/Rome">Europe/Rome (UTC+01:00)</option>
                    <option value="Europe/Zurich">Europe/Zurich (UTC+01:00)</option>
                    <option value="Pacific/Auckland">Pacific/Auckland (UTC+12:00)</option>
                    <option value="Pacific/Chatham">Pacific/Chatham (UTC+12:45)</option>
                    <option value="Pacific/Fiji">Pacific/Fiji (UTC+12:00)</option>
                    <option value="Pacific/Guam">Pacific/Guam (UTC+10:00)</option>
                    <option value="Pacific/Honolulu">Pacific/Honolulu (UTC-10:00)</option>
                    <option value="Pacific/Midway">Pacific/Midway (UTC-11:00)</option>
                    <option value="America/New_York">USA – Pennsylvania (UTC-4:00)</option>



                </select>
                <div v-if="errors.has('time_zone')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('time_zone') }}
                </div>
            </div>
        </div>

    </div>

    <div class="col-6">
        <div class="form-group"
            :class="{
                'has-danger': errors.has('currency_format'),
                'has-success': fields.currency_format && fields.currency_format.valid
            }">
            <label for="currency_format" class="col-form-label font-weight-bold text-dark"
                :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">
                {{ trans('admin.profile-setting.web-setting-column.currency_format') }}
            </label>

            <div :class="isFormLocalized ? 'col-md-6' : 'col-md-11 col-xl-11'">
                <select id="currency_format" name="currency_format" v-model="form.currency_format" v-validate=""
                    class="form-control"
                    :class="{
                        'form-control-danger': errors.has('currency_format'),
                        'form-control-success': fields.currency_format && fields.currency_format.valid
                    }">
                    <option value="" disabled>Select Currency Format</option>
                    <option value="USD">$ - US Dollar</option>
                    {{--  <option value="EUR">€ - Euro</option>
                    <option value="INR">₹ - Indian Rupee</option>
                    <option value="GBP">£ - British Pound</option>
                    <option value="JPY">¥ - Japanese Yen</option>  --}}
                </select>
                <div v-if="errors.has('currency_format')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('currency_format') }}
                </div>
            </div>
        </div>


        <div class="form-group"
            :class="{
                'has-danger': errors.has('billing_address'),
                'has-success': fields.billing_address && fields.billing_address.valid
            }">
            <label for="billing_address" class="col-form-label font-weight-bold text-dark"
                :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">{{ trans('admin.profile-setting.web-setting-column.billing_address') }}</label>

            <div :class="isFormLocalized ? 'col-md-6' : 'col-md-11 col-xl-11'">
                <textarea id="billing_address" name="billing_address" v-model="form.billing_address" v-validate=""
                    @input="validate($event)" class="form-control"
                    :class="{
                        'form-control-danger': errors.has('billing_address'),
                        'form-control-success': fields.billing_address && fields.billing_address.valid
                    }"
                    placeholder="Enter Billing Address"></textarea>
                <div v-if="errors.has('billing_address')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('billing_address') }}
                </div>
            </div>
        </div>

        <div class="form-group"
            :class="{
                'has-danger': errors.has('language'),
                'has-success': fields.language && fields.language.valid
            }">
            <label for="language" class="col-form-label font-weight-bold text-dark"
                :class="isFormLocalized ? 'col-md-6' : 'col-md-4'">
                {{ trans('admin.profile-setting.web-setting-column.language') }}
            </label>

            <div :class="isFormLocalized ? 'col-md-6' : 'col-md-11 col-xl-11'">
                <select id="language" name="language" v-model="form.language" v-validate="" class="form-control"
                    :class="{
                        'form-control-danger': errors.has('language'),
                        'form-control-success': fields.language && fields.language.valid
                    }">
                    <option value="" disabled>Select Language</option>
                    <option value="English">English</option>
                </select>
                <div v-if="errors.has('language')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('language') }}
                </div>
            </div>
        </div>
    </div>
</div>
