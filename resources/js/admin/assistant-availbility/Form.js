// import AppForm from '../app-components/Form/AppForm';

// Vue.component('assistant-availbility-form', {
//     mixins: [AppForm],
//     data: function() {
//         return {
//             form: {
//                 assistant_id:  '' ,
//                 days:  '' ,
//                 start_time:  '' ,
//                 end_time:  '' ,

//             }
//         }
//     }

// });



import AppForm from '../app-components/Form/AppForm';

Vue.component('assistant-availbility-form', {
    props: ['assistantid'],
    mixins: [AppForm],
    data: function () {
        return {
            form: [{
                assistant_id: this.assistantid,
                days: '',
                start_time: '',
                end_time: '',
                created_by: '',
                from_day: '',
                to_day: ''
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
        addNewForm() {
            this.form.push({
                assistant_id: this.assistantid,
                days: '',
                start_time: '',
                end_time: '',
            });
        },
        clearForm(index) {
            this.form.splice(index, 1);
        },
        async submitForm() {
            try {
                await axios.post('/api/assistant-availbility', this.form);

                alert('called');
                // Handle successful response
            } catch (error) {
                if (error.response && error.response.data.errors) {

                    // Assuming you have an object to store error messages
                    this.errors = error.response.data.errors;
                }
            }
        }
    },
    created() {
        // Assistant ID loaded
    }
});
