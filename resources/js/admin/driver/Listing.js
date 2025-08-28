import AppListing from '../app-components/Listing/AppListing';

Vue.component('driver-listing', {
    mixins: [AppListing],
    props: {
        servicecategories: Array,
        id: Number,
        data: Object,
        url: String,
        driverProofs: Array,
        mediaFiles: {
            type: Array,
            default: () => []
        }
    },
    data() {  // Change here: Use a function to return the data object
        return {
            showDriverForm: false,  // Now this is correctly defined
            shwoDriverEditForm: false,
            isArchived: false,
            dateRange: null,
            birthDate: null,
            collection: [],
            search: '',
            selectedStatus: null,
            selectedEmployeeType: null,
            selectedServiceCategories: [],
            selectedServiceLabel: 'All Services',
        };
    },
    computed: {
        selectedStatusLabel() {
            if (this.selectedStatus === 1) return "Completed";
            if (this.selectedStatus === 0) return "Pending";
            return "Select Status";
        },
        selectedEmployeeTypeLabel() {
            if (this.selectedEmployeeType === 0) return "Driver";
            if (this.selectedEmployeeType === 1) return "Assistant";
            if (this.selectedEmployeeType === 2) return "Job Applicant";
            return "Employee Type";
        }
    },
    methods: {
        toggleDriverForm() {
            console.log('called');
            this.showDriverForm = !this.showDriverForm;
            console.log(this.showDriverForm);
        },
        getBadgeVariant(status) {
            switch (status) {
                case 1: return 'success';
                case 2: return 'danger';
                case 0: return 'warning';
                default: return 'secondary';
            }
        },
        getStatusLabel(status) {
            const statusMap = {
                0: 'Pending',
                1: 'Approved',
                2: 'Rejected'
            };
            return statusMap[status] || 'Unknown';
        },
        goToDetails(url) {
            if (url) {
                window.location.href = url + '/view_details';
            }
        },
        filterStatus(status) {
            console.log("status =>", status);
            this.selectedStatus = status;
            if (status == 0) {
                this.filter('status', '0');
            } else if (status == 1) {
                this.filter('status', '1');
            } else {
                this.filter('status', null);
            }
        },
        filterServiceCategory() {
            const selectedServiceCategoryIds = this.selectedServiceCategories.map(serviceCategory => serviceCategory.id).join(',');
            console.log("Selected Service category IDs:", selectedServiceCategoryIds);
            this.filter('service_category_ids', selectedServiceCategoryIds || null);
        },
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
            if (value == null) {
                this.$set(this.filters, 'date_range', '');
            } else if (type === 'date_range' && value) {
                this.$set(this.filters, 'date_range', value);
            } else if (type === 'search') {
                this.$set(this.filters, 'search', value);
            }
            this.getResults();
        },
        filter3(type, value) {
            if (value == null) {
                this.$set(this.filters, 'birth_date', '');
            } else if (type === 'birth_date' && value) {
                this.$set(this.filters, 'birth_date', value);
            } else if (type === 'search') {
                this.$set(this.filters, 'search', value);
            }
            this.getResults();
        },
        getDocumentName(fileName) {
            // Match file name to proof by media file name
            const proof = this.driverProofs.find(proof =>
                proof.media?.some(m => m.file_name === fileName)
            );
            return proof?.document?.name || 'Unknown Document';
        },
        filterEmployeeType(type) {
            this.selectedEmployeeType = type;
            this.filter('employee_type', type);
        }
    },
    mounted() {
        // Check if 'create' parameter exists in the URL
        const urlParams = new URLSearchParams(window.location.search);
        this.showDriverForm = urlParams.get('create') === '1';

        const urlParams1 = new URLSearchParams(window.location.search);
        this.shwoDriverEditForm = urlParams1.get('edit') === '1';
    },
    created() {
        const params = new URLSearchParams(window.location.search);
        this.isArchived = params.get("is_archive") === "archive";
    }
});
