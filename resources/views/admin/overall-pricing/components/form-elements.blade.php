<div class="mt-4 border p-3">
    <div class="row">
        <!-- City Selection -->
        <div class="col-md-4">
            <label class="form-label">City</label>
            <select v-model="form.city_prices.city" class="form-control">
                <option value="">Select City</option>
                <option v-for="city in cities" :key="city.id" :value="city.id">
                    @{{ city.name }}
                </option>
            </select>
            <div v-if="errors.has('city_prices_city')" class="form-control-feedback form-text" v-cloak
                style="color: #FE3F61;font-weight: 500;">
                @{{ errors.first('city_prices_city') }}
            </div>
        </div>

        <!-- Service Selection -->
        <div class="col-md-4">
            <label class="form-label">Service (Vendor)</label>
            <select v-model="form.city_prices.service_id" class="form-control">
                <option value="">Select Service</option>
                <option v-for="service in services" :key="service.id" :value="service.id">
                    @{{ service.service_name }}
                </option>
            </select>
            <div v-if="errors.has('city_prices_service_id')" class="form-control-feedback form-text" v-cloak
                style="color: #FE3F61;font-weight: 500;">
                @{{ errors.first('city_prices_service_id') }}
            </div>
            <div v-if="errors['city_prices.service_id']">
                @{{ errors['city_prices.service_id'][0] }}
            </div>

        </div>

        <!-- Price Type Selection -->
        <div class="col-md-4">
            <label class="form-label">Price Type</label>
            <select v-model="form.city_prices.price_type" class="form-control" @change="handlePriceTypeChange">
                <option value="">Select Price Type</option>
                <option value="Fixed">Fixed</option>
                <option value="Time & Distance">Time & Distance</option>
                <option value="Range Wise">Range Wise</option>
            </select>
            <div v-if="errors.has('city_prices_price_type')" class="form-control-feedback form-text" v-cloak
                style="color: #FE3F61;font-weight: 500;">
                @{{ errors.first('city_prices_price_type') }}
            </div>
        </div>
    </div>

    <!-- Fixed Price -->
    <div v-if="form.city_prices.price_type === 'Fixed'" class="mt-3">
        <label class="form-label">Fixed Price</label>
        <input type="number" class="form-control" v-model="form.city_prices.fixed_price">
    </div>

    <!-- Time & Distance -->
    <div v-if="form.city_prices.price_type === 'Time & Distance'" class="mt-3 row">
        <div class="col-md-4">
            <label class="form-label">Base Price</label>
            <input type="number" class="form-control" v-model="form.city_prices.base_price">
        </div>
        <div class="col-md-4">
            <label class="form-label">Visit Price</label>
            <input type="number" class="form-control" v-model="form.city_prices.visit_price">
        </div>
        <div class="col-md-4">
            <label class="form-label">Price Per Mile</label>
            <input type="number" class="form-control" v-model="form.city_prices.price_per_mile">
        </div>
    </div>

    <!-- Range Wise -->
    <div v-if="form.city_prices.price_type === 'Range Wise'" class="mt-3">
        <div v-for="(range, rangeIndex) in form.city_prices.ranges" :key="rangeIndex" class="row align-items-end mb-2">
            <div class="col-md-3">
                <label class="form-label">From</label>
                <input type="number" class="form-control" v-model="range.from">
            </div>
            <div class="col-md-3">
                <label class="form-label">To</label>
                <input type="number" class="form-control" v-model="range.to">
            </div>
            <div class="col-md-3">
                <label class="form-label">Price</label>
                <input type="number" class="form-control" v-model="range.price">
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-danger" @click="removeRange(rangeIndex)">Remove</button>
            </div>
        </div>
        <button type="button" class="btn btn-warning" @click="addRange()">+ Add More</button>
    </div>
</div>
