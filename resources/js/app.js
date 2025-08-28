import './bootstrap';
import Vue from 'vue';
import moment from 'moment-timezone';

// Make global settings available in Vue
Vue.prototype.$appSettings = window.AppSettings;

new Vue({
    el: '#app',
    data: {
        filters: {
            date_start: '',
            date_end: '',
            vendor: '',
            driver: '',
            status: '',
            service_type: ''
        },
        vendors: [],
        drivers: [],
        jobs: [],
    },
    computed: {
        filteredJobs() {
            return this.jobs.filter(job => {
                return (
                    (this.filters.date_start ? this.formatDate(job.created_at) >= this.filters.date_start : true) &&
                    (this.filters.date_end ? this.formatDate(job.created_at) <= this.filters.date_end : true) &&
                    (this.filters.vendor ? job.vendor_id === this.filters.vendor : true) &&
                    (this.filters.driver ? job.driver_id === this.filters.driver : true) &&
                    (this.filters.status ? job.status === this.filters.status : true) &&
                    (this.filters.service_type ? job.service_type === this.filters.service_type : true)
                );
            });
        }
    },
    methods: {
        fetchData() {
            axios.get('/api/reports', { params: this.filters })
                .then(response => {
                    this.jobs = response.data.jobs;
                    this.vendors = response.data.vendors;
                    this.drivers = response.data.drivers;
                });
        },
        formatDate(date) {
            if (!date) return "";
            const timeZone = this.$appSettings.time_zone || 'UTC';
            const dateFormat = this.$appSettings.date_format || 'YYYY-MM-DD';
            const timeFormat = this.$appSettings.time_format || 'HH:mm:ss';
            return moment(date).tz(timeZone).format(`${dateFormat} ${timeFormat}`);
        },
        exportToCSV() {
            const csvContent = this.convertToCSV(this.filteredJobs);
            const blob = new Blob([csvContent], { type: 'text/csv' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'report.csv';
            link.click();
        },
        convertToCSV(data) {
            if (!data.length) return "";
            const headers = Object.keys(data[0]);
            const rows = data.map(row => headers.map(header => row[header]).join(','));
            return [headers.join(','), ...rows].join('\n');
        }
    },
    mounted() {
        this.fetchData();
    }
});
