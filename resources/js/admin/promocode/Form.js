import AppForm from '../app-components/Form/AppForm';

Vue.component('promocode-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                coupon_code:  '' ,
                description:  '' ,
                discount:  '' ,
                discount_type:  false ,
                validity:  false ,
                activation_date:  '' ,
                expiry_date:  '' ,
                usage_limit:  '' ,
                status:  '1' ,
                
            }
        }
    }

});