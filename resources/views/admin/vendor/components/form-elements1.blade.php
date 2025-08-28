{{-- <div v-for="(cityPrice, index) in form.city_prices" :key="index">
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
                    :class="{ 'has-danger': errors.has(`city_prices.${index}.price_type`), 'has-success': fields.city_prices &&
                            fields.city_prices[index] && fields.city_prices[index].price_type && fields.city_prices[index].price_type.valid }">
                    <label for="price_type" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">
                        {{ trans('Price Type') }}
                    </label>
                    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                        <select v-model="cityPrice.price_type" v-validate="'required'" class="form-control"
                                :class="{ 'form-control-danger': errors.has(`city_prices.${index}.price_type`), 'form-control-success': fields.city_prices && fields.city_prices[index] && fields.city_prices[index].price_type && fields.city_prices[index].price_type.valid }"
                                id="price_type" name="price_type">
                            <option disabled value="">Select a Price Type</option>
                            @foreach ($pricetypes as $key => $value)
                                <option :value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                        <div v-if="errors.has(`city_prices.${index}.price_type`)" class="form-control-feedback">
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

                    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'" v-if="index !== 0">
                        <button type="button" class="btn btn-danger" @click="removeeditcityprice(index)">Remove</button>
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

            <div class="col-md-2.5">
                <div v-if="cityPrice.price_type == '3'" v-for="n in 15" :key="'price_type_3_' + index + '_' + n"
                    class="form-group row justify-content-center">
                    <div class="form-group row align-items-center">
                        <label for="from" class="col-form-label text-md-right"
                            :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('From') }}</label>
                        <div class="col-md-4.5">
                            <input type="text" v-model="cityPrice.from[n]" class="form-control" id="from"
                                name="from" placeholder="{{ trans('From') }}">
                        </div>
                    </div>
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
        </div> 
        
        <div class="form-group">
            <button type="button" class="btn btn-primary" @click="editCityPrice">Add More City Wise Pricing</button>
        </div>   --}}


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

                    @if (!$vendor) 
                    
                        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'" v-if="index !== 0">
                            <button type="button" class="btn btn-danger" @click="removeCityPrice(index)">Remove</button>
                        </div>
                    @else
                        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'" v-if="index !== 0">
                            <button type="submit" @submit.prevent="submitForm" class="btn btn-danger" @click="removeCityPrice(index)">Remove</button>
                        </div>
                    @endif

                </div>
            </div>

            <div class="col-md-2.5">
                <div v-if="cityPrice.price_type == '3'" v-for="n in 15" :key="'price_type_3_' + index + '_' + n"
                    class="form-group row justify-content-center">
                    <div class="form-group row align-items-center">
                        <label for="from" class="col-form-label text-md-right"
                            :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('From') }}</label>
                        <div class="col-md-4.5">
                            <input type="text" v-model="cityPrice.from[n]" class="form-control" id="from"
                                name="from" placeholder="{{ trans('From') }}">
                        </div>
                    </div>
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

        </div>

        @if (!$vendor) 
            <div class="form-group">
                <button type="button" class="btn btn-primary" @click="addCityPrice">Add More City Wise Pricing</button>
            </div>
        @else
            <div class="form-group">
                <button type="submit" class="btn btn-primary btnadd-click" @click="editCityPrice">Add More City Wise Pricing</button>
            </div>

        @endif