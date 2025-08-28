import AppForm from '../app-components/Form/AppForm';
import intlTelInput from 'intl-tel-input';
import 'intl-tel-input/build/css/intlTelInput.css';
import 'intl-tel-input/build/js/utils.js';

Vue.component('driver-form', {
    mixins: [AppForm],
    props: ['providerid', 'servicecategories', 'specialassistants', 'data', 'service_ids', 'driver', 'service', 'geo_locations', 'geo_location_id'],
    data: function () {
        return {
            form: {
                employee_type: '',
                // employee_type_link : '',
                first_name: '',
                last_name: '',
                middle_name: '',
                password: '',
                business_name: '',
                business_address: '',
                main_line_phone: '',
                business_tdlr: '',
                business_ein: '',
                agent_contact_info: '',
                hear_about_tug: '',
                request_territory: '',
                dispatch_system: '',
                year_business: '',
                electronic_signature: '',
                social_id: '',
                social_type: '',
                email: '',
                // country_code:  '',
                country_code: this.data ? this.data.country_code || '' : '',
                phone_number: this.data ? this.data.phone_number || '' : '',
                // phone_number:  '',
                birth_date: '',
                gender: '',
                driver_certificate: '',
                phone_verified: false,
                email_verified: false,
                availble_slots: '',
                address: '',
                city: '',
                state_id: false,
                country_id: false,
                postal_code: '',
                device_type: '',
                device_token: '',
                login_token: '',
                reset_pass_token: '',
                language: false,
                service_description: '',
                currency: '',
                wallet_balance: '',
                last_seen: '',
                login_status: '',
                payment_email: '',
                account_holder_name: '',
                bank_name: '',
                bank_location: '',
                bank_code: '',
                bank_account_number: '',
                profile_description: '',
                status: 1,
                check_all: '',
                bank_state_id: '',
                referral_code: '',
                invite_code: '',
                salt: '',
                otp: '',
                earnings: '',
                ssn: '',
                age: '' | 18,
                driver_pin: '',
                license_number: '',
                expiry_date: '',
                payroll_number: '',
                contract_start_date: '',
                contract_end_date: '',
                working_hours: '',
                salary: '',
                service_id: '',
                geo_location_id: this.geo_location_id ?? '',
                service_ids: '',
                is_service_kids: '',
                salary_type: '',
                special_assistant_id: '',
                provider_id: this.providerid || '',
                created_by: '',
                role_id: '',
                fcm_token: '',
                is_driver_online: '',
                latitude: '',
                longitude: '',
                is_on_special_assistance: 0,
                is_created_from: '',
                prefer_type: '',
                special_assistant_ids: []
            },
            //DK
            datePickerConfig: {
                dateFormat: 'Y-m-d', // what flatpickr uses internally
                altInput: true,
                altFormat: this.getDateFormatForFlatpickr(), // what user sees
                allowInput: true,
            },
            //DK Over
            showDriverForm: false,
            shwoDriverEditForm: false,
            headers: {},
            phoneInput: null,  // Added for intl-tel-input instance
            mediaCollections: ['image'],
            dialCode: ''

        }
    },

    methods: {
        updateCountryCode() {
            if (this.phoneInput) {
                this.dialCode = this.phoneInput.getSelectedCountryData().dialCode;
                this.form.country_code = this.dialCode;
                // Dial code loaded
            }
        },
        initializePhoneInput() {
            this.$nextTick(() => {
                const input = document.querySelector("#phone_number");
                if (input) {
                    this.phoneInput = intlTelInput(input, {
                        loadUtilsOnInit: true, // Use this instead of utilsScript
                        initialCountry: 'auto', // Default to 'auto' for better handling
                    });

                    // Phone input initialized

                    // Check if the country code is valid
                    if (this.form.country_code) {
                        const countryData = this.phoneInput.getCountryData().find(country => country.dialCode === this.form.country_code);
                        if (countryData) {
                            this.phoneInput.setCountry(countryData.iso2); // Set the country using ISO code
                        } else {
                            console.warn(`No country data for dial code: ${this.form.country_code}. Falling back to 'auto'.`);
                            this.phoneInput.setCountry('auto'); // Fallback if no valid country found
                        }
                    }

                    input.addEventListener('countrychange', this.updateCountryCode);
                    this.updateCountryCode();
                } else {
                    console.error('Phone number input not found.');
                }
            });
        },
        setSelectedCountry(countryCode) {
            if (this.phoneInput) {
                this.phoneInput.setCountry(countryCode); // Set the country based on the country_code
            }
        },

        calculateAge(birthDate) {
            const birth = new Date(birthDate);
            const today = new Date();
            let age = today.getFullYear() - birth.getFullYear();
            const monthDiff = today.getMonth() - birth.getMonth();
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
                age--;
            }
            return age;
        },
        mapspecialassistantToObjects(special_assistant_ids) {
            if (special_assistant_ids) {
                if (this.data) {
                    const specialAssistantsString = this.data.special_assistant_ids;
                    const idsArray = specialAssistantsString.split(',');

                    const matchingVehicles = idsArray
                        .map(id => this.specialassistants.find(vehicle => vehicle.id === parseInt(id)))
                        .filter(vehicle => vehicle !== undefined);

                    // console.log('matched', matchingVehicles);
                    return matchingVehicles;
                }
            }
            return [];
        },
        mapsservicecategoriesToObjects(service_ids) {
            if (service_ids) {
                if (this.driver) {
                    const service_idsstring = this.driver;
                    const idsArray = service_idsstring.split(',');

                    const matchingVehicles = idsArray
                        .map(id => this.servicecategories.find(vehicle => vehicle.id === parseInt(id)))
                        .filter(vehicle => vehicle !== undefined);

                    return matchingVehicles;
                }
            }
            return [];
        },
        mapsserviceToObjects(service_ids) {
            if (service_ids) {
                if (this.driver) {
                    const service_idsstring = this.driver;
                    const idsArray = service_idsstring.split(',');
                    const matchingVehicles = idsArray
                        .map(id => this.service.find(vehicle => vehicle.id === parseInt(id)))
                        .filter(vehicle => vehicle !== undefined);

                    return matchingVehicles;
                }
            }
            return [];
        },

        //DK

        getDateFormatForFlatpickr() {
            const format = window.AppSettings.date_format || 'DD/MM/YYYY';
            return format === 'MM/DD/YYYY' ? 'm/d/Y' : 'd/m/Y';
        },
        formatDateForDisplay(date) {
            // console.log("finale date=>",date)
            if (!date) return '';
            return moment(date).format(window.AppSettings.date_format);
        },

        //Dk Over
    },

    submitForm() {
        if (this.dialCode === '') {
            console.log("not set");
            this.$validator.errors.add('phone_number', 'The phone number must include a valid country calling code.');
            return;
        } else {
            console.log("set");
            this.$validator.errors.remove('phone_number');
        }

        // Log the form data
        this.$inertia.post('/admin/drivers', this.form)
            .then(response => {
                // Handle successful response
            })
            .catch(error => {
                // Handle errors
                console.error(error);
            });
    },
    mounted() {
        console.log('Initializing with country_code:', this.form.country_code);
        // console.log('Birthdate:', this.form.birth_date);
        console.log('1', this.data);
        console.log('7672', this.form.geo_location_id);
        if (this.geo_location_id === null) {
            this.geo_location_id = '';  // Set it to an empty string if it's null
        }
        // this.form.employee_type_link = this.data.employee_type;
        // console.log("form data ",this.form.employee_type_link);
        this.initializePhoneInput();

        this.$nextTick(() => {
            const input = document.querySelector("#phone_number");
            if (this.form.country_code) {
                this.phoneInput = intlTelInput(input, {
                    initialCountry: this.form.country_code ? this.form.country_code : 'auto', // Use the stored country_code from the database
                    separateDialCode: true,  // This will display the dial code separately in the UI
                    loadUtilsOnInit: true,
                });
                this.phoneInput.setNumber('+' + this.form.country_code + this.form.phone_number);
                input.addEventListener('countrychange', this.updateCountryCode);
                this.updateCountryCode();
            }
        });
        console.log("this.service => ", this.servicecategories);
        this.form.special_assistant_ids = this.mapspecialassistantToObjects(this.specialassistants);
        // this.form.service_ids = this.mapsservicecategoriesToObjects(this.servicecategories);
        this.form.service_ids = this.mapsserviceToObjects(this.service);

        this.form.special_assistant_ids = this.mapspecialassistantToObjects(this.specialassistants);
        // this.form.service_ids = this.mapsservicecategoriesToObjects(this.servicecategories);
        this.form.service_ids = this.mapsserviceToObjects(this.service);

        //DK
        if (this.form.birth_date) {
            this.form.birth_date = moment(this.form.birth_date, 'YYYY-MM-DD').toDate();
        }

        if (this.form.contract_start_date) {
            this.form.contract_start_date = moment(this.form.contract_start_date, 'YYYY-MM-DD').toDate();
        }

        if (this.form.contract_end_date) {
            this.form.contract_end_date = moment(this.form.contract_end_date, 'YYYY-MM-DD').toDate();
        }


        //DK Over
    },
    created() {
        if (!this.specialassistants) {
            console.error('Special assistants prop is not defined');
        }
        // console.log('data==', this.driver);
    },
    watch: {
        'form.phone_number': function () {
            this.updateCountryCode();
        }
        ,
        'form.birth_date': function (newVal) {
            if (newVal) {
                this.form.age = this.calculateAge(newVal);
            } else {
                this.form.age = '';
            }
        },
        'form.employee_type': function (newVal) {
            if (newVal == 2) {
                this.form.email = '';
                this.form.password = '';
                this.form.last_name = '';
            }
        },
        'form.ssn'(newVal) {
            // Remove any non-digit characters first
            let digits = newVal.replace(/\D/g, '');

            // Apply the SSN format
            if (digits.length > 3 && digits.length <= 5) {
                digits = `${digits.slice(0, 3)}-${digits.slice(3)}`;
            } else if (digits.length > 5) {
                digits = `${digits.slice(0, 3)}-${digits.slice(3, 5)}-${digits.slice(5, 9)}`;
            }

            this.form.ssn = digits;
        }
    }
});
