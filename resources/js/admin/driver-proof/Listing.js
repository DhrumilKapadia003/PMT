import AppListing from '../app-components/Listing/AppListing';

Vue.component('driver-proof-listing', {
    mixins: [AppListing],
    methods: {
        formatDate(date) {
            if (date) {
                const options = { year: 'numeric', month: '2-digit', day: '2-digit' };
                const formatter = new Intl.DateTimeFormat('en-GB', options); // Change 'en-GB' to your locale if needed
                return formatter.format(new Date(date));
            }
            return '';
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
        formatPunchTime(time) {
            // Original time processed

            const userTimeZone = this.$appSettings?.time_zone || 'Asia/Kolkata'; // Default timezone
            const dateFormat = this.$appSettings?.date_format || 'YYYY-MM-DD';
            const timeFormat = this.$appSettings?.time_format || 'HH:mm'; // Ensure it is 'HH:mm' (not HH:MM)

            try {
                // Step 1: Ensure correct parsing
                let localTime = moment.tz(time, ["MM/DD/YYYY, h:mm:ss A", "YYYY-MM-DD HH:mm:ss"], "Asia/Kolkata");

                if (!localTime.isValid()) {
                    // Invalid date format
                    return time; // Return original if parsing fails
                }

                // Local time parsed

                // Step 2: Convert to the target timezone
                let convertedTime = localTime.tz(userTimeZone);

                // Converted time processed

                // Step 3: Ensure correct formatting for both 12-hour and 24-hour formats
                return convertedTime.format(`${dateFormat}`);
            } catch (error) {
                // Error formatting punch time
                return time; // Fallback to raw time if error occurs
            }
        },
    }
});
