import AppListing from '../app-components/Listing/AppListing';

Vue.component('special-assistance-listing', {
    mixins: [AppListing],
    props: {
        services: Array,
    },
    data() {  // Change here: Use a function to return the data object
        return {
            isArchived: false,
            dateRange: null,
            collection : [],
            search : '',
            selectedStatus: null,
            selectedServices: [],
            selectedServiceLabel: 'All Services',
            selectedSpecialAssistant: [],
            existingCategoryIds: [],
            modalSpecialAssistant : []
        };
    },
    created() {
        const params = new URLSearchParams(window.location.search);
        this.isArchived = params.get("is_archive") === "archive";
    },
    computed: {
        selectedStatusLabel() {
            if (this.selectedStatus === 1) return "Active";
            if (this.selectedStatus === 0) return "Inactive";
            return "Select Status";
        },
    },
    methods: {
        getResults() {
            axios.get(this.url, { params: this.filters })
                .then(response => {
                    console.log("API Response:", response.data.data);
                    this.collection = [];
                    this.collection = response.data.data.data;
                    this.pagination.state.total = response.data.data.total;
                    this.pagination.state.per_page = response.data.data.per_page;
                    this.pagination.state.current_page = response.data.data.current_page;
                    this.pagination.state.last_page = response.data.data.last_page;
                    this.pagination.state.from = response.data.data.from;
                    this.pagination.state.to = response.data.data.to;
                })
                .catch(error => {
                    console.error("Error fetching data:", error);
                });
        },
        filter2(type, value) {
            if(value == null){
                this.$set(this.filters, 'date_range', '');
            }else if (type === 'date_range' && value) {
                this.$set(this.filters, 'date_range', value);
            } else if (type === 'search') {
                this.$set(this.filters, 'search', value);
            }
            this.getResults();
        },
        filterStatus(status) {
            console.log("status =>",status);
            this.selectedStatus = status;
            if (status == 0) {
                this.filter('status', '0');
            } else if(status == 1) {
                this.filter('status', '1');
            }else{
                this.filter('status', null);
            }
        },
        filterService() {
            const selectedServiceIds = this.selectedServices.map(service => service.id).join(',');
            console.log("Selected Service IDs:", selectedServiceIds);
            this.filter('service_ids', selectedServiceIds || null);
        },
        openSpecialAssistantModal() {
            axios.all([
                axios.get('/admin/special-assistances/special-assistant-all'),
                axios.get('/admin/special-assistances/selected-ids')
            ])
            .then(axios.spread((allResponse, selectedResponse) => {
                this.modalSpecialAssistant = allResponse.data.data;
                this.selectedSpecialAssistant = selectedResponse.data.ids.map(id => parseInt(id));
                $('#specialAssistantModal').modal('show');
            }))
            .catch(error => {
                console.error("Error opening modal:", error);
                this.$notify({ type: 'error', title: 'Error!', text: 'Failed to load service categories.' });
            });
        },
        closeSpecialAssistantModal() {
            $('#specialAssistantModal').modal('hide');
        },
        submitSelectedSpecialAssistant() {
            const selectedIds = this.selectedSpecialAssistant;
            console.log("selectedIds =>",selectedIds);
            axios.post('/admin/special-assistances/bulk-special-assistant', {
                data: {
                    ids: selectedIds
                }
            }).then(response => {
                $('#specialAssistantModal').modal('hide');
                this.$notify({ type: 'success', title: 'Success!', text: response.data.message || 'Categories updated.' });
                this.loadData(); // Refresh list
            }).catch(error => {
                this.$notify({ type: 'error', title: 'Error!', text: error.response?.data?.message || 'Something went wrong.' });
            });
        },
    },

    mounted() {
        console.log("Services",this.services);
        // alert("asdfgh");
    }
});
