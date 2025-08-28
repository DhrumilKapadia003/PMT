import AppForm from '../app-components/Form/AppForm';

Vue.component('special-assistance-form', {
    props: ['service_id', 'price_type', 'vendorrange', 'price', 'from', 'to'],
    mixins: [AppForm],
    data: function () {
        return {
            form: {
                name: '',
                status: '1',
                created_by: '',
                price: this.price || '',
                base_price: '',
                visit_price: '',
                price_per_mile: '',
                service_id: '',
                range_prices: [{
                    service_id: this.service_id || '',
                    price: this.price || '',
                    price_type: this.price_type || '',
                    base_price: '',
                    visit_price: '',
                    price_per_mile: '',
                    from: Array(15).fill(''),
                    to: Array(15).fill('')
                }]
            }
        }
    },
    methods: {
        addRangePrice() {
            this.form.range_prices.push({
                service_id: '',
                price: '',
                price_type: '',
                base_price: '',
                visit_price: '',
                price_per_mile: '',
                from: Array(15).fill(''),
                to: Array(15).fill('')
            });
        },
        removeRangePrice(index) {
            this.form.range_prices.splice(index, 1);
        },
        loadVendorRangePricing() {
            if (this.vendorrange && this.form.range_prices.length) {
                for (let i = 0; i < this.vendorrange.length; i++) {
                    if (this.form.range_prices[0]) {
                        this.form.range_prices[0].from[i] = this.vendorrange[i].from;
                        this.form.range_prices[0].to[i] = this.vendorrange[i].to;
                        this.form.range_prices[0].price[i] = this.vendorrange[i].price;
                    }
                }
            }
        }
    },
    created() {
        console.log(this.vendorrange);

        if (!this.form.range_prices || !this.form.range_prices.length) {
            this.form.range_prices = [{
                service_id: this.service_id || '',
                price: this.price || '',
                price_type: this.price_type || '',
                base_price: '',
                visit_price: '',
                price_per_mile: '',
                from: Array(15).fill(''),
                to: Array(15).fill('')
            }];
        }

        this.loadVendorRangePricing();
        console.log('service_id', this.price_type, this.service_id);
        console.log('price', this.price);
    }
});