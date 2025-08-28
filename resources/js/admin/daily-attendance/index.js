import './Listing';
import './Form';
import Vue from 'vue';
import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import interactionPlugin from '@fullcalendar/interaction'; // Import interaction plugin

Vue.component('attendance-calendar', {
    data() {
        return {
            events: [],
            calendar: null,
            attendanceDetails: [],
        };
    },
    mounted() {
        // this.fetchEvents();
        this.$nextTick(() => {
            if (!this.calendar) {
                this.initializeCalendar();
            } else {
                this.calendar.refetchEvents();
            }
        });
    },
    methods: {
        handleDateClick(info) {
            // Date clicked
            const selectedDate = info.dateStr;
            window.location.href = `/admin/daily-attendances/drivers?date=${selectedDate}`;
        },

        initializeCalendar() {
            const calendarEl = document.getElementById('attendance-calendar');

            this.calendar = new Calendar(calendarEl, {
                plugins: [dayGridPlugin, interactionPlugin], // Load interaction plugin
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,dayGridWeek,dayGridDay'
                },
                events: (info, successCallback, failureCallback) => {
                    successCallback(this.events);
                },
                eventContent: (arg) => {
                    const dateEvents = this.events.filter(event => {
                        return new Date(event.start).toDateString() === arg.event.start.toDateString();
                    });

                    const currentEventIndex = dateEvents.findIndex(event => {
                        return new Date(event.start).getTime() === arg.event.start.getTime();
                    });

                    let totalHours = 0;
                    let totalHoursText = '';

                    if (currentEventIndex === dateEvents.length - 1) {
                        dateEvents.forEach(event => {
                            if (event.end) {
                                const start = new Date(event.start);
                                const end = new Date(event.end);
                                totalHours += (end - start) / (1000 * 60 * 60);
                            }
                        });
                        totalHoursText = `Total Hours: ${totalHours.toFixed(2)}`;
                    }

                    // return {
                    //     html: `<div class="punch-time">
                    //             <div><b>In: ${arg.event.start.toLocaleTimeString()}</b></div>
                    //             <div><b>Out: ${arg.event.end ? arg.event.end.toLocaleTimeString() : 'N/A'}</b></div>
                    //             <div class="total_hours">${totalHoursText}</div> 
                    //         </div>`
                    // };
                },
                // Directly define the dateClick callback
                dateClick: (info) => {
                    // this.handleDateClick(info);
                    const selectedDate = new Date(info.dateStr);
                    const today = new Date();
                    selectedDate.setHours(0, 0, 0, 0);
                    today.setHours(0, 0, 0, 0);

                    if (selectedDate <= today) {
                        this.handleDateClick(info);
                    } else {
                        // Future dates are disabled for clicking
                    }
                },
                datesSet: (info) => {
                    this.handleHeaderButtons(info);
                    this.disableFutureDates(info);
                },
                dayCellDidMount: (cellInfo) => {
                    const cellDate = new Date(cellInfo.date);
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);

                    if (cellDate > today) {
                        cellInfo.el.classList.add('fc-disabled-date'); // Add custom class
                    }
                }
            });

            this.calendar.render();
        },

        handleHeaderButtons(info) {
            const calendarEl = document.getElementById('attendance-calendar');
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            const currentViewStart = new Date(info.start);
            const nextButton = calendarEl.querySelector('.fc-next-button');
            if (
                currentViewStart.getMonth() >= today.getMonth() &&
                currentViewStart.getFullYear() >= today.getFullYear()
            ) {
                nextButton.disabled = true;
                nextButton.classList.add('fc-disabled');
            } else {
                nextButton.disabled = false;
                nextButton.classList.remove('fc-disabled');
            }
        },
        disableFutureDates(info) {
            const calendarEl = document.getElementById('attendance-calendar');
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            const cells = calendarEl.querySelectorAll('.fc-day');
            cells.forEach(cell => {
                const cellDate = new Date(cell.getAttribute('data-date'));
                const cellDateOnly = new Date(cellDate.getFullYear(), cellDate.getMonth(), cellDate.getDate());

                if (cellDateOnly > today) {
                    cell.classList.add('fc-disabled-date');
                } else {
                    cell.classList.remove('fc-disabled-date');
                }
            });
        },
        fetchEvents() {
            axios.get('/admin/daily-attendances/events')
                .then(response => {
                    this.events = response.data;
                    if (!this.calendar) {
                        this.initializeCalendar();
                    } else {
                        this.calendar.refetchEvents();
                    }
                })
                .catch(error => {
                    // Error fetching events
                });
        }
    },

    template: `
        <div>
            <div id="attendance-calendar"></div>
            <div v-if="attendanceDetails.length" class="attendance-details">
                <h1>List</h1>
            </div>
        </div>
    `
});
