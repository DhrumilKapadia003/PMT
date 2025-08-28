import AppForm from '../app-components/Form/AppForm';
import 'intl-tel-input/build/css/intlTelInput.css';
import intlTelInput from 'intl-tel-input';
// import '../../admin/admin.js';

Vue.component('customer-form', {
    props: ['specialassistances', 'data', 'specialassistants', 'special_assistant_ids', 'provider', 'exclude_drivers', 'customer'],
    mixins: [AppForm],
    data: function () {
        return {
            form: {
                first_name: '',
                last_name: '',
                weight: '',
                password: '',
                social_id: '',
                social_type: '',
                avatar: '',
                country_code: this.data ? this.data.country_code || '' : '',
                phone_number: this.data ? this.data.phone_number || '' : '',
                gender: '',
                birth_date: '',
                phone_verified: false,
                email_verified: false,
                address: '',
                address_name: '',
                ssn: '',
                city: '',
                state_id: false,
                country_id: false,
                postal_code: '',
                device_type: '',
                device_token: '',
                login_token: '',
                reset_pass_token: '',
                language: false,
                currency: false,
                wallet_balance: '',
                last_seen: '',
                login_status: false,
                status: '1',
                referral_code: '',
                invite_code: '',
                salt: '',
                otp: '',
                strip_id: '',
                delete_status: '',
                special_assistant_id: '',
                created_by: '',
                dob: '',
                insurance_plan: '',
                notes: '',
                special_assistant_ids: [],
                excluded_driver_id: '',
                provider: this.provider !== undefined ? this.provider : '' // Ensures provider is always defined
            },

            //DK
            datePickerConfig: {
                dateFormat: 'Y-m-d', // what flatpickr uses internally
                altInput: true,
                altFormat: this.getDateFormatForFlatpickr(), // what user sees
                allowInput: true,
            },
            //DK Over
            mediaCollections: ['image'],
            intlTelInput: null // To hold the instance of intlTelInput

        }
    },
    methods: {

        toggleSwitch(url, field, item) {
            axios.post(url, {
                [field]: item[field]
            }).then(response => {
                this.$notify({ type: 'success', text: response.data.message || 'Status updated successfully' });
            }).catch(error => {
                // Toggle failed
                this.$notify({ type: 'error', text: 'Failed to update status' });
            });
        },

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
                        loadUtilsOnInit: true,
                        initialCountry: this.form.country_code ? 'auto' : 'auto', // auto by default
                        separateDialCode: true,
                        nationalMode: false,
                        autoHideDialCode: false,
                        formatOnDisplay: false,
                    });

                    // Phone input initialized

                    // Set initial number if editing
                    if (this.form.phone_number && this.form.country_code) {
                        const fullPhoneNumber = '+' + this.form.country_code + this.form.phone_number;

                        this.phoneInput.setNumber(this.form.phone_number);

                    }

                    this.isCountryLocked = false;

                    input.addEventListener('countrychange', () => {
                        this.updateCountryCode();
                        this.isCountryLocked = true;
                        // Country manually selected and locked
                    });

                    input.addEventListener('input', () => {
                        if (this.isCountryLocked) {
                            const currentCountry = this.phoneInput.getSelectedCountryData();
                            const number = input.value;
                            const updatedNumber = '+' + currentCountry.dialCode + number.replace(/\D/g, '');
                            this.phoneInput.setNumber(updatedNumber);
                        }
                    });

                    this.updateCountryCode();
                } else {
                    // Phone number input not found
                }
            });
        },
        //
        setSelectedCountry(countryCode) {
            if (this.phoneInput) {
                this.phoneInput.setCountry(countryCode); // Set the country based on the country_code
            }
        },

        mapVehicleIdsToObjects(special_assistant_ids) {

            if (special_assistant_ids) {
                if (special_assistant_ids.special_assistant_ids) {
                    // console.log(special_assistant_ids.special_assistant_ids);
                    const specialAssistantsString = special_assistant_ids.special_assistant_ids;
                    const idsArray = specialAssistantsString.split(','); // Split the string into an array
                    // Special assistant data loaded
                    // Find matching vehicles
                    const matchingVehicles = idsArray
                        .map(id => this.specialassistants.find(vehicle => vehicle.id === parseInt(id))) // Find vehicles
                        .filter(vehicle => vehicle !== undefined); // Filter out undefined

                    return matchingVehicles;
                }
            }
            return [];
        },
        mapsExcludeDriversToObjects(exclude_drivers) {
            if (exclude_drivers) {
                if (this.customer) {
                    const excludeDrivers = this.customer;
                    const idsArray = excludeDrivers.split(',');
                    const matchingExcludeDrivers = idsArray
                        .map(id => this.exclude_drivers.find(excludeDriver => excludeDriver.id === parseInt(id)))
                        .filter(excludeDriver => excludeDriver !== undefined);

                    return matchingExcludeDrivers;
                }
            }
            return [];
        },
        initializeMap() {
            this.initAutocomplete();
        },

        initAutocomplete() {
            const addressInput = document.getElementById("address_name");
            if (addressInput && typeof google !== "undefined") {
                this.autocomplete = new google.maps.places.Autocomplete(
                    addressInput
                );
                this.autocomplete.setFields([
                    "address_components",
                    "geometry",
                    "formatted_address",
                ]);

                this.autocomplete.addListener("place_changed", () => {
                    const place = this.autocomplete.getPlace();
                    if (!place.geometry) {
                        alert("No details available for this location.");
                        return;
                    }
                    this.updateFormFields(place, false); // do not update address
                });
            } else {
                console.error(
                    "Address input not found or Google Maps API not loaded."
                );
            }
        },


        updateFormFields(place, updateAddress = false) {
            const addressComponents = place.address_components || [];
            const getAddressComponent = (type) => addressComponents.find((component) => component.types.includes(type))?.long_name || "";

            this.form.address_name = place.formatted_address || "";

            if (updateAddress) {
                this.form.address = place.formatted_address || "";
            }
        },

        geocodeAddress(address) {
            const geocoder = new google.maps.Geocoder();

            geocoder.geocode({ address }, (results, status) => {
                if (status === "OK" && results[0]) {
                    const location = results[0].geometry.location;
                } else {
                    console.error(
                        `Geocode was not successful for the following reason: ${status}`
                    );
                }
            });
        },
        getAddressFromLatLng(latLng) {
            const geocoder = new google.maps.Geocoder();
            geocoder.geocode({ location: latLng }, (results, status) => {
                if (status === "OK" && results[0]) {
                    this.form.address = results[0].formatted_address;
                } else {
                    console.error("Geocoder failed due to: " + status);
                }
            });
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
    mounted() {
        // Country code loaded
        this.initializeMap();
        this.form.special_assistant_ids = this.mapVehicleIdsToObjects(this.specialassistances);
        this.form.excluded_driver_id = this.mapsExcludeDriversToObjects(this.exclude_drivers);

        if (this.form.dob) {
            this.form.dob = moment(this.form.dob, 'YYYY-MM-DD').toDate();
        }

        this.initializePhoneInput();
    },
    beforeDestroy() {
        // Destroy the intlTelInput instance if necessary
        if (this.intlTelInput) {
            this.intlTelInput.destroy();
        }
    },

    watch: {
        "form.address": function (newAddress) {
            if (!newAddress) {
                // Address cleared, no action needed
            } else {
                this.geocodeAddress(newAddress);
            }
        },
        "form.phone_number": function () {
            this.updateCountryCode();
        },
        'form.ssn'(newVal) {
            let digits = newVal.replace(/\D/g, '');
            if (digits.length > 3 && digits.length <= 5) {
                digits = `${digits.slice(0, 3)}-${digits.slice(3)}`;
            } else if (digits.length > 5) {
                digits = `${digits.slice(0, 3)}-${digits.slice(3, 5)}-${digits.slice(5, 9)}`;
            }

            this.form.ssn = digits;
        }
    },


});
