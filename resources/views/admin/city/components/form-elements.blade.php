<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('name'), 'has-success': fields.name && fields.name.valid }">
    <label for="name" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Name') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.name" ref="cityInput" class="form-control"
            :class="{ 'form-control-danger': errors.has('name'), 'form-control-success': fields.name && fields.name.valid }"
            v-validate="'required'" @input="validate($event)"
            id="name" name="name" placeholder="{{ trans('City Name') }}" required>
        <div v-if="errors.has('name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('name') }}</div>
    </div>
</div>

<div id="map" style="height:300px; width: 100%; margin:10px;"></div>

<input type="hidden" name="latitude" v-model="form.latitude">
<input type="hidden" name="longitude" v-model="form.longitude">
