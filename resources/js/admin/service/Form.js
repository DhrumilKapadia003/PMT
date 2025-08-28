// import AppForm from '../app-components/Form/AppForm';

// Vue.component('service-form', {
//     mixins: [AppForm],
//     props:
//         ['service', 'document'],


//     data: function () {
//         return {
//             form: {
//                 entries: [
//                     {
//                         selected_documents: [],
//                         document_need_for_id: '',
//                     }
//                 ],
//                 category_id: '',
//                 service_name: '',
//                 service_name_french: '',
//                 service_name_spanish: '',
//                 service_name_swati: '',
//                 fixed_fare: '',
//                 base_fare: '',
//                 visit_fare: '',
//                 price_per_hour: '',
//                 price_per_km: '',
//                 price_per_min: '',
//                 user_cancellation_charge: '',
//                 user_cancellation_time: '',
//                 admin_commission: '',
//                 surge_price: '',
//                 start_time: '',
//                 end_time: '',
//                 surge_type: '',
//                 surge_value: '',
//                 amount_type: false,
//                 night_surcharge: '',
//                 night_surcharge_start: '',
//                 night_surcharge_stop: '',
//                 night_surchare_rate: '',
//                 peektime_surcharge: false,
//                 monday_start_time: '',
//                 monday_stop_time: '',
//                 monday_surcharge: '',
//                 tuesday_start_time: '',
//                 tuesday_stop_time: '',
//                 tuesday_surcharge: '',
//                 wednesday_start_time: '',
//                 wednesday_stop_time: '',
//                 wednesday_surcharge: '',
//                 thursday_start_time: '',
//                 thursday_stop_time: '',
//                 thursday_surcharge: '',
//                 friday_start_time: '',
//                 friday_stop_time: '',
//                 friday_surcharge: '',
//                 saturday_start_time: '',
//                 saturday_stop_time: '',
//                 saturday_surcharge: '',
//                 sunday_start_time: '',
//                 sunday_stop_time: '',
//                 sunday_surcharge: '',
//                 status: '1',
//                 has_level: '',
//                 Level_entry: '',
//                 created_by: '',
//                 verification_type: '',
//                 verification_typeotp: '',
//                 verification_typesignature: '',
//                 verification_typenone: '',
//                 verification_typedocument: '',
//                 otp: '',
//                 driver_signature: '',
//                 document_need_for_id: null,
//                 selected_documents: [],
//             },
//             documents: [],
//             mediaCollections: ['image'],
//         }
//     },
//     created() {
//         console.log('type', this.form.verification_type);
//         this.initializeVerificationTypes();

//         // Convert comma-separated string into an array of document IDs
//         if (this.service && this.service.selected_documents) {
//             const selectedDocIds = this.service.selected_documents.split(',').map(id => parseInt(id.trim()));

//             // Map the selected document IDs to their full objects from the documents list
//             this.form.selected_documents = this.documents.filter(doc => selectedDocIds.includes(doc.id));
//         }

//         console.log('Selected Documents:', this.form.selected_documents); // Check if it's populated correctly
//     },


//     watch: {
//         'form.verification_typenone': function (newVal) {
//             if (newVal) {
//                 // Reset and disable other verification types if "none" is selected
//                 this.form.verification_typeotp = false;
//                 this.form.verification_typesignature = false;
//                 this.form.verification_typedocument = false;
//             }
//         }
//     },
//     methods: {
//         initializeVerificationTypes() {
//             const verificationTypes = this.form.verification_type.split(',');
//             this.form.verification_typeotp = verificationTypes.includes("1");
//             this.form.verification_typesignature = verificationTypes.includes("2");
//             // this.form.verification_typenone = verificationTypes.includes("3");
//             this.form.verification_typedocument = verificationTypes.includes("4");
//         },

//         mapsExcludeDocumentToObjects(document) {
//             if (document) {
//                 if (this.service) {
//                     const excludeDrivers = this.service.selected_documents; // Assuming selected_documents should be an array

//                     if (Array.isArray(excludeDrivers)) {
//                         // If selected_documents is already an array, no need to split
//                         return this.document.filter(doc => excludeDrivers.includes(doc.id));
//                     } else if (typeof excludeDrivers === 'string') {
//                         // If it's a string (comma-separated), split it
//                         const idsArray = excludeDrivers.split(',').map(id => parseInt(id.trim())); // Convert to an array of numbers
//                         return this.document.filter(doc => idsArray.includes(doc.id));
//                     }
//                 }
//             }
//             return [];
//         },

//         addEntry() {
//             this.form.entries.push({
//                 selected_documents: [],
//                 document_need_for_id: '',
//             });
//         },

//         removeEntry(index) {
//             this.form.entries.splice(index, 1);
//         },

//         initializeEntries() {
//             if (this.entries) {
//                 this.form.entries = this.entries;
//             }
//         },

//         // Add the missing comma here.
//         isVerificationDisabled() {
//             // Add implementation here if necessary
//         }
//     },


//     mounted() {
//         console.log('test', this.document);
//         console.log('test', this.service);
//         this.form.selected_documents = this.mapsExcludeDocumentToObjects(this.document);


//     }

// });


import AppForm from '../app-components/Form/AppForm';
Vue.component('service-form', {
    mixins: [AppForm],
    props: {
        // documents: {
        //     type: Array,
        //     required: true
        // },

        oldDocuments: {
            type: Array,
            required: true
        },
        // availableDocuments: {
        //     type: Array,
        //     required: true
        // }
    },

    data: function () {
        return {
            form: {
                category_id: '',
                service_name: '',
                service_name_french: '',
                service_name_spanish: '',
                service_name_swati: '',
                fixed_fare: '',
                base_fare: '',
                visit_fare: '',
                price_per_hour: '',
                price_per_km: '',
                price_per_min: '',
                user_cancellation_charge: '',
                user_cancellation_time: '',
                admin_commission: '',
                surge_price: '',
                start_time: '',
                end_time: '',
                surge_type: '',
                surge_value: '',
                amount_type: false,
                night_surcharge: '',
                night_surcharge_start: '',
                night_surcharge_stop: '',
                night_surchare_rate: '',
                peektime_surcharge: false,
                monday_start_time: '',
                monday_stop_time: '',
                monday_surcharge: '',
                tuesday_start_time: '',
                tuesday_stop_time: '',
                tuesday_surcharge: '',
                wednesday_start_time: '',
                wednesday_stop_time: '',
                wednesday_surcharge: '',
                thursday_start_time: '',
                thursday_stop_time: '',
                thursday_surcharge: '',
                friday_start_time: '',
                friday_stop_time: '',
                friday_surcharge: '',
                saturday_start_time: '',
                saturday_stop_time: '',
                saturday_surcharge: '',
                sunday_start_time: '',
                sunday_stop_time: '',
                sunday_surcharge: '',
                status: '1',
                has_level: '',
                Level_entry: '',
                created_by: '',
                verification_type: '',
                verification_typeotp: '',
                verification_typesignature: '',
                verification_typenone: '',
                verification_typedocument: '',
                otp: '',
                driver_signature: '',
                document_id: '',
                documents: this.oldDocuments.length
                    ? this.oldDocuments.map(d => ({
                        document_id: String(d.document_id),
                        document_need_for: d.document_need_for
                    }))
                    : [{ document_id: '', document_need_for: '' }]
            },
            mediaCollections: ['image'],
            documents: this.documents
        }
    },
    created() {
        console.log('type', this.form.verification_type);
        this.initializeVerificationTypes();
    },
    watch: {
        'form.verification_typenone': function (newVal) {
            if (newVal) {
                // Reset and disable other verification types if "none" is selected
                this.form.verification_typeotp = false;
                this.form.verification_typesignature = false;
                this.form.verification_typedocument = false;
            }
        }
    },
    methods: {
        initializeVerificationTypes() {
            const verificationTypes = this.form.verification_type.split(',');
            this.form.verification_typeotp = verificationTypes.includes("1");
            this.form.verification_typesignature = verificationTypes.includes("2");
            this.form.verification_typedocument = verificationTypes.includes("4");
        },

        addDocument() {
            this.form.documents.push({ document_id: '', document_need_for: '' });
        },

        removeDocument(index) {
            this.form.documents.splice(index, 1);
        },

        handleDocumentChange(index) {
            const selectedDocument = this.form.documents[index]?.document_id;
            if (!selectedDocument) return;

            const selectedId = String(selectedDocument); // Normalize type
            const isDuplicate = this.form.documents.some((doc, i) => {
                return i !== index && String(doc.document_id) === selectedId;
            });

            if (isDuplicate) {
                alert("This document is already selected. Please choose another.");
                this.$set(this.form.documents[index], 'document_id', '');
            }
        }


    }

});
