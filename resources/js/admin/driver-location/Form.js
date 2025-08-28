import AppForm from '../app-components/Form/AppForm';

Vue.component('driver-location-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                current_latitude:'',
                current_longitude:'',
                driver_id:'',
                assistant_id:'',
               
            }
        }
    }

});
