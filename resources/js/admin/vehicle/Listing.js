import AppListing from '../app-components/Listing/AppListing';

Vue.component('vehicle-listing', {
    mixins: [AppListing],
    props: {
        // servicecategories: Array,
        id: Number,
        data: Object,
        url: String,
        mediaFiles: {
            type: Array,
            default: () => []
        }
    },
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
