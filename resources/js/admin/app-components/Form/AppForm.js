import { BaseForm } from 'craftable';

export default {
	mixins: [BaseForm],
	data() {
        return {
            formSubmitting: false,
        };
    },
    methods: {
        safeSubmit() {
            if (this.formSubmitting) return; // Prevent multiple clicks
            this.formSubmitting = true; // Disable button immediately

            this.$nextTick(() => {
                document.querySelector('form').submit(); // Standard form submission
            });
        }
    }
};