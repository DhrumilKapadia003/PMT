import AppForm from '../app-components/Form/AppForm';


Vue.component('cancellation-policy-form', {
    mixins: [AppForm],
    props: {
        provider: {
            type: [String, Number],
            required: true
        },

        services: {
            type: Object,
            required: true
        },

        cancellation_services: {
            type: [String, Number],
            required: false
        },

    },
    data: function () {
        return {
            form: {
                provider_id: '' ?? null,
                type: '' ?? null,
                time_base_hour: '' ?? null,
                time_base_minutes: '' ?? null,
                fixed_amount_hour: '' ?? null,
                fixed_amount_minutes: '' ?? null,
                percentage_fee: '' ?? null,
                fixed_fee: '' ?? null,
                cancelled_by: '' ?? null,
                cancelled_by_id: '' ?? null,
                notes: '' ?? null,
                service_id: []
            }
        }
    },

    mounted() {
        // Data loaded

        this.form.service_id = this.mapsserviceToObjects(this.services);


    },

    methods: {
        mapsserviceToObjects(service_id) {
            // alert("123");
            // Service ID processed
            if (service_id) {
                if (this.cancellation_services) {
                    const service_idsstring = String(this.cancellation_services);
                    const idsArray = service_idsstring.split(',');
                    // IDs array processed
                    const matchingVehicles = idsArray
                        .map(id => this.services.find(vehicle => vehicle.id === parseInt(id)))
                        .filter(vehicle => vehicle !== undefined);


                    return matchingVehicles;
                }
            }
            return [];
        },
    },

    watch: {

        'form.fixed_amount_hour': function (newVal) {
            // Fixed amount hour processed
        },
        'form.fixed_amount_minutes': function (newVal) {
            // Fixed amount minutes processed
        },
        'form.type': function (newVal) {
            // Type processed
            if (newVal == 'time_based') {
                this.form.fixed_amount_hour = null;
                this.form.fixed_amount_minutes = null;
                this.form.fixed_fee = null;
                // this.form.percentage_fee = null;
                // this.form.fixed_amount_hour = null;
            }

            if (newVal == 'fixed_amount') {
                this.form.time_base_hour = null;
                this.form.time_base_minutes = null;
                this.form.percentage_fee = null;
                // this.form.fixed_fee = null;
                // this.form.fixed_amount_hour = null;
            }
            if (newVal == 'job_start_fees') {
                this.form.time_base_hour = null;
                this.form.time_base_minutes = null;
                // this.form.percentage_fee = null;
                this.form.fixed_amount_hour = null;
                this.form.fixed_amount_minutes = null;
                this.form.fixed_fee = null;
                // this.form.fixed_amount_hour = null;
            }
            if (newVal == 'no_show_fees') {
                this.form.time_base_hour = null;
                this.form.time_base_minutes = null;
                this.form.fixed_amount_hour = null;
                this.form.fixed_amount_minutes = null;
                this.form.percentage_fee = null;
                // this.form.fixed_fee = null;
                // this.form.fixed_amount_hour = null;
            }
        },
        'form.fixed_fee': function (newVal) {
            // Fixed fee processed
        },
        'form.percentage_fee': function (newVal) {
            // Percentage fee processed
        }
    }
});
