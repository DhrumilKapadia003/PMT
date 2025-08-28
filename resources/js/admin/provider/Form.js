import AppForm from "../app-components/Form/AppForm";
import 'intl-tel-input/build/css/intlTelInput.css';
import intlTelInput from 'intl-tel-input';

Vue.component("provider-form", {
    mixins: [AppForm],
    data: function () {
        return {
            form: {
                name: this.data.name || '',
                email: this.data.email || '',
                phone: this.data.phone || '',
                country_code: this.data.country_code || '',
                full_phone_number: this.data.full_phone_number || '', // ← this is now available
                vendor_id: this.data.vendor_id || '',
                admin_id: this.data.admin_id || '',
            },

            mediaCollections: ['image'],
            intlTelInput: null
        };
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
                const input = document.querySelector("#phone");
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
                    if (this.form.full_phone_number && this.form.country_code) {
                        // Set number (e.g. +93111111111)
                        this.phoneInput.setNumber(this.form.full_phone_number);

                        // Force the correct flag using ISO2 code
                        const country = window.intlTelInputGlobals.getCountryData().find(
                            (c) => c.dialCode === this.form.country_code.replace('+', '')
                        );
                        if (country && country.iso2) {
                            this.phoneInput.setCountry(country.iso2);
                        }
                    }




                    this.isCountryLocked = false;

                    input.addEventListener('countrychange', () => {
                        const selectedCountry = this.phoneInput.getSelectedCountryData();
                        this.form.country_code = selectedCountry.dialCode;
                        this.form.phone = this.phoneInput.getNumber(intlTelInputUtils.numberFormat.NATIONAL);
                        this.form.full_phone_number = this.phoneInput.getNumber(); // E.164
                    });

                    input.addEventListener('input', () => {
                        const selectedCountry = this.phoneInput.getSelectedCountryData();
                        this.form.country_code = selectedCountry.dialCode;
                        this.form.phone = this.phoneInput.getNumber(intlTelInputUtils.numberFormat.NATIONAL);
                        this.form.full_phone_number = this.phoneInput.getNumber(); // E.164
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
    },

    mounted() {
        this.initializePhoneInput();
    },
    beforeDestroy() {
        // Destroy the intlTelInput instance if necessary
        if (this.intlTelInput) {
            this.intlTelInput.destroy();
        }
    },

    watch: {
        "form.phone": function () {
            this.updateCountryCode();
        },
    }
});
