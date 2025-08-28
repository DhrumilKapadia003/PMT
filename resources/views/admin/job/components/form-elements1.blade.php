<div class="form-group row align-items-center" :class="{'has-danger': errors.has('route_id'), 'has-success': fields.route_id && fields.route_id.valid }">
    <label for="route_id" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Assign Route') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <select type="text" v-model="form.route_id" v-validate="'integer'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('route_id'), 'form-control-success': fields.route_id && fields.route_id.valid}" id="route_id" name="route_id" placeholder="{{ trans('admin.car.columns.route_id') }}">
            <option selected disabled>Select a Route</option>
             @foreach($routes as $route)
                 <option value="{{ $route->id}}"  {{ $selectedRouteId ? 'selected' : '' }}>{{$route->name}}</option>
             @endforeach
        </select> 
        <div v-if="errors.has('route_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('route_id') }}</div>
    </div>
</div>