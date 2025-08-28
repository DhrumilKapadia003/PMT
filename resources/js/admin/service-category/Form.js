import AppForm from '../app-components/Form/AppForm';

Vue.component('service-category-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                service_category_id:  '' ,
                category_name:  '' ,
                category_name_french:  '' ,
                category_name_spanish:  '' ,
                category_name_swati:  '' ,
                category_type:  0 ,
                level_type:  false ,
                level_amount:  '' ,
                priority:  '' ,
                status: 1 ,
                created_by:''
            },
            mediaCollections: ['category_image'], 
        }
    }

});