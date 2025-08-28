import AppListing from '../app-components/Listing/AppListing';

Vue.component('vendor-listing', {
    mixins: [AppListing],
    data() {  // Change here: Use a function to return the data object
        return {
            isArchived: false
        };
    },
    created() {
        const params = new URLSearchParams(window.location.search);
        this.isArchived = params.get("is_archive") === "archive";
    }
});