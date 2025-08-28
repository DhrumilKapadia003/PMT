import AppListing from '../app-components/Listing/AppListing';

Vue.component('route-listing', {
    mixins: [AppListing],
    data() {  // Change here: Use a function to return the data object
        return {
            isArchived: false
        };
    },
    created() {
        const params = new URLSearchParams(window.location.search);
        this.isArchived = params.get("is_archive") === "archive";
    },

    methods: {
        async toggleSwitch(url, field, item) {
            if (item.is_archive == 0) {
                const routeId = item.id;
                const response = await axios.get(`/admin/routes/${routeId}/check-active-jobs`);
                // Response handled
                if (response.data.active) {
                    this.$notify({
                        type: 'danger',
                        title: 'Action Blocked',
                        text: 'This route is currently active in a job. Please update the job to use a different route before making changes..',
                    });

                    item.status = !item.status;
                    return;
                }
                const payload = {};
                payload[field] = item[field];

                await axios.post(url, payload);

                this.$notify({
                    type: 'success',
                    title: 'Success',
                    text: 'Status updated successfully.',
                });
            } else {
                const originalValue = item[field];
                this.$set(item, field, !originalValue);
                this.$forceUpdate();
                const payload = {};
                payload[field] = item[field];

                try {
                    const response = await axios.post(url, payload);

                    this.$notify({
                        type: 'success',
                        title: 'Success',
                        text: 'Status updated successfully.',
                    });

                } catch (error) {
                    this.$set(item, field, !originalValue);
                    this.$forceUpdate();

                    if (error.response && error.response.data && error.response.data.errors) {
                        const messages = Object.values(error.response.data.errors).flat();
                        this.$notify({
                            type: 'danger',
                            title: 'Validation Error',
                            text: messages.join('\n'),
                        });
                    } else {
                        this.$notify({
                            type: 'danger',
                            title: 'Error',
                            text: 'Something went wrong.',
                        });
                    }
                }
            }

        }
    }

});
