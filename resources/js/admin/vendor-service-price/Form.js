import AppForm from '../app-components/Form/AppForm';

Vue.component('vendor-service-price-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                vendor_id:  '' ,
                special_assistant_id:  '' ,
                city_id:  '' ,
                service_id:  '' ,
                price_type:  '' ,
                price:  '' ,
                from:  '' ,
                to:  '' ,
                
            }
        }
    }

});