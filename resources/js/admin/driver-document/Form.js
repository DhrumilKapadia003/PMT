import AppForm from '../app-components/Form/AppForm';

Vue.component('driver-document-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                document_name:  '' ,
                status:  '1' ,
                expire_date_check: 0,
                is_general: 0,
                created_by:''
            },
            mediaCollections: ['image'],
        }
    }

});
