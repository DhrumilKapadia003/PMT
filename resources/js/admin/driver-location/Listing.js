import AppListing from '../app-components/Listing/AppListing';

Vue.component('driver-location-listing', {
    props: ['data', 'map_drivers'],
    mixins: [AppListing],
    data() {
        return {
            search: "",
            filters: { search: "", job_status: null },
            selectedJobStatusLabel: "All",
            jobStatusOptions: {
                1: "Pending", 2: "In Progress", 3: "Accepted", 4: "Active",
                5: "Arriving", 6: "Arrived", 7: "Canceled", 8: "Completed",
                9: "Upcoming", 10: "New Ride Requested", 11: "Scheduled",
                12: "On Hold", 13: "Rejected"
            },
            mapInstance: null,
            localMapDrivers: [],
            driverMarkerMap: {},
            infoWindow: null,
            activeMarkerId: null,
            geocoder: null,
            /** 🔹 NEW: remember the last address we got per driver */
            addressCache: {},                              // { id: {lat,lng,address} }
        };
    },

    mounted() {
        this.localMapDrivers = [...this.map_drivers];
        if (typeof google === 'undefined') {
            const s = document.createElement('script');
            s.src =
                'https://maps.googleapis.com/maps/api/js?key=AIzaSyBtc9rWeVXZWZ7H0Iaf30hGWM59D5otv2w&libraries=places';
            s.onload = () => this.initMap();
            document.head.appendChild(s);
        } else {
            this.initMap();
        }
        this.intervalId = setInterval(() => this.getResults(), 2000);
    },
    beforeDestroy() { clearInterval(this.intervalId); },

    methods: {
        initMap() {
            const fb = { lat: 41.203323, lng: -77.194527 };
            const ok = p => this.createMap({ lat: p.coords.latitude, lng: p.coords.longitude }, 12);
            const no = () => this.createMap(fb, 6);
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(ok, no, { enableHighAccuracy: true, timeout: 5e3 });
            } else { this.createMap(fb, 6); }
        },

        createMap(center, zoom) {
            this.mapInstance = new google.maps.Map(
                document.getElementById('map'), { center, zoom, minZoom: 3 });
            this.infoWindow = new google.maps.InfoWindow();
            this.geocoder = new google.maps.Geocoder();
            this.addZoomToAllButton(this.mapInstance);
            this.addMarkers();
        },

        buildHtml(driver, address = 'Unknown location') {
            return `
      <div class="map_driver_detail">
        <ul class="list-unstyled mb-0">
          <li><i class="fa fa-address-card"></i> ${driver.first_name} ${driver.middle_name ?? ''} ${driver.last_name}</li>
          <li><i class="fa fa-phone"></i> ${driver.phone_number}</li>
          <li><i class="fa fa-map-marker"></i> ${address}</li>
          <li><i class="fa fa-info"></i> Updated: ${driver.updated_at_local}</li>
        </ul>
      </div>`;
        },

        /** 🔹 NEW: cache + smart callback */
        resolveAddress(driver, lat, lng, cb) {
            const cache = this.addressCache[driver.driver_id];
            if (cache && cache.lat === lat && cache.lng === lng) {
                cb(cache.address); return;
            }
            this.geocoder.geocode({ location: { lat, lng } }, (res, stat) => {
                const address = (stat === 'OK' && res[0]) ? res[0].formatted_address : 'Unknown location';
                this.addressCache[driver.driver_id] = { lat, lng, address };
                cb(address);
            });
        },

        addMarkers() {
            if (!this.mapInstance) return;
            const icons = {
                red: '/images/car-placeholder_busy.png',
                green: '/images/car-placeholder_available.png',
                black: '/images/car-placeholder.png'
            };

            const visible = this.filters.job_status
                ? this.localMapDrivers.filter(d => +d.job_status === this.filters.job_status)
                : this.localMapDrivers;

            /* remove markers that disappeared */
            const idsNow = visible.map(d => d.driver_id);
            Object.keys(this.driverMarkerMap).forEach(id => {
                if (!idsNow.includes(+id)) {
                    this.driverMarkerMap[id].setMap(null);
                    delete this.driverMarkerMap[id];
                    if (this.activeMarkerId === +id) { this.infoWindow.close(); this.activeMarkerId = null; }
                }
            });

            visible.forEach(driver => {
                const lat = +driver.latitude, lng = +driver.longitude;
                if (Number.isNaN(lat) || Number.isNaN(lng)) return;
                const url = icons[driver.driver_status] || icons.black;

                if (this.driverMarkerMap[driver.driver_id]) {
                    /* update */
                    const m = this.driverMarkerMap[driver.driver_id];
                    m.setPosition({ lat, lng });
                    if (m.getIcon().url !== url) {
                        m.setIcon({ url, scaledSize: new google.maps.Size(50, 50) });
                    }
                    if (this.activeMarkerId === driver.driver_id) {
                        this.refreshOpenPopup(); // will use cache
                    }
                } else {
                    /* create */
                    const m = new google.maps.Marker({
                        position: { lat, lng }, map: this.mapInstance,
                        icon: { url, scaledSize: new google.maps.Size(50, 50) },
                        title: `Driver: ${driver.first_name} ${driver.last_name}`
                    });
                    this.driverMarkerMap[driver.driver_id] = m;

                    m.addListener('click', () => {
                        this.activeMarkerId = driver.driver_id;

                        const latestDriver = this.localMapDrivers.find(d => d.driver_id === driver.driver_id);
                        if (!latestDriver) return;

                        // Show loading first
                        this.infoWindow.setContent(`
                            <div class="map_driver_detail">
                            <ul class="list-unstyled mb-0">
                                <li><i class="fa fa-address-card"></i> ${[latestDriver.first_name, latestDriver.middle_name, latestDriver.last_name].filter(Boolean).join(' ')}</li>
                                <li><i class="fa fa-phone"></i> ${latestDriver.phone_number}</li>
                                <li><i class="fa fa-map-marker"></i> <em>Loading address...</em></li>
                                <li><i class="fa fa-info"></i> Updated: ${latestDriver.updated_at_local}</li>
                            </ul>
                            </div>
                        `);
                        this.infoWindow.open(this.mapInstance, m);

                        // Resolve address and update
                        const lat = +latestDriver.latitude;
                        const lng = +latestDriver.longitude;

                        this.resolveAddress(latestDriver, lat, lng, (address) => {
                            if (this.activeMarkerId === latestDriver.driver_id) {
                                const html = this.buildHtml(latestDriver, address);
                                this.infoWindow.setContent(html);
                            }
                        });
                    });

                }
            });
        },

        /** 🔹 NEW: no more instant “Unknown location” writes */
        refreshOpenPopup() {
            if (!this.activeMarkerId || !this.infoWindow.getMap()) return;
            const driver = this.localMapDrivers.find(d => d.driver_id === this.activeMarkerId);
            const marker = this.driverMarkerMap[this.activeMarkerId];
            if (!driver || !marker) return;
            const lat = +driver.latitude, lng = +driver.longitude;

            this.resolveAddress(driver, lat, lng, address => {
                const html = this.buildHtml(driver, address);
                if (this.infoWindow.getContent() !== html) {
                    this.infoWindow.setContent(html);
                    this.infoWindow.open(this.mapInstance, marker);
                }
            });
        },

        /* ---------- rest unchanged ---------- */
        getResults() {
            axios.get(this.url, { params: this.filters })
                .then(r => {
                    this.localMapDrivers = r.data.map_drivers;
                    if (!this.localMapDrivers.length) {
                        this.$notify({ type: 'danger', title: 'No Drivers Found', text: 'No drivers match the selected filters.' });
                    }
                    this.addMarkers();
                    this.$nextTick(this.refreshOpenPopup);
                })
                .catch(err => { /* Error fetching data */ });
        },
        addZoomToAllButton(map) { /* your existing helper code */ },
        refreshPage() { location.reload(); },
        getDriverStatus(id) { const d = this.localMapDrivers.find(x => x.driver_id === id); return d ? d.driver_status : 'black'; },
        filter(t, v) { if (t === 'search') { this.$set(this.filters, 'search', v); } this.getResults(); },
        filterJobStatus(s) { this.filters.job_status = s; this.selectedJobStatusLabel = s ? this.jobStatusOptions[s] : 'All'; this.getResults(); }
    },

    created() { /* Data loaded */ },
    watch: {
        map_drivers: { handler(n) { this.localMapDrivers = Array.isArray(n) ? [...n] : []; }, immediate: true }
    }
});
