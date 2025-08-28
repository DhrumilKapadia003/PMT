import AppListing from '../app-components/Listing/AppListing';

Vue.component('driver-document-listing', {
    mixins: [AppListing],
    data() {
        return {
            dateRange: null,
            collection: [],
            search: '',
            selectedStatus: null,
            selectedDriverDocument: [],
            existingCategoryIds: [],
            modalDriverDocument: []
        };
    },
    computed: {
        selectedStatusLabel() {
            if (this.selectedStatus === 1) return "Active";
            if (this.selectedStatus === 0) return "Inactive";
            return "Select Status";
        }
    },
    methods: {
        getResults() {
            axios.get(this.url, { params: this.filters })
                .then(response => {
                    // API Response received 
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
                    // Error fetching data
                });
        },
        filter2(type, value) {
            if (value == null) {
                this.$set(this.filters, 'date_range', '');
            } else if (type === 'date_range' && value) {
                this.$set(this.filters, 'date_range', value);
            } else if (type === 'search') {
                this.$set(this.filters, 'search', value);
            }
            this.getResults();
        },
        filterStatus(status) {
            // Status processed
            this.selectedStatus = status;
            if (status == 0) {
                this.filter('status', '0');
            } else if (status == 1) {
                this.filter('status', '1');
            } else {
                this.filter('status', null);
            }
        },
        opendriverDocumentModal() {
            axios.all([
                axios.get('/admin/driver-documents/driver-document-all'),
                axios.get('/admin/driver-documents/selected-ids')
            ])
                .then(axios.spread((allResponse, selectedResponse) => {
                    this.modalDriverDocument = allResponse.data.data;
                    this.selectedDriverDocument = selectedResponse.data.ids.map(id => parseInt(id));
                    $('#driverDocumentModal').modal('show');
                }))
                .catch(error => {
                    // Error opening modal
                    this.$notify({ type: 'error', title: 'Error!', text: 'Failed to load service categories.' });
                });
        },
        closedriverDocumentModal() {
            $('#driverDocumentModal').modal('hide');
        },
        submitSelectedDriverDocument() {
            const selectedIds = this.selectedDriverDocument;
            // Selected IDs processed
            axios.post('/admin/driver-documents/bulk-driver-document', {
                data: {
                    ids: selectedIds
                }
            }).then(response => {
                $('#driverDocumentModal').modal('hide');
                this.$notify({ type: 'success', title: 'Success!', text: response.data.message || 'Categories updated.' });
                this.loadData(); // Refresh list
            }).catch(error => {
                this.$notify({ type: 'error', title: 'Error!', text: error.response?.data?.message || 'Something went wrong.' });
            });
        },
    },
});