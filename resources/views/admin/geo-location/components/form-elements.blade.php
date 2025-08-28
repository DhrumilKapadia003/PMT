<!-- <div class="form-group row align-items-center" :class="{'has-danger': errors.has('driver_id'), 'has-success': fields.driver_id && fields.driver_id.valid }">
    <label for="driver_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.geo-location.columns.driver_id') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.driver_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('driver_id'), 'form-control-success': fields.driver_id && fields.driver_id.valid}" id="driver_id" name="driver_id" placeholder="{{ trans('admin.geo-location.columns.driver_id') }}">
        <div v-if="errors.has('driver_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('driver_id') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('location_name'), 'has-success': fields.location_name && fields.location_name.valid }">
    <label for="location_name" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.geo-location.columns.location_name') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.location_name" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('location_name'), 'form-control-success': fields.location_name && fields.location_name.valid}" id="location_name" name="location_name" placeholder="{{ trans('admin.geo-location.columns.location_name') }}">
        <div v-if="errors.has('location_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('location_name') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('geo_fence'), 'has-success': fields.geo_fence && fields.geo_fence.valid }">
    <label for="geo_fence" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.geo-location.columns.geo_fence') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.geo_fence" v-validate="'required|integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('geo_fence'), 'form-control-success': fields.geo_fence && fields.geo_fence.valid}" id="geo_fence" name="geo_fence" placeholder="{{ trans('admin.geo-location.columns.geo_fence') }}">
        <div v-if="errors.has('geo_fence')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('geo_fence') }}</div>
    </div>
</div>



 -->
<div class="row ml-4 mr-4">
    <div class="col-6">
        <div class="form-group row align-items-center"
            :class="{ 'has-danger': errors.has('location_name'), 'has-success': fields.location_name && fields.location_name.valid }">
            <label for="location_name" class="col-form-label text-md-right"
                :class="isFormLocalized ? 'col-md-3' : 'col-md-3'">{{ trans('admin.geo-location.columns.location_name') }}</label>
            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <div>
                    <input type="text" class="form-control" v-model="form.location_name" v-validate="'required'" @input="validate($event)" id="location_name" name="location_name" placeholder="{{ trans('admin.geo-location.columns.location_name') }}"/>
                </div>
                <div v-if="errors.has('location_name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('location_name') }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-6">
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
            <label for="status" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-3' : 'col-md-3'">{{ trans('admin.driver.columns.status') }}</label>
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
</div>
 <div class="row ml-4 mr-4">
    <div class="col-6">
        <div class="form-group row align-items-center"
            :class="{ 'has-danger': errors.has('address'), 'has-success': fields.address && fields.address.valid }">
            <label for="address" class="col-form-label text-md-right"
                :class="isFormLocalized ? 'col-md-3' : 'col-md-3'">{{ trans('admin.geo-location.columns.address') }}</label>
            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <div>
                    <textarea class="form-control" v-model="form.address" v-validate="'required'" @input="validate($event)" id="address" name="address" placeholder="{{ trans('admin.geo-location.columns.address') }}"></textarea>
                </div>
                <div v-if="errors.has('address')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('address') }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-6">
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has('geo_fence'), 'has-success': fields.geo_fence && fields.geo_fence.valid }">
            <label for="geo_fence" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-3' : 'col-md-3'">{{ trans('admin.geo-location.columns.geo_fence') }}</label>
                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <input type="text" v-model="form.geo_fence" v-validate="'decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('geo_fence'), 'form-control-success': fields.geo_fence && fields.geo_fence.valid}" id="geo_fence" name="geo_fence" placeholder="{{ trans('admin.geo-location.columns.geo_fence') }}">
                <div v-if="errors.has('geo_fence')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('geo_fence') }}</div>
            </div>
        </div>
    </div>
</div>
<div class="row ml-4 mr-4">
    <div class="col-12">
        <div id="map" style="height:300px; width: 100%; margin:10px;"></div>
    </div>
</div>
<div class="row mt-5">
    <div class="col-6">
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has('latitude'), 'has-success': fields.latitude && fields.latitude.valid }">
            <label for="latitude" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-3' : 'col-md-3'">{{ trans('admin.geo-location.columns.latitude') }}</label>
                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <input type="text" v-model="form.latitude" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('latitude'), 'form-control-success': fields.latitude && fields.latitude.valid}" id="latitude" name="latitude" placeholder="{{ trans('admin.geo-location.columns.latitude') }}">
                <div v-if="errors.has('latitude')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('latitude') }}</div>
            </div>
        </div>
    </div>
    <div class="col-6">
        <div class="form-group row align-items-center" :class="{'has-danger': errors.has('longitude'), 'has-success': fields.longitude && fields.longitude.valid }">
            <label for="longitude" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-3' : 'col-md-3'">{{ trans('admin.geo-location.columns.longitude') }}</label>
                <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <input type="text" v-model="form.longitude" v-validate="'required|decimal'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('longitude'), 'form-control-success': fields.longitude && fields.longitude.valid}" id="longitude" name="longitude" placeholder="{{ trans('admin.geo-location.columns.longitude') }}">
                <div v-if="errors.has('longitude')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('longitude') }}</div>
            </div>
        </div>
    </div>
</div>
