import AppForm from '../app-components/Form/AppForm';

Vue.component('vehicle-location-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                vehicle_id:  '' ,
                latitude:  '' ,
                longitude:  '' ,
                
            }
        }
    }

});