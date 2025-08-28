import AppListing from '../app-components/Listing/AppListing';

Vue.component('customer-listing', {
    mixins: [AppListing],
    props: {
        specialassistants: Array,
    },
    data() {  // Change here: Use a function to return the data object
        return {
            isArchived: false,
            selectedSpecialAssistant: [],
            selectedSpecialAssistantLabel: 'All Special Assistance',
        };
    },
    created() {
        const params = new URLSearchParams(window.location.search);
        this.isArchived = params.get("is_archive") === "archive";
    },
    methods: {
        filterSpecialAssistance() {
            const selectedSpecialAssistants = this.selectedSpecialAssistant.map(service => service.id).join(',');
            // Special assistants selected
            this.filter('sepcial_assitant_ids', selectedSpecialAssistants || null);
        }
    }
});