<div class="form-group row align-items-center" :class="{'has-danger': errors.has('name'), 'has-success': fields.name && fields.name.valid }">
    <label for="name" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.name" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('name'), 'form-control-success': fields.name && fields.name.valid}" id="name" name="name" placeholder="{{ trans('Name') }}">
        <div v-if="errors.has('name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('name') }}</div>
    </div>
</div>


 
{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('price_type'), 'has-success': fields.price_type && fields.price_type.valid }">
    <label for="price_type" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Price Type') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select price_type="text" v-model="form.price_type" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('price_type'), 'form-control-success': fields.price_type && fields.price_type.valid}" id="price_type" name="price_type" placeholder="{{ trans('admin.service-request.columns.price_type') }}">
            @foreach($pricetypes as $key => $value)
                <option value="{{ $key }}">{{$value}}</option>
            @endforeach
        </select>
        <div v-if="errors.has('price_type')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price_type') }}</div>
    </div>
</div>

<div v-if="form.price_type == '2'" class="form-group row align-items-center" :class="{'has-danger': errors.has('base_price'), 'has-success': fields.base_price && fields.base_price.valid }">
    <label for="base_price" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Base Price') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.base_price" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('base_price'), 'form-control-success': fields.base_price && fields.base_price.valid}" id="base_price" name="base_price" placeholder="{{ trans('Base Price') }}">
        <div v-if="errors.has('base_price')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('base_price') }}</div>
    </div>
</div>

<div v-if="form.price_type == '2'" class="form-group row align-items-center" :class="{'has-danger': errors.has('visit_price'), 'has-success': fields.visit_price && fields.visit_price.valid }">
    <label for="visit_price" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Visit Price') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.visit_price" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('visit_price'), 'form-control-success': fields.visit_price && fields.visit_price.valid}" id="visit_price" name="visit_price" placeholder="{{ trans('Visit Price') }}">
        <div v-if="errors.has('visit_price')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('visit_price') }}</div>
    </div>
</div>

<div v-if="form.price_type == '2'" class="form-group row align-items-center" :class="{'has-danger': errors.has('price_per_mile'), 'has-success': fields.price_per_mile && fields.price_per_mile.valid }">
    <label for="price_per_mile" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Price Per mile') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.price_per_mile" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('price_per_mile'), 'form-control-success': fields.price_per_mile && fields.price_per_mile.valid}" id="price_per_mile" name="price_per_mile" placeholder="{{ trans('Price Per mile') }}">
        <div v-if="errors.has('price_per_mile')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price_per_mile') }}</div>
    </div>
</div>

<div class="form-group row align-items-center"  v-if="form.price_type == '1'" >
    <label class="col-form-label text-md-right col-md-2">{{ trans('Price') }}</label>
    <div class="col-md-4">
        <input type="text" v-model="form.price" class="form-control" placeholder="Price">
    </div>
    {{-- <div class="col-md-2">
        <button type="button" class="btn btn-danger" @click="removeCityPrice(index)">Remove</button>
    </div> --}}
{{-- </div>  --}}



{{-- <div class="form-check row" :class="{'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
    <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">
        <input class="form-check-input" id="status" type="checkbox" v-model="form.status" v-validate="''" data-vv-name="status"  name="status_fake_element">
        <label class="form-check-label" for="status">
            {{ trans('status') }}
        </label>
        <input type="hidden" name="status" :value="form.status">
        <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}</div>
    </div>
</div> --}}


<div class="form-group row align-items-center mb-0" :class="{'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
    <label for="status" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.driver.columns.status') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            {{-- <input class="form-check-input" id="status" type="checkbox" v-model="form.status" v-validate="''" data-vv-name="status"  name="status_fake_element">
            <label class="form-check-label" for="status">
                {{ trans('status') }}
            </label>
            <input type="hidden" name="status" :value="form.status"> --}}
            <div class="form-check form-check-inline align-items-center">
                <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status" name="status" id="statusYes" value="1">
                <label class="form-check-label" for="statusYes">Active</label>
            </div>
            <div class="form-check form-check-inline align-items-center">
                <input class="form-check-input" style="margin-bottom: 0.5rem;" type="radio" v-model="form.status" name="status" id="statusNo" value="0">
                <label class="form-check-label" for="statusNo">In-active</label>
            </div>
        <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('status') }}</div>
    </div>
</div>




@if(!$specialAssistance)


<div class="ms-1" v-for="(RangePrice, index) in form.range_prices" :key="index">
    <div class="form-group row  align-items-center ">


       
        {{-- <div class="form-group d-flex justify-content-center align-items-center" :class="{'has-danger': errors.has('service_id'), 'has-success': fields.service_id && fields.service_id.valid }"> --}}
            <label class="col-form-label text-md-right col-md-2 spacing">{{ trans('Service') }}</label>
            <div class="col-md-2.5">
                <!-- <select v-model="RangePrice.service_id" class="form-control">
                    <option selected disabled>Select a Service</option>
                    @foreach($services as $cat)
                        <option :value="{{ $cat->id }}">{{ $cat->service_name }}</option>
                    @endforeach
                </select> -->
                <div class="form-group row align-items-center" :class="{'has-danger': errors.has('service_id'), 'has-success': fields.service_id && fields.service_id.valid }">
                    <div :class="isFormLocalized ? 'col-md-6' : 'col-md-12 col-xl-12'">
                        <multiselect v-model="form.service_id" :multiple="true" placeholder="Select a Service"  label="service_name" track-by="id" :options="{{ $services->toJson() }}"   open-direction="bottom"></multiselect>
                        <div v-if="errors.has('service_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('service_id') }}</div>
                    </div>
                </div>
            </div>
       {{-- </div> --}}

        {{-- <div class="form-group row align-items-center mt-3" :class="{'has-danger': errors.has('price_type'), 'has-success': fields.price_type && fields.price_type.valid }">
            <label for="price_type" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Price Type') }}</label>
            <div :class="isFormLocalized ? 'col-md-4.5' : 'col-md-10 col-xl-8'">
                <select v-model="RangePrice.price_type" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('price_type'), 'form-control-success': fields.price_type && fields.price_type.valid}" id="price_type" name="price_type" placeholder="{{ trans('Price Type') }}">
                    @foreach($pricetypes as $key => $value)
                        <option value="{{ $key }}">{{$value}}</option>
                    @endforeach
                </select>
                <div v-if="errors.has('price_type')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price_type') }}</div>
            </div>
        </div> --}}

        <div class="form-group row align-items-center mt-3" :class="{'has-danger': errors.has('price_type'), 'has-success': fields.price_type && fields.price_type.valid }">
            <label for="price_type" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Price Type') }}</label>
            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <select 
                    v-model="RangePrice.price_type" 
                    v-validate="'required'" 
                    class="form-control" 
                    :class="{'form-control-danger': errors.has('price_type'), 'form-control-success': fields.price_type && fields.price_type.valid}" 
                    id="price_type" 
                    name="price_type">
                    <option disabled value="">Select a Price Type</option>
                    @foreach($pricetypes as $key => $value)
                        <option :value="{{ $key }}">{{ $value }}</option>
                    @endforeach
                </select> 
                <div v-if="errors.has('price_type')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price_type') }}</div>
            </div>
        </div>
                
        <div class="row data">
            <div v-if="RangePrice.price_type == '2'" class="form-group row align-items-center" :class="{'has-danger': errors.has('base_price'), 'has-success': fields.base_price && fields.base_price.valid }">
                <label for="base_price" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Base Price') }}</label>
                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                    <input type="text" v-model="RangePrice.base_price" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('base_price'), 'form-control-success': fields.base_price && fields.base_price.valid}" id="base_price" name="base_price" placeholder="{{ trans('Base Price') }}">
                    <div v-if="errors.has('base_price')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('base_price') }}</div>
                </div>
            </div>

            <div v-if="RangePrice.price_type == '2'" class="form-group row align-items-center" :class="{'has-danger': errors.has('visit_price'), 'has-success': fields.visit_price && fields.visit_price.valid }">
                <label for="visit_price" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Visit Price') }}</label>
                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                    <input type="text" v-model="RangePrice.visit_price" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('visit_price'), 'form-control-success': fields.visit_price && fields.visit_price.valid}" id="visit_price" name="visit_price" placeholder="{{ trans('Visit Price') }}">
                    <div v-if="errors.has('visit_price')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('visit_price') }}</div>
                </div>
            </div>

            <div v-if="RangePrice.price_type == '2'" class="form-group row align-items-center" :class="{'has-danger': errors.has('price_per_mile'), 'has-success': fields.price_per_mile && fields.price_per_mile.valid }">
                <label for="price_per_mile" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Price Per mile') }}</label>
                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                    <input type="text" v-model="RangePrice.price_per_mile" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('price_per_mile'), 'form-control-success': fields.price_per_mile && fields.price_per_mile.valid}" id="price_per_mile" name="price_per_mile" placeholder="{{ trans('Price Per mile') }}">
                    <div v-if="errors.has('price_per_mile')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price_per_mile') }}</div>
                </div>
            </div>
        </div>
    {{-- </div> --}}

    <div class="col-md-12">
        <div v-if="RangePrice.price_type == '3'" v-for="n in 15" :key="'price_type_3_' + index + '_' + n" class="form-group row justify-content-center">
            <div class="form-group row align-items-center" :classs="{'has-danger': errors.has('from'), 'has-success': fields.from && fields.from.valid }">
                <label for="from" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('From') }}</label>
                <div class="col-md-4.5">
                    <input type="text" v-model="RangePrice.from[n]" class="form-control" id="from" name="from" placeholder="{{ trans('From') }}">
                </div>
            </div>
            
            <div class="form-group row align-items-center">
                <label for="to" class="col-form-label text-md-right col-md-4">{{ trans('To') }}</label>
                <div class="col-md-4.5">
                    <input type="text" v-model="RangePrice.to[n]" class="form-control" id="to" name="to" placeholder="{{ trans('To') }}">
                </div>
            </div>
            
            <div class="form-group row align-items-center">
                <label class="col-form-label text-md-right col-md-4">{{ trans('Price') }}</label>
                <div class="col-md-4.5">
                    <input type="text" v-model="RangePrice.price[n]" class="form-control">
                </div>
            </div>

        </div>

    </div>

    {{-- <div class="form-group row align-items-center col-md-12"  v-if="RangePrice.price_type == '1'" >
        <label class="col-form-label text-md-right col-md-2 spacing">{{ trans('Price') }}</label>
        <div class="col-md-2.5">
            <input type="text" v-model="RangePrice.price" class="form-control">
        </div>
    </div> --}}
    
    <div class="form-group row align-items-center col-md-12" v-if="RangePrice.price_type == '1'">
        <label class="col-form-label text-md-right col-md-2 spacing">{{ trans('Price') }}</label>
        <div class="col-md-2.5">
            <input type="text" v-model="form.price" class="form-control">
        </div>
    </div>
    
    {{-- <div class="col-md-2">
        <button type="button" class="btn btn-danger" @click="removeRangePrice(index)">Remove</button>
    </div> --}}
</div>

@endif

@if($specialAssistance)

<div class="ms-1" v-for="(RangePrice, index) in form.range_prices" :key="index">
    <div class="form-group row  align-items-center ">

        {{-- <div class="form-group d-flex justify-content-center align-items-center" :class="{'has-danger': errors.has('service_id'), 'has-success': fields.service_id && fields.service_id.valid }"> --}}
            {{-- <label class="col-form-label text-md-right col-md-2 spacing">{{ trans('Service') }}</label>
            <div class="col-md-2.5">
                <select v-model="RangePrice.service_id" class="form-control">
                    <option selected disabled>Select a Service</option>
                    @foreach($services as $cat)
                        <option :value="{{ $cat->id }}">{{ $cat->service_name }}</option>
                    @endforeach
                </select>
            </div> --}}
        
            <label class="col-form-label text-md-right col-md-2 spacing">{{ trans('Service') }}</label>
            <div class="col-md-2.5">
                <!-- <select v-model="RangePrice.service_id" class="form-control">
                    <option disabled value="">Select a Service</option>
                    @foreach($services as $cat)
                        <option :value="{{ $cat->id }}">{{ $cat->service_name }}</option>
                    @endforeach
                </select> -->
                <div class="form-group row align-items-center" :class="{'has-danger': errors.has('service_id'), 'has-success': fields.service_id && fields.service_id.valid }">
                    <div :class="isFormLocalized ? 'col-md-6' : 'col-md-12 col-xl-12'">
                        <multiselect v-model="form.service_id" :multiple="true" placeholder="Select a Service"  label="service_name" track-by="id" :options="{{ $services->toJson() }}"   open-direction="bottom"></multiselect>
                        <div v-if="errors.has('service_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('service_id') }}</div>
                    </div>
                </div>
            </div>


       {{-- </div> --}}

        {{-- <div class="form-group row align-items-center mt-3" :class="{'has-danger': errors.has('price_type'), 'has-success': fields.price_type && fields.price_type.valid }">
            <label for="price_type" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Price Type') }}</label>
            <div :class="isFormLocalized ? 'col-md-4.5' : 'col-md-10 col-xl-8'">
                <select v-model="RangePrice.price_type" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('price_type'), 'form-control-success': fields.price_type && fields.price_type.valid}" id="price_type" name="price_type" placeholder="{{ trans('Price Type') }}">
                    @foreach($pricetypes as $key => $value)
                        <option value="{{ $key }}">{{$value}}</option>
                    @endforeach
                </select>
                <div v-if="errors.has('price_type')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price_type') }}</div>
            </div>
        </div> --}}
        
  

        <div class="form-group row align-items-center mt-3" :class="{'has-danger': errors.has('price_type'), 'has-success': fields.price_type && fields.price_type.valid }">
            <label for="price_type" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Price Type') }}</label>
            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <select 
                    v-model="RangePrice.price_type" 
                    v-validate="'required'" 
                    class="form-control" 
                    :class="{'form-control-danger': errors.has('price_type'), 'form-control-success': fields.price_type && fields.price_type.valid}" 
                    id="price_type" 
                    name="price_type">
                    <option disabled value="">Select a Price Type</option>
                    @foreach($pricetypes as $key => $value)
                        <option :value="{{ $key }}">{{ $value }}</option>
                    @endforeach
                </select> 
                <div v-if="errors.has('price_type')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price_type') }}</div>
            </div>
        </div>
                
        <div class="row data">
            <div v-if="RangePrice.price_type == '2'" class="form-group row align-items-center" :class="{'has-danger': errors.has('base_price'), 'has-success': fields.base_price && fields.base_price.valid }">
                <label for="base_price" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Base Price') }}</label>
                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                    <input type="text" v-model="RangePrice.base_price" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('base_price'), 'form-control-success': fields.base_price && fields.base_price.valid}" id="base_price" name="base_price" placeholder="{{ trans('Base Price') }}">
                    <div v-if="errors.has('base_price')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('base_price') }}</div>
                </div>
            </div>

            <div v-if="RangePrice.price_type == '2'" class="form-group row align-items-center" :class="{'has-danger': errors.has('visit_price'), 'has-success': fields.visit_price && fields.visit_price.valid }">
                <label for="visit_price" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Visit Price') }}</label>
                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                    <input type="text" v-model="RangePrice.visit_price" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('visit_price'), 'form-control-success': fields.visit_price && fields.visit_price.valid}" id="visit_price" name="visit_price" placeholder="{{ trans('Visit Price') }}">
                    <div v-if="errors.has('visit_price')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('visit_price') }}</div>
                </div>
            </div>

            <div v-if="RangePrice.price_type == '2'" class="form-group row align-items-center" :class="{'has-danger': errors.has('price_per_mile'), 'has-success': fields.price_per_mile && fields.price_per_mile.valid }">
                <label for="price_per_mile" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('Price Per mile') }}</label>
                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                    <input type="text" v-model="RangePrice.price_per_mile" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('price_per_mile'), 'form-control-success': fields.price_per_mile && fields.price_per_mile.valid}" id="price_per_mile" name="price_per_mile" placeholder="{{ trans('Price Per mile') }}">
                    <div v-if="errors.has('price_per_mile')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price_per_mile') }}</div>
                </div>
            </div>
        </div>


    {{-- </div> --}}

    {{-- <div class="col-md-12">
        <div v-if="RangePrice.price_type == '3'" v-for="n in 15" :key="'price_type_3_' + index + '_' + n" class="form-group row justify-content-center">
            <div class="form-group row align-items-center" :classs="{'has-danger': errors.has('from'), 'has-success': fields.from && fields.from.valid }">
                <label for="from" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-4'">{{ trans('From') }}</label>
                <div class="col-md-4.5">
                    <input type="text" v-model="RangePrice.from[n]" class="form-control" id="from" name="from" placeholder="{{ trans('From') }}">
                </div>
            </div>
            
            <div class="form-group row align-items-center">
                <label for="to" class="col-form-label text-md-right col-md-4">{{ trans('To') }}</label>
                <div class="col-md-4.5">
                    <input type="text" v-model="RangePrice.to[n]" class="form-control" id="to" name="to" placeholder="{{ trans('To') }}">
                </div>
            </div>
            
            <div class="form-group row align-items-center">
                <label class="col-form-label text-md-right col-md-4">{{ trans('Price') }}</label>
                <div class="col-md-4.5">
                    <input type="text" v-model="RangePrice.price[n]" class="form-control">
                </div>
            </div>
        </div>
    </div> --}}

    <div v-if="RangePrice.price_type == '3'">
        <div class="d-flex justify-content-center row align-items-center">
            <div v-for="(priceItem, index) in form.range_prices[0].from" :key="index" class="form-group row">
                <div class="col-md-4">
                    <label :for="'from_' + index" class="col-form-label">{{ trans('From') }}</label>
                    <input type="text" :id="'from_' + index" v-model="form.range_prices[0].from[index]" class="form-control" placeholder="From">
                </div>
                <div class="col-md-4">
                    <label :for="'to_' + index" class="col-form-label">{{ trans('To') }}</label>
                    <input type="text" :id="'to_' + index" v-model="form.range_prices[0].to[index]" class="form-control" placeholder="To">
                </div>
                <div class="col-md-4">
                    <label :for="'price_' + index" class="col-form-label">{{ trans('Price') }}</label>
                    <input type="text" :id="'price_' + index" v-model="form.range_prices[0].price[index]" class="form-control" placeholder="Price">
                </div>
            </div>
        </div>
    </div>



    {{-- <div class="form-group row align-items-center col-md-12"  v-if="RangePrice.price_type == '1'" >
        <label class="col-form-label text-md-right col-md-2 spacing">{{ trans('Price') }}</label>
        <div class="col-md-2.5">
            <input type="text" v-model="RangePrice.price" class="form-control">
        </div>
    </div> --}}
    
    <div class="form-group row align-items-center col-md-12" v-if="RangePrice.price_type == '1'">
        <label class="col-form-label text-md-right col-md-2 spacing">{{ trans('Price') }}</label>
        <div class="col-md-2.5">
            <input type="text" v-model="form.price" class="form-control">
        </div>
    </div>


    {{-- <div class="col-md-2">
        <button type="button" class="btn btn-danger" @click="removeRangePrice(index)">Remove</button>
    </div> --}}
</div>


@endif
{{-- <div v-if="form.price_type == '1'" class="form-group row align-items-center">
    <label class="col-form-label text-md-right col-md-2">{{ trans('Price') }}</label>
    <div class="col-md-4">
        <input type="text" v-model="form.price" class="form-control" placeholder="Price">
    </div>
</div> --}}
{{-- <div class="form-group">
    <button type="button" class="btn btn-primary" @click="addRangePrice">Add More City Wise Pricing</button>
</div> --}}

