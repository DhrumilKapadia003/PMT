import AppForm from '../app-components/Form/AppForm';

Vue.component('assistant-certificate-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                assistant_id:  '' ,
                name:  '' ,
                issue_date:  '' ,
                expiry_date:  '' ,
                created_by:'',
                certificate_id:''
            },
            mediaCollections: ['document'], 
        }
    }
});