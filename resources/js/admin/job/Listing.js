import AppListing from '../app-components/Listing/AppListing';

// NETSOFTERS s
Vue.component('job-listing', {
    mixins: [AppListing],
    props: ['translations', 'statuss', 'subscriptions', 'userSettings'],
    data() {
        return {
            routeAssignmentFilter: 'assigned',
            jobsData: [],
            errorMessage: '',
            jobDate: null,
            collection: [],
            search: '',
            selectedJob: {},
            dateFormat: 'MM/DD/YYYY',
            timeFormat: 'HH:mm:ss',
            userTimezone: 'UTC',
            url: '/admin/jobs', // ✅ make sure this is correct
            filters: {
                scheduled_sort: '',
                // other filters if needed
            },
        };
    },
    created() {
        const { date_format, time_format, time_zone } = this.userSettings || {};

        this.dateFormat = date_format || this.dateFormat;
        this.userTimezone = time_zone || this.userTimezone;

        // Force seconds to be included based on user's format
        if (time_format && time_format.includes('A')) {
            this.timeFormat = 'hh:mm:ss A'; // 12-hour with seconds
        } else {
            this.timeFormat = 'HH:mm:ss'; // 24-hour with seconds
        }

        // Time Format Set

        const params = new URLSearchParams(window.location.search);
        this.isArchived = params.get("is_archive") === "archive";

        this.initRouteAssignmentFilterOptions();
        this.filterByRouteAssignment();
    },

    methods: {
        parseTimeToDate(timeStr) {
            const [hours, minutes, seconds] = timeStr.split(':').map(Number);
            const now = new Date();
            now.setHours(hours, minutes, seconds, 0);
            return new Date(now); // Return a copy
        },
        formatMsToHHMMSS(ms) {
            const totalSeconds = Math.floor(ms / 1000);
            const hours = String(Math.floor(totalSeconds / 3600)).padStart(2, '0');
            const minutes = String(Math.floor((totalSeconds % 3600) / 60)).padStart(2, '0');
            const seconds = String(totalSeconds % 60).padStart(2, '0');
            return `${hours}:${minutes}:${seconds}`;
        },
        openJobDetails(job) {
            // Job details loaded
            this.selectedJob = job;
            $('#modalJobNumber').text(job.id || '-');
            $('#modalJobDate').text(job.job_date ? this.formatDate(job.job_date, job.scheduled_time) : '-');
            $('#modalPickup').text(job.pickup_address || '-');
            // $('#modalDrop').text(job.drop_location || '-');
            if (job.job_locations && job.job_locations.length) {
                const dropText = job.job_locations.map(loc => loc.drop_address || '-').join(', ');
                $('#modalDrop').text(dropText);
            } else {
                $('#modalDrop').text('-');
            }


            $('#modalservice').text(job.service.service_name || '-');
            if (job.special_assistant_names && job.special_assistant_names.length) {
                $('#specialassistant').text(job.special_assistant_names.join(', '));
            } else {
                $('#specialassistant').text('-');
            }
            // Total distance processed
            $('#modalTotalDistance').text(job.total_distance + ' mi' || '-');
            $('#modalCustomerName').text(job.customer.first_name || '-'); // Ensure you fetch customer name correctly
            $('#modalEndAddress').text(job.drop_location || '-');
            $('#modalRideStartTime').text(
                job.ride_start_time ? this.formatTime(job.ride_start_time, job.job_date) : '-'
            );
            $('#modalRideArrivedTime').text(
                job.ride_arrived_time ? this.formatTime(job.ride_arrived_time, job.job_date) : '-'
            );
            $('#modalRideEndTime').text(
                job.ride_end_time ? this.formatTime(job.ride_end_time, job.job_date) : '-'
            );

            //$('#modalTotalTime').text(job.total_ride_time || '-');
            if (job.ride_start_time && job.ride_end_time) {
                const start = this.parseTimeToDate(job.ride_start_time);
                const end = this.parseTimeToDate(job.ride_end_time);

                // Handle next-day end time
                if (end < start) end.setDate(end.getDate() + 1);

                const diffMs = end - start;
                const totalTimeStr = this.formatMsToHHMMSS(diffMs);
                $('#modalTotalTime').text(totalTimeStr);
            } else {
                $('#modalTotalTime').text('-');
            }
            $('#modalTotalAmount').text(job.price || '-');
            $('#modalCustomerRating').text(
                job.feedbacks && job.feedbacks.length ? job.feedbacks[0].rating : '-'
            );
            $('#modalCustomerFeedback').text(
                job.feedbacks && job.feedbacks.length ? job.feedbacks[0].feedback : '-'
            );
            // Signature URL processed

            if (job.signature_url) {
                $('#modalCustomerSignature').attr('src', job.signature_url);
                $('#customerSignatureLink').attr('href', job.signature_url);
                $('#customerSignatureSection').show();
            } else {
                $('#customerSignatureSection').hide();
            }

            if (job.signature_driver_url) {
                $('#modalDriverSignature').attr('src', job.signature_driver_url);
                $('#driverSignatureLink').attr('href', job.signature_driver_url);
                $('#driverSignatureSection').show();
            } else {
                $('#driverSignatureSection').hide();
            }


            if (job.documentapp_url) {
                $('#modalDocumentApp').attr('href', job.documentapp_url);
                $('#documentAppSection').show();
            } else {
                $('#documentAppSection').hide();
            }


            $('#jobDetailsModal').modal('show');

        },
        initRouteAssignmentFilterOptions() {

            this.routeAssignmentFilterOptions = [
                { value: 'assigned', label: 'Assigned' },
                { value: 'not_assigned', label: 'Not Assigned' }
            ];
        },
        filterByRouteAssignment() {
            const routeId = this.routeAssignmentFilter == 'assigned' ? 'assigned' : 'not_assigned';

            axios.get(`/admin/jobs?route_id=${routeId}`)
                .then(response => {
                    this.jobsData = response.data;
                })
                .catch(error => {
                    // Error fetching data
                });
        },
        scheduleJob(jobId) {
            const job = this.collection.find(item => item.id === jobId);

            if (job) {
                axios.post(`jobs/updatescheduledjobtime/${jobId}`, {
                    scheduled_time: job.scheduled_time
                })
                    .then(response => {
                        alert('Scheduled time updated successfully!');
                        this.errorMessage = ''; // Clear any previous error messages
                    })
                    .catch(error => {
                        // Error updating scheduled time
                        this.errorMessage = error.response.data.message || 'An error occurred while updating the scheduled time.';
                    });
            }
        },

        getstatusName(typeId) {
            if (this.statuss && typeId in this.statuss) {
                return this.statuss[typeId];
            } else {
                return 'Unknown';
            }
        },
        getResults() {
            axios.get(this.url, { params: this.filters }) // ✅ this.filters contains 'scheduled_sort'
                .then(response => {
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
        filter3(type, value) {
            if (value == null || value === '') {
                this.$set(this.filters, type, '');
            } else {
                this.$set(this.filters, type, value);
            }
            this.getResults(); // ✅ triggers filter
        },


        formatDate(date, time = '00:00:00') {
            if (!date) return '-';

            // Normalize the time format
            if (!time || typeof time !== 'string') {
                time = '00:00:00';
            } else if (time.length === 5) {
                time = `${time}:00`;
            }

            const datetimeStr = `${date} ${time}`;

            let localDatetime;

            if (time === '00:00:00') {
                // 🟢 When no time is given, treat the date as LOCAL to avoid unwanted shifting
                localDatetime = moment.tz(date, 'YYYY-MM-DD', this.userTimezone);
            } else {
                // 🟡 When time is provided, treat it as UTC and convert to local
                const utcDatetime = moment.utc(datetimeStr, 'YYYY-MM-DD HH:mm:ss');
                localDatetime = utcDatetime.clone().tz(this.userTimezone);
            }

            return localDatetime.format(this.dateFormat);
        },

        formatTime(time, date = '1970-01-01') {
            if (!time) return '-';

            // Use the real job_date if available
            const utcDatetime = moment.utc(`${date} ${time}`, ['YYYY-MM-DD HH:mm:ss', 'YYYY-MM-DD HH:mm']);
            const local = utcDatetime.clone().tz(this.userTimezone);

            // Time formatting processed

            return local.format(this.timeFormat);
        }




    },

    mounted() {
        const testDate = '2025-02-07';
        const testTime = '02:02:00';
        const combined = `${testDate} ${testTime}`;

        const utc = moment.utc(combined, ['YYYY-MM-DD HH:mm:ss', 'YYYY-MM-DD HH:mm']);
        const local = utc.clone().tz(this.userTimezone);

        // Test datetime processing completed
    }

});
