import AppForm from '../app-components/Form/AppForm';

Vue.component('banner-category-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                category_name:  '' ,
                status:  '1' ,
                
            }
        }
    }

});