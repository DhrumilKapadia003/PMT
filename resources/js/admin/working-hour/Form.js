import Timepicker from 'vue2-timepicker';
import 'vue2-timepicker/dist/VueTimepicker.css';

Vue.component('Timepicker', Timepicker);
import AppForm from "../app-components/Form/AppForm";
import axios from "axios";

Vue.component("working-hour-form", {
    mixins: [AppForm],
    props: [
        'user_timeformat',
        'user_timezone',
        'existingWorkingHour'
    ],

    data() {
        return {
            form: {
                day: '',
                start_time: '',
                end_time: '',
            },
            timepickerKey: 0, // <- Force re-render
        };
    },
    methods: {
        submitForm() {
            axios
                .post("/admin/working-hours", this.form)
                .then((response) => {
                    location.reload();
                })
                .catch((error) => {
                    // Error handled silently for production
                });
        },
        formatPunchTime(time) {
            if (!time) return "Not Set";

            const userTimeZone = this.$appSettings?.time_zone || 'Asia/Kolkata'; // Default timezone
            const dateFormat = this.$appSettings?.date_format || 'YYYY-MM-DD';
            const timeFormat = this.$appSettings?.time_format || 'HH:mm'; // Ensure it is 'HH:mm'

            try {
                // Step 1: Append today's date to the time
                let today = moment().format("YYYY-MM-DD"); // Get current date
                let fullDateTime = `${today} ${time}`; // Combine date with provided time

                // Step 2: Parse with timezone (assuming time is in 'Asia/Kolkata' by default)
                let localTime = moment.tz(fullDateTime, "YYYY-MM-DD HH:mm:ss", "Asia/Kolkata");

                if (!localTime.isValid()) {
                    return time; // Return original if parsing fails
                }

                // Step 3: Convert to the target timezone
                let convertedTime = localTime.tz(userTimeZone);

                // Step 4: Return the formatted time
                return convertedTime.format(timeFormat);
            } catch (error) {
                return time; // Fallback to raw time if error occurs
            }
        }
    },
    mounted() {
        $("#editModal").on("show.bs.modal", (event) => {
            const button = $(event.relatedTarget);
            const day = button.data("day");
            const startTime = button.data("start-time");
            const endTime = button.data("end-time");

            // Reset keys to force timepicker rerender
            this.timepickerKey++;

            this.form.day = day;
            this.form.start_time = startTime
                ? (this.user_timeformat === 'hh:mm A'
                    ? moment(startTime, 'HH:mm').format('hh:mm A')
                    : moment(startTime, ['hh:mm A', 'HH:mm']).format('HH:mm'))
                : '';

            this.form.end_time = endTime
                ? (this.user_timeformat === 'hh:mm A'
                    ? moment(endTime, 'HH:mm').format('hh:mm A')
                    : moment(endTime, ['hh:mm A', 'HH:mm']).format('HH:mm'))
                : '';
        });

        $("#editModal").on("hidden.bs.modal", () => {
            this.form.day = '';
            this.form.start_time = '';
            this.form.end_time = '';
            this.timepickerKey++; // reset Timepicker again on close
        });
    }



});
