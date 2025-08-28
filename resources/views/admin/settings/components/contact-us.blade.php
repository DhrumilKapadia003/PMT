<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-lg rounded-lg">
            <div class="card-body">
                <div class="row">
                    <!-- Contact Number -->
                    <div class="col-md-12 mb-3">
                        <label for="contact_number" class="form-label fw-bold">
                            {{ trans('Contact Number') }}
                        </label>
                        <div class="input-group">
                            <input
                                type="text"
                                id="contact_number"
                                name="contact_number"
                                class="form-control"
                                v-model="form.contact_number"
                                v-validate="'required'"
                                @input="validate($event)"
                                :class="{
                                    'is-invalid': errors.has('contact_number'),
                                    'is-valid': fields.contact_number && fields.contact_number.valid && form.contact_number !== ''
                                }"
                                placeholder="Enter Contact Number"
                            >
                        </div>
                        <div v-if="errors.has('contact_number')" class="invalid-feedback">
                            @{{ errors.first('contact_number') }}
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="col-md-12 mb-3">
                        <label for="email" class="form-label fw-bold">
                            {{ trans('Email') }}
                        </label>
                        <div class="input-group">
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                v-model="form.email"
                                v-validate="'email|required'"
                                @input="validate($event)"
                                :class="{
                                    'is-invalid': errors.has('email'),
                                    'is-valid': fields.email && fields.email.valid && form.email !== ''
                                }"
                                placeholder="Enter Email"
                            >
                        </div>
                        <div v-if="errors.has('email')" class="invalid-feedback">
                            @{{ errors.first('email') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->

        </div>
    </div>
</div>
