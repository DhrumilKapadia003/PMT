import AppForm from '../app-components/Form/AppForm';

Vue.component('event-form', {
    mixins: [AppForm],
    data: function () {
        return {
            form: {
                // Form fields will be added as needed
            }
        }
    }

});