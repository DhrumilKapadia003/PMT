import AppForm from '../app-components/Form/AppForm';

Vue.component('bank-detail-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                account_holder_name:  '' ,
                bank_name:  '' ,
                bank_location:  '' ,
                bank_code:  '' ,
                bank_account_number:  '' ,
                
            }
        }
    }

});