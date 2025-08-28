import AppListing from '../app-components/Listing/AppListing';
var _lodash = __webpack_require__(/*! lodash */ "./node_modules/lodash/lodash.js");

Vue.component('service-category-listing', {
    mixins: [AppListing],
    data() {
        return {
            dateRange: null,
            collection : [],
            search : '',
            selectedStatus: null,
            selectedCategories: [],
            existingCategoryIds: [],
            modalCategories : []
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
        openServiceCategoryModal() {
            axios.all([
                axios.get('/admin/service-categories/service-categories-all'),
                axios.get('/admin/service-categories/selected-ids')
            ])
            .then(axios.spread((allResponse, selectedResponse) => {
                this.modalCategories = allResponse.data.data;
                this.selectedCategories = selectedResponse.data.ids.map(id => parseInt(id));
                $('#serviceCategoryModal').modal('show');
            }))
            .catch(error => {
                console.error("Error opening modal:", error);
                this.$notify({ type: 'error', title: 'Error!', text: 'Failed to load service categories.' });
            });
        },
        closeServiceCategoryModal() {
            $('#serviceCategoryModal').modal('hide');
        },
        submitSelectedCategories() {
            const selectedIds = this.selectedCategories;
            console.log("selectedIds =>",selectedIds);
            axios.post('/admin/service-categories/bulk-service-category', {
                data: {
                    ids: selectedIds
                }
            }).then(response => {
                $('#serviceCategoryModal').modal('hide');
                this.$notify({ type: 'success', title: 'Success!', text: response.data.message || 'Categories updated.' });
                this.loadData(); // Refresh list
            }).catch(error => {
                this.$notify({ type: 'error', title: 'Error!', text: error.response?.data?.message || 'Something went wrong.' });
            });
        },
    },
    
});