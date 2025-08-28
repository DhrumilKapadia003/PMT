import AppForm from '../app-components/Form/AppForm';

Vue.component('company-form', {
    mixins: [AppForm],
    props: {
        vendors: Array,
        providers: Object,
        company: Object,
    },
    data: function () {
        return {
            isFormLocalized: false,
            form: {
                vendor_id: this.company?.vendor_id || null,
                provider_id: this.company?.provider_id || this.providers?.id || null,
                address_for_the_business: this.company?.address_for_the_business || '',
                address_line_2: this.company?.address_line_2 || '',
                phone_number: this.company?.phone_number || '',
                vendor_account_manager: this.company?.vendor_account_manager || '',
                email_address: this.company?.email_address || '',
                fax_number: this.company?.fax_number || '',
                state_of_operation: this.company?.state_of_operation || '',
                status: this.company?.status || '1',
            }
        };
    },

    mounted() {
        // Company data loaded
    }

});
