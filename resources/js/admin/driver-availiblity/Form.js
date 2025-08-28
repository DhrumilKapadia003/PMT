// import AppForm from '../app-components/Form/AppForm';

// Vue.component('driver-availiblity-form', {
//     mixins: [AppForm],
//     data: function() {
//         return {
//             form: {
//                 driver_id:  '' ,
//                 days:  '' ,
//                 start_time:  '' ,
//                 end_time:  '' ,
                
//             }
//         }
//     }
// });

import AppForm from '../app-components/Form/AppForm';

Vue.component('driver-availiblity-form', {
    props: ['driverId','days'],
    mixins: [AppForm],
    data: function() {
        return {
            form:[{
                driver_id: this.driverId,
                days: '',
                start_time: '',
                end_time: '',
                created_by:'',
                from_day:'',
                to_day:''
            }],
            timePickerConfig: {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i", // Set the format to display in the input field (24-hour format).
                altFormat: "h:i K", // Format to display in a human-readable format (12-hour format).
                time_24hr: false, // Change to `true` if you prefer 24-hour time format.
                enableSeconds: false 
            }
        }
    },
    methods: {
        formatTimeTo12Hour(time) {
           alert('called');
            // Assuming the time is in 24-hour format.
            const [hours, minutes] = time.split(':').map(Number);
            const period = hours >= 12 ? 'PM' : 'AM';
            const formattedHours = hours % 12 || 12;
            return `${formattedHours}:${minutes} ${period}`;
        },
        submit() {
            alert('called');
            // Convert start_time and end_time to 12-hour format
            this.form.forEach(item => {
                item.start_time = this.formatTimeTo12Hour(item.start_time);
                item.end_time = this.formatTimeTo12Hour(item.end_time);
            });
    
            // Handle form submission logic
        },
        addNewForm() {
            this.form.push({
                driver_id: this.driverId,
                days: '',
                start_time: '',
                end_time: '',
            });
        },
        clearForm(index) {
            // Remove the form entry at the specified index
            this.form.splice(index, 1);
        }
    }
});

