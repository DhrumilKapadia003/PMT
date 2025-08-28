import AppForm from '../app-components/Form/AppForm';

Vue.component('vendor-set-pricing-form', {
    mixins: [AppForm],
    props: {
        olddata: {
            type: Object,
            required: false,
            default: () => ({ city_prices: [] })
        },
        action: {
            type: String,
            required: true
        },
        citiesList: {
            type: Array,
            required: true
        },
    },
    data() {
        return {
            cities: [],
            form: {
                city_prices: this.olddata.city_prices.length > 0
                    ? this.olddata.city_prices.map(city => ({
                        ...city,
                        ranges: city.price_type === 'Range Wise'
                            ? [{ from: city.from || '', to: city.to || '', price: city.price || '' }]
                            : []
                    }))
                    : [
                        {
                            city: '',
                            service_id: '',
                            price_type: '',
                            fixed_price: null,
                            base_price: null,
                            visit_price: null,
                            price_per_mile: null,
                            ranges: [{ from: '', to: '', price: '' }]
                        }
                    ]
            }
        };
    },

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
                ranges: [{ from: '', to: '', price: '' }]
            });
        },
        removeCityPrice(index) {
            this.form.city_prices.splice(index, 1);
        },
        addRange(index) {
            if (!this.form.city_prices[index].ranges) {
                this.$set(this.form.city_prices[index], 'ranges', []);
            }
            this.form.city_prices[index].ranges.push({ from: '', to: '', price: '' });
        },
        removeRange(cityIndex, rangeIndex) {
            if (this.form.city_prices[cityIndex].ranges.length > 1) {
                this.form.city_prices[cityIndex].ranges.splice(rangeIndex, 1);
            }
        },
        submitForm() {
            axios.post(this.action, { city_prices: JSON.stringify(this.form.city_prices) })
                .then(response => {
                    alert('Pricing updated successfully');
                })
                .catch(error => {
                    // Error handled silently for production
                });
        },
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

    mounted() {
        // Form data processed
    }

});
