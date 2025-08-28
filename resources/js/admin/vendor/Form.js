import AppForm from '../app-components/Form/AppForm';
import 'intl-tel-input/build/css/intlTelInput.css';
import intlTelInput from 'intl-tel-input';

Vue.component('vendor-form', {
    props: {
        data: {
            type: [Array, Object],
            required: true
        },
        olddata: {
            type: Object,
            required: false,
            default: () => ({ city_prices: [] })
        },
        action: {
            type: String,
            required: true
        },
        admin_vendors: {
            type: [Array, Object],
            required: false,
        },
    },
    mixins: [AppForm],
    data: function () {
        return {
            cities: [],
            lastEditedField: null,
            form: {
                vendor_type: 'external',
                admin_vendor_id: '',
                name: '',
                email: '',
                country_code: this.data ? this.data.country_code || '' : '',
                number: this.data ? this.data.number || '' : '',
                address: '',
                status: '1',
                code: '',
                agency: '',
                contract_start_date: this.olddata.contract_start_date || '',
                contract_end_date: this.olddata.contract_end_date || '',
                admin_id: '',
                created_by: '',
                city_id: this.olddata.city_id || '', // Proper init from olddata if exists
                city_prices: [],
                cancellation_policy: {
                    type: '',
                    time_base_hour: '',
                    time_base_minutes: '',
                    percentage_fee: '',
                    fixed_amount_hour: '',
                    fixed_amount_minutes: '',
                    fixed_fee: ''
                }
            },
            //DK
            datePickerConfig: {
                dateFormat: 'Y-m-d', // what flatpickr uses internally
                altInput: true,
                altFormat: this.getDateFormatForFlatpickr(), // what user sees
                allowInput: true,
            },
            //DK Over
            firstPriceTypeKey: 1,
            mediaCollections: ['image'],
            formattedContractStartDate: null,
        };
    },
    mounted() {
        // Initialize city_prices with formatted ranges if available
        // App date format loaded
        // Admin vendors loaded
        this.form.city_prices = [];

        if (this.olddata.city_prices && this.olddata.city_prices.length > 0) {
            this.form.city_prices = this.olddata.city_prices.map(city => ({
                ...city,
                ranges: city.price_type === 'Range Wise'
                    ? [{ from: city.from || '', to: city.to || '', price: city.price || '' }]
                    : []
            }));
        }


        //DK
        if (this.form.contract_start_date) {
            this.form.contract_start_date = moment(this.form.contract_start_date, 'YYYY-MM-DD').toDate();
        }

        if (this.form.contract_end_date) {
            this.form.contract_end_date = moment(this.form.contract_end_date, 'YYYY-MM-DD').toDate();
        }

        //DK Over

        this.initializePhoneInput();

    },
    computed: {
        // No computed properties needed
    }
    ,
    methods: {
        addCityPrice() {
            this.form.city_prices.push({
                city_id: '',
                service_id: '',
                price_type: '',
                fixed_price: '',
                base_price: '',
                visit_price: '',
                price_per_mile: '',
                ranges: [{ from: '', to: '', price: '' }],
            });
            this.$forceUpdate();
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
                const input = document.querySelector("#number");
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
                    if (this.form.number && this.form.country_code) {
                        const fullPhoneNumber = '+' + this.form.country_code + this.form.number;
                        this.phoneInput.setNumber(fullPhoneNumber);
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

        handleCityOrServiceChange(index) {
            const cityPrice = this.form.city_prices[index];

            // Ensure both city and service are selected before checking for duplicates
            if (!cityPrice.city || !cityPrice.service_id) return;
            const cityId = String(cityPrice.city);
            const serviceId = String(cityPrice.service_id);
            // Check if another entry exists with the same city-service combination
            const isDuplicate = this.form.city_prices.some((item, i) => {
                return i !== index &&
                    String(item.city) === cityId &&
                    String(item.service_id) === serviceId;
            });

            if (isDuplicate) {
                alert("This service is already assigned to this city.");
                this.$set(this.form.city_prices[index], 'service_id', '');
            }

            this.$forceUpdate();
        },
        removeCityPrice(index) {
            this.form.city_prices.splice(index, 1);
            this.$forceUpdate();

        },

        handleCancellationPolicySaved(policyData) {
            // Update the main form with the cancellation policy data
            this.form.cancellation_policy = policyData;
            // Close the modal
            $('#cancellationPolicyModal').modal('hide');
        },

        handlePriceTypeChange(cityIndex) {
            const cityPrice = this.form.city_prices[cityIndex];
            if (cityPrice.price_type === 'Range Wise') {
                // Ensure ranges are populated when price type is 'Range Wise'
                cityPrice.ranges = [{ from: '', to: '', price: '' }];
            } else {
                // Reset ranges if not 'Range Wise'
                cityPrice.ranges = [];
            }
            this.$forceUpdate();
        },
        addRange(index) {
            if (!this.form.city_prices[index].ranges) {
                this.$set(this.form.city_prices[index], 'ranges', []);
            }
            this.form.city_prices[index].ranges.push({ from: '', to: '', price: '' });
            this.$forceUpdate();
        },
        removeRange(cityIndex, rangeIndex) {
            if (this.form.city_prices[cityIndex].ranges.length > 1) {
                this.form.city_prices[cityIndex].ranges.splice(rangeIndex, 1);
                this.$forceUpdate();
            }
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
        handleBlur(field, cityIndex, rangeIndex) {
            this.lastEditedField = field;
            this.validateSingleRange(cityIndex, rangeIndex);
        },

        validateSingleRange(cityIndex, rangeIndex) {
            const range = this.form.city_prices[cityIndex].ranges[rangeIndex];
            const from = parseFloat(range.from);
            const to = parseFloat(range.to);

            if (!isNaN(from) && !isNaN(to)) {
                if (from > to) {
                    alert("Start range must be smaller than end range");

                    if (this.lastEditedField === 'from') {
                        this.$set(range, 'from', '');
                    } else if (this.lastEditedField === 'to') {
                        this.$set(range, 'to', '');
                    }

                    this.$forceUpdate();
                }
            }
        }
    },
    watch: {
        'form.vendor_type': function (newType) {
            if (newType === 'external') {
                this.form.admin_vendor_id = ''; // Reset system vendor selection
            } else if (newType === 'system') {
                this.form.admin_vendor_id = this.data.admin_vendor_id || '';
                this.form.name = ''; // Reset external vendor name
            }
        },

        "form.number": function () {
            this.updateCountryCode();
        },
    }
});
