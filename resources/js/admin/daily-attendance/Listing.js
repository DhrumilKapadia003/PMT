import Timepicker from 'vue2-timepicker';
import 'vue2-timepicker/dist/VueTimepicker.css';

Vue.component('Timepicker', Timepicker);

import AppListing from '../app-components/Listing/AppListing';
import axios from 'axios';
// import { DateTime } from 'luxon';


Vue.component('daily-attendance-listing', {
    mixins: [AppListing],
});
Vue.component('daily-attendance-driver-listing', {
    mixins: [AppListing],
    props: {
        data: {
            type: Object,
            required: true,
            // default: () => ({ data: [] })
        },
        url: {
            type: String,
            required: true
        },
        timeZone: {
            type: String,
            default: 'UTC'
        },
        dateFormat: {
            type: String,
            default: 'DD/MM/YYYY'
        },
        timeFormat: {
            type: String,
            default: 'hh:mm A'
        }
    },
    data() {
        return {
            form: {
                timeFormat: this.timeFormat,
            },
            localData: { ...this.data },
        };
    },
    mounted() {
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                window.location.reload();
            }
        });

        // Time zone and format data loaded
    },
    updated() {
        // Component updated, no additional processing needed
    },
    watch: {
        data(newData) {
            // console.log('Paginated Data:', newData);  // Log data changes
            this.localData = { ...newData };
            // Reassign the local data when the prop changes
        }
    },
    methods: {
        formatPunchTime(time) {
            if (!time) return 'N/A';

            try {
                const timeZone = this.timeZone && this.timeZone.trim() !== '' ? this.timeZone : 'UTC';

                const date = new Date(time); // ISO UTC input

                const formatter = new Intl.DateTimeFormat('en-US', {
                    timeZone,
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: this.timeFormat.includes('A'),
                });

                const parts = formatter.formatToParts(date);

                let day = '', month = '', year = '', hour = '', minute = '', ampm = '';

                for (const part of parts) {
                    switch (part.type) {
                        case 'day': day = part.value; break;
                        case 'month': month = part.value; break;
                        case 'year': year = part.value; break;
                        case 'hour': hour = part.value; break;
                        case 'minute': minute = part.value; break;
                        case 'dayPeriod': ampm = part.value; break;
                    }
                }

                let formattedDate = this.dateFormat
                    .replace('DD', day)
                    .replace('MM', month)
                    .replace('YYYY', year);

                if (this.timeFormat === 'HH:mm') {
                    if (ampm === 'PM' && hour !== '12') hour = String(+hour + 12).padStart(2, '0');
                    if (ampm === 'AM' && hour === '12') hour = '00';
                    return `${formattedDate} ${hour}:${minute}`;
                }

                return `${formattedDate} ${hour}:${minute} ${ampm}`;
            } catch (e) {
                // Error formatting punch time
                return 'N/A';
            }
        },
        calculateTotalWorkedHours(attendances) {
            let totalMilliseconds = 0;

            for (let i = 0; i < attendances.length; i++) {
                const attendance = attendances[i];
                if (attendance.punch_in && attendance.punch_out) {
                    const punchIn = new Date(attendance.punch_in);
                    const punchOut = new Date(attendance.punch_out);

                    // Handle cases where punch_out is earlier in the same day
                    if (punchOut < punchIn) {
                        // Adjust punch_out to the next day
                        punchOut.setDate(punchOut.getDate() + 1);
                    }

                    const timeDiff = punchOut - punchIn; // Time difference in milliseconds
                    totalMilliseconds += timeDiff;
                }
            }

            // Convert total milliseconds into hours and minutes
            const totalMinutes = Math.floor(totalMilliseconds / (1000 * 60)); // Convert to minutes
            const hours = Math.floor(totalMinutes / 60); // Extract hours
            const minutes = totalMinutes % 60; // Get remaining minutes

            // Return formatted result as "Xh Ym"
            return `${hours}h ${minutes}m`;
        },

        setDriverId(driverId) {
            const date = this.getSelectedDate(); // Assuming you have a method to get the selected date
            this.$root.$emit('set-driver-id-and-date', { driverId, date });
        },
        getSelectedDate() {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get('date') || '';
        },
    }
});





