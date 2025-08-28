import AppListing from '../app-components/Listing/AppListing';

Vue.component('assistant-availbility-listing', {
    mixins: [AppListing],
    methods: {
        formatTime(time) {
          if (!time) return '';
          const [hour, minute] = time.split(':');
          const hourNumber = parseInt(hour);
          const ampm = hourNumber >= 12 ? 'PM' : 'AM';
          const formattedHour = hourNumber % 12 || 12; // convert hour '0' to '12'
          return `${formattedHour}:${minute} ${ampm}`;
        }
      }
});