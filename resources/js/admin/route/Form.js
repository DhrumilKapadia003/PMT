import AppForm from '../app-components/Form/AppForm';

Vue.component('route-form', {
    props: ['providerid', 'data'],
    mixins: [AppForm],
    data: function () {
        return {
            form: {
                driver_id: '',
                vehicle_id: '',
                provider_id: this.providerid || '',
                pincode: '',
                assistant_id: '',
                status: '1',
                created_by: '',

            },
            vehicles: [],  // Add this line
            drivers: [],   // Add this line
            assistants: [] // Add this line
        };
    },
    watch: {
        'form.provider_id': function (newProviderId) {
            // Provider ID updated

            if (newProviderId) {
                this.fetchProviderData(newProviderId.id);
            } else {
                this.form.provider_id = '';
                this.vehicles = [];
                this.drivers = [];
                this.assistants = [];
            }
        }
    },
    // methods: {
    //     fetchProviderData(providerId) {
    //         if (!providerId) return;

    //         // const url = this.data && this.data.id
    //         //     ? `edit/data/${providerId}`
    //         //     : `/routes/data/${providerId}`;

    //         const url = this.data && this.data.id
    //         ? `${this.data.id}/edit/data/`
    //         : `/admin/routes/data/${providerId}`;

    //         axios.get(url)
    //             .then(response => {
    //                 const data = response.data;


    //                 this.form.vehicle_id = (data.vehicles && data.vehicles.length) ? data.vehicles[0].id : '';
    //                 this.form.driver_id = (data.drivers && data.drivers.length) ? data.drivers[0].id : '';
    //                 this.form.assistant_id = (data.assistants && data.assistants.length) ? data.assistants[0].id : '';

    //                 this.vehicles = data.vehicles || [];
    //                 this.drivers = data.drivers || [];
    //                 this.assistants = data.assistants || [];

    //             })
    //             .catch(error => {

    //             });
    //     }
    // },
    methods: {
        fetchProviderData(providerId) {
            if (!providerId) return;

            const url = this.data && this.data.id
                ? `/admin/routes/${this.data.id}/edit/data/${providerId}`
                : `/admin/routes/data/${providerId}`;

            axios.get(url)
                .then(response => {
                    const data = response.data;

                    // Only set values if not already set
                    if (this.data) {
                        // Data fetched
                        if (data.vehicles && data.vehicles.length) {
                            this.form.vehicle_id = data.route.vehicle_id; // Optional: Set the first vehicle_id
                        }

                        if (data.drivers && data.drivers.length) {
                            this.form.driver_id = data.route.driver_id; // Optional: Set the first driver_id
                        }

                        if (data.assistants && data.assistants.length) {
                            this.form.assistant_id = data.route.assistant_id; // Optional: Set the first assistant_id
                        }
                    }

                    this.vehicles = data.vehicles || [];
                    this.drivers = data.drivers || [];
                    this.assistants = data.assistants || [];

                    // Optionally clear form values if no options are available
                    if (!data.vehicles || !data.vehicles.length) {
                        this.form.vehicle_id = '';
                    }
                    if (!data.drivers || !data.drivers.length) {
                        this.form.driver_id = '';
                    }
                    if (!data.assistants || !data.assistants.length) {
                        this.form.assistant_id = '';
                    }

                    // Form data processed
                })
                .catch(error => {
                    // Error fetching provider data
                });
        }
    },
    mounted() {
        // Provider ID logged
        if (this.form.provider_id) {
            this.fetchProviderData(this.form.provider_id);
        }
    },
    created() {
        // Form data processed
    }
});

