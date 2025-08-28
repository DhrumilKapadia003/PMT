import AppForm from '../app-components/Form/AppForm';

Vue.component('emergency-contact-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                customer_id:  '' ,
                driver_id:  '' ,
                contact_name:  '' ,
                phone_number:  '' ,
                status:  false ,
                
            }
        }
    }

});