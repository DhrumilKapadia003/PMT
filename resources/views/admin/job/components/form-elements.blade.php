<div class="row">
    @if (auth()->user()->hasRole('Administrator'))
        <div class="col-md-6">
    @endif

    @if ($vendorpermission || auth()->guard('admin')->user()->id == 1)

        @if ($vendorpermission)
            <div class="col-md-6">
            @else
                {{-- <div> --}}
        @endif

        @if (auth()->user()->hasRole('Vendor'))
            <div class="form-group row align-items-center"
                :class="{
                    'has-danger': errors.has('provider_ids'),
                    'has-success': fields.provider_ids && fields.provider_ids.valid
                }">
                <label for="provider_ids" class="col-form-label text-md-right"
                    :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Provider') }}</label>
                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                    <multiselect v-model="form.provider_ids" id="provider_ids" name="provider_ids"
                        placeholder="Select a Provider" label="name" track-by="id"
                        :options="{{ $providers->toJson() }}" @input="onProviderSelected" open-direction="bottom">
                    </multiselect>
                    <div v-if="errors.has('provider_ids')" class="form-control-feedback form-text" v-cloak>
                        @{{ errors.first('provider_ids') }}</div>
                </div>
            </div>
        @else
            <div class="form-group row align-items-center"
                :class="{
                    'has-danger': errors.has('provider_ids'),
                    'has-success': fields.provider_ids && fields.provider_ids.valid
                }">
                <label for="provider_ids" class="col-form-label text-md-right"
                    :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Provider') }}</label>
                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                    <multiselect v-model="form.provider_ids" id="provider_ids" name="provider_ids"
                        v-validate="'required'" placeholder="Select a Provider" label="name" track-by="id"
                        :options="{{ $providers->toJson() }}" @input="onProviderSelected" open-direction="bottom">
                    </multiselect>
                    <div v-if="errors.has('provider_ids')" class="form-control-feedback form-text" v-cloak>
                        @{{ errors.first('provider_ids') }}</div>
                </div>
            </div>
        @endif

    @endif

    @if ($providerpermission || auth()->guard('admin')->user()->id === 1 || $vendorpermission)

        @if ($providerpermission)
            <div class="col-md-6">
            @else
        @endif
        <input type="hidden" v-model="form.provider_ids" id="provider_ids" name="provider_ids" />

        @if (auth()->user()->hasRole('Provider') || auth()->user()->hasRole('Administrator'))
            <div class="form-group row align-items-center"
                :class="{ 'has-danger': errors.has('vendor_id'), 'has-success': fields.vendor_id && fields.vendor_id.valid }">
                <label for="vendor_id" class="col-form-label text-md-right"
                    :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Vendors') }}</label>
                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                    <multiselect v-model="form.vendor_id" id="vendor_id" name="vendor_id" placeholder="Select a Vendor"
                        label="name" track-by="id" :options="vendors ?? []" open-direction="bottom"></multiselect>
                    <div v-if="errors.has('vendor_id')" class="form-control-feedback form-text" v-cloak>
                        @{{ errors.first('vendor_id') }}</div>
                </div>
            </div>
        @else
            <input v-model="form.vendor_id" class="form-control d-none" name="vendor_id">
        @endif

    @endif


    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('customer_id'), 'has-success': fields.customer_id && fields.customer_id.valid }">
        <label for="customer_id" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Rider') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <multiselect v-model="form.customer_id" placeholder="Select a Customer" id="customer_id" name="customer_id"
                v-validate="'required'" :custom-label="job ? getFullNameLabel : getFirstNameLabel" track-by="id"
                :options="customers ?? []" open-direction="bottom"></multiselect>
            <div v-if="errors.has('customer_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('customer_id') }}
            </div>
            <div class="form-group mt-3">
                <input type="checkbox" id="customer_address" v-model="form.customer_address_checked"
                    class="form-check-input" :disabled="isCheckboxDisabled">
                <label for="customer_address" class="form-check-label">Customer Address</label>
            </div>
        </div>
        @if ($providerpermission)
            <a class="btn btn-primary btn-spinner btn-sm pull-right m-b-0"
                href="{{ url('admin/customers/create/2?provider=1') }}" role="button"><i class="fa fa-plus"></i>&nbsp;
                {{ trans('admin.customer.actions.create') }}</a>
        @endif


    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('category_id'), 'has-success': fields.category_id && fields.category_id.valid }">
        <label for="category_id" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Service Category') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <multiselect v-model="form.category_id" placeholder="Select a Service Category" id="category_id"
                name="category_id" v-validate="'required'" label="category_name" track-by="id"
                :options="{{ $servicecategories->toJson() }}" open-direction="bottom"></multiselect>
            <div v-if="errors.has('category_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('category_id') }}
            </div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('service_id'), 'has-success': fields.service_id && fields.service_id.valid }">
        <label for="service_id" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Service') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <multiselect v-model="form.service_id" placeholder="Select a Service" id="service_id" name="service_id"
                v-validate="'required'" label="service_name" track-by="id" :options="services ?? []"
                open-direction="bottom" @onchange="onchangeservice"></multiselect>
            <div v-if="errors.has('service_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('service_id') }}
            </div>
        </div>
    </div>
    <div class="form-group row align-items-center"
        :class="{
            'has-danger': errors.has('special_assistant_id'),
            'has-success': fields.special_assistant_id && fields
                .special_assistant_id.valid
        }">
        <label for="special_assistant_id" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Special Assistance') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <multiselect v-model="form.special_assistant_id" :options="specialassistants" :multiple="true"
                track-by="id" label="name" placeholder="Select a Special Assistance" open-direction="bottom" />

            <div v-if="errors.has('special_assistant_id')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('special_assistant_id') }}</div>
        </div>
    </div>

    <template>
        <div>
            <div class="form-group row align-items-center"
                :class="{
                    'has-danger': errors.has('pickup_address'),
                    'has-success': fields.pickup_address && fields.pickup_address.valid
                }">
                <label for="pickup_address" class="col-form-label text-md-right"
                    :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Pickup Address') }}</label>
                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'" style="position: relative;">
                    <input v-model="form.pickup_address" ref="pickupAddress" class="form-control"
                        id="pickup_address" name="pickup_address" placeholder="{{ trans('Pickup Address') }}"
                        @blur="searchPlaces('pickup')" required>
                    <button type="button" class="btn btn-sm btn-dark location-icon" @click="openLocationPopup">
                        Set Picup Address
                    </button>
                    <div v-if="errors.has('pickup_address')" class="form-control-feedback form-text" v-cloak>
                        @{{ errors.first('pickup_address') }}
                    </div>
                </div>
            </div>

            <!-- Bootstrap Modal -->
            <div class="modal fade" id="locationModal" tabindex="-1" role="dialog"
                aria-labelledby="locationModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="locationModalLabel">Set Pickup Address</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                                @click="closePopup">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="d-flex justify-content-center align-items-center">
                                <div id="map2" style="height: 300px; width: 100%; margin: 10px;"></div>
                            </div>
                        </div>
                        {{-- {{ dd('sdfg') }} --}}
                        <div class="modal-footer d-flex">
                            <button type="button" class="btn btn-outline-success" data-dismiss="modal"
                                @click="setPickupAddress">Set</button>
                            <button type="button" class="btn btn-outline-danger" data-dismiss="modal"
                                @click="closePopup">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('drop_location'), 'has-success': fields.drop_location && fields.drop_location.valid }">
        <label for="drop_location" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Drop Address') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <div v-for="(dropLocation, index) in form.drop_locations" :key="index">
                <input v-model="dropLocation.drop_location" :ref="`dropLocationInput_${index}`" class="form-control"
                    :id="`drop_location_${index}`" :name="`drop_location_${index}`"
                    placeholder="{{ trans('Drop Address') }}" required>
                <button type="button" class="btn btn-sm btn-dark location-icon" @click="opendroplocation(index)">
                    Set Drop Address
                </button>

                <!-- <div v-if="errors.has(`drop_location_${index}`)" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first(`drop_location_${index}`) }}</div> -->
                <div v-if="errors.has(`drop_locations_${index}`)" class="form-control-feedback form-text has-danger"
                    style="color: #FE3F61; font-weight: 500;" v-cloak>
                    @{{ errors.first(`drop_locations_${index}`) }}
                </div>

                <div class="d-flex justify-content-end mt-2">
                    <button v-if="index >= 1" type="button" class="btn btn-danger"
                        @click="removeDropLocation(index)">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
        <button class="btn btn-primary" type="button" @click="addDropLocation">Add Drop Location</button>
    </div>

    {{-- Modal --}}
    <div class="modal fade" id="droplocation" tabindex="-1" role="dialog" aria-labelledby="locationModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="locationModalLabel">Set Drop location</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        @click="closePopup2">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="d-flex justify-content-center align-items-center">
                        <div id="map3" style="height: 300px; width: 100%; margin: 10px;"></div>
                    </div>
                </div>
                <div class="modal-footer d-flex">
                    <button type="button" class="btn btn-outline-success" data-dismiss="modal"
                        @click="setDropAddress">Set</button>
                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal"
                        @click="closePopup2">Cancel</button>
                </div>
            </div>
        </div>
    </div>

</div>
<div class="col-md-6">

    <div class="d-flex justify-content-center align-items-center">
        <div id="map" style="height:300px; width: 400px; margin:10px;"></div>
        <!-- <div id="time-display" style="margin-top: 10px; font-weight: bold;"></div>  -->

    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('price'), 'has-success': fields.price && fields.price.valid }">
        <label for="price" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('price') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.price" v-validate="''" @input="validate($event)"
                class="form-control"
                :class="{
                    'form-control-danger': errors.has('price'),
                    'form-control-success': fields.price && fields.price
                        .valid
                }"
                id="price" name="price" placeholder="{{ trans('price') }}">
            {{-- <div v-if="formError" class="alert alert-danger">
                @{{ formError }}
            </div> --}}

            <div v-if="errors.has('vendor_contract')" class="form-control-feedback form-text text-danger text-bold"
                v-cloak>@{{ errors.first('vendor_contract') }}
            </div>

            <div v-if="errors.has('special_assistant_contract')"
                class="form-control-feedback form-text text-danger text-bold" v-cloak>@{{ errors.first('special_assistant_contract') }}
            </div>

            <div v-if="errors.has('price')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price') }}
            </div>
        </div>
    </div>

    <template>
        <div v-if="!form.is_it_subscription" class="form-group row align-items-center"
            :class="{ 'has-danger': errors.has('job_date'), 'has-success': fields.job_date && fields.job_date.valid }">
            <label for="job_date" class="col-form-label text-md-right"
                :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">
                {{ trans('admin.job.columns.job_date') }}
            </label>
            <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
                <div class="input-group input-group--custom" style="flex-wrap: inherit;">
                    <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                    <datetime v-model="form.job_date" :config="datePickerConfig" v-validate="'required'"
                        style="display:block;width:100%;height: calc(1.5em + 0.75rem + 2px);padding: 0.375rem 0.75rem;font-size: 0.875rem;font-weight: 400;line-height: 1.5;color: #5c6873;background-color: #fff;background-clip: padding-box;border: 1px solid #e4e7ea;
                        border-radius: 0.25rem;border: 1px solid #b9c8de;"
                        class="flatpickr"
                        :class="{
                            'form-control-danger': errors.has('job_date'),
                            'form-control-success': fields.job_date &&
                                fields.job_date.valid
                        }"
                        id="job_date" name="job_date"
                        placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_date') }}">
                    </datetime>


                </div>
                <div v-if="errors.has('job_date')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('job_date') }}
                </div>
            </div>
        </div>
    </template>

    {{-- {{ dd($time_format) }} --}}

    <div v-if="!form.is_it_subscription" class="form-group row align-items-center"
        :class="{
            'has-danger': errors.has('scheduled_time'),
            'has-success': fields.scheduled_time && fields.scheduled_time
                .valid
        }">
        <label for="scheduled_time" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Job Time') }}</label>
        <div v-if = "form.time_format == 'HH:mm'">
            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'" style="margin-left: -13px;">
                <Timepicker v-if="!form.is_it_subscription" v-model="form.scheduled_time" format="HH:mm"
                    :minute-interval="1" :key="timePickerKey"
                    style="width: 343px; margin-left: 15px; margin-top: 11px;" placeholder="Select Time"
                    :class="{
                        'form-control-danger': errors.has('scheduled_time'),
                        'form-control-success': fields.scheduled_time && fields.scheduled_time.valid
                    }"
                    id="scheduled_time" name="scheduled_time" @change="validate($event)" />

                <div v-if="errors.has('scheduled_time')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('scheduled_time') }}
                </div>

            </div>

        </div>

        <div v-else = "form.time_format == 'hh:mm A'">
            <div v-if="!form.is_it_subscription" class="form-group row align-items-center"
                :class="{
                    'has-danger': errors.has('scheduled_time'),
                    'has-success': fields.scheduled_time && fields.scheduled_time
                        .valid
                }">
                {{-- <label for="scheduled_time" class="col-form-label text-md-right"
                    :class="isFormLocalized ? 'col-md-4' : 'col-md-2'"></label> --}}
                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                    {{-- <label for="scheduled_time">{{ trans('Scheduled Time') }}</label> --}}

                    <Timepicker v-if="!form.is_it_subscription" v-model="scheduledTime12Hour" format="hh:mm A"
                        :minute-interval="1" style="width: 343px; margin-left: 15px !important; margin-top: 11px;"
                        placeholder="Select Time" :key="timePickerKey"
                        :class="{
                            'form-control-danger': errors.has('scheduled_time'),
                            'form-control-success': fields.scheduled_time && fields.scheduled_time.valid
                        }"
                        id="scheduled_time" name="scheduled_time" @change="validate($event)" />

                    <div v-if="errors.has('scheduled_time')" class="form-control-feedback form-text" v-cloak>
                        @{{ errors.first('scheduled_time') }}
                    </div>
                </div>

            </div>

        </div>
    </div>

    @if (auth()->user()->hasRole('Vendor'))
        <div class="form-group row align-items-center d-none"
            :class="{ 'has-danger': errors.has('route_id'), 'has-success': fields.route_id && fields.route_id.valid }">
            <label for="route_id" class="col-form-label text-md-right"
                :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Route') }}</label>
            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <multiselect v-model="form.route_id" placeholder="Select a Route" label="name" track-by="id"
                    :options="routes ?? []" :multiple="false" open-direction="bottom">
                </multiselect>

                <div v-if="errors.has('route_id')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('route_id') }}
                </div>
            </div>
        </div>
    @else
        <div class="form-group row align-items-center"
            :class="{ 'has-danger': errors.has('route_id'), 'has-success': fields.route_id && fields.route_id.valid }">
            <label for="route_id" class="col-form-label text-md-right"
                :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Route') }}</label>
            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <multiselect v-model="form.route_id" :options="routes" label="name" track-by="id"
                    @input="onRouteSelected" />


                <div v-if="errors.has('route_id')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('route_id') }}
                </div>
            </div>
        </div>
    @endif


    <div class="form-group row" v-if="selectedRouteDetails">
        <label class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">Route
            Details</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <div v-if="selectedRouteDetails.driver_name" class="mb-2">
                <strong>Driver:</strong> @{{ selectedRouteDetails.driver_name }}
            </div>
            <div v-if="selectedRouteDetails.assistant_name" class="mb-2">
                <strong>Assistant:</strong> @{{ selectedRouteDetails.assistant_name }}
            </div>
            <div v-if="selectedRouteDetails.vehicle_name" class="mb-2">
                <strong>Vehicle:</strong> @{{ selectedRouteDetails.vehicle_name }}
            </div>
        </div>
    </div>

    <div class="form-group row"
        :class="{
            'has-danger': errors.has('is_it_subscription'),
            'has-success': fields.is_it_subscription && fields
                .is_it_subscription.valid
        }">
        <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-9'">
            <input class="form-check-input" id="is_it_subscription" type="checkbox"
                v-model="form.is_it_subscription" v-validate="''" data-vv-name="is_it_subscription"
                name="is_it_subscription_fake_element">
            <label class="form-check-label" for="is_it_subscription">
                {{ trans('Subscription') }}
            </label>
            <input type="hidden" name="is_it_subscription" :value="form.is_it_subscription">
            <div v-if="errors.has('is_it_subscription')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('is_it_subscription') }}</div>
        </div>
    </div>

    <div v-if="form.is_it_subscription" class="form-group row align-items-center"
        :class="{
            'has-danger': errors.has('start_date_time'),
            'has-success': fields.start_date_time && fields.start_date_time
                .valid
        }">
        <label for="start_date_time" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Start Date & Time') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
            <div class="input-group input-group--custom">
                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                <datetime v-model="form.start_date_time" :config="datePickerConfig" v-validate="'required'"
                    class="flatpickr"
                    :class="{
                        'form-control-danger': errors.has('start_date_time'),
                        'form-control-success': fields
                            .start_date_time && fields.start_date_time.valid
                    }"
                    id="start_date_time" name="start_date_time"
                    placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_date') }}">
                </datetime>
            </div>
            <div v-if="errors.has('start_date_time')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('start_date_time') }}</div>
        </div>
    </div>

    <div v-if="form.is_it_subscription" class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('end_date_time'), 'has-success': fields.end_date_time && fields.end_date_time.valid }">
        <label for="end_date_time" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('End Date & Time') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
            <div class="input-group input-group--custom">
                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                <datetime v-model="form.end_date_time" :config="datePickerConfig" v-validate="'required'"
                    class="flatpickr"
                    :class="{
                        'form-control-danger': errors.has('end_date_time'),
                        'form-control-success': fields.end_date_time && fields.end_date_time.valid
                    }"
                    id="end_date_time" name="end_date_time"
                    placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_date') }}">
                </datetime>

            </div>
            <div v-if="errors.has('end_date_time')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('end_date_time') }}</div>
        </div>
    </div>

    {{-- <div v-if="form.is_it_subscription" class="form-group row align-items-center"
        :class="{
            'has-danger': errors.has('subscription_scheduled_time'),
            'has-success': fields.subscription_scheduled_time &&
                fields.subscription_scheduled_time.valid
        }">
        <label for="        " class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Schedule Time') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <div v-if = "form.time_format == 'HH:mm'">
                <Timepicker v-model="form.scheduled_time" format="HH:mm" :minute-interval="1"
                    style="width: 343px; margin-left: 15px; margin-top: 11px;" placeholder="Select Time"
                    :key="timePickerKey"
                    :class="{
                        'form-control-danger': errors.has('scheduled_time'),
                        'form-control-success': fields.scheduled_time && fields.scheduled_time.valid
                    }"
                    id="scheduled_time" name="scheduled_time" @change="validate($event)" />

                <div v-if="errors.has('scheduled_time')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('scheduled_time') }}
                </div>
            </div>

            <div v-else = "form.time_format == 'hh:mm A'">
                <Timepicker v-model="scheduledTime12Hour" format="hh:mm A" :minute-interval="1"
                    :key="timePickerKey" style="width: 343px; margin-left: 15px !important; margin-top: 11px;"
                    placeholder="Select Time"
                    :class="{
                        'form-control-danger': errors.has('scheduled_time'),
                        'form-control-success': fields.scheduled_time && fields.scheduled_time.valid
                    }"
                    id="subscription_scheduled_time" name="scheduled_time" @change="validate($event)" />
            </div>



            <div v-if="errors.has('subscription_scheduled_time')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('subscription_scheduled_time') }}</div>
        </div>
    </div> --}}

    <div v-if="form.is_it_subscription" class="form-group row align-items-center"
        :class="{
            'has-danger': errors.has('scheduled_time'),
            'has-success': fields.scheduled_time && fields.scheduled_time
                .valid
        }">
        <label for="scheduled_time" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Schedule Time') }}</label>
        <div v-if = "form.time_format == 'HH:mm'">
            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'" style="margin-left: -13px;">
                <Timepicker v-if="form.is_it_subscription" v-model="form.scheduled_time" format="HH:mm"
                    :minute-interval="1" :key="timePickerKey"
                    style="width: 343px; margin-left: 15px; margin-top: 11px;" placeholder="Select Time"
                    :class="{
                        'form-control-danger': errors.has('scheduled_time'),
                        'form-control-success': fields.scheduled_time && fields.scheduled_time.valid
                    }"
                    id="scheduled_time" name="scheduled_time" @change="validate($event)" />

                <div v-if="errors.has('scheduled_time')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('scheduled_time') }}
                </div>

            </div>

        </div>

        <div v-else = "form.time_format == 'hh:mm A'">
            <div v-if="form.is_it_subscription" class="form-group row align-items-center"
                :class="{
                    'has-danger': errors.has('scheduled_time'),
                    'has-success': fields.scheduled_time && fields.scheduled_time
                        .valid
                }">
                {{-- <label for="scheduled_time" class="col-form-label text-md-right"
                    :class="isFormLocalized ? 'col-md-4' : 'col-md-2'"></label> --}}
                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                    {{-- <label for="scheduled_time">{{ trans('Scheduled Time') }}</label> --}}

                    <Timepicker v-if="form.is_it_subscription" v-model="scheduledTime12Hour" format="hh:mm A"
                        :minute-interval="1" style="width: 343px; margin-left: 15px !important; margin-top: 11px;"
                        placeholder="Select Time" :key="timePickerKey"
                        :class="{
                            'form-control-danger': errors.has('scheduled_time'),
                            'form-control-success': fields.scheduled_time && fields.scheduled_time.valid
                        }"
                        id="scheduled_time" name="scheduled_time" @change="validate($event)" />

                    <div v-if="errors.has('scheduled_time')" class="form-control-feedback form-text" v-cloak>
                        @{{ errors.first('scheduled_time') }}
                    </div>
                </div>

            </div>

        </div>
    </div>
    <div v-if="form.is_it_subscription" class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('days'), 'has-success': fields.days && fields.days.valid }">
        <div class="day-selector">
            <input type="checkbox" id="sunday" v-model="form.days.sunday" :value="1">
            <label for="sunday">Su</label>

            <input type="checkbox" id="monday" v-model="form.days.monday" :value="1">
            <label for="monday">Mo</label>

            <input type="checkbox" id="tuesday" v-model="form.days.tuesday" :value="1">
            <label for="tuesday">Tu</label>

            <input type="checkbox" id="wednesday" v-model="form.days.wednesday" :value="1">
            <label for="wednesday">We</label>

            <input type="checkbox" id="thursday" v-model="form.days.thursday" :value="1">
            <label for="thursday">Th</label>

            <input type="checkbox" id="friday" v-model="form.days.friday" :value="1">
            <label for="friday">Fr</label>

            <input type="checkbox" id="saturday" v-model="form.days.saturday" :value="1">
            <label for="saturday">Sa</label>
        </div>
        <div v-if="errors.has('days')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('days') }}</div>
    </div>
    <div class="" v-if="showDocumentUploader">

        @if (isset($job->id))
            @include('brackets/admin-ui::admin.includes.media-uploader', [
                'mediaCollection' => app(App\Models\Job::class)->getMediaCollection('document'),
                'media' => $job->getThumbs200ForCollection('document'),
                'label' => 'Document',
            ])
            <div v-if="errors.has('Document')" class="form-control-feedback form-text alert alert-danger mt-2"
                v-cloak>@{{ errors.first('document') }}</div>
        @else
            @include('brackets/admin-ui::admin.includes.media-uploader', [
                'mediaCollection' => app(App\Models\Job::class)->getMediaCollection('document'),
                'label' => 'Document',
            ])
            <div v-if="errors.has('Document')" class="form-control-feedback form-text alert alert-danger mt-2"
                v-cloak>@{{ errors.first('document') }}</div>
        @endif

    </div>

    <div v-if="showDocumentUploader" class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('description'), 'has-success': fields.description && fields.description.valid }">
        <label for="description" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-6' : 'col-md-3'">{{ trans('Description') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <textarea v-model="form.description" v-validate="''" @input="validate($event)" class="form-control"
                :class="{
                    'form-control-danger': errors.has('description'),
                    'form-control-success': fields.description && fields
                        .description.valid
                }"
                id="description" name="description" placeholder="{{ trans('Enter the Description') }}"></textarea>
            <div v-if="errors.has('description')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('description') }}</div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('notes'), 'has-success': fields.notes && fields.notes.valid }">
        <label for="notes" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Notes') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.notes" @input="validate($event)" class="form-control"
                :class="{
                    'form-control-danger': errors.has('notes'),
                    'form-control-success': fields.notes && fields.notes
                        .valid
                }"
                id="notes" name="notes" placeholder="{{ trans('Notes') }}">
            {{-- <div v-if="formError" class="alert alert-danger">
                @{{ formError }}
            </div> --}}

            {{-- <div v-if="errors.has('vendor_contract')" class="form-control-feedback form-text text-danger text-bold" v-cloak>
                @{{ errors.first('vendor_contract') }}
            </div>

            <div v-if="errors.has('special_assistant_contract')"
                class="form-control-feedback form-text text-danger text-bold" v-cloak>@{{ errors.first('special_assistant_contract') }}
            </div> --}}

            <div v-if="errors.has('notes')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('notes') }}
            </div>
        </div>
    </div>

</div>
