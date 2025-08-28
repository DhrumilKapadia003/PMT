{{-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('city_id'), 'has-success': fields.city_id && fields.city_id.valid }">
    <label for="city_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('City') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <select type="text" v-model="form.city_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('city_id'), 'form-control-success': fields.city_id && fields.city_id.valid}" id="city_id" name="city_id" placeholder="{{ trans('admin.car.columns.city_id') }}">
                <option selected disabled>Select a City</option>
                 @foreach($cities as $city)
                     <option value="{{ $city->id}}">{{$city->name}} </option>
                 @endforeach
            </select> 
        <div v-if="errors.has('city_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('city_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('service_id'), 'has-success': fields.service_id && fields.service_id.valid }">
    <label for="service_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Services') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
            <select type="text" v-model="form.service_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('service_id'), 'form-control-success': fields.service_id && fields.service_id.valid}" id="service_id" name="service_id" placeholder="{{ trans('admin.car.columns.service_id') }}">
                <option selected disabled>Select a service</option>
                 @foreach($services as $service)
                     <option value="{{ $service->id}}">{{$service->service_name}} </option>
                 @endforeach
            </select> 
        <div v-if="errors.has('service_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('service_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('price'), 'has-success': fields.price && fields.price.valid }">
    <label for="price" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Price') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.price" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('price'), 'form-control-success': fields.price && fields.price.valid}" id="price" name="price" placeholder="{{ trans('Price') }}">
        <div v-if="errors.has('price')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price') }}</div>
    </div>
</div> --}}



{{-- <button type="button" @click="addEntry" class="btn btn-primary">Add Entry</button> --}}

{{-- @foreach($services as $service) --}}



{{-- <div v-for="(form, index) in forms" :key="index" class="form-group row">
    <div class="col-md-4">
                    <div class="form-group row align-items-center" :class="{'has-danger': errors.has('city_id' + index), 'has-success': fields['city_id' + index] && fields['city_id' + index].valid }">
                        <label for="city_id" class="col-form-label text-md-right col-md-4" >{{ trans('City') }}</label>
                        <div class="col-md-8">
                            <select v-model="form.city_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('city_id' + index), 'form-control-success': fields['city_id' + index] && fields['city_id' + index].valid}" :id="'city_id' + index" :name="'city_id' + index" placeholder="{{ trans('admin.car.columns.city_id') }}" disabled>
                                <option selected disabled>Select a City</option>
                                @foreach($cities as $city)
                                    <option :value="{{ $city->id }}">{{ $city->name }}</option>
                                @endforeach
                            </select>
                            <div v-if="errors.has('city_id' + index)" class="form-control-feedback form-text" v-cloak>@{{ errors.first('city_id' + index) }}</div>
                        </div>
                    </div>
                </div>

            <div class="col-md-4">
                <div class="form-group row align-items-center" :class="{'has-danger': errors.has('service_id' + index), 'has-success': fields['service_id' + index] && fields['service_id' + index].valid }">
                    <label for="service_id" class="col-form-label text-md-right">{{ trans('Services') }}</label>
                    <div class="col-md-8">
                        <select v-model="form.service_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('service_id' + index), 'form-control-success': fields['service_id' + index] && fields['service_id' + index].valid}" :id="'service_id' + index" :name="'service_id' + index" placeholder="{{ trans('admin.car.columns.service_id') }}">
                            <option selected disabled>Select a service</option>
                            @foreach($services as $service)
                                <option :value="{{ $service->id }}">{{ $service->service_name }}</option>
                            @endforeach
                        </select>
                        <div v-if="errors.has('service_id' + index)" class="form-control-feedback form-text" v-cloak>@{{ errors.first('service_id' + index) }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group row align-items-center" :class="{'has-danger': errors.has('price' + index), 'has-success': fields['price' + index] && fields['price' + index].valid }">
                    <label for="price" class="col-form-label text-md-left">{{ trans('Price') }}</label>
                    <div class="col-md-6">
                        <input type="text" v-model="form.price" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('price' + index), 'form-control-success': fields['price' + index] && fields['price' + index].valid}" :id="'price' + index" :name="'price' + index" placeholder="{{ trans('Price') }}">
                        <div v-if="errors.has('price' + index)" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price' + index) }}</div>
                    </div>
                    <button type="button" v-if="index>=1" @click="removeEntry(index)" class="btn btn-danger">Remove</button>
                </div>
            </div>
            
        </div>
        <button type="button" @click="addEntry" class="btn btn-primary ms-5">Add Entry</button>
</div> --}}

@if(!isset($cityPricing))
<div v-for="(form, index) in form" :key="index" class="form-group row"> 
    <div class="col-md-4">
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has('city_id' + index), 'has-success': fields['city_id' + index] && fields['city_id' + index].valid }">
            <label for="city_id" class="col-form-label text-md-right col-md-4">{{ trans('City') }}</label>
            <div class="col-md-8">
                <select v-model="form.city_id"  v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('city_id' + index), 'form-control-success': fields['city_id' + index] && fields['city_id' + index].valid}" :id="'city_id' + index" :name="'city_id[' + index + ']'" placeholder="{{ trans('admin.car.columns.city_id') }}" disabled>
                    <option selected disabled>Select a City</option>
                    @foreach($cities as $city)
                        <option :value="{{ $city->id }}">{{ $city->name }}</option>
                    @endforeach
                </select>
                <div v-if="errors.has('city_id' + index)" class="form-control-feedback form-text" v-cloak>@{{ errors.first('city_id' + index) }}</div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has('service_id' + index), 'has-success': fields['service_id' + index] && fields['service_id' + index].valid }">
            <label for="service_id" class="col-form-label text-md-right">{{ trans('Services') }}</label>
            <div class="col-md-8">
                <select v-model="form.service_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('service_id' + index), 'form-control-success': fields['service_id' + index] && fields['service_id' + index].valid}" :id="'service_id' + index" :name="'service_id[' + index + ']'" placeholder="{{ trans('admin.car.columns.service_id') }}">
                    <option selected disabled>Select a service</option>
                    @foreach($services as $service)
                        <option :value="{{ $service->id }}">{{ $service->service_name }}</option>
                    @endforeach
                </select>
                <div v-if="errors.has('service_id' + index)" class="form-control-feedback form-text" v-cloak>@{{ errors.first('service_id' + index) }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has('price' + index), 'has-success': fields['price' + index] && fields['price' + index].valid }">
            <label for="price" class="col-form-label text-md-left">{{ trans('Price') }}</label>
            <div class="col-md-6">
                <input type="text" v-model="form.price" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('price' + index), 'form-control-success': fields['price' + index] && fields['price' + index].valid}" :id="'price' + index" :name="'price[' + index + ']'" placeholder="{{ trans('Price') }}">
                <div v-if="errors.has('price' + index)" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price' + index) }}</div>
            </div>
            <button type="button" v-if="index >= 1" @click="removeEntry(index)" class="btn btn-danger"> <i class="fa fa-trash"></i></button>
        </div>
    </div>
</div>

<button type="button" @click="addEntry" class="btn btn-primary ms-5">Add Entry</button>

@endif

@if(isset($cityPricing))
    <div class="form-group row">
        <div class="col-md-4">
            <div class="form-group row align-items-center" :class="{'has-danger': errors.has('city_id' + index), 'has-success': fields['city_id' + index] && fields['city_id' + index].valid }">
                <label for="city_id" class="col-form-label text-md-right col-md-4">{{ trans('City') }}</label>
                <div class="col-md-8">
                    <select v-model="form.city_id"  v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('city_id' + index), 'form-control-success': fields['city_id' + index] && fields['city_id' + index].valid}" :id="'city_id' + index" :name="'city_id[' + index + ']'" placeholder="{{ trans('admin.car.columns.city_id') }}" disabled>
                        <option selected disabled>Select a City</option>
                        @foreach($cities as $city)
                            <option :value="{{ $city->id }}">{{ $city->name }}</option>
                        @endforeach
                    </select>
                    <div v-if="errors.has('city_id' + index)" class="form-control-feedback form-text" v-cloak>@{{ errors.first('city_id' + index) }}</div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row align-items-center" :class="{'has-danger': errors.has('service_id' + index), 'has-success': fields['service_id' + index] && fields['service_id' + index].valid }">
                <label for="service_id" class="col-form-label text-md-right">{{ trans('Services') }}</label>
                <div class="col-md-8">
                    <select v-model="form.service_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('service_id' + index), 'form-control-success': fields['service_id' + index] && fields['service_id' + index].valid}" :id="'service_id' + index" :name="'service_id[' + index + ']'" placeholder="{{ trans('admin.car.columns.service_id') }}">
                        <option selected disabled>Select a service</option>
                        @foreach($services as $service)
                            <option :value="{{ $service->id }}">{{ $service->service_name }}</option>
                        @endforeach
                    </select>
                    <div v-if="errors.has('service_id' + index)" class="form-control-feedback form-text" v-cloak>@{{ errors.first('service_id' + index) }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group row align-items-center" :class="{'has-danger': errors.has('price' + index), 'has-success': fields['price' + index] && fields['price' + index].valid }">
                <label for="price" class="col-form-label text-md-left">{{ trans('Price') }}</label>
                <div class="col-md-6">
                    <input type="text" v-model="form.price" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('price' + index), 'form-control-success': fields['price' + index] && fields['price' + index].valid}" :id="'price' + index" :name="'price[' + index + ']'" placeholder="{{ trans('Price') }}">
                    <div v-if="errors.has('price' + index)" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price' + index) }}</div>
                </div>
                <button type="button" v-if="index >= 1" @click="removeEntry(index)" class="btn btn-danger"> <i class="fa fa-trash"></i></button>
            </div>
        </div>
    </div>
    @if(!$id && $cityPricing)
        <button type="button" @click="addEntry" class="btn btn-primary ms-5">Add Entry</button>
    @endif
@endif

{{-- @endforeach --}}

{{-- <div class="col-md-4"> 
    <div v-for="(form, index) in forms" :key="index" class="form-group">
        <!-- City ID -->
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has('city_id' + index), 'has-success': fields['city_id' + index] && fields['city_id' + index].valid }">
            <label for="city_id" class="col-form-label text-md-right col-md-4" >{{ trans('City') }}</label>
            <div class="">
                <select v-model="form.city_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('city_id' + index), 'form-control-success': fields['city_id' + index] && fields['city_id' + index].valid}" :id="'city_id' + index" :name="'city_id' + index" placeholder="{{ trans('admin.car.columns.city_id') }}" disabled>
                    <option selected disabled>Select a City</option>
                    @foreach($cities as $city)
                        <option :value="{{ $city->id }}">{{ $city->name }}</option>
                    @endforeach
                </select>
                <div v-if="errors.has('city_id' + index)" class="form-control-feedback form-text" v-cloak>@{{ errors.first('city_id' + index) }}</div>
            </div>
        </div>

        <!-- Service ID -->
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has('service_id' + index), 'has-success': fields['service_id' + index] && fields['service_id' + index].valid }">
            <label for="service_id" class="col-form-label text-md-right">{{ trans('Services') }}</label>
            <div class="col-md-8">
                <select v-model="form.service_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('service_id' + index), 'form-control-success': fields['service_id' + index] && fields['service_id' + index].valid}" :id="'service_id' + index" :name="'service_id' + index" placeholder="{{ trans('admin.car.columns.service_id') }}">
                    <option selected disabled>Select a service</option>
                    @foreach($services as $service)
                        <option :value="{{ $service->id }}">{{ $service->service_name }}</option>
                    @endforeach
                </select>
                <div v-if="errors.has('service_id' + index)" class="form-control-feedback form-text" v-cloak>@{{ errors.first('service_id' + index) }}</div>
            </div>
        </div>

        <!-- Price -->
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has('price' + index), 'has-success': fields['price' + index] && fields['price' + index].valid }">
            <label for="price" class="col-form-label text-md-left">{{ trans('Price') }}</label>
            <div class="col-md-6">
                <input type="text" v-model="form.price" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('price' + index), 'form-control-success': fields['price' + index] && fields['price' + index].valid}" :id="'price' + index" :name="'price' + index" placeholder="{{ trans('Price') }}">
                <div v-if="errors.has('price' + index)" class="form-control-feedback form-text" v-cloak>@{{ errors.first('price' + index) }}</div>
            </div>
            <button type="button" @click="removeEntry(index)" class="btn btn-danger">Remove</button>
        </div>
    </div>
</div> --}}




{{-- <button type="button" @click="submitForm"/> class="btn btn-success">Submit</button> --}}
