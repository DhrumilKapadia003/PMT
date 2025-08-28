import AppForm from '../app-components/Form/AppForm';

Vue.component('banner-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                category_id:  '' ,
                title:  '' ,
                description:  '' ,
                status:  '1' ,
                
            },
            mediaCollections: ['image'],
        }
    }

});