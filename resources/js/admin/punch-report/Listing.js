import AppListing from '../app-components/Listing/AppListing';
import AppForm from '../app-components/Form/AppForm';

Vue.component('punch-report-listing', {
    mixins: [AppListing],
    props: ['driverId'],
    mounted() {
        // Component lifecycle hook - no initialization needed
    },
    methods: {
        setData(id, url) {
            this.$root.$emit('set-id-and-url', { id, url });
        },
        formatPunchTime(time) {
            const adminTimeZone = window.adminTimeZone || 'UTC'; // ← use Laravel-passed timezone
            const dateFormat = this.$appSettings?.date_format || 'YYYY-MM-DD';
            const timeFormat = this.$appSettings?.time_format || 'HH:mm';

            try {
                // Parse the time (stored as UTC in DB)
                let utcTime = moment.utc(time); // Always treat input as UTC
                if (!utcTime.isValid()) {
                    // Invalid date format
                    return time;
                }

                // Convert to admin's timezone
                let localTime = utcTime.clone().tz(adminTimeZone);

                return localTime.format(`${dateFormat} ${timeFormat}`);
            } catch (error) {
                // Error formatting punch time
                return time;
            }
        },
        formatDate(dateString) {
            if (!dateString) return 'N/A';

            // Detect the user's timezone dynamically
            const userTimeZone = Intl.DateTimeFormat().resolvedOptions().timeZone;

            const options = {
                timeZone: userTimeZone, // Convert to the user's local timezone
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            };

            return new Intl.DateTimeFormat('en-US', options).format(new Date(dateString));
        }
    }
});

