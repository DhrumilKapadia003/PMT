import AppForm from "../app-components/Form/AppForm";
import Multiselect from "vue-multiselect";
import "vue-multiselect/dist/vue-multiselect.min.css";

Vue.component("profile-setting-form", {
    mixins: [AppForm],
    components: {
        Multiselect,
    },
    props: {
        initialData: {
            type: Object,
            default: () => ({}), // Ensure it's always an object
        },
        userId: {
            type: Number, // Ensure userId is a Number
            required: true,
        },

        user: {
            type: Object,
            default: () => ({}),
        },
    },
    data: function () {
        // Ensure initialData is always an object (in case it is passed as an array)
        const initialData = Array.isArray(this.initialData) ? {} : this.initialData;

        return {
            form: {
                provider_id: initialData.provider_id || "",
                provider_name: initialData.provider_name || this.user.first_name,
                primary_phone_number: initialData.primary_phone_number ||  this.user.phone_number,
                secondary_phone_number: initialData.secondary_phone_number || "",
                primary_voice_number: initialData.primary_voice_number || "",
                secondary_voice_number: initialData.secondary_voice_number || "",
                primary_email_address: initialData.primary_email_address || this.user.email,
                secondary_email_address: initialData.secondary_email_address || "",
                fax_number: initialData.fax_number || "",
                medicaid_id: initialData.medicaid_id || "",
                tax_id: initialData.tax_id || "",
                npi_number: initialData.npi_number || "",
                description: initialData.description || "",
                logo: initialData.logo || "",
                payment_method: initialData.payment_method
                    ? initialData.payment_method.split(",")
                    : [], // Ensure payment_method is an array
                currency_format: initialData.currency_format || "",
                tax_rate: initialData.tax_rate || "",
                billing_address: initialData.billing_address || "",
                language: initialData.language || "",
                date_format: initialData.date_format || "",
                time_format: initialData.time_format || "",
                time_zone: initialData.time_zone || "",
                zipcode: initialData.zipcode || "",
                business_type: initialData.business_type
                    ? Array.isArray(initialData.business_type)
                        ? initialData.business_type
                        : initialData.business_type.split(",")
                    : [], // Ensure business_type is an array
            },
            mediaCollections: ['avatar'],
            paymentOptions: ["Credit Card", "Debit Card", "UPI", "Net Banking"],
        };
    },
    methods: {
        updatePaymentMethod(value) {
            this.form.payment_method = value.join(","); // Ensure payment_method is a string
        },
    },

    mounted(){
        console.log("user:",this.user)
    }
});
