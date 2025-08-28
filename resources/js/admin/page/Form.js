import AppForm from '../app-components/Form/AppForm';

Vue.component('page-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                page_name:  '' ,
                page_title:  '' ,
                description:  '' ,
                status:  '1' ,
                
            }
        }
    }

});