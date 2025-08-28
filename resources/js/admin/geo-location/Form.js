import AppForm from '../app-components/Form/AppForm';

Vue.component('geo-location-form', {
    mixins: [AppForm],
    props: {
        initialData: {
            type: Object,
            default: () => ({}),
        },
        geo_location: Object,
    },
    data() {
        return {
            form: {
                provider_id: this.initialData.provider_id || "",
                status: this.geo_location?.status || '1',
                address: this.geo_location?.address || this.initialData.address || null,
                buliding_name: this.initialData.buliding_name || "",
                city: this.initialData.city || "",
                state: this.initialData.state || "",
                country: this.initialData.country || "",
                postal_code: this.initialData.postal_code || "",
                geo_fence: this.geo_location?.geo_fence || "",
                location_name: this.geo_location?.location_name || "",
                latitude: this.geo_location?.latitude || "",
                longitude: this.geo_location?.longitude || "",
            },
            map: null,
            autocomplete: null,
            marker: null,
        };
    },

    watch: {
        "form.address": function (newAddress) {
            if (!newAddress) {
                this.form.latitude = "";
                this.form.longitude = "";
            } else {
                this.geocodeAddress(newAddress);
            }
        },
        'form.geo_fence'(newRadius) {
            if (this.geoFenceCircle && this.form.latitude && this.form.longitude) {
                this.updateGeoFence();
            }
        }
    },

    methods: {
        // initializeMap() {
        //     const mapElement = document.getElementById("map");
        //     if (mapElement && typeof google !== "undefined") {
        //         this.map = new google.maps.Map(mapElement, {
        //             center: { lat: 41.203323, lng: -77.194527 }, // Default center
        //             zoom: 15,
        //         });

        //         // If the address is set, geocode the address to set the map center
        //         if (this.form.address) {
        //             this.geocodeAddress(this.form.address);
        //         }

        //         this.initAutocomplete();

        //         this.map.addListener("click", (event) => {
        //             this.selectLocation(event.latLng);
        //         });

        //         if (this.form.latitude && this.form.longitude) {
        //             const latLng = { lat: parseFloat(this.form.latitude), lng: parseFloat(this.form.longitude) };
        //             this.map.setCenter(latLng);
        //             this.map.setZoom(15);

        //             // Place marker
        //             this.marker = new google.maps.Marker({
        //                 position: latLng,
        //                 map: this.map,
        //             });

        //             // Draw geofence circle
        //             this.drawGeoFence(latLng);
        //         }
        //     } else {
        //         console.error(
        //             "Map element not found or Google Maps API not loaded."
        //         );
        //     }
        // },
        initializeMap() {
            const mapElement = document.getElementById("map");
            if (mapElement && typeof google !== "undefined") {
                let latLng = { lat: 38.895, lng: -77.0366 }; // Default location

                // If latitude and longitude exist, use them
                if (this.form.latitude && this.form.longitude) {
                    latLng = { lat: parseFloat(this.form.latitude), lng: parseFloat(this.form.longitude) };
                }

                this.map = new google.maps.Map(mapElement, {
                    center: latLng,
                    zoom: 15,
                });

                // Place the marker
                this.marker = new google.maps.Marker({
                    position: latLng,
                    map: this.map,
                });

                // Draw the geo-fence
                this.drawGeoFence(latLng);

                // Initialize autocomplete
                this.initAutocomplete();

                // Listen for map clicks
                this.map.addListener("click", (event) => {
                    this.selectLocation(event.latLng);
                });
            } else {
                console.error("Map element not found or Google Maps API not loaded.");
            }
        },


        initAutocomplete() {
            const addressInput = document.getElementById("address");
            if (addressInput && typeof google !== "undefined") {
                this.autocomplete = new google.maps.places.Autocomplete(
                    addressInput
                );
                this.autocomplete.setFields([
                    "address_components",
                    "geometry",
                    "formatted_address",
                ]);

                this.autocomplete.addListener("place_changed", () => {
                    const place = this.autocomplete.getPlace();
                    if (!place.geometry) {
                        alert("No details available for this location.");
                        return;
                    }

                    // Update the map
                    this.map.setCenter(place.geometry.location);
                    this.map.setZoom(15);

                    // Add or update the marker
                    if (this.marker) {
                        this.marker.setMap(null);
                    }
                    this.marker = new google.maps.Marker({
                        position: place.geometry.location,
                        map: this.map,
                    });

                    // Update form fields
                    this.updateFormFields(place);
                });
            } else {
                console.error(
                    "Address input not found or Google Maps API not loaded."
                );
            }
        },

        // updateFormFields(place) {
        //     const addressComponents = place.address_components || [];
        //     const getAddressComponent = (type) =>
        //         addressComponents.find((component) =>
        //             component.types.includes(type)
        //         )?.long_name || "";

        //     this.form.address = place.formatted_address || "";
        //     this.form.city =
        //         getAddressComponent("locality") ||
        //         getAddressComponent("administrative_area_level_2");
        //     this.form.state = getAddressComponent(
        //         "administrative_area_level_1"
        //     );
        //     this.form.country = getAddressComponent("country");
        //     this.form.postal_code = getAddressComponent("postal_code");
        //     console.log("place.geometry => ",place.geometry);
        //     if (place.geometry) {
        //         this.form.latitude = place.geometry.location.lat();
        //         this.form.longitude = place.geometry.location.lng();
        //         // Center the map and place a marker
        //         this.map.setCenter(place.geometry.location);
        //         this.map.setZoom(15);

        //         if (this.marker) {
        //             this.marker.setMap(null);
        //         }

        //         this.marker = new google.maps.Marker({
        //             position: place.geometry.location,
        //             map: this.map,
        //         });

        //         // Draw geo-fence after updating latitude & longitude
        //         this.drawGeoFence(place.geometry.location);
        //     }
        // },

        updateFormFields(place) {
            const addressComponents = place.address_components || [];
            const getAddressComponent = (type) =>
                addressComponents.find((component) => component.types.includes(type))?.long_name || "";

            this.form.address = place.formatted_address || "";
            this.form.city = getAddressComponent("locality") || getAddressComponent("administrative_area_level_2");
            this.form.state = getAddressComponent("administrative_area_level_1");
            this.form.country = getAddressComponent("country");
            this.form.postal_code = getAddressComponent("postal_code");

            if (place.geometry) {
                const latLng = place.geometry.location;
                this.form.latitude = latLng.lat();
                this.form.longitude = latLng.lng();

                // Center map and place a marker
                this.map.setCenter(latLng);
                this.map.setZoom(15);

                if (this.marker) {
                    this.marker.setMap(null);
                }

                this.marker = new google.maps.Marker({
                    position: latLng,
                    map: this.map,
                });

                // Draw geo-fence at the same location
                this.drawGeoFence(latLng);
            }
        },

        geocodeAddress(address) {
            const geocoder = new google.maps.Geocoder();

            geocoder.geocode({ address }, (results, status) => {
                if (status === "OK" && results[0]) {
                    const location = results[0].geometry.location;

                    // Center the map on the geocoded location
                    this.map.setCenter(location);
                    this.map.setZoom(15);

                    // Add or update the marker
                    if (this.marker) {
                        this.marker.setMap(null);
                    }
                    this.marker = new google.maps.Marker({
                        position: location,
                        map: this.map,
                    });
                } else {
                    console.error(
                        `Geocode was not successful for the following reason: ${status}`
                    );
                }
            });
        },

        selectLocation(latLng) {
            if (this.marker) {
                this.marker.setMap(null);
            }

            // Place a marker on the clicked location
            this.marker = new google.maps.Marker({
                position: latLng,
                map: this.map,
            });

            this.form.latitude = latLng.lat();
            this.form.longitude = latLng.lng();

            // Reverse Geocode to get the address
            this.getAddressFromLatLng(latLng);
            this.drawGeoFence(latLng);
        },

        getAddressFromLatLng(latLng) {
            const geocoder = new google.maps.Geocoder();
            geocoder.geocode({ location: latLng }, (results, status) => {
                if (status === "OK" && results[0]) {
                    this.form.address = results[0].formatted_address;
                } else {
                    console.error("Geocoder failed due to: " + status);
                }
            });
        },

        drawGeoFence(latLng, adjustZoom = true) {
            // Remove existing circle if any
            if (this.geoFenceCircle) {
                this.geoFenceCircle.setMap(null);
            }

            // Ensure geo_fence is a valid number (default to 1000 meters if not set)
            const radius = this.form.geo_fence ? parseFloat(this.form.geo_fence) : 0;

            // Create a new circle
            this.geoFenceCircle = new google.maps.Circle({
                strokeColor: "#FF0000",
                strokeOpacity: 0.8,
                strokeWeight: 2,
                fillColor: "#FF0000",
                fillOpacity: 0.35,
                map: this.map,
                center: latLng,
                radius: radius, // Set radius dynamically
            });

            // if (adjustZoom) {
            //     this.map.fitBounds(this.geoFenceCircle.getBounds());
            // }
            if (adjustZoom) {
                this.map.setZoom(15); // Adjust zoom level
            }
        },

        updateGeoFence() {
            if (this.geoFenceCircle && this.form.geo_fence) {
                this.geoFenceCircle.setRadius(parseFloat(this.form.geo_fence)); // Update radius dynamically
            }
        },
    },

    mounted() {
        this.initializeMap();
    }

});
