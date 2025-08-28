<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-lg rounded-lg">
            <div class="card-body">
                <div class="row">
                    <!-- Admin Commission -->
                    <div class="col-md-6 mb-3">
                        <label for="admin_commission" class="form-label fw-bold">
                            {{ trans('admin.settings.columns.admin_commission') }} <small class="text-danger">(%)</small>
                        </label>
                        <div class="input-group">
                            <input type="number"
                                id="admin_commission"
                                min="0"
                                name="admin_commission"
                                class="form-control"
                                v-model="form.admin_commission"
                                v-validate="'decimal:2'"
                                @input="validate($event)"
                                :class="{
                                    'is-invalid': errors.has('admin_commission'),
                                    'is-valid': fields.admin_commission && fields.admin_commission.valid && form.admin_commission !== '' && form.admin_commission !== null && form.admin_commission !== undefined
                                }"
                                placeholder="Enter percentage">
                            <span class="input-group-text">%</span>
                        </div>
                        <div v-if="errors.has('admin_commission')" class="invalid-feedback">
                            @{{ errors.first('admin_commission') }}
                        </div>
                    </div>

                    <!-- Vendor Commission -->
                    <div class="col-md-6 mb-3">
                        <label for="vendor_commission" class="form-label fw-bold">
                            {{ trans('admin.settings.columns.vendor_commission') }}
                            <!-- <small class="text-danger">(%)</small> -->
                        </label>
                        <div class="input-group">
                            <input
                                type="number"
                                id="vendor_commission"
                                min="0"
                                name="vendor_commission"
                                class="form-control"
                                v-model="form.vendor_commission"
                                v-validate="'decimal:2'"
                                data-vv-name="vendor_commission"
                                data-vv-as="Vendor Commission"
                                @input="validate($event)"
                                :class="{
                                    'is-invalid': errors.has('vendor_commission'),
                                    'is-valid': fields.vendor_commission && fields.vendor_commission.valid && form.vendor_commission !== '' && form.vendor_commission !== null && form.admin_commission !== undefined
                                }"
                                placeholder="Enter Price"
                            >
                            <span class="input-group-text">Monthly</span>
                        </div>
                        <div v-if="errors.has('vendor_commission')" class="invalid-feedback">
                            @{{ errors.first('vendor_commission') }}
                        </div>
                    </div>


                    <!-- Provider Commission -->
                    <div class="col-md-6 mb-3">
                        <label for="provider_commission" class="form-label fw-bold">
                            {{ trans('admin.settings.columns.provider_commission') }}
                             <!-- <small class="text-danger">(%)</small> -->
                        </label>
                        <div class="input-group">
                            <input type="number"
                                id="provider_commission"
                                min="0"
                                name="provider_commission"
                                class="form-control"
                                v-model="form.provider_commission"
                                v-validate="'decimal:2'"
                                @input="validate($event)"
                                :class="{
                                    'is-invalid': errors.has('provider_commission'),
                                    'is-valid': fields.provider_commission && fields.provider_commission.valid && form.provider_commission !== '' && form.provider_commission !== null && form.admin_commission !== undefined
                                }"
                                placeholder="Enter Price">
                            <span class="input-group-text">Monthly</span>
                        </div>
                        <div v-if="errors.has('provider_commission')" class="invalid-feedback">
                            @{{ errors.first('provider_commission') }}
                        </div>
                    </div>

                    <!-- Free Lancer Commission -->
                    <div class="col-md-6 mb-3">
                        <label for="free_lancer_commission" class="form-label fw-bold">
                            {{ trans('admin.settings.columns.free_lancer_commission') }}
                            <!-- <small class="text-danger">(%)</small> -->
                        </label>
                        <div class="input-group">
                            <input type="number"
                                id="free_lancer_commission"
                                min="0"
                                name="free_lancer_commission"
                                class="form-control"
                                v-model="form.free_lancer_commission"
                                v-validate="'decimal:2'"
                                @input="validate($event)"
                                :class="{
                                    'is-invalid': errors.has('free_lancer_commission'),
                                    'is-valid': fields.free_lancer_commission && fields.free_lancer_commission.valid && form.free_lancer_commission !== '' && form.free_lancer_commission !== null && form.admin_commission !== undefined
                                }"
                                placeholder="Enter Price">
                            <span class="input-group-text">Monthly</span>
                        </div>
                        <div v-if="errors.has('free_lancer_commission')" class="invalid-feedback">
                            @{{ errors.first('free_lancer_commission') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            {{-- <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary px-3" :disabled="submiting">
                    <i class="fa" :class="submiting ? 'fa-spinner fa-spin' : 'fa-save'"></i>
                    {{ trans('brackets/admin-ui::admin.btn.save') }}
                </button>
            </div> --}}
        </div>
    </div>
</div>
