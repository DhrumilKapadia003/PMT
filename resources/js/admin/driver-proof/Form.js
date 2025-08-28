// import AppForm from '../app-components/Form/AppForm';

// Vue.component('driver-proof-form', {
//     props: ['document_id', 'expiry_date'],
//     mixins: [AppForm],
//     data: function() {

//         return {
//             form: {
//                 driver_id: '',
//                 document_id: this.document_id || '',
//                 expiry_date: this.expiry_date || '',
//                 status: false,
//                 driver_first_name: '',
//                 driver_last_name: '',
//                 created_by: '',
//                 issue_date: ''
//             },
//             mediaCollections: ['image'],
//             datetimePickerConfig: {
//                 dateFormat: 'd.m.Y',
//                 enableTime: false,
//             },
//             flatpickrInstance: null
//         }
//     },
//     methods: {
//         fetchDriverDetails: function() {
//             if (this.form.driver_id) {
//                 axios.get('/admin/drivers/' + this.form.driver_id + '/driver-proofs')
//                     .then(response => {
//                         this.form.driver_first_name = response.data.first_name;
//                         this.form.driver_last_name = response.data.last_name;
//                     })
//                     .catch(error => {
//                         console.error('Error fetching driver details:', error);
//                     });
//             }
//         },
//         validateExpiryDate: function(dateStr) {
//             const selectedDate = new Date(dateStr);
//             const today = new Date();
//             // Set today's time to 00:00 to ensure only dates are compared
//             today.setHours(0, 0, 0, 0);

//             if (selectedDate <= today) {
//                 this.$notify({ type: 'error', title: 'Invalid Expiry Date', text: 'The expiry date must be after today.' });
//                 this.form.expiry_date = ''; // Reset expiry date if invalid
//             }
//         },
//         validateIssueDate: function(dateStr) {
//             const selectedDate = new Date(dateStr);
//             const today = new Date();
//             today.setHours(0, 0, 0, 0); // Ensure we're only comparing dates

//             if (selectedDate > today) {
//                 this.$notify({ type: 'error', title: 'Invalid Issue Date', text: 'The issue date cannot be in the future.' });
//                 this.form.issue_date = ''; // Reset issue date if invalid
//             }
//         }
//     },
//     watch: {
//         // 'form.expiry_date': function(newDate) {

//         //     if (this.flatpickrInstance) {
//         //         this.flatpickrInstance.setDate(newDate, true); // true for formatting date
//         //     }
//         // }

//         'form.expiry_date': function(newDate) {
//             if (this.flatpickrInstance) {
//                 this.flatpickrInstance.setDate(newDate, true); // true for formatting date
//             }

//             // Validate expiry date whenever it changes
//             this.validateExpiryDate();
//         }

//     },
//     // mounted() {
//     //     this.fetchDriverDetails();
//     //     console.log('Initial expiry_date:', this.form.expiry_date);

//         // this.$nextTick(() => {
//         //     this.flatpickrInstance = flatpickr("#expiry_date", {
//         //         dateFormat: "d.m.Y",
//         //         enableTime: false,
//         //         defaultDate: this.form.expiry_date || '',
//         //         onChange: (selectedDates, dateStr) => {
//         //             this.form.expiry_date = dateStr;
//         //         }
//         //     });
//         //     console.log('Flatpickr instance:', this.flatpickrInstance);
//         // });

//         // this.$nextTick(() => {
//         //     this.flatpickrInstance = flatpickr("#expiry_date", {
//         //         dateFormat: "d.m.Y",
//         //         enableTime: false,
//         //         defaultDate: this.form.expiry_date || '',
//         //         minDate: "today", // Prevent past dates
//         //         onChange: (selectedDates, dateStr) => {
//         //             this.form.expiry_date = dateStr;
//         //         }
//         //     });
//         //     console.log('Flatpickr instance:', this.flatpickrInstance);
//         // });

//     //     this.$nextTick(() => {
//     //         const tomorrow = new Date();
//     //         tomorrow.setDate(tomorrow.getDate() + 1); // Add 1 day to the current date

//     //         this.flatpickrInstance = flatpickr("#expiry_date", {
//     //             dateFormat: "d.m.Y",
//     //             enableTime: false,
//     //             defaultDate: this.form.expiry_date || '',
//     //             minDate: tomorrow, // Set minDate to tomorrow
//     //             onChange: (selectedDates, dateStr) => {
//     //                 this.form.expiry_date = dateStr;
//     //             }
//     //         });
//     //     });
//     // }
//     mounted() {
//         this.fetchDriverDetails();
//         console.log('Initial expiry_date:', this.form.expiry_date);

//         // Ensure to use nextTick to guarantee DOM is ready
//         this.$nextTick(() => {
//             const tomorrow = new Date();
//             tomorrow.setDate(tomorrow.getDate() + 1); // Add 1 day to the current date

//             // Initialize flatpickr
//             this.flatpickrInstance = flatpickr("#expiry_date", {
//                 dateFormat: "d.m.Y",
//                 enableTime: false,
//                 defaultDate: this.form.expiry_date || '',
//                 minDate: tomorrow, // Set minDate to tomorrow
//                 onChange: (selectedDates, dateStr) => {
//                     this.form.expiry_date = dateStr; // Update form expiry_date
//                     this.validateExpiryDate(dateStr); // Validate new date
//                 }
//             });

//             // Set the date if expiry_date exists
//             if (this.form.expiry_date) {
//                 if (this.flatpickrInstance) { // Check if instance is not null
//                     this.flatpickrInstance.setDate(this.form.expiry_date, true); // Set the date in the picker
//                 } else {
//                     console.error("flatpickrInstance is not initialized");
//                 }
//             }
//         });
//     }
// });
import AppForm from '../app-components/Form/AppForm';

Vue.component('driver-proof-form', {
    props: ['document_id', 'expiry_date'],
    mixins: [AppForm],
    data: function () {
        return {
            form: {
                driver_id: '',
                document_id: this.document_id || '',
                expiry_date: this.expiry_date || '',
                issue_date: this.issue_date || '',
                status: this.data?.status ?? 0,
                driver_first_name: '',
                driver_last_name: '',
                created_by: '',
                remark: ''
            },

            //DK
            datePickerConfig: {
                dateFormat: 'Y-m-d', // Flatpickr internal format
                altInput: true,
                altFormat: this.getDateFormatForFlatpickr(), // User-friendly
                allowInput: true,
                // minDate: 'today', // For expiry_date
            },

            //DK Over
            mediaCollections: ['image'],
            // datetimePickerConfig: {
            //     dateFormat: 'd.m.Y',
            //     enableTime: false,
            // },
            flatpickrExpiryInstance: null,
            flatpickrIssueInstance: null,
            collection: this.data,
            expiryCheck: false,
            firstLoad: true,
        }
    },
    methods: {
        resetForm() {
            this.form = {
                driver_id: '',
                document_id: this.document_id || '',
                expiry_date: this.expiry_date || '',
                issue_date: this.issue_date || '',
                status: this.data.status || 0,
                driver_first_name: '',
                driver_last_name: '',
                created_by: '',
                remark: ''
            };
            this.expiryCheck = false;
            this.firstLoad = true;
            // Reset flatpickr instances if necessary
            if (this.flatpickrExpiryInstance) {
                this.flatpickrExpiryInstance.setDate('', false);
            }
            if (this.flatpickrIssueInstance) {
                this.flatpickrIssueInstance.setDate('', false);
            }
        },
        fetchDriverDetails: function () {
            if (this.form.driver_id) {
                axios.get('/admin/drivers/' + this.form.driver_id + '/driver-proofs')
                    .then(response => {
                        this.form.driver_first_name = response.data.first_name;
                        this.form.driver_last_name = response.data.last_name;
                    })
                    .catch(error => {
                        console.error('Error fetching driver details:', error);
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
            const [day, month, year] = dateStr.split('.'); // Extract day, month, year from d.m.Y format
            const selectedDate = new Date(`${year}-${month}-${day}`); // Convert to YYYY-MM-DD format
            const today = new Date();
            today.setHours(0, 0, 0, 0); // Ensure we only compare dates, not times

            if (selectedDate === today) {
                this.$notify({ type: 'error', title: 'Invalid Expiry Date', text: 'The expiry date must be after today.' });
                this.form.expiry_date = ''; // Reset expiry date if invalid
            }
        },
        validateIssueDate: function (dateStr) {
            if (!dateStr) return;
            // Date string processed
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
        getBadgeVariant(status) {
            switch (status) {
                case '0':
                    return 'secondary'; // Default/grey badge
                case '1':
                    return 'success'; // Green badge
                case '2':
                    return 'warning'; // Yellow badge
                case '3':
                    return 'danger'; // Red badge
                default:
                    return 'dark'; // Fallback
            }
        },

        getStatusLabel(status) {
            switch (status) {
                case '0':
                    return 'Pending';
                case '1':
                    return 'Approved';
                case '2':
                    return 'Expiring Soon';
                case '3':
                    return 'Expired';
                default:
                    return 'Unknown';
            }
        },

        //DK

        getDateFormatForFlatpickr() {
            const format = window.AppSettings.date_format || 'DD/MM/YYYY';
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
            if (!newDate || newDate === oldDate) return; // Prevent unnecessary updates
            if (this.flatpickrExpiryInstance) {
                this.flatpickrExpiryInstance.setDate(newDate, true);
            }
            this.validateExpiryDate(newDate);
        },
        'form.issue_date': function (newDate, oldDate) {
            if (!newDate || newDate === oldDate) return; // Prevent unnecessary updates
            if (this.flatpickrIssueInstance) {
                this.flatpickrIssueInstance.setDate(newDate, true);
            }
            // this.validateIssueDate(newDate);
        },
        'form.document_id': function (newVal) {
            // if (this.firstLoad) return;
            if (newVal) {
                axios.get(`/admin/driver-documents/check-expiry-by-id/${newVal}`)
                    .then(response => {
                        this.expiryCheck = response.data.expire_date_check;
                    }).catch(error => {
                        // Error fetching expiry check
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

        // this.resetForm();
        this.fetchDriverDetails();
        // Initial data loaded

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



        //DK
        // if (this.form.issue_date) {
        //     this.form.issue_date = new Date(this.form.issue_date); // ensure it's a Date
        // }
        // if (this.form.expiry_date) {
        //     this.form.expiry_date = new Date(this.form.expiry_date); // ensure it's a Date
        // }

        if (this.form.issue_date) {
            this.form.issue_date = moment(this.form.issue_date, 'YYYY-MM-DD').toDate();
        }

        if (this.form.expiry_date) {
            this.form.expiry_date = moment(this.form.expiry_date, 'YYYY-MM-DD').toDate();
        }

        //DK Over

        this.$nextTick(() => {
            this.firstLoad = false;
        });
    },

    beforeSubmit() {
        this.prepareFormData(); // Format dates before form submission
    }
});
