import AppForm from "../app-components/Form/AppForm";

Vue.component("location-setting-form", {
    mixins: [AppForm],
    props: {
        initialData: {
            type: Object,
            default: () => ({}),
        },
    },

    data() {
        return {
            form: {
                provider_id: this.initialData.provider_id || "",
                address: this.initialData.address || "",
                buliding_name: this.initialData.buliding_name || "",
                city: this.initialData.city || "",
                state: this.initialData.state || "",
                country: this.initialData.country || "",
                postal_code: this.initialData.postal_code || "",
            },
            map: null,
            autocomplete: null,
            marker: null,
        };
    },

    watch: {
        "form.address": function (newAddress) {
            if (newAddress) {
                this.geocodeAddress(newAddress);
            }
        },
    },

    methods: {
        initializeMap() {
            const mapElement = document.getElementById("map");
            if (mapElement && typeof google !== "undefined") {
                this.map = new google.maps.Map(mapElement, {
                    center: { lat: 41.203323, lng: -77.194527 }, // Default center
                    zoom: 5,
                });

                // If the address is set, geocode the address to set the map center
                if (this.form.address) {
                    this.geocodeAddress(this.form.address);
                }

                this.initAutocomplete();
            } else {
                // Map element not found or Google Maps API not loaded
            }
        },

        initAutocomplete() {
            const addressInput = document.getElementById("address");
            if (addressInput && typeof google !== "undefined") {
                this.autocomplete = new google.maps.places.Autocomplete(addressInput);
                this.autocomplete.setFields(["address_components", "geometry", "formatted_address"]);

                google.maps.event.addListener(this.autocomplete, "place_changed", () => {
                    document.querySelector(".pac-container").style.zIndex = "99999"; // Ensure dropdown is above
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
                // Address input not found or Google Maps API not loaded
            }
        },


        updateFormFields(place) {
            const addressComponents = place.address_components || [];
            const getAddressComponent = (type) =>
                addressComponents.find((component) =>
                    component.types.includes(type)
                )?.long_name || "";

            this.form.address = place.formatted_address || "";
            this.form.city =
                getAddressComponent("locality") ||
                getAddressComponent("administrative_area_level_2");
            this.form.state = getAddressComponent(
                "administrative_area_level_1"
            );
            this.form.country = getAddressComponent("country");
            this.form.postal_code = getAddressComponent("postal_code");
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
                    // Geocode was not successful
                }
            });
        },
    },

    mounted() {
        this.$nextTick(() => {
            this.initializeMap();

            // If using Bootstrap Modal
            $("#locationModal").on("shown.bs.modal", () => {
                setTimeout(() => this.initAutocomplete(), 300); // Delay to allow input to be visible
            });

            // If using a Vue Modal, watch the property that controls the modal visibility
        });
    },

});
