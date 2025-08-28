import AppForm from "../app-components/Form/AppForm";
import Multiselect from "vue-multiselect";
import "vue-multiselect/dist/vue-multiselect.min.css";

Vue.component("inspection-form-form", {
    mixins: [AppForm],
    components: {
        Multiselect,
    },
    props: {
        data: {
            type: Object,
            default: () => ({}) 
        }
    },
    data: function () {
        return {
            form: {
                service_id: [],
                questions: "",
                questions_type: "",
                type: "",
                status: 1,
                status_type: "",
                option_question: "",
                checkbox_question: [],
                is_critical: "0", 
            },
            selectedCheckboxes: Array.isArray(this.data.checkbox_critical) 
            ? [...this.data.checkbox_critical] 
            : (typeof this.data.checkbox_critical === "string" 
                ? this.data.checkbox_critical.split(",").map(num => parseInt(num, 10)) 
                : []),
            showCriticalError: false,
        };
    },

    methods: {

        addQuestion() {
            this.form.checkbox_question.push("");
            this.selectedCheckboxes.push(false);
            console.log("selectcheckbox =>",this.selectedCheckboxes);
        },
        removeQuestion(index) {
            this.form.checkbox_question.splice(index, 1);
            this.selectedCheckboxes.splice(index, 1);
            this.validateCriticalSelection();
        },

        validateCriticalSelection() {
            if (this.form.is_critical == "1") {
                this.showCriticalError = !this.selectedCheckboxes.includes(1);
            } else {
                this.showCriticalError = false;
            }
        },
        onSubmit() {
            this.validateCriticalSelection(); 
            if (this.showCriticalError) {
                return; 
            }
            const serviceIds = Array.isArray(this.form.service_id)
                ? this.form.service_id.map(service => service.id)
                : [];

            const checkboxCritical = this.selectedCheckboxes.map(selected => (selected ? 1 : 0));
            this.form.service_id = serviceIds;

            // this.form.checkbox_question = this.form.checkbox_question.join(',');
            console.log("kai bi lakhi de",this.form.checkbox_question),

            axios.post(this.action, {
                ...this.form,
                checkbox_critical: checkboxCritical, 
            })
                .then((response) => {
                    if (response.data.redirect) {
                        window.location.href = response.data.redirect;
                    }
                })
                .catch((error) => {
                    console.error(error);
                });
        },

    },

    mounted() {
        if (Array.isArray(this.form.service_id)) {
            this.form.service_id = this.form.service_id.map(service => 
                typeof service === "object" ? service : { id: service, service_name: "" }
            );
        }

        if (typeof this.form.checkbox_question === 'string') {
            this.form.checkbox_question = this.form.checkbox_question.split(',');
        }

        if (this.data.checkbox_critical) {
            let existingValues = Array.isArray(this.data.checkbox_critical)
                ? [...this.data.checkbox_critical]
                : (typeof this.data.checkbox_critical === "string"
                    ? this.data.checkbox_critical.split(",").map(num => parseInt(num, 10))
                    : []);
    
            this.selectedCheckboxes = this.form.checkbox_question.map((_, i) =>
                existingValues[i] !== undefined ? existingValues[i] : 0
            );
            this.selectedCheckboxes.forEach((value, index) => {
                this.$set(this.selectedCheckboxes, index, value);
            });
        } else {
            this.selectedCheckboxes = this.form.checkbox_question.map(() => 0);
        }
    },
    watch: {
        selectedCheckboxes() {
            this.validateCriticalSelection(); 
        },
        "form.is_critical"(newVal) {
            if (newVal === "0") {
                this.showCriticalError = false; 
            } else {
                this.validateCriticalSelection();
            }
        }
    }
});
