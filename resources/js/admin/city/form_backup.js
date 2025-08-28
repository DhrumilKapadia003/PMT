import AppForm from '../app-components/Form/AppForm';

Vue.component('city-form', {
    mixins: [AppForm],
    data() {
        return {
            form: {
                name: '',
                created_by: ''
            },
            map: null,
            geocoder: null,
            cityCoordinates: null,
            cityBoundaryLayer: null,
            cityMarker: null,
            userLocation: { lat: null, lng: null } // Store user location
        };
    },
    methods: {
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
            const response = await fetch(`https://maps.googleapis.com/maps/api/boundaries/${cityName}.geojson`);
            if (response.ok) {
                return response.json();
            } else {
                throw new Error('Failed to fetch city boundary');
            }
        },
        async geocodeCity() {
            if (this.geocoder && this.form.name) {
                this.geocoder.geocode({ address: this.form.name }, async (results, status) => {
                    if (status === 'OK' && results[0]) {
                        this.cityCoordinates = results[0].geometry.location;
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
                            // alert('Failed to load city boundary');
                        }
                    } else {
                        // alert('City not found');
                    }
                });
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
        // getUserLocation() {
        //     if (navigator.geolocation) {
        //         navigator.geolocation.getCurrentPosition((position) => {
        //             this.userLocation.lat = position.coords.latitude;
        //             this.userLocation.lng = position.coords.longitude;

        //             // User location loaded

        //             this.map.setCenter(this.userLocation); // Center the map on user's location
        //             this.map.setZoom(7.5); // Adjust zoom level as needed


        //             console.log('Marker added at:', this.userLocation); // Confirm marker placement
        //         }, (error) => {
        //             console.error('Error getting location:', error);
        //             // Handle error (e.g., show alert)
        //         });
        //     } else {
        //         console.error('Geolocation is not supported by this browser.');
        //         // Handle unsupported case (e.g., show alert)
        //     }
        // }
        getUserLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition((position) => {
                    this.userLocation.lat = position.coords.latitude;
                    this.userLocation.lng = position.coords.longitude;

                    // User location loaded

                    // Reverse geocode the user location to get country name
                    this.geocoder.geocode({ location: this.userLocation }, (results, status) => {
                        if (status === 'OK' && results[0]) {
                            let country = '';
                            for (let i = 0; i < results.length; i++) {
                                const addressComponents = results[i].address_components;
                                const countryComponent = addressComponents.find(component => component.types.includes("country"));
                                if (countryComponent) {
                                    country = countryComponent.long_name; // Get the country name
                                    break;
                                }
                            }

                            // User country loaded

                            this.map.setCenter(this.userLocation);
                            this.map.setZoom(5);
                        } else {
                            // Geocode was not successful
                        }
                    });
                }, (error) => {
                    // Error getting location
                    // Handle error (e.g., show alert)
                });
            } else {
                // Geolocation is not supported by this browser
                // Handle unsupported case (e.g., show alert)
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
        this.getUserLocation(); // Call to get user's location on mount
    }
});
