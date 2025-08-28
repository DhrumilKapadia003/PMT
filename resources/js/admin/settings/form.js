import AppForm from '../app-components/Form/AppForm';

Vue.component('system-configuration-form', {
    mixins: [AppForm],
    props: ['saved_settings'],
    data: function () {
        return {
            form: {
                admin_commission: this.saved_settings.admin_commission ?? '',
                vendor_commission: this.saved_settings.vendor_commission ?? '',
                provider_commission: this.saved_settings.provider_commission ?? '',
                free_lancer_commission: this.saved_settings.free_lancer_commission ?? '',
                contact_number: this.saved_settings.contact_number ?? '',
                email: this.saved_settings.email ?? '',
            }
        }
    },
    mounted() {
        // Component mounted, no additional initialization needed
    },
    methods: {
        onSubmit() {
            this.$validator.validateAll().then(isValid => {
                if (!isValid) {
                    this.$notify({
                        group: 'admin',
                        type: 'error',
                        title: 'Validation Error!',
                        text: 'Please correct the errors before submitting.',
                        duration: 5000
                    });
                    return;
                }

                this.submiting = true;
                axios.post(this.action, this.form)
                    .then(response => {
                        console.log("response => ", response);

                        if (response.status === 200) {
                            this.$notify({
                                group: 'admin',
                                type: 'success',
                                title: 'Success!',
                                text: response.data.message || 'Settings updated successfully!',
                                duration: 3000
                            });
                            this.$emit('reload');
                        }
                    })
                    .catch(error => {
                        if (error.response) {
                            this.$notify({
                                group: 'admin',
                                type: 'error',
                                title: 'Error!',
                                text: error.response.data?.message || 'An error occurred while saving settings.',
                                duration: 5000
                            });
                        }
                    })
                    .finally(() => {
                        this.submiting = false;
                    });
            });
        }
    }
});
