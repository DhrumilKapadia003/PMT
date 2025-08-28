import AppListing from '../app-components/Listing/AppListing';

Vue.component('dashboard-listing', {
    mixins: [AppListing],
    props: ['statuss', 'recentrequestjob'],
    methods: {
        getstatusName(typeId) {
            if (this.statuss && typeId in this.statuss) {
                return this.statuss[typeId];
            } else {
                return 'Unknown';
            }
        },
        formatGlobalTime(time) {
            // Original time processed

            const userTimeZone = this.$appSettings?.time_zone || 'Asia/Kolkata'; // Default timezone
            const dateFormat = this.$appSettings?.date_format || 'YYYY-MM-DD';
            const timeFormat = this.$appSettings?.time_format || 'HH:mm'; // Ensure it is 'HH:mm' (not HH:MM)

            try {
                // Step 1: Ensure correct parsing
                let localTime = moment.tz(time, ["MM/DD/YYYY, h:mm:ss A", "YYYY-MM-DD HH:mm:ss"], "Asia/Kolkata");

                if (!localTime.isValid()) {
                    console.error("Invalid date format:", time);
                    return time; // Return original if parsing fails
                }

                // Local time parsed

                // Step 2: Convert to the target timezone
                let convertedTime = localTime.tz(userTimeZone);

                // Converted time processed

                // Step 3: Ensure correct formatting for both 12-hour and 24-hour formats
                return convertedTime.format(`${dateFormat} ${timeFormat}`);
            } catch (error) {
                console.error("Error formatting punch time:", error);
                return time; // Fallback to raw time if error occurs
            }
        },
    },
    mounted() {
        // Component mounted, no additional initialization needed
    }
});