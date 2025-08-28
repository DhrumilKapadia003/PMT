import AppForm from '../app-components/Form/AppForm';

Vue.component('city-form', {
    mixins: [AppForm],
    data() {
        return {
            form: {
                name: '',
                created_by: '',
                latitude: '', // Add latitude
                longitude: '' // Add longitude
            },
            map: null,
            formSubmitting: false,
            geocoder: null,
            cityCoordinates: null,
            cityBoundaryLayer: null,
            cityMarker: null,
            userLocation: { lat: null, lng: null } // Store user location
        };
    },
    methods: {
        addMarker(location) {
            if (this.cityMarker) {
                this.cityMarker.setMap(null); // Remove existing marker
            }
            this.cityMarker = new google.maps.Marker({
                position: location,
                map: this.map,
                title: this.form.name || 'City Location'
            });
        },
        initializeMap() {
            const mapElement = document.getElementById('map');
            if (mapElement) {
                this.map = new google.maps.Map(mapElement, {
                    center: { lat: 41.203323, lng: -77.194527 },
                    zoom: 5,
                });

                this.geocoder = new google.maps.Geocoder();
            }
        },
        async fetchCityBoundary(cityName) {
            const response = await fetch(`https://maps.googleapis.com/maps/api/boundaries/${cityName}.geojson`, { mode: 'no-cors' });
            if (response.ok) {
                return response.json();
            } else {
                throw new Error('Failed to fetch city boundary');
            }
        },
        onSubmit() {
            this.$validator.validateAll().then(result => {
                if (!result) {
                    this.$notify({
                        type: 'error',
                        title: 'Error!',
                        text: 'The form contains invalid fields.'
                    });
                    return;
                }

                let data = this.form;
                if (!this.sendEmptyLocales) {
                    data = _.omit(this.form, this.locales.filter(locale => _.isEmpty(this.form[locale])));
                }

                this.formSubmitting = true;

                axios.post(this.action, this.getPostData())
                    .then(response => {
                        this.onSuccess(response.data);
                        this.formSubmitting = false;
                    })
                    .catch(errors => {
                        this.onFail(errors.response.data);
                        this.formSubmitting = false;
                    });
            });
        },
        async geocodeCity() {
            if (this.geocoder && this.form.name) {
                this.geocoder.geocode({ address: this.form.name }, async (results, status) => {
                    if (status === 'OK' && results[0]) {
                        this.cityCoordinates = results[0].geometry.location;
                        this.form.latitude = this.cityCoordinates.lat(); // Set latitude
                        this.form.longitude = this.cityCoordinates.lng(); // Set longitude
                        this.map.setCenter(this.cityCoordinates);
                        this.map.setZoom(12);
                        this.clearMap();
                        this.cityMarker = new google.maps.Marker({
                            position: this.cityCoordinates,
                            map: this.map,
                            title: this.form.name
                        });
                        try {
                            const boundaryData = await this.fetchCityBoundary(this.form.name);
                            this.drawCityBoundary(boundaryData);
                        } catch (error) {
                            // Handle error if boundary data is not found
                        }
                    } else {
                        this.showUserLocation(); // Fallback to showing user location if city not found
                    }
                });
            }
        },
        showUserLocation() {
            if (this.userLocation.lat && this.userLocation.lng) {
                this.map.setCenter(this.userLocation);
                this.map.setZoom(12);
                this.clearMap();
                this.cityMarker = new google.maps.Marker({
                    position: this.userLocation,
                    map: this.map,
                    title: 'Your Current Location'
                });
            } else {
                // User location is not available
            }
        },
        drawCityBoundary(boundaryData) {
            if (boundaryData && boundaryData.features) {
                const geoJsonLayer = new google.maps.Data();
                geoJsonLayer.addGeoJson(boundaryData);
                geoJsonLayer.setStyle({
                    strokeColor: '#FF0000',
                    strokeOpacity: 0.8,
                    strokeWeight: 2,
                    fillColor: '#FF0000',
                    fillOpacity: 0.35
                });
                geoJsonLayer.setMap(this.map);
                this.cityBoundaryLayer = geoJsonLayer;
            }
        },
        clearMap() {
            if (this.cityBoundaryLayer) {
                this.cityBoundaryLayer.setMap(null);
                this.cityBoundaryLayer = null;
            }
            if (this.cityMarker) {
                this.cityMarker.setMap(null);
                this.cityMarker = null;
            }
        },
        getUserLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition((position) => {
                    this.userLocation.lat = position.coords.latitude;
                    this.userLocation.lng = position.coords.longitude;

                    // Optionally log the location
                    // User location loaded

                    this.map.setCenter(this.userLocation);
                    this.map.setZoom(6.5);

                    this.addMarker(this.userLocation);
                }, (error) => {
                    // Error getting location
                });
            } else {
                // Geolocation is not supported by this browser
            }
        }
    },

    watch: {
        'form.name': function (newName) {
            if (newName) {
                this.geocodeCity();
            }
        }
    },
    mounted() {
        this.initializeMap();

        // Autocomplete for city input
        const options = {
            types: ['(cities)'],
            // componentRestrictions: { country: 'us' }, // optional: restrict to specific country
        };

        const input = this.$refs.cityInput;
        const autocomplete = new google.maps.places.Autocomplete(input, options);

        autocomplete.addListener('place_changed', () => {
            const place = autocomplete.getPlace();
            if (place.geometry) {
                this.form.name = place.formatted_address || place.name; // ✅ Save the selected place name
                this.form.latitude = place.geometry.location.lat();
                this.form.longitude = place.geometry.location.lng();
                this.map.setCenter(place.geometry.location);
                this.map.setZoom(12);
                this.clearMap();
                this.addMarker(place.geometry.location);
            }
        });


        // Fallback to user location
        if (this.form.latitude && this.form.longitude) {
            const savedLocation = { lat: parseFloat(this.form.latitude), lng: parseFloat(this.form.longitude) };
            this.map.setCenter(savedLocation);
            this.map.setZoom(15);
            this.addMarker(savedLocation);
        } else {
            this.getUserLocation();
        }
    }
});
