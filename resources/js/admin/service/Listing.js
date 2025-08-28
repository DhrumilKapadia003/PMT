import AppListing from '../app-components/Listing/AppListing';

Vue.component('service-listing', {
    mixins: [AppListing],
    data() {
        return {
            dateRange: null,
            collection : [],
            search : '',
            selectedStatus: null,
            selectedVerificationType : null,
            selectedServices: [],
            existingCategoryIds: [],
            modalServices : []
        };
    },
    computed: {
        selectedStatusLabel() {
            if (this.selectedStatus === 1) return "Active";
            if (this.selectedStatus === 0) return "Inactive";
            return "Select Status";
        },
        selectedVerificationTypeLabel() {
            if (this.selectedVerificationType === 1) return "OTP";
            if (this.selectedVerificationType === 2) return "Signature";
            if (this.selectedVerificationType === 4) return "Document";
            return "Select Verification Type";
        }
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
        filterVerificationType(verificationType){
            console.log("verificationType =>", verificationType);
            this.selectedVerificationType = verificationType; // ✅ Correct variable
            if (verificationType !== null) {
                this.filter('verificationType', verificationType.toString()); // Ensure it's a string
            } else {
                this.filter('verificationType', null);
            }
        },
        openServiceModal() {
            axios.all([
                axios.get('/admin/services/services-all'),
                axios.get('/admin/services/selected-ids')
            ])
            .then(axios.spread((allResponse, selectedResponse) => {
                this.modalServices = allResponse.data.data;
                this.selectedServices = selectedResponse.data.ids.map(id => parseInt(id));
                $('#serviceModal').modal('show');
            }))
            .catch(error => {
                console.error("Error opening modal:", error);
                this.$notify({ type: 'error', title: 'Error!', text: 'Failed to load service categories.' });
            });
        },
        closeServiceModal() {
            $('#serviceModal').modal('hide');
        },
        submitSelectedServices() {
            const selectedIds = this.selectedServices;
            console.log("selectedIds =>",selectedIds);
            axios.post('/admin/services/bulk-service', {
                data: {
                    ids: selectedIds
                }
            }).then(response => {
                $('#serviceModal').modal('hide');
                this.$notify({ type: 'success', title: 'Success!', text: response.data.message || 'Services updated.' });
                this.loadData(); // Refresh list
            }).catch(error => {
                this.$notify({ type: 'error', title: 'Error!', text: error.response?.data?.message || 'Something went wrong.' });
            });
        },
    },
});