import AppForm from '../app-components/Form/AppForm';

Vue.component('assistant-feedback-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                from_id:  '' ,
                to_id:  '' ,
                job_id:  '' ,
                rating:  '' ,
                feedback:  '' ,
                status:  '' ,
                
            }
        }
    }

});