import AppForm from '../app-components/Form/AppForm';

Vue.component('pluggable-job-form', {
    mixins: [AppForm],

    props: ['customers', 'data'],

    data() {
        return {
            form: {
                customer_id: null,
                pickup_address: '',
                pickup_lat: '',
                pickup_lon: '',
                drop_address: '',
                drop_lat: '',
                drop_lon: '',
                notes: '',
                customer_address_checked: false
            },
            map: null,
            directionsService: null,
            directionsRenderer: null,
            pickupMarker: null,
            dropMarker: null,
            userLocationMarker: null,
        };
    },

    computed: {
        isCheckboxDisabled() {
            return !this.form.customer_id;
        }
    },

    mounted() {
        this.form.customer_id = this.getCustomerObject(this.data?.customer_id);

        if (this.data) {
            this.form.pickup_address = this.data.pickup_address || '';
            this.form.pickup_lat = this.data.pickup_lat || '';
            this.form.pickup_lon = this.data.pickup_lon || '';
            this.form.drop_address = this.data.drop_address || '';
            this.form.drop_lat = this.data.drop_lat || '';
            this.form.drop_lon = this.data.drop_lon || '';
            this.form.notes = this.data.notes || '';
        }

        this.initializeMap();
        this.initializeAutocomplete();
        this.displayUserLocation();

        setTimeout(() => {
            this.updateMap();
        }, 500);

        this.$refs.pickupAddress.addEventListener('keydown', this.preventEnterSubmit);
        this.$refs.dropAddress.addEventListener('keydown', this.preventEnterSubmit);
    },

    watch: {
        'form.customer_address_checked'(checked) {
            if (!checked) return;

            const customer = typeof this.form.customer_id === 'object'
                ? this.form.customer_id
                : this.getCustomerObject(this.form.customer_id);

            if (customer && customer.address_name) {
                const fallbackAddress = customer.address_name;
                this.form.pickup_address = fallbackAddress;

                // Use Google's Geocoder
                const geocoder = new google.maps.Geocoder();
                geocoder.geocode({ address: fallbackAddress }, (results, status) => {
                    if (status === "OK" && results[0]) {
                        const location = results[0].geometry.location;

                        this.form.pickup_lat = location.lat();
                        this.form.pickup_lon = location.lng();

                        console.log("Geocoded:", this.form.pickup_lat, this.form.pickup_lon);
                        this.updateMap();
                    } else {
                        console.warn("Geocoding failed:", status);
                    }
                });
            }
        }

    },

    methods: {

        preventEnterSubmit(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
            }
        },

        beforeDestroy() {
            this.$refs.pickupAddress.removeEventListener('keydown', this.preventEnterSubmit);
            this.$refs.dropAddress.removeEventListener('keydown', this.preventEnterSubmit);
        },

        getCustomerObject(id) {
            console.log("customers", this.customers)
            return this.customers.find(c => String(c.id) === String(id)) || null;
        },

        getFullNameLabel(customer) {
            if (!customer || typeof customer !== 'object') return '';
            return customer.name || `${customer.first_name} ${customer.last_name}`;
        },

        getFirstNameLabel(customer) {
            if (!customer || typeof customer !== 'object') return '';
            return `${customer.first_name} ${customer.last_name}`;
        },

        initializeMap() {
            this.map = new google.maps.Map(document.getElementById('map'), {
                center: { lat: 20.5937, lng: 78.9629 },
                zoom: 5,
            });

            this.directionsService = new google.maps.DirectionsService();
            this.directionsRenderer = new google.maps.DirectionsRenderer({
                suppressMarkers: true
            });
            this.directionsRenderer.setMap(this.map);
        },

        initializeAutocomplete() {
            const pickupInput = new google.maps.places.Autocomplete(this.$refs.pickupAddress);
            const dropInput = new google.maps.places.Autocomplete(this.$refs.dropAddress);

            pickupInput.addListener("place_changed", () => {
                const place = pickupInput.getPlace();
                this.form.pickup_address = place.formatted_address;
                this.form.pickup_lat = place.geometry.location.lat();
                this.form.pickup_lon = place.geometry.location.lng();
                this.updateMap();
            });

            dropInput.addListener("place_changed", () => {
                const place = dropInput.getPlace();
                this.form.drop_address = place.formatted_address;
                this.form.drop_lat = place.geometry.location.lat();
                this.form.drop_lon = place.geometry.location.lng();
                this.updateMap();
            });
        },

        updateMap() {
            const { pickup_lat, pickup_lon, drop_lat, drop_lon } = this.form;

            if (!pickup_lat || !pickup_lon || !drop_lat || !drop_lon) return;

            const origin = new google.maps.LatLng(pickup_lat, pickup_lon);
            const destination = new google.maps.LatLng(drop_lat, drop_lon);

            if (this.pickupMarker) this.pickupMarker.setMap(null);
            if (this.dropMarker) this.dropMarker.setMap(null);

            this.pickupMarker = new google.maps.Marker({
                position: origin,
                map: this.map,
                label: 'A',
                title: 'Pickup Location',
            });

            this.dropMarker = new google.maps.Marker({
                position: destination,
                map: this.map,
                label: 'B',
                title: 'Drop Location',
            });

            this.directionsService.route(
                {
                    origin,
                    destination,
                    travelMode: google.maps.TravelMode.DRIVING,
                    unitSystem: google.maps.UnitSystem.IMPERIAL
                },
                (res, status) => {
                    if (status === "OK") {
                        this.directionsRenderer.setDirections(res);
                        const route = res.routes[0].legs[0];

                        this.routeInfo = {
                            distance: route.distance.text,
                            duration: route.duration.text
                        };

                        const infoContent = `<div style="padding: 4px 10px; background: #0d47a1; color: #fff; font-weight: bold; border-radius: 4px;">
                        Total: ${this.routeInfo.distance.replace('mi', 'MI')} | ${this.routeInfo.duration}
                        </div>`;

                        const infoWindow = new google.maps.InfoWindow({
                            content: infoContent,
                            disableAutoPan: true
                        });

                        google.maps.event.addListener(infoWindow, 'domready', () => {
                            const iw = document.querySelector('.gm-style-iw');
                            if (iw) {
                                const closeBtn = iw.nextElementSibling;
                                if (closeBtn) closeBtn.style.display = 'none';
                            }
                        });

                        infoWindow.open(this.map, this.dropMarker);
                    } else {
                        console.warn("Directions request failed:", status);
                    }
                }
            );
        },

        displayUserLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    position => {
                        const userPos = {
                            lat: position.coords.latitude,
                            lng: position.coords.longitude
                        };

                        // Remove previous if any
                        if (this.userLocationMarker) {
                            this.userLocationMarker.setMap(null);
                        }

                        // Add user location marker (blue)
                        this.userLocationMarker = new google.maps.Marker({
                            position: userPos,
                            map: this.map,
                            title: "Your Location",
                            icon: 'http://maps.google.com/mapfiles/ms/icons/blue-dot.png'
                        });

                        // 👇 Center and zoom to user location on page load
                        this.map.setCenter(userPos);
                        this.map.setZoom(14);
                    },
                    error => {
                        console.warn("Geolocation failed or denied:", error.message);
                    }
                );
            } else {
                console.warn("Geolocation not supported.");
            }
        }




    }
});
