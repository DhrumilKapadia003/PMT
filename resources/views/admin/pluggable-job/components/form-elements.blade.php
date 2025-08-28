<div class="row">
    <div class="col-6" style="align-content: center">

        <!-- Customer -->
        <div class="form-group row align-items-center"
            :class="{ 'has-danger': errors.has('customer_id'), 'has-success': fields.customer_id && fields.customer_id.valid }">
            <label for="customer_id" class="col-form-label text-md-right"
                :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Rider') }}</label>
            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <multiselect v-model="form.customer_id" placeholder="Select a Customer" id="customer_id" name="customer_id"
                    v-validate="'required'" :custom-label="getFirstNameLabel" track-by="id" :options="customers ?? []"
                    open-direction="bottom">
                </multiselect>


                <div v-if="errors.has('customer_id')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('customer_id') }}
                </div>

                <div class="form-group mt-3">
                    <input type="checkbox" id="customer_address" v-model="form.customer_address_checked"
                        class="form-check-input" :disabled="isCheckboxDisabled" />
                    <label for="customer_address" class="form-check-label">Customer Address</label>
                </div>
            </div>
        </div>

        <!-- Pickup Address -->
        <div class="form-group row align-items-center"
            :class="{
                'has-danger': errors.has('pickup_address'),
                'has-success': fields.pickup_address && fields.pickup_address.valid
            }">
            <label for="pickup_address" class="col-form-label text-md-right"
                :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Pickup Address') }}</label>
            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <input type="text" v-model="form.pickup_address" ref="pickupAddress" v-validate="''"
                    @input="validate($event)" class="form-control"
                    :class="{
                        'form-control-danger': errors.has('pickup_address'),
                        'form-control-success': fields.pickup_address && fields.pickup_address.valid
                    }"
                    id="pickup_address" name="pickup_address" placeholder="{{ trans('Pickup Address') }}">
                <div v-if="errors.has('pickup_address')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('pickup_address') }}
                </div>
            </div>
        </div>

        <!-- Drop Address -->
        <div class="form-group row align-items-center"
            :class="{
                'has-danger': errors.has('drop_address'),
                'has-success': fields.drop_address && fields.drop_address.valid
            }">
            <label for="drop_address" class="col-form-label text-md-right"
                :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('Drop Address') }}</label>
            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <input type="text" v-model="form.drop_address" ref="dropAddress" v-validate="''"
                    @input="validate($event)" class="form-control"
                    :class="{
                        'form-control-danger': errors.has('drop_address'),
                        'form-control-success': fields.drop_address && fields.drop_address.valid
                    }"
                    id="drop_address" name="drop_address" placeholder="{{ trans('Drop Address') }}">
                <div v-if="errors.has('drop_address')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('drop_address') }}
                </div>
            </div>
        </div>

        <!-- Notes -->
        <div class="form-group row align-items-center"
            :class="{ 'has-danger': errors.has('notes'), 'has-success': fields.notes && fields.notes.valid }">
            <label for="notes" class="col-form-label text-md-right"
                :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.pluggable-job.columns.notes') }}</label>
            <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
                <input type="text" v-model="form.notes" v-validate="''" @input="validate($event)"
                    class="form-control"
                    :class="{
                        'form-control-danger': errors.has('notes'),
                        'form-control-success': fields.notes && fields.notes.valid
                    }"
                    id="notes" name="notes" placeholder="{{ trans('admin.pluggable-job.columns.notes') }}">
                <div v-if="errors.has('notes')" class="form-control-feedback form-text" v-cloak>
                    @{{ errors.first('notes') }}
                </div>
            </div>
        </div>

    </div>

    <div class="col-6">

        <!-- Map Preview -->
        <div class="form-group row align-items-center">
            <div :class="isFormLocalized ? 'col-md-12' : 'col-md-12 col-xl-12'">
                <div id="map" style="height: 400px;" class="border rounded"></div>
            </div>
        </div>
    </div>
</div>
