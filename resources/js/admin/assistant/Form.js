import AppForm from '../app-components/Form/AppForm';
import Multiselect from 'vue-multiselect';

Vue.component('assistant-form', {
    props: ['specialassistants', 'servicecategories', 'special_assistant_ids', 'specialassistances', 'assistant', 'service'],
    mixins: [AppForm],
    components: {
        Multiselect
    },
    data: function () {
        return {
            form: {
                special_assistant_id: [],
                first_name: '',
                middle_name: '',
                last_name: '',
                ssn: '',
                dob: '',
                age: '',
                assistant_pin: '',
                driver_license_number: '',
                home_address: '',
                payroll_number: '',
                phone_number: '',
                email: '',
                contract_start_date: '',
                contract_end_date: '',
                salary_type: false,
                salary: '',
                services_provided: '',
                schedule: '',
                created_by: '',
                password: '',
                role_id: '',
                country_code: '',
                fcm_token: '',
                is_on_special_assistance: '',
                account_holder_name: '',
                bank_name: '',
                bank_code: '',
                bank_account_number: '',
                is_assistant_online: '',
                longitude: '',
                latitude: '',
                bank_location: '',
                special_assistant_ids: [],
            },
            mediaCollections: ['assistant_image', 'contract_document', 'hr_document']
        }
    },
    watch: {
        'form.dob': function (newVal) {
            if (newVal) {
                this.form.age = this.calculateAge(newVal);
            } else {
                this.form.age = '';
            }
        }
    },
    methods: {
        calculateAge(birthDate) {
            const birth = new Date(birthDate);
            const today = new Date();
            let age = today.getFullYear() - birth.getFullYear();
            const monthDiff = today.getMonth() - birth.getMonth();
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
                age--;
            }
            return age;
        },
        handleServiceChange(value) {
            this.form.services_provided = value;
        },
        mapVehicleIdsToObjects(special_assistant_ids) {
            // Special Assistant data retrieved
            if (special_assistant_ids) {

                if (special_assistant_ids.special_assistant_ids) {
                    // console.log(special_assistant_ids.special_assistant_ids);
                    const specialAssistantsString = special_assistant_ids.special_assistant_ids;
                    const idsArray = specialAssistantsString.split(','); // Split the string into an array

                    // Find matching vehicles
                    const matchingVehicles = idsArray
                        .map(id => this.specialassistants.find(vehicle => vehicle.id === parseInt(id))) // Find vehicles
                        .filter(vehicle => vehicle !== undefined); // Filter out undefined

                    return matchingVehicles;
                }
            }
            return [];
        },
        mapsserviceToObjects(service_ids) {
            if (service_ids) {
                if (this.assistant) {
                    const service_idsstring = this.assistant;
                    const idsArray = service_idsstring.split(',');
                    const matchingVehicles = idsArray
                        .map(id => this.service.find(vehicle => vehicle.id === parseInt(id)))
                        .filter(vehicle => vehicle !== undefined);

                    return matchingVehicles;
                }
            }
            return [];
        }
        // mapServicesProvidedObjects(servicecategories) {
        //     if (servicecategories) {
        //         console.log(servicecategories);
        //         return servicecategories.map(id => {
        //             return this.servicecategories.find(service => service.id == id);
        //         }).filter(service => service);                
        //     }
        //     return [];
        // }
        // mapServicesProvidedObjects(servicecategories) {
        //     if (servicecategories) {
        //         // Log the incoming servicecategories for debugging
        //         console.log(servicecategories);

        //         // Map servicecategories to return objects with both id and category_name
        //         return servicecategories.map(id => {
        //             const service = this.servicecategories.find(service => service.id == id);
        //             // Check if the service is found, and map the required fields
        //             return service ? { id: service.id, category_name: service.category_name } : null;
        //         }).filter(service => service !== null); // Filter out any null values
        //     }
        //     return [];
        // }
        // mapServicesProvidedObjects(servicecategories) {
        //     // Check if servicecategories is provided and is an array
        //     if (Array.isArray(servicecategories)) {
        //         console.log('Input servicecategories:', servicecategories);
        //         console.log('Available service categories:', this.servicecategories);

        //         // Begin mapping the servicecategories
        //         return servicecategories.map(id => {
        //             console.log('Processing ID:', id);

        //             // Find the service category by id
        //             const service = this.servicecategories.find(service => service.id == id);

        //             if (service) {
        //                 console.log('Found service:', service);
        //                 return { id: service.id, category_name: service.category_name };
        //             } else {
        //                 console.log('No service found for ID:', id);
        //                 return null;
        //             }
        //         }).filter(service => service !== null); // Filter out null values
        //     }

        //     console.log('No valid servicecategories provided');
        //     return [];
        // }


    },
    mounted() {
        this.form.special_assistant_ids = this.mapVehicleIdsToObjects(this.specialassistances);
        this.form.services_provided = this.mapsserviceToObjects(this.service);
        // this.initializeIntlTelInput();
        // console.log("Special Assistant IDs: ", selectedIds);

        // this.form.services_provided = this.mapServicesProvidedObjects(this.data.services_provided);

        // console.log('Mapped services_provided IDs:', this.form.services_provided); 

        // console.log('service',this.servicecategories);

        // if (this.form.services_provided !== '') {
        //     this.form.services_provided = this.form.services_provided.split(',');
        // }


        // Check if services_provided is a string before attempting to split it
        // if (typeof this.form.services_provided === 'string' && this.form.services_provided !== '') {
        //     this.form.services_provided = this.form.services_provided.split(',');
        // } else if (Array.isArray(this.form.services_provided)) {
        //     // If it's already an array, do nothing or handle as needed
        //     console.log('services_provided is already an array');
        // } else {
        //     console.log('services_provided is not a valid string or array:', this.form.services_provided);
        //     // Optionally, initialize as an empty array if needed
        //     this.form.services_provided = [];
        // }
    },
    created() {
        // console.log(this.form.services_provided);
    }

});
