import AppListing from '../app-components/Listing/AppListing';

Vue.component('pluggable-job-listing', {
    mixins: [AppListing],

    data() {
        return {
            statusMap: {
                0: 'New Ride Requested',
                1: 'Assigned',
                2: 'Running',
                3: 'Completed',
                4: 'Arrived'
            },
            statusOptions: {
                0: 'New Ride Requested',
                1: 'Assigned',
                2: 'Running',
                3: 'Completed',
                4: 'Arrived',
            }
        };
    }
});

