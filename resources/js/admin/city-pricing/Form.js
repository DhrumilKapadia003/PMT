import AppForm from '../app-components/Form/AppForm';

Vue.component('city-pricing-form', {
    props: ['cityid'],
    mixins: [AppForm],
    data: function() {
        return {
            form: [{
                city_id: this.cityid || '',
                service_id: '',
                price: '',
                created_by:''
            }]
        }
    },
    created() {
        // Print cityid to console
        // City ID loaded
    },
    methods: {
        addEntry() {
            this.form.push({
                city_id: this.cityid || '',
                service_id: '',
                price: ''
            });
        },
        removeEntry(index) {
            this.form.splice(index, 1);
        },
        validateForm() {
            return this.$validator.validateAll();
        }
    }
});


// Vue.component('city-pricing-form', {
//     props: ['cityid'],
//     mixins: [AppForm],
//     data: function() {
//         return {
//             form: {
//                 city_id: this.cityid,
//                 service_id:  '' ,
//                 price:  '' ,
                
//             }
//         }
//     }
// });