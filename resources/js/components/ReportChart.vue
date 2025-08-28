<template>
    <div>
      <canvas id="reportChart"></canvas>
      <button @click="downloadReport">Download CSV</button>
    </div>
  </template>

  <script>
  import Chart from 'chart.js/auto';
  import axios from 'axios';

  export default {
    data() {
      return {
        chart: null,
      };
    },
    mounted() {
      this.fetchData();
    },
    methods: {
      async fetchData() {
        try {
          const response = await axios.get('/reports/data');
          const data = response.data;

          const labels = data.map(job => job.job_name);
          const values = data.map(job => job.status === 'completed' ? 1 : 0);

          this.chart = new Chart(document.getElementById('reportChart'), {
            type: 'bar',
            data: {
              labels,
              datasets: [{
                label: 'Completed Jobs',
                data: values,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
              }]
            }
          });
        } catch (error) {
          console.error('Error fetching data:', error);
        }
      },
      downloadReport() {
        window.location.href = '/reports/export';
      }
    }
  };
  </script>
