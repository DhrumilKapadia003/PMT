
@if (auth()->guard('admin')->user()->id == 1)

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('name'), 'has-success': fields.name && fields.name.valid }">
        <label for="name" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vendor.columns.name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.name" v-validate="'required'" @input="validate($event)" class="form-control"
                :class="{ 'form-control-danger': errors.has('name'), 'form-control-success': fields.name && fields.name.valid }"
                id="name" name="name" placeholder="{{ trans('admin.vendor.columns.name') }}">
            <div v-if="errors.has('name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('name') }}</div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('email'), 'has-success': fields.email && fields.email.valid }">
        <label for="email" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vendor.columns.email') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.email" v-validate="'required|email'" @input="validate($event)"
                class="form-control"
                :class="{ 'form-control-danger': errors.has('email'), 'form-control-success': fields.email && fields.email
                    .valid }"
                id="email" name="email" placeholder="{{ trans('admin.vendor.columns.email') }}">
            <div v-if="errors.has('email')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('email') }}</div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('password'), 'has-success': fields.password && fields.password.valid }">
        <label for="password" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.admin-user.columns.password') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="password" v-model="form.password" v-validate="'min:7'" @input="validate($event)"
                class="form-control"
                :class="{ 'form-control-danger': errors.has('password'), 'form-control-success': fields.password && fields
                        .password.valid }"
                id="password" name="password" placeholder="{{ trans('admin.admin-user.columns.password') }}"
                ref="password">
            <div v-if="errors.has('password')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('password') }}
            </div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('code'), 'has-success': fields.code && fields.code.valid }">
        <label for="code" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('code') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.code" v-validate="'required'" @input="validate($event)"
                class="form-control"
                :class="{ 'form-control-danger': errors.has('code'), 'form-control-success': fields.code && fields.code.valid }"
                id="code" name="code" placeholder="{{ trans('code') }}">
            <div v-if="errors.has('code')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('code') }}</div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('agency'), 'has-success': fields.agency && fields.agency.valid }">
        <label for="agency" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('agency') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.agency" v-validate="'required'" @input="validate($event)"
                class="form-control"
                :class="{ 'form-control-danger': errors.has('agency'), 'form-control-success': fields.agency && fields.agency
                        .valid }"
                id="agency" name="agency" placeholder="{{ trans('agency') }}">
            <div v-if="errors.has('agency')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('agency') }}
            </div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('number'), 'has-success': fields.number && fields.number.valid }">
        <label for="number" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vendor.columns.number') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.number" v-validate="'required'" @input="validate($event)"
                class="form-control"
                :class="{ 'form-control-danger': errors.has('number'), 'form-control-success': fields.number && fields.number
                        .valid }"
                id="number" name="number" placeholder="{{ trans('admin.vendor.columns.number') }}">
            <div v-if="errors.has('number')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('number') }}
            </div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('address'), 'has-success': fields.address && fields.address.valid }">
        <label for="address" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vendor.columns.address') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <div>
                <textarea class="form-control" v-model="form.address" v-validate="''" id="address" name="address"></textarea>
            </div>
            <div v-if="errors.has('address')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('address') }}
            </div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
        <label for="status" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vehicle.columns.status') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <div class="form-check form-check-inline align-items-center">
                <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status"
                    name="status" id="statusYes" value="1">
                <label class="form-check-label" for="statusYes">Active</label>
            </div>
            <div class="form-check form-check-inline align-items-center">
                <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status"
                    name="status" id="statusNo" value="0">
                <label class="form-check-label" for="statusNo">In-active</label>
            </div>
            <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}
            </div>
        </div>
    </div>

    <div class="form-group">
        @if (isset($vendor->id))
            @include('brackets/admin-ui::admin.includes.media-uploader', [
                'mediaCollection' => app(App\Models\Vendor::class)->getMediaCollection('image'),
                'media' => $vendor->getThumbs200ForCollection('image'),
                'label' => 'Contract Document',
            ])
            <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2" v-cloak>
                @{{ errors.first('image') }}</div>
        @else
            @include('brackets/admin-ui::admin.includes.media-uploader', [
                'mediaCollection' => app(App\Models\Vendor::class)->getMediaCollection('image'),
                'label' => 'Contract Document',
            ])
            <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2" v-cloak>
                @{{ errors.first('image') }}</div>
        @endif
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('contract_start_date'), 'has-success': fields.contract_start_date && fields
                .contract_start_date.valid }">
        <label for="contract_start_date" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant.columns.contract_start_date') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
            <div class="input-group input-group--custom">
                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                <datetime v-model="form.contract_start_date" :config="datePickerConfig" v-validate="''"
                    class="flatpickr"
                    :class="{ 'form-control-danger': errors.has('contract_start_date'), 'form-control-success': fields
                            .contract_start_date && fields.contract_start_date.valid }"
                    id="contract_start_date" name="contract_start_date"
                    placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_date') }}"></datetime>
            </div>
            <div v-if="errors.has('contract_start_date')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('contract_start_date') }}</div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('contract_end_date'), 'has-success': fields.contract_end_date && fields
                .contract_end_date.valid }">
        <label for="contract_end_date" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant.columns.contract_end_date') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
            <div class="input-group input-group--custom">
                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                <datetime v-model="form.contract_end_date" :config="datePickerConfig" v-validate="''"
                    class="flatpickr"
                    :class="{ 'form-control-danger': errors.has('contract_end_date'), 'form-control-success': fields
                            .contract_end_date && fields.contract_end_date.valid }"
                    id="contract_end_date" name="contract_end_date"
                    placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_date') }}"></datetime>
            </div>
            <div v-if="errors.has('contract_end_date')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('contract_end_date') }}</div>
        </div>
    </div>

@endif

@if (auth()->guard('admin')->user()->id != 1)

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('name'), 'has-success': fields.name && fields.name.valid }">
        <label for="name"
            class="col-form-label text-md-right col-md-2">{{ trans('admin.vendor.columns.name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <input type="text" v-model="form.name" v-validate="'required'" @input="validate($event)"
                class="form-control"
                :class="{ 'form-control-danger': errors.has('name'), 'form-control-success': fields.name && fields.name.valid }"
                id="name" name="name" placeholder="{{ trans('admin.vendor.columns.name') }}">
            <div v-if="errors.has('name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('name') }}
            </div>
        </div>
    </div>

    <div class="form-group">
        @if (isset($vendor->id))
            @include('brackets/admin-ui::admin.includes.media-uploader', [
                'mediaCollection' => app(App\Models\Vendor::class)->getMediaCollection('image'),
                'media' => $vendor->getThumbs200ForCollection('image'),
                'label' => 'Contract Document',
            ])
            <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2" v-cloak>
                @{{ errors.first('image') }}</div>
        @else
            @include('brackets/admin-ui::admin.includes.media-uploader', [
                'mediaCollection' => app(App\Models\Vendor::class)->getMediaCollection('image'),
                'label' => 'Contract Document',
            ])
            <div v-if="errors.has('image')" class="form-control-feedback form-text alert alert-danger mt-2" v-cloak>
                @{{ errors.first('image') }}</div>
        @endif
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('contract_start_date'), 'has-success': fields.contract_start_date && fields
                .contract_start_date.valid }">
        <label for="contract_start_date" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant.columns.contract_start_date') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
            <div class="input-group input-group--custom">
                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                <datetime v-model="form.contract_start_date" :config="datePickerConfig" v-validate="''"
                    class="flatpickr"
                    :class="{ 'form-control-danger': errors.has('contract_start_date'), 'form-control-success': fields
                            .contract_start_date && fields.contract_start_date.valid }"
                    id="contract_start_date" name="contract_start_date"
                    placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_date') }}"></datetime>
            </div>
            <div v-if="errors.has('contract_start_date')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('contract_start_date') }}</div>
        </div>
    </div>

    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('contract_end_date'), 'has-success': fields.contract_end_date && fields
                .contract_end_date.valid }">
        <label for="contract_end_date" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.assistant.columns.contract_end_date') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-sm-8'">
            <div class="input-group input-group--custom">
                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                <datetime v-model="form.contract_end_date" :config="datePickerConfig" v-validate="''"
                    class="flatpickr"
                    :class="{ 'form-control-danger': errors.has('contract_end_date'), 'form-control-success': fields
                            .contract_end_date && fields.contract_end_date.valid }"
                    id="contract_end_date" name="contract_end_date"
                    placeholder="{{ trans('brackets/admin-ui::admin.forms.select_a_date') }}"></datetime>
            </div>
            <div v-if="errors.has('contract_end_date')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('contract_end_date') }}</div>
        </div>
    </div>

        <div v-for="(cityPrice, index) in form.city_prices" :key="index">

            <div class="form-group row align-items-center">
                <label class="col-form-label text-md-right col-md-2">{{ trans('City') }}</label>
                <div class="col-md-2.5"
                    :class="{ 'has-danger': errors.has(`city_prices.${index}.city_id`), 'has-success': fields.city_prices &&
                            fields.city_prices[index] && fields.city_prices[index].city_id && fields.city_prices[index]
                            .city_id.valid }">
                    <select v-model="cityPrice.city_id" class="form-control">
                        <option selected disabled>Select a City</option>
                        @foreach ($cities as $city)
                            <option :value="{{ $city->id }}">{{ $city->name }}</option>
                        @endforeach
                    </select>
                    <div v-if="errors.has(`city_prices.${index}.city_id`)" class="form-control-feedback form-text"
                        v-cloak>@{{ errors.first(`city_prices.${index}.city_id`) }}</div>
                </div>

                <label class="col-form-label text-md-right col-md-1">{{ trans('Service') }}</label>
                <div class="col-md-2.5"
                    :class="{ 'has-danger': errors.has(`city_prices.${index}.service_id`), 'has-success': fields.city_prices &&
                            fields.city_prices[index] && fields.city_prices[index].service_id && fields.city_prices[
                                index].service_id.valid }">
                    <select v-model="cityPrice.service_id" class="form-control">
                        <option selected disabled>Select a Service</option>
                        @foreach ($services as $cat)
                            <option :value="{{ $cat->id }}">{{ $cat->service_name }}</option>
                        @endforeach
                    </select>
                    <div v-if="errors.has(`city_prices.${index}.service_id`)" class="form-control-feedback">
                        @{{ errors.first(`city_prices.${index}.service_id`) }}</div>
                </div>

                <div class="form-group row align-items-center mt-3"
                    :class="{ 'has-danger': errors.has('city_prices.${index}.price_type'), 'has-success': fields.city_prices &&
                            fields.city_prices[index] && fields.city_prices[index].price_type && fields.city_prices[
                                index].price_type.valid }">
                    <label for="price_type" class="col-form-label text-md-right"
                        :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Price Type') }}</label>
                    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                        <select v-model="cityPrice.price_type" v-validate="'required'" class="form-control"
                            :class="{ 'form-control-danger': errors.has(
                                `city_prices.${index}.price_type`), 'form-control-success': fields.city_prices && fields
                                    .city_prices[index] && fields.city_prices[index].price_type && fields.city_prices[
                                        index].price_type.valid }"
                            id="price_type" name="price_type">
                            <option disabled value="">Select a Price Type</option>
                            @foreach ($pricetypes as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                        <div v-if="errors.has(`city_prices.${index}.price_type`)" :class="form - control - feedback">
                            @{{ errors.first(`city_prices.${index}.price_type`) }}</div>
                    </div>
                </div>

                <div class="row data container">
                    <div v-if="cityPrice.price_type == '2'" class="form-group row align-items-center"
                        :class="{
                            'has-danger': errors.has(`city_prices.${index}.base_price`),
                            'has-success': fields.city_prices && fields.city_prices[index] && fields.city_prices[index]
                                .base_price && fields.city_prices[index].base_price.valid
                        }">
                        <label for="base_price"
                            class="col-form-label text-md-right">{{ trans('Base Price') }}</label>
                        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                            <input type="text" v-model="cityPrice.base_price" v-validate="'required|decimal'"
                                @input="validate($event)" class="form-control"
                                :class="{
                                    'form-control-danger': errors.has(`city_prices.${index}.base_price`),
                                    'form-control-success': fields.city_prices && fields.city_prices[index] && fields
                                        .city_prices[index].base_price && fields.city_prices[index].base_price.valid
                                }"
                                id="base_price" name="base_price" placeholder="{{ trans('Base Price') }}">
                            <div v-if="errors.has(`city_prices.${index}.base_price`)" :class="form - control - feedback">
                                @{{ errors.first(`city_prices.${index}.base_price`) }}
                            </div>
                        </div>
                    </div>

                    <div v-if="cityPrice.price_type == '2'" class="form-group row align-items-center"
                        :class="{ 'has-danger': errors.has('visit_price'), 'has-success': fields.visit_price && fields
                                .visit_price.valid }">
                        <label for="visit_price" class="col-form-label text-md-right"
                            :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Visit Price') }}</label>
                        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                            <input type="text" v-model="cityPrice.visit_price" v-validate="'required|decimal'"
                                @input="validate($event)" class="form-control"
                                :class="{ 'form-control-danger': errors.has('visit_price'), 'form-control-success': fields
                                        .visit_price && fields.visit_price.valid }"
                                id="visit_price" name="visit_price" placeholder="{{ trans('Visit Price') }}">
                            <div v-if="errors.has(`city_prices.${index}.visit_price`)" :class="form - control - feedback">
                                @{{ errors.first(`city_prices.${index}.visit_price`) }}</div>
                        </div>
                    </div>

                    <div v-if="cityPrice.price_type == '2'" class="form-group row align-items-center"
                        :class="{ 'has-danger': errors.has('price_per_mile'), 'has-success': fields.price_per_mile && fields
                                .price_per_mile.valid }">
                        <label for="price_per_mile" class="col-form-label text-md-right"
                            :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Price Per mile') }}</label>
                        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                            <input type="text" v-model="cityPrice.price_per_mile" v-validate="'required|decimal'"
                                @input="validate($event)" class="form-control"
                                :class="{ 'form-control-danger': errors.has('price_per_mile'), 'form-control-success': fields
                                        .price_per_mile && fields.price_per_mile.valid }"
                                id="price_per_mile" name="price_per_mile"
                                placeholder="{{ trans('Price Per mile') }}">
                            <div v-if="errors.has(`city_prices.${index}.price_per_mile`)"
                                :class="form - control - feedback">@{{ errors.first(`city_prices.${index}.price_per_mile`) }}</div>
                        </div>
                    </div>


                </div>
            </div>

            <div class="col-md-2.5">
                {{-- <div v-if="cityPrice.price_type == '3'" v-for="n in 15" :key="'price_type_3_' + index + '_' + n"
                    class="form-group row justify-content-center"> --}}
                    <div v-if="cityPrice.price_type == '3'" v-for="n in Array.from({ length: 15 }, (_, i) => i)" :key="'price_type_3_' + index + '_' + n"
                        class="form-group row justify-content-center">

                    <div class="form-group row align-items-center">
                        <label for="from" class="col-form-label text-md-right"
                            :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('From') }}</label>
                        <div class="col-md-4.5">
                            <input type="text" v-model="cityPrice.from[n]" class="form-control" id="from"
                                name="from" placeholder="{{ trans('From') }}">
                        </div>
                    </div>
                        {{-- <div class="form-group row align-items-center">
                            <label for="from" class="col-form-label text-md-right"
                                :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">From</label>
                            <div class="col-md-4.5">
                                <input type="text"
                                       v-model="cityPrice.from[n]"
                                       class="form-control"
                                       id="from"
                                       name="from"
                                       placeholder="From">
                            </div>
                        </div> --}}

                        <div class="form-group row align-items-center">
                            <label for="to"
                                class="col-form-label text-md-right col-md-4">{{ trans('To') }}</label>
                            <div class="col-md-4.5">
                                <input type="text" v-model="cityPrice.to[n]" class="form-control" id="to"
                                    name="to" placeholder="{{ trans('To') }}">
                            </div>
                        </div>
                        <div class="form-group row align-items-center">
                            <label class="col-form-label text-md-right col-md-4">{{ trans('Price') }}</label>
                            <div class="col-md-4.5">
                                <input type="text" v-model="cityPrice.price[n]" class="form-control">
                            </div>
                        </div>

                    </div>
            </div>




            <div class="form-group row align-items-center" v-if="cityPrice.price_type == '1'"
                    :class="{ 'has-danger': errors.has(`city_prices.${index}.price`), 'has-success': fields.city_prices &&
                            fields.city_prices[index] && fields.city_prices[index].price && fields.city_prices[index].price.valid }">
                    <label class="col-form-label text-md-right col-md-2">{{ trans('Price') }}</label>
                    <div class="col-md-2.5">
                        <input type="number" v-model.number="cityPrice.price" class="form-control" placeholder="Enter price">
                    </div>
                    <div v-if="errors.has(`city_prices.${index}.price`)" class="form-control-feedback form-text" v-cloak>
                        @{{ errors.first(`city_prices.${index}.price`) }}
                    </div>
            </div>

            @if (!$vendor)

                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'" v-if="index !== -10">
                    <button type="button" class="btn btn-danger" @click="removeCityPrice(index)">Remove</button>
                </div>
            @else

                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'" v-if="index !== -10">
                    {{-- <button type="submit" @submit.prevent="submitForm" class="btn btn-danger" @click="removeCityPrice(index)">Remove</button> --}}
                    <button type="button" class="btn btn-danger" @click="removeCityPrice(index)">Remove</button>

                </div>
            @endif
            <hr>

        </div>

        @if (!$vendor)
            <div class="form-group">
                <button type="button" class="btn btn-primary" @click="addCityPrice">Add More City Wise Pricing</button>
            </div>
        @else
            <div class="form-group">
                <button type="button" class="btn btn-primary btnadd-click" @click="editCityPrice">Add More City Wise Pricing</button>
            </div>
        @endif




    {{-- @endif --}}

    <div class="form-group row align-items-center"s
        :class="{ 'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
        <label for="status" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.vehicle.columns.status') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <div class="form-check form-check-inline align-items-center">
                <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status"
                    name="status" id="statusYes" value="1">
                <label class="form-check-label" for="statusYes">Active</label>
            </div>
            <div class="form-check form-check-inline align-items-center">
                <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status"
                    name="status" id="statusNo" value="0">
                <label class="form-check-label" for="statusNo">In-active</label>
            </div>
            <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}
            </div>
        </div>
    </div>

@endif


{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Trigger the click event on the button
    $('.btnadd-click').click(function(e) {
        e.preventDefault(); // Prevent the default form submission

        // Submit the form using jQuery
        $('#cityPriceForm').submit();

        // Redirect to the specified URL after form submission
        // setTimeout(function() {
            // window.location.href = 'http://127.0.0.1:9801/admin/vendors/88/edit';
            // location.reload();
        // }, 1000); // Adjust the delay as needed
    });
});

</script> --}}
