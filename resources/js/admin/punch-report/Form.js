import AppForm from '../app-components/Form/AppForm';
import Timepicker from 'vue2-timepicker';
import 'vue2-timepicker/dist/VueTimepicker.css';

Vue.component('Timepicker', Timepicker);

Vue.component('punch-report-form', {
    mixins: [AppForm],
});

Vue.component('punch-attendance-form', {
    mixins: [AppForm],
    data() {
        return {
            showInputs: false,
            attendanceForm: {
                date: '',
                punch_in: '',
                punch_out: '',
                driver_id: null,
                report_id: null,
            },
            userTimeFormat: 'HH:mm',
            timePickerConfig: {
                format: 'HH:mm', // 24-hour by default
                minuteInterval: 1,
            },
            datePickerConfig: {
                dateFormat: 'Y-m-d', // ISO for internal v-model
                altInput: true,
                altFormat: this.getDateFormatForFlatpickr(), // visible to user
                allowInput: true,
                disableMobile: true,
            },
            resource_url: null,
            saving: false
        };
    },
    created() {
        this.$root.$on('set-id-and-url', ({ id, url }) => {
            this.resource_url = url;
            this.fetchAttendance(id, url);
        });
    },
    mounted() {
        // Component lifecycle hook - no DOM manipulation needed
    },
    methods: {
        fetchAttendance(id, url) {
            axios.post(`${this.resource_url}/edit_report`, { id: id })
                .then(response => {
                    if (response.data) {
                        this.resetForm();
                        const attendanceData = response.data.attendance;
                        this.userTimeFormat = response.data.user_time_format;

                        // Set 12 or 24 hour format
                        this.timePickerConfig.format = this.userTimeFormat === 'HH:mm A' ? 'hh:mm A' : 'HH:mm';

                        let formattedDate = this.formatDate(attendanceData.punch_in || attendanceData.punch_out);
                        let punchInTime = this.formatTime(attendanceData.punch_in);
                        let punchOutTime = this.formatTime(attendanceData.punch_out);

                        this.attendanceForm.date = formattedDate;
                        this.attendanceForm.punch_in = punchInTime;
                        this.attendanceForm.punch_out = punchOutTime;
                        this.attendanceForm.driver_id = attendanceData.driver_id;
                        this.attendanceForm.report_id = attendanceData.id;

                        $('#attendanceModal').modal('show');
                    }
                })
                .catch(error => {
                    this.resetForm();
                    // Error fetching attendance
                });
        },

        formatDate(datetime) {
            let date = new Date(datetime);
            let year = date.getFullYear();
            let month = (date.getMonth() + 1).toString().padStart(2, '0');
            let day = date.getDate().toString().padStart(2, '0');
            return `${year}-${month}-${day}`;
        },
        formatTime(datetime) {
            if (!datetime) return '';
            const date = new Date(datetime);

            let hours = date.getHours();
            let minutes = date.getMinutes().toString().padStart(2, '0');

            if (this.userTimeFormat === 'hh:mm A') {
                const ampm = hours >= 12 ? 'PM' : 'AM';
                hours = hours % 12 || 12;
                return `${hours.toString().padStart(2, '0')}:${minutes} ${ampm}`;
            }

            // Default: 24-hour format
            return `${hours.toString().padStart(2, '0')}:${minutes}`;
        },
        saveAttendance() {
            const punchIn = this.attendanceForm.punch_in;
            const punchOut = this.attendanceForm.punch_out;
            // Attendance form data loaded

            const [punchInHours, punchInMinutes] = punchIn.split(':').map(Number);
            const [punchOutHours, punchOutMinutes] = punchOut.split(':').map(Number);

            const punchInTime = punchInHours * 60 + punchInMinutes;
            const punchOutTime = punchOutHours * 60 + punchOutMinutes;
            // Check if Punch Out is earlier than Punch In
            if (punchOutTime < punchInTime && punchOutTime + 1440 - punchInTime > 720) {
                alert('Punch Out time cannot be earlier than Punch In time.');
                this.resetFormNew();
                return; // Stop the function execution
            }

            if (punchOutTime < punchInTime) {
                alert('Punch Out time cannot be earlier than Punch In time');
                this.resetFormNew();
                return; // Stop execution
            }
            this.saving = true;
            axios.post(`${this.resource_url}/update_report`, this.attendanceForm)
                .then(response => {
                    this.saving = false;
                    $('#attendanceModal').modal('hide');
                    alert('Attendance saved successfully.');
                    this.resetForm();
                    sessionStorage.setItem('previousUrl', document.referrer);

                    // Reload the current page first
                    window.location.reload();
                })
                .catch(error => {
                    this.saving = false;
                    // Error saving attendance
                    alert('Failed to save attendance.');
                });
        },
        resetForm() {
            this.attendanceForm = { // Reset the form data after successful submission
                date: '',
                punch_in: '',
                punch_out: '',
                driver_id: '',
            };
        },
        resetFormNew() {
            const currentDate = this.attendanceForm.date;
            const currentPunchIn = this.attendanceForm.punch_in;
            const currentPunchOut = this.attendanceForm.punch_out;
            const currentDriverId = this.attendanceForm.driver_id;

            // Retain the values of date, punch_in, punch_out, and driver_id
            this.attendanceForm = {
                date: currentDate || '', // Retain the date
                punch_in: currentPunchIn || '', // Retain the punch_in time
                punch_out: currentPunchOut || '', // Retain the punch_out time
                driver_id: currentDriverId || null, // Retain the driver ID
                report_id: this.attendanceForm.report_id || null,
            };
        },

        //DK

        getDateFormatForFlatpickr() {
            const format = window.AppSettings.date_format || 'DD/MM/YYYY';
            return format
                .replace('YYYY', 'Y')
                .replace('YY', 'y')
                .replace('DD', 'd')
                .replace('MM', 'm')
                .replace('M', 'n');
        },
        formatDateForDisplay(date) {
            if (!date) return '';
            return moment(date).format(window.AppSettings.date_format);
        },

        //Dk Over
    }
});
