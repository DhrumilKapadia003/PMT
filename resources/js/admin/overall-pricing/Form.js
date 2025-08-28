import AppForm from '../app-components/Form/AppForm';

Vue.component('overall-pricing-form', {
    mixins: [AppForm],
    props: {
        cities: Array,
        services: Array,
        data: Object
    },
    data() {
        return {
            form: {
                city_prices: {
                    city: "",
                    service_id: "",
                    price_type: "",
                    fixed_price: "",
                    base_price: "",
                    visit_price: "",
                    price_per_mile: "",
                    ranges: []
                }
            }
        };
    },
    created() {
        if (this.data) {
            this.setCityPrices(this.data);
        }
    },
    methods: {
        setCityPrices(newData) {
            this.$set(this.form, "city_prices", {
                city: newData.city ? Number(newData.city) : "",
                service_id: newData.service_id ? Number(newData.service_id) : "",
                price_type: newData.price_type || "",
                fixed_price: newData.fixed_price || "",
                base_price: newData.base_price || "",
                visit_price: newData.visit_price || "",
                price_per_mile: newData.price_per_mile || "",
                ranges: newData.from && newData.to && newData.price
                    ? [{ from: newData.from, to: newData.to, price: newData.price }]
                    : []
            });
        },
        handlePriceTypeChange() {
            if (this.form.city_prices.price_type === "Fixed") {
                this.form.city_prices.base_price = "";
                this.form.city_prices.visit_price = "";
                this.form.city_prices.price_per_mile = "";
                this.form.city_prices.ranges = [];
            } else if (this.form.city_prices.price_type === "Time & Distance") {
                this.form.city_prices.fixed_price = "";
                this.form.city_prices.ranges = [];
            } else if (this.form.city_prices.price_type === "Range Wise") {
                this.form.city_prices.fixed_price = "";
                this.form.city_prices.base_price = "";
                this.form.city_prices.visit_price = "";
                this.form.city_prices.price_per_mile = "";
            }
        },
        addRange() {
            this.form.city_prices.ranges.push({ from: "", to: "", price: "" });
        },
        removeRange(index) {
            this.form.city_prices.ranges.splice(index, 1);
        }
    },
    mounted() {
        // Data and city prices loaded
    }
});
