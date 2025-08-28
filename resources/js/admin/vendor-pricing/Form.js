import AppForm from '../app-components/Form/AppForm';

Vue.component('vendor-pricing-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                vendor_id:'',
                service_id:  '' ,
                price:  '' ,
                
            }
        }
    }

});