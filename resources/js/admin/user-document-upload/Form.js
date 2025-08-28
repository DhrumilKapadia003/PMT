import AppForm from '../app-components/Form/AppForm';

Vue.component('user-document-upload-form', {
    mixins: [AppForm],
    props: {
        userRole: String,
        userId: Number,
        isEditMode: {
            type: Boolean,
            default: false
        }
    },
    data: function () {
        return {
            form: {
                document_name: '',
                role: this.userRole,
                admin_id: this.userId,
            },
            isFormLocalized: false,
            mediaCollections: ['image'],
        };
    },
    mounted() {
        if (this.isEditMode) {
            this.openModal();
        }
    },
    methods: {
        openModal() {
            let modal = $('#addDocumentModal');

            // Open modal
            modal.modal('show');

            // Detect when modal is closed (including clicking outside)
            modal.off('hidden.bs.modal').on('hidden.bs.modal', () => {
                window.location.href = profileSettingsCreateRoute;
            });
        },
        closeModal() {
            $('#addDocumentModal').modal('hide');
        }
    }
});
