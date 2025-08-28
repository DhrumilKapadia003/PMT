import AppForm from '../app-components/Form/AppForm';

Vue.component('customer-feedback-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                from_id:  '' ,
                to_id:  '' ,
                job_id:  '' ,
                driver_id:  '' ,
                complain:  '' ,
                rating:  '' ,
                feedback:  '' ,
                status:  '' ,

            }
        }
    }

});
