import AppForm from '../app-components/Form/AppForm';

Vue.component('vendor-form', {
    props: ['cityid', 'baseprice', 'visitprice', 'from', 'to', 'vendorrange', 'vendor', 'vendorServices', 'data'],
    mixins: [AppForm],
    data: function () {
        return {
            form: {
                name: '',
                email: '',
                number: '',
                address: '',
                status: '1',
                code: '',
                agency: '',
                contract_start_date: '',
                contract_end_date: '',
                admin_id: '',
                created_by: '',
                city_id: this.city_id || '',
                // city_prices: [
                //     {
                //     city_id: '',
                //     service_id: '',
                //     price: '',
                //     price_type: '',
                //     base_price:'',
                //     visit_price:'',
                //     price_per_mile: '',
                //     from: Array(15).fill(''),
                //     to: Array(15).fill(''),
                //     price: Array(15).fill('')
                //     }
                // ],
                city_prices: [],
            },
            firstPriceTypeKey: 1,
            mediaCollections: ['image']
        };
    },
    mounted() {
        console.log('vendorRangeData:', window.vendorRangeData);
        // Populate form.city_prices if edit data (vendorrange) is available
        if (window.vendorRangeData) {
            this.form.city_prices = window.vendorRangeData.map(price => ({
                city_id: price.city_id,
                service_id: price.service_id,
                price_type: price.price_type,
                base_price: price.base_price || '', // Ensure base_price is set
                visit_price: price.visit_price || '', // Ensure visit_price is set
                price_per_mile: price.price_per_mile || '',
                price: price.price || '', // Assuming price is different
                from: price.from || Array(15).fill(''),
                to: price.to || []
            }));
        }
    },
    methods: {

        addRow(index) {
            // Add a new entry for 'from', 'to', and 'price'
            this.form.city_prices[index].from.push('');
            this.form.city_prices[index].to.push('');
            this.form.city_prices[index].price.push('');
            console.log("New field added:", this.form.city_prices[index]);
        },
        removeRow(index, idx) {
            this.form.city_prices[index].from.splice(idx, 1);
            this.form.city_prices[index].to.splice(idx, 1);
            this.form.city_prices[index].price.splice(idx, 1);
        },
        addCityPrice() {
            // alert('create the new \ price=');
            this.form.city_prices.push({
                city_id: '',
                service_id: '',
                price: '',
                price_type: '',
                base_price: '',
                visit_price: '',
                price_per_mile: '',
                from: Array(1).fill(''),
                to: Array(1).fill('')
            });
            console.log('city prices =', this.form.city_prices);
        },
        editCityPrice() {
            this.form.city_prices.push({
                price_type: '',
                city_id: '',
                service_id: '',
                price: '',
                base_price: '',
                visit_price: '',
                price_per_mile: '',
                from: Array(1).fill(''),
                to: Array(1).fill('')
            });
            this.$forceUpdate();
            console.log('Updated city prices =', this.form.city_prices);
        },
        removeCityPrice(index) {

            this.form.city_prices.splice(index, 1);

            this.$forceUpdate();


        },


        onPriceTypeChange(index) {
            const city_price = this.form.city_prices[index];
            if (city_price.price_type !== '3') {
                city_price.from = [''];
                city_price.to = [''];
                city_price.price = [''];
            }
        },
        submitForm() {
            console.log(this.form);
        },
        loadVendorRangePricing() {
            // console.log('ns');
            // console.log('vendorrange',this.vendorrange);
            // console.log('city_prices',this.form.city_prices);
            if (this.vendorrange && this.form.city_prices.length) {
                for (let i = 0; i < this.vendorrange.length; i++) {
                    if (this.form.city_prices[0]) {
                        this.form.city_prices[0].from[i] = this.vendorrange[i].from;
                        this.form.city_prices[0].to[i] = this.vendorrange[i].to;
                        this.form.city_prices[0].price[i] = this.vendorrange[i].price;
                    }
                }
            }
        }
    },
    created() {
        console.log('vendorrange1', this.vendorrange);
        // Initialize city_prices with the existing data for editing
        if (!this.form.city_prices || !this.form.city_prices.length) {
            this.form.city_prices = [{
                city_id: this.cityid || '',
                service_id: this.data.service_id || '',
                price: Number(this.data.price) || 0, // Ensure this pulls from the correct data
                price_type: this.data.price_type || '',
                base_price: this.data.base_price || '',
                visit_price: this.data.visit_price || '',
                price_per_mile: this.data.price_per_mile || '',
                from: Array(1).fill(''),
                to: Array(1).fill('')
            }];
        } else {
            // Ensure city_id is set from the passed prop
            this.form.city_prices[0].city_id = this.cityid;
        }
        this.loadVendorRangePricing();
    }

});
