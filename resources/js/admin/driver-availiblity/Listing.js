import AppListing from '../app-components/Listing/AppListing';

Vue.component('driver-availiblity-listing', {
    mixins: [AppListing],
    methods: {
        formatTime(time) {
            if (!time) return '';
            const [hour, minute] = time.split(':');
            const hourNumber = parseInt(hour);
            const ampm = hourNumber >= 12 ? 'PM' : 'AM';
            const formattedHour = hourNumber % 12 || 12; // convert hour '0' to '12'
            return `${formattedHour}:${minute} ${ampm}`;
        },
        formatPunchTime(time) {
            // Original time processed

            const userTimeZone = this.$appSettings?.time_zone || 'Asia/Kolkata'; // Default timezone
            const dateFormat = this.$appSettings?.date_format || 'YYYY-MM-DD';
            const timeFormat = this.$appSettings?.time_format || 'HH:mm'; // Ensure it is 'HH:mm'

            try {
                // Step 1: Append today's date to the time
                let today = moment().format("YYYY-MM-DD"); // Get current date
                let fullDateTime = `${today} ${time}`; // Combine date with provided time

                // Full DateTime processed

                // Step 2: Parse with timezone (assuming time is in 'Asia/Kolkata' by default)
                let localTime = moment.tz(fullDateTime, "YYYY-MM-DD HH:mm:ss", "Asia/Kolkata");

                if (!localTime.isValid()) {
                    // Invalid date format
                    return time; // Return original if parsing fails
                }

                // Local Time Parsed

                // Step 3: Convert to the target timezone
                let convertedTime = localTime.tz(userTimeZone);

                // Converted Time processed

                // Step 4: Return the formatted time
                return convertedTime.format(timeFormat);
            } catch (error) {
                // Error formatting punch time
                return time; // Fallback to raw time if error occurs
            }
        }
    }
});