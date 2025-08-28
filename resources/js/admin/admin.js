import './bootstrap';

import 'vue-multiselect/dist/vue-multiselect.min.css';
import flatPickr from 'vue-flatpickr-component';
// import VueQuillEditor from 'vue-quill-editor';
import Notifications from 'vue-notification';
import Multiselect from 'vue-multiselect';
import VeeValidate, { Validator } from 'vee-validate';
import 'flatpickr/dist/flatpickr.css';
import VueCookie from 'vue-cookie';
import { Admin } from 'craftable';
import VModal from 'vue-js-modal';
import Vue from 'vue';
import moment from 'moment-timezone';
import 'daterangepicker/daterangepicker.css';
import 'daterangepicker';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

import './app-components/bootstrap';
import './index';
import 'craftable/dist/ui';

// ✅ Ensure AppSettings is globally available
if (!window.AppSettings) {
    window.AppSettings = {
        date_format: 'YYYY-MM-DD',
        time_format: 'HH:mm:ss',
        time_zone: 'UTC'
    };
}

Vue.prototype.$appSettings = window.AppSettings;
// Vue Global AppSettings loaded

// ✅ Helper Function to Handle Formatting
function formatDateTime(value, formatType) {
    if (!value) return "";

    const timeZone = window.AppSettings?.time_zone || 'UTC';
    const dateFormat = window.AppSettings?.date_format || 'YYYY-MM-DD';
    const timeFormat = window.AppSettings?.time_format || 'hh:mm A';

    let formatString = dateFormat; // Default to date format only

    if (formatType === 'datetime') {
        formatString = `${dateFormat} ${timeFormat}`;
    } else if (formatType === 'time') {
        // Handle time-only values properly
        return moment.utc(`1970-01-01 ${value}`).tz(timeZone).format(timeFormat);
    }

    return moment(value).tz(timeZone).format(formatString);
}


// ✅ Vue Prototype Methods for Global Use
Vue.prototype.$formatDate = (date) => formatDateTime(date, 'date');
Vue.prototype.$formatDateTime = function (date) {
    if (!date) return "";

    const timeZone = this.$appSettings?.time_zone || 'UTC';
    const dateFormat = this.$appSettings?.date_format || 'DD-MM-YYYY';
    const timeFormat = this.$appSettings?.time_format || 'hh:mm A'; // Ensure 12-hour format

    return moment.utc(date).tz(timeZone).format(`${dateFormat} ${timeFormat}`);
};

Vue.prototype.$formatTime = (time) => formatDateTime(time, 'time');

// ✅ Vue Filters for Global Formatting (Usable in Templates)
Vue.filter('formatDate', value => formatDateTime(value, 'date'));
Vue.filter('formatDateTime', value => formatDateTime(value, 'datetime'));
Vue.filter('formatTime', value => formatDateTime(value, 'time'));

// ✅ Register Vue Plugins & Components
Vue.component('multiselect', Multiselect);
Vue.use(VeeValidate, { strict: true });
// Vue.use(VueQuillEditor);
Vue.use(Notifications);
Vue.use(VueCookie);
Vue.use(VModal, { dialog: true, dynamic: true, injectModalsContainer: true });

Vue.component('datetime', flatPickr);
Vue.component('date-picker', flatPickr);

// ✅ Date Range Picker Component
Vue.component('date-range-picker', {
    template: '<input type="text" ref="daterange" class="form-control" placeholder="Select Date Range">',
    props: ['value'],
    watch: {
        value(newVal) {
            if (!newVal) {
                $(this.$refs.daterange).val('');
            }
        }
    },
    mounted() {
        let self = this;
        $(this.$refs.daterange).daterangepicker({
            autoUpdateInput: false,
            alwaysShowCalendars: true,
            container: 'body',
            locale: {
                format: window.AppSettings.date_format,
                separator: ' to ',
                applyLabel: 'Apply',
                cancelLabel: 'Clear',
                fromLabel: 'From',
                toLabel: 'To',
                customRangeLabel: 'Custom Range'
            },
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            }
        });

        $(this.$refs.daterange).on('apply.daterangepicker', function (ev, picker) {
            let range = picker.startDate.format(window.AppSettings.date_format) + ' to ' + picker.endDate.format(window.AppSettings.date_format);
            $(this).val(range);
            self.$emit('input', range);
        });

        $(this.$refs.daterange).on('cancel.daterangepicker', function () {
            $(this).val('');
            self.$emit('input', null);
        });
    }
});

// ✅ Global Mixin for Formatting Dates
Vue.mixin({
    methods: {
        formatDate(date) {
            return this.$formatDate(date);
        },
        formatDateTime(date) {
            return this.$formatDateTime(date);
        },
        formatTime(time) {
            return this.$formatTime(time);
        }
    }
});

// window.Pusher = Pusher;

// window.Echo = new Echo({
//     broadcaster: 'pusher',
//     key: import.meta.env.VITE_PUSHER_APP_KEY,
//     cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'ap2',
//     wsHost: import.meta.env.VITE_PUSHER_HOST ?? '127.0.0.1',
//     wsPort: import.meta.env.VITE_PUSHER_PORT ?? 6001,
//     forceTLS: false,
//     disableStats: true,
//     enabledTransports: ['ws', 'wss'],
// });

// ✅ Initialize Vue with Craftable Admin
new Vue({
    mixins: [Admin],
});
