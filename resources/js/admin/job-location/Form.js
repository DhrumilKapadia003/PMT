import AppForm from '../app-components/Form/AppForm';

Vue.component('job-location-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                job_id:  '' ,
                pickup_address:  '' ,
                drop_address:  '' ,
                pickup_lat: '',
                pickup_long:'',
                drop_lat:'',
                drop_long:''
            }
        }
    }

});