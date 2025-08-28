import AppForm from '../app-components/Form/AppForm';

Vue.component('transaction-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                transaction_token:  '' ,
                customer_id:  '' ,
                driver_id:  '' ,
                transaction_type:  '' ,
                transaction_date:  '' ,
                transaction_amount:  '' ,
                transaction_mode:  '' ,
                card_number:  '' ,
                transaction_notes:  '' ,
                transaction_notes_ar:  '' ,
                strip_response:  '' ,
                transaction_status:  false ,
                assistant_id:''
            }
        }
    }

});