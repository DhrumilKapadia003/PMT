import AppForm from '../app-components/Form/AppForm';
import Timepicker from 'vue2-timepicker';
import 'vue2-timepicker/dist/VueTimepicker.css';

Vue.component('Timepicker', Timepicker);

Vue.component('daily-attendance-form', {
    props: {
        provider_time_format: {
            type: String,
            default: 'hh:mm A'
        }
    },
    mixins: [AppForm],
    data() {
        return {
            form: {
                provider_time_format: this.provider_time_format,
            },
            attendanceForm: {
                date: '',
                punch_in: '',
                punch_out: '',
                driver_id: null // Ensure driver_id is initialized
            },
            saving: false, // Add saving flag if needed
            //DK
            datePickerConfig: {
                dateFormat: 'Y-m-d', // ISO for internal v-model
                altInput: true,
                altFormat: this.getDateFormatForFlatpickr(), // visible to user
                allowInput: true,
                disableMobile: true,
            },


            //DK Over
        };
    },
    created() {
        // Listen for the 'set-driver-id' event from the parent or root Vue instance
        this.$root.$on('set-driver-id-and-date', ({ driverId, date }) => {
            this.attendanceForm.driver_id = driverId;
            this.attendanceForm.date = date;
            // this.fetchAttendance(driverId, date);
        });
    },
    methods: {
        fetchAttendance(driverId, date) {
            let timezone = Intl.DateTimeFormat().resolvedOptions().timeZone;
            // Timezone loaded
            axios.get(`/admin/daily-attendances/${driverId}/${date}?timezone=${timezone}`)
                .then(response => {
                    if (response.data) {
                        this.resetForm();
                        const attendanceData = response.data;
                        // Convert punch_in and punch_out to 24-hour format "HH:mm"
                        const punchInTime = attendanceData.punch_in ? new Date(attendanceData.punch_in).toISOString().slice(11, 16) : '';
                        const punchOutTime = attendanceData.punch_out ? new Date(attendanceData.punch_out).toISOString().slice(11, 16) : '';
                        this.attendanceForm.date = date;
                        this.attendanceForm.punch_in = punchInTime;
                        this.attendanceForm.punch_out = punchOutTime;
                        this.attendanceForm.driver_id = attendanceData.driver_id;
                        $('#attendanceModal').modal('show');
                    } else {
                        this.attendanceForm.driver_id = driverId;
                    }
                })
                .catch(error => {
                    this.resetForm();
                    // Error fetching attendance
                    alert('Failed to fetch attendance.');
                });
        },
        // Define your methods, like saveAttendance, here
        saveAttendance() {
            // Attendance form loaded
            if (!this.attendanceForm.punch_in && !this.attendanceForm.punch_out) {
                alert('Please select at least a Punch In or Punch Out time.');
                this.resetFormNew();
                return; // Stop the function execution
            }
            const punchIn = this.attendanceForm.punch_in;
            const punchOut = this.attendanceForm.punch_out;

            // Convert Punch In and Punch Out to minutes for comparison
            const [punchInHours, punchInMinutes] = punchIn.split(':').map(Number);
            const [punchOutHours, punchOutMinutes] = punchOut.split(':').map(Number);

            const punchInTime = punchInHours * 60 + punchInMinutes;
            const punchOutTime = punchOutHours * 60 + punchOutMinutes;

            // Check if Punch Out is earlier than Punch In
            if (punchOutTime < punchInTime && punchOutTime + 1440 - punchInTime > 720) {
                // Allow only if punch out is on the next day
                alert('Punch Out time cannot be earlier than Punch In time.');
                this.resetFormNew();
                return; // Stop the function execution
            }
            // Attendance form processed
            this.saving = true;
            axios.post('/admin/daily-attendances', this.attendanceForm)
                .then(response => {
                    this.saving = false;
                    $('#attendanceModal').modal('hide');
                    alert('Attendance saved successfully.');
                    this.resetForm();
                    window.location.reload();
                })
                .catch(error => {
                    this.saving = false;
                    // Error saving attendance

                    if (error.response && error.response.data && error.response.data.message) {
                        alert(error.response.data.message); // Show server validation message
                        this.resetForm();
                        window.location.reload();
                    } else {
                        alert('Failed to save attendance.');
                        this.resetForm();
                        window.location.reload();
                    }
                });
        },
        resetForm() {
            this.attendanceForm = { // Reset the form data after successful submission
                date: '',
                punch_in: '',
                punch_out: '',
                driver_id: ''
            };
        },
        resetFormNew() {
            const currentDate = this.attendanceForm.date;
            const driver_id = this.attendanceForm.driver_id;
            this.attendanceForm = {
                date: currentDate,
                punch_in: '',
                punch_out: '',
                driver_id: driver_id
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

    },

    mounted() {
        // Attendance form data loaded
    }
});
