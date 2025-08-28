<div class="form-group row align-items-center"
    :class="{ 'has-danger': errors.has('name'), 'has-success': fields.name && fields.name.valid }">
    <label for="name" class="col-form-label text-md-right"
        :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Name') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.name" v-validate="'required'" @input="validate($event)" class="form-control"
            :class="{ 'form-control-danger': errors.has('name'), 'form-control-success': fields.name && fields.name.valid }"
            id="name" name="name" placeholder="{{ trans('Name') }}">
        <div v-if="errors.has('name')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('name') }}</div>
    </div>
</div>

<!-- New set pricing -->
<div v-for="(city, index) in form.city_prices" :key="index" class="">
    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('service_id'), 'has-success': fields.service_id && fields.service_id.valid }">
        <label class="col-form-label text-md-right col-md-2">Service</label>
        <div class="col-md-9 col-xl-8">
            {{-- <select class="form-control" v-model="city.service_id" v-validate="'required'" @input="validate($event)"
                :data-vv-name="'service_id_' + index" required>
                <option value="">Select Service</option>
                @foreach ($services as $service)
                    <option value="{{ $service->id }}">{{ $service->service_name }}</option>
                @endforeach
            </select> --}}

            <multiselect v-model="city.service_id" placeholder="Select Services" label="service_name" track-by="id"
                :options="services" :multiple="true" open-direction="bottom"
                @input="handleServiceSelection(index, $event)">
            </multiselect>
            <div v-if="errors.has('service_id_' + index)" class="form-control-feedback form-text" v-cloak
                style="color: #FE3F61;
                font-weight: 500;">@{{ errors.first('service_id_' + index) }}</div>
        </div>
    </div>
    <div class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('price_type'), 'has-success': fields.price_type && fields.price_type.valid }">
        <label class="col-form-label text-md-right col-md-2">Price Type</label>
        <div class="col-md-9 col-xl-8">
            <select class="form-control" v-model="city.price_type" v-validate="'required'" @input="validate($event)"
                :data-vv-name="'price_type_' + index" @change="handlePriceTypeChange(index)">
                <option value="">Select Price Type</option>
                <option value="Fixed">Fixed</option>
                <option value="Time & Distance">Time & Distance</option>
                <option value="Range Wise">Range Wise</option>
            </select>
            <div v-if="errors.has('price_type_' + index)" class="form-control-feedback form-text" v-cloak
                style="color: #FE3F61;
                font-weight: 500;">@{{ errors.first('price_type_' + index) }}</div>
        </div>
    </div>

    <div v-if="city.price_type === 'Fixed'" class="form-group row align-items-center"
        :class="{ 'has-danger': errors.has('fixed_price'), 'has-success': fields.fixed_price && fields.fixed_price.valid }">
        <label class="col-form-label text-md-right col-md-2">Fixed Price</label>
        <div class="col-md-9 col-xl-8">
            <input type="number" class="form-control" v-model="city.fixed_price" required>
            <div v-if="errors.has('fixed_price')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('fixed_price') }}
            </div>
        </div>
    </div>

    <div v-if="city.price_type === 'Time & Distance'" class="form-group row align-items-center">
        <label class="col-form-label text-md-right col-md-2">Time & Distance Prices</label>
        <div class="col-md-9 col-xl-8">
            <div class="row align-items-center mb-2">
                <div class="col-md-4">
                    <label class="form-label">Base Price</label>
                    <input type="number" class="form-control" v-model="city.base_price" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Visit Price</label>
                    <input type="number" class="form-control" v-model="city.visit_price" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Price Per Mile</label>
                    <input type="number" class="form-control" v-model="city.price_per_mile" required>
                </div>
            </div>
        </div>
    </div>


    <div v-if="city.price_type === 'Range Wise'" class="form-group row align-items-center">
        <label class="col-form-label text-md-right col-md-2">Range Prices</label>
        <div class="col-md-9 col-xl-8">
            <div v-for="(range, rangeIndex) in city.ranges" :key="rangeIndex" class="row align-items-center mb-2">
                <div class="col-md-3">
                    <label class="form-label">From</label>
                    <input type="number" class="form-control" v-model="range.from" required @blur="handleBlur('from', index, rangeIndex)">
                </div>
                <div class="col-md-3">
                    <label class="form-label">To</label>
                    <input type="number" class="form-control" v-model="range.to" required @blur="handleBlur('to', index, rangeIndex)">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Price</label>
                    <input type="number" class="form-control" v-model="range.price" required>
                </div>
                <div class="col-md-3 d-flex align-items-end" style="margin-top: 1.5rem !important;">
                    <button type="button" class="btn btn-danger me-2"
                        @click="removeRange(index, rangeIndex)">Remove</button>
                    <button type="button" class="btn btn-warning ml-3" v-if="rangeIndex === city.ranges.length - 1"
                        @click="addRange(index)"> + Add</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="form-group row align-items-center">
    <label for="document_id" class="col-form-label text-md-right col-md-2">
        {{ trans('Required Document') }}
    </label>
    <div class="col-md-10">
        <!-- Certificate section -->
        <div v-if="form.documents.length > 0">
            <div v-for="(document, index) in form.documents" :key="index"
                class="row align-items-center mb-2">
                <div class="col-md-4">
                    <select v-model="document.document_id"
                        v-validate="'required'"
                        class="form-control"
                        :data-vv-name="'documents[' + index + '][document_id]'"
                        :name="'documents[' + index + '][document_id]'">
                        <option value="">{{ trans('Select Document') }}</option>
                        @foreach ($documents as $document)
                            <option value="{{ $document->id }}">{{ $document->document_name }}</option>
                        @endforeach
                    </select>
                    <div v-if="errors.has('documents[' + index + '][document_id]')" style="color: rgb(254, 63, 97);font-weight: 500;" class="form-control-feedback form-text text-danger" v-cloak>
                        @{{ errors.first('documents[' + index + '][document_id]') }}
                    </div>
                </div>

                <div class="col-md-6 d-flex align-items-center">
                    <div class="form-check form-check-inline" v-for="type in ['driver', 'assistance', 'both']"
                        :key="type">
                       <input class="form-check-input" type="radio" v-validate="'required'"
                            v-model="document.document_need_for"
                            :name="'documents[' + index + '][document_need_for]'"
                            :data-vv-name="'documents[' + index + '][document_need_for]'"
                            :id="'document_need_for_' + type + '_' + index"
                            :value="type">
                        <label class="form-check-label mb-0" :for="'document_need_for_' + type + '_' + index">
                            @{{ type.charAt(0).toUpperCase() + type.slice(1) }}
                        </label>
                    </div>
                    <div v-if="errors.has('documents[' + index + '][document_need_for]')" style="color: rgb(254, 63, 97);font-weight: 500;" class="form-control-feedback form-text text-danger" v-cloak>
                        @{{ errors.first('documents[' + index + '][document_need_for]') }}
                    </div>

                    <!-- ✅ Only show Remove button when more than 1 document -->
                    <button v-if="form.documents.length > 1" type="button" class="btn btn-danger btn-sm"
                        @click="removeDocument(index)">Remove</button>
                </div>
            </div>
        </div>
        <!-- Add New Document Button -->
        <button type="button" class="btn btn-primary mt-2 mb-3" @click="addDocument">New Certificates</button>
    </div>
</div>

<div class="d-none">
    <div class="form-group row align-items-center mb-0"
        :class="{ 'has-danger': errors.has('status'), 'has-success': fields.status && fields.status.valid }">
        <label for="status" class="col-form-label text-md-right"
            :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.driver.columns.status') }}</label>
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
            <div v-if="errors.has('status')" class="form-control-feedback form-text" v-cloak>
                @{{ errors.first('status') }}
            </div>
        </div>
    </div>
</div>
