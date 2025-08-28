<div class="mb-4">
    <div class="row">
        <div class="col-3">
            <h6 class="mr-3" style="font-size: 16px;">Address:</h6>
        </div>

        <div class="col-9" style="margin-left: -89px;">
            <p>@{{ form.address || 'No Address selected yet.' }}</p>

        </div>
    </div>


    <div class="row">
        <div class="col-3">
            <h6 class="mr-3" style="font-size: 16px;">Building:</h6>
        </div>

        <div class="col-9" style="margin-left: -89px;">
            <p>@{{ form.buliding_name || 'No Buliding selected yet.' }}</p>

        </div>
    </div>


    <div class="row">
        <div class="col-3">
            <h6 class="mr-3" style="font-size: 16px;">City:</h6>
        </div>

        <div class="col-9" style="margin-left: -89px;">
            <p>@{{ form.city || 'No City selected yet.' }}</p>

        </div>
    </div>


    <div class="row">
        <div class="col-3">
            <h6 class="mr-3" style="font-size: 16px;">State:</h6>
        </div>

        <div class="col-9" style="margin-left: -89px;">
            <p>@{{ form.state || 'No State selected yet.' }}</p>

        </div>
    </div>


    <div class="row">
        <div class="col-3">
            <h6 class="mr-3" style="font-size: 16px;">Postal Code:</h6>
        </div>

        <div class="col-9" style="margin-left: -88px;">
            <p>@{{ form.postal_code || 'No Postal Code selected yet.' }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-3">
            <h6 class="mr-3" style="font-size: 16px;">Country:</h6>

        </div>

        <div class="col-9" style="margin-left: -89px;">
            <p>@{{ form.country || 'No Country selected yet.' }}</p>
        </div>
    </div>
</div>


{{-- {{ dd($location_setting) }} --}}
<div class="">
    @if (!$location_setting)
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#locationModal">
            Set Location
        </button>
    @else
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#locationModal">
            Edit Location
        </button>
    @endif
</div>

<div class="modal fade" id="locationModal" tabindex="-1" aria-labelledby="locationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="locationModalLabel">Enter Location Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row ml-4 mr-4">
                    <div class="col-6">

                        <div class="form-group row align-items-center"
                            :class="{
                                'has-danger': errors.has('address'),
                                'has-success': fields.address && fields.address
                                    .valid
                            }">
                            <label for="address" class="col-form-label text-md-right"
                                :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.location-setting.columns.address') }}</label>
                            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                                <div>
                                    <textarea class="form-control" v-model="form.address" v-validate="''" id="address" name="address"></textarea>
                                </div>
                                <div v-if="errors.has('address')" class="form-control-feedback form-text" v-cloak>
                                    @{{ errors.first('address') }}
                                </div>
                            </div>
                        </div>

                        <div class="form-group row align-items-center"
                            :class="{
                                'has-danger': errors.has('buliding_name'),
                                'has-success': fields.buliding_name && fields.buliding_name
                                    .valid
                            }">
                            <label for="buliding_name" class="col-form-label text-md-right"
                                :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.location-setting.columns.buliding_name') }}</label>
                            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                                <input type="text" v-model="form.buliding_name" v-validate="''"
                                    @input="validate($event)" class="form-control"
                                    :class="{
                                        'form-control-danger': errors.has('buliding_name'),
                                        'form-control-success': fields
                                            .buliding_name && fields.buliding_name.valid
                                    }"
                                    id="buliding_name" name="buliding_name"
                                    placeholder="{{ trans('admin.location-setting.columns.buliding_name') }}">
                                <div v-if="errors.has('buliding_name')" class="form-control-feedback form-text" v-cloak>
                                    @{{ errors.first('buliding_name') }}</div>
                            </div>
                        </div>

                        <div class="form-group row align-items-center"
                            :class="{ 'has-danger': errors.has('city'), 'has-success': fields.city && fields.city.valid }">
                            <label for="city" class="col-form-label text-md-right"
                                :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.location-setting.columns.city') }}</label>
                            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                                <input type="text" v-model="form.city" v-validate="''" @input="validate($event)"
                                    class="form-control"
                                    :class="{
                                        'form-control-danger': errors.has('city'),
                                        'form-control-success': fields.city && fields.city
                                            .valid
                                    }"
                                    id="city" name="city"
                                    placeholder="{{ trans('admin.location-setting.columns.city') }}">
                                <div v-if="errors.has('city')" class="form-control-feedback form-text" v-cloak>
                                    @{{ errors.first('city') }}
                                </div>
                            </div>
                        </div>

                        <div class="form-group row align-items-center"
                            :class="{ 'has-danger': errors.has('state'), 'has-success': fields.state && fields.state.valid }">
                            <label for="state" class="col-form-label text-md-right"
                                :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.location-setting.columns.state') }}</label>
                            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                                <input type="text" v-model="form.state" v-validate="''" @input="validate($event)"
                                    class="form-control"
                                    :class="{
                                        'form-control-danger': errors.has('state'),
                                        'form-control-success': fields.state && fields.state
                                            .valid
                                    }"
                                    id="state" name="state"
                                    placeholder="{{ trans('admin.location-setting.columns.state') }}">
                                <div v-if="errors.has('state')" class="form-control-feedback form-text" v-cloak>
                                    @{{ errors.first('state') }}
                                </div>
                            </div>
                        </div>

                        <div class="form-group row align-items-center"
                            :class="{
                                'has-danger': errors.has('postal_code'),
                                'has-success': fields.postal_code && fields
                                    .postal_code.valid
                            }">
                            <label for="postal_code" class="col-form-label text-md-right"
                                :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.location-setting.columns.postal_code') }}</label>
                            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                                <input type="text" v-model="form.postal_code" v-validate="''"
                                    @input="validate($event)" class="form-control"
                                    :class="{
                                        'form-control-danger': errors.has('postal_code'),
                                        'form-control-success': fields.postal_code &&
                                            fields.postal_code.valid
                                    }"
                                    id="postal_code" name="postal_code"
                                    placeholder="{{ trans('admin.location-setting.columns.postal_code') }}">
                                <div v-if="errors.has('postal_code')" class="form-control-feedback form-text" v-cloak>
                                    @{{ errors.first('postal_code') }}</div>
                            </div>
                        </div>

                        <div class="form-group row align-items-center"
                            :class="{
                                'has-danger': errors.has('country'),
                                'has-success': fields.country && fields.country
                                    .valid
                            }">
                            <label for="country" class="col-form-label text-md-right"
                                :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.location-setting.columns.country') }}</label>
                            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                                <input type="text" v-model="form.country" v-validate="''"
                                    @input="validate($event)" class="form-control"
                                    :class="{
                                        'form-control-danger': errors.has('country'),
                                        'form-control-success': fields.country && fields
                                            .country.valid
                                    }"
                                    id="country" name="country"
                                    placeholder="{{ trans('admin.location-setting.columns.country') }}">
                                <div v-if="errors.has('country')" class="form-control-feedback form-text" v-cloak>
                                    @{{ errors.first('country') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6">
                        <div id="map" style="height:300px; width: 100%; margin:10px;"></div>
                    </div>
                </div>

                <div class="card-footer col-6 text-center">
                    <button type="submit" class="btn btn-primary" :disabled="submiting">
                        <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                        {{ trans('brackets/admin-ui::admin.btn.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
