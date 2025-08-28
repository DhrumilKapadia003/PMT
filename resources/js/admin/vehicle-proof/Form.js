import AppForm from '../app-components/Form/AppForm';

Vue.component('vehicle-proof-form', {
    props: ['document_id', 'expiry_date'],
    mixins: [AppForm],
    data: function () {
        return {
            form: {
                vehicle_id: '',
                document_id: this.document_id || '',
                expiry_date: this.expiry_date || '',
                issue_date: '', // Add issue_date to form data
                status: '0',
                created_by: ''
            },
            mediaCollections: ['image'],
            //DK
            datePickerConfig: {
                dateFormat: 'Y-m-d', // what flatpickr uses internally
                altInput: true,
                altFormat: this.getDateFormatForFlatpickr(), // what user sees
                allowInput: true,
            },
            //DK Over
            flatpickrExpiryInstance: null,
            flatpickrIssueInstance: null,
            collection: this.data,
            expiryCheck: false,
        }
    },

    methods: {

        fetchVehicleDetails: function () {
            if (this.form.vehicle_id) {
                axios.get('/admin/vehicles/' + this.form.vehicle_id + '/vehicle-proof')
                    .then(response => {
                        // Do nothing with the response (don't set vehicle_name)
                    })
                    .catch(error => {
                        console.error('Error fetching vehicle details:', error);
                    });
            }
        },

        checkExpiryDates() {
            const today = new Date();
            this.collection.forEach(item => {
                if (item.notify_expiry) {
                    const expiryDate = new Date(item.expiry_date);
                    const daysUntilExpiry = Math.floor((expiryDate - today) / (1000 * 60 * 60 * 24));
                    if (daysUntilExpiry <= 15) {
                        item.days_until_expiry = daysUntilExpiry;
                    }
                }
            });
        },

        validateExpiryDate: function (dateStr) {
            if (!dateStr) return;
            const [day, month, year] = dateStr.split('.'); // Extract day, month, year from d.m.Y format
            const selectedDate = new Date(`${year}-${month}-${day}`); // Convert to YYYY-MM-DD format
            const today = new Date();
            today.setHours(0, 0, 0, 0); // Ensure we only compare dates, not times

            if (selectedDate <= today) {
                this.$notify({ type: 'error', title: 'Invalid Expiry Date', text: 'The expiry date must be after today.' });
                this.form.expiry_date = ''; // Reset expiry date if invalid
            }
        },
        validateIssueDate: function (dateStr) {
            if (!dateStr) return;
            console.log("this dateStr => ", this.dateStr)
            const [day, month, year] = dateStr.split('.'); // Extract day, month, year from d.m.Y format
            const selectedDate = new Date(`${year}-${month}-${day}`); // Convert to YYYY-MM-DD format
            const today = new Date();
            today.setHours(0, 0, 0, 0); // Ensure we're only comparing dates

            if (selectedDate > today) {
                if (!this.issueDateErrorShown) {  // Prevent multiple alerts
                    this.$notify({ type: 'error', title: 'Invalid Issue Date', text: 'The issue date cannot be in the future.' });
                    this.issueDateErrorShown = true;
                }
                this.$nextTick(() => {
                    this.form.issue_date = '';
                });
            } else {
                this.issueDateErrorShown = false; // Reset flag if date is valid
            }
        },
        // Method to format date as YYYY-MM-DD
        formatDateForBackend: function (dateStr) {
            const [day, month, year] = dateStr.split('.');
            return `${year}-${month}-${day}`; // Return in YYYY-MM-DD format
        },
        // Prepare the form data before submission
        prepareFormData: function () {
            if (this.form.expiry_date) {
                this.form.expiry_date = this.formatDateForBackend(this.form.expiry_date);
            }
            if (this.form.issue_date) {
                this.form.issue_date = this.formatDateForBackend(this.form.issue_date);
            }
        },

        //DK

        getDateFormatForFlatpickr() {
            const format = window.AppSettings.date_format || 'DD/MM/YYYY';
            console.log("DK=>", format)
            return format === 'MM/DD/YYYY' ? 'm/d/Y' : 'd/m/Y';
        },
        formatDateForDisplay(date) {
            // console.log("finale date=>",date)
            if (!date) return '';
            return moment(date).format(window.AppSettings.date_format);
        },

        //Dk Over
    },
    watch: {
        'form.expiry_date': function (newDate, oldDate) {
            if (!newDate || newDate === oldDate) return;
            if (this.flatpickrExpiryInstance) {
                this.flatpickrExpiryInstance.setDate(newDate, true); // Set formatted date
            }

            // Validate expiry date whenever it changes
            this.validateExpiryDate(newDate);
        },
        'form.issue_date': function (newDate, oldDate) {
            if (!newDate || newDate === oldDate) return;
            if (this.flatpickrIssueInstance) {
                this.flatpickrIssueInstance.setDate(newDate, true); // Set formatted date
            }

            // Validate issue date whenever it changes
            this.validateIssueDate(newDate);
        },
        'form.document_id': function (newVal) {
            if (newVal) {
                axios.get(`/admin/driver-documents/check-expiry-by-id/${newVal}`)
                    .then(response => {
                        this.expiryCheck = response.data.expire_date_check;
                    }).catch(error => {
                        console.error('Error fetching expiry check:', error);
                        this.expiryCheck = false;
                    });
            }
        }
    },

    computed: {
        showExpiryFields() {
            return this.expiryCheck;
        }
    },
    mounted() {
        // this.fetchVehicleDetails();
        console.log('Initial expiry_date:', this.form.expiry_date);
        console.log('Initial issue_date:', this.form.issue_date);

        // Use nextTick to ensure DOM is ready
        this.$nextTick(() => {
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1); // Add 1 day to the current date

            // Initialize flatpickr for expiry_date
            this.flatpickrExpiryInstance = flatpickr("#expiry_date", {
                dateFormat: "d.m.Y",
                enableTime: false,
                defaultDate: this.form.expiry_date || '',
                minDate: new Date(new Date().setDate(new Date().getDate())),
                onChange: (selectedDates, dateStr) => {
                    this.form.expiry_date = dateStr; // Update form expiry_date
                    this.validateExpiryDate(dateStr); // Validate new date
                }
            });

            // Initialize flatpickr for issue_date (with maxDate set to today)
            this.flatpickrIssueInstance = flatpickr("#issue_date", {
                dateFormat: "d.m.Y",
                enableTime: false,
                defaultDate: this.form.issue_date || '',
                maxDate: new Date(), // Issue date must be today or before
                onChange: (selectedDates, dateStr) => {
                    this.form.issue_date = dateStr; // Update form issue_date
                    this.validateIssueDate(dateStr); // Validate new date
                }
            });

            // Set the date if expiry_date exists
            if (this.form.expiry_date && this.flatpickrExpiryInstance) {
                this.flatpickrExpiryInstance.setDate(this.form.expiry_date, true);
            }

            // Set the date if issue_date exists
            if (this.form.issue_date && this.flatpickrIssueInstance) {
                this.flatpickrIssueInstance.setDate(this.form.issue_date, true);
            }
        });

        // DK

        if (this.form.issue_date) {
            this.form.issue_date = moment(this.form.issue_date, 'YYYY-MM-DD').toDate();
        }

        if (this.form.expiry_date) {
            this.form.expiry_date = moment(this.form.expiry_date, 'YYYY-MM-DD').toDate();
        }

        // DK Over
    },
    // beforeSubmit() {
    //     this.prepareFormData(); // Format dates before form submission
    // }
});
