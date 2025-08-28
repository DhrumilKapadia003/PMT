
import AppForm from '../app-components/Form/AppForm';
import axios from 'axios';

Vue.component('job-form', {
    props: ['selectedRouteId', 'joblocations', 'providerid', 'data', 'vendor_id', 'customer_id', 'route_id', 'special_assistant_id', 'service_id'],
    mixins: [AppForm],
    data: function () {
        const currentDate = new Date();
        const formattedDate = this.formatDate(currentDate);
        return {
            form: {
                job_number: '',
                job_date: formattedDate,
                surge_status: '',
                surge_value: '',
                surge_type: '',
                customer_id: '',
                service_id: '',
                customer_location: '',
                customer_lat: '',
                customer_lon: '',
                category_id: '',
                paid_id: '',
                paid_status: '',
                request_status: '',
                request_type: '',
                contact_name: '',
                contact_email: '',
                contact_phone_number: '',
                est_amount: '',
                est_distance: '',
                est_duration: '',
                est_amount_driver: '',
                car_brand: '',
                car_damage: '',
                comments_notes: '',
                location_details: '',
                vehicle_id: '',
                location_type: '',
                drop_lat: '',
                drop_lon: '',
                drop_locations: Array.isArray(this.joblocations) ? this.joblocations.map(location => ({
                    drop_location: location.drop_address,
                    drop_lat: location.drop_lat || '',
                    drop_lon: location.drop_lon || ''
                })) : [{
                    drop_location: '',
                    drop_lat: '',
                    drop_lon: ''
                }],
                request_date: '',
                request_time: '',
                accept_time: '',
                start_time: '',
                reach_time: '',
                service_start_time: '',
                service_end_time: '',
                service_status: '',
                cancel_service_status: '',
                driver_id: '',
                total_distance: '',
                total_amount: '',
                unit_price: '',
                level_type: '',
                main_level_amount: '',
                sub_level_amount: '',
                visit_fare: '',
                price_per_km: '',
                site_commission: '',
                extra_charge: '',
                misc_charge: '',
                driver_discount: '',
                distance_rate: '',
                cancel_reason: '',
                current_status: '',
                cancel_job_status: '',
                payment_status: '',
                currency: '',
                card_number: '',
                payment_type: '',
                balance_amount: '',
                stripe_name: '',
                stripe_id: '',
                stripe_token: '',
                language: '',
                provider_ids: this.providerid || '',
                sub_service: '',
                sub_service_ar: '',
                bank_state_id: '',
                status: '',
                customer_signature: '',
                coupon_id: '',
                promo_discount: '',
                admin_cash: '',
                special_instruction: '',
                cancellation_amount: '',
                cancellation_percentage: '',
                refund_status: '',
                additional_amount: '',
                mark_paid: false,
                start_date_time: '',
                v: '',
                price: '',
                is_it_subscription: 0,
                vendor_id: '',
                created_by: '',
                priority_time: '',
                priority: '',
                requested_pu_time: '',
                pickup_address: '',
                special_assistant_id: '',
                route_id: this.selectedRouteId || '',
                is_payment_received: 0,
                total_ride_time: '',
                ride_end_time: '',
                ride_arrived_time: '',
                ride_start_time: '',
                scheduled_time: '',
                description: ''
            },
            mediaCollections: ['signature', 'signature_image_driver', 'document', 'documentapp'],
            providerName: '',
            userLocation: { lat: null, lng: null },
            routes: [],
            autocompleteInstances: [],
            map: null,
            pickupMarker: null,
            dropMarkers: [],
            directionsRenderer: null,
            geocoder: null,
            updatingPickup: true,
            selectingPickup: true,
            customers: [],
            services: [],
            specialassistants: [],
            vendors: [],
            myarray: [],
            someArray: [], // Initialize as an empty array,,
            showDocumentUploader: false,

        };
    },
    watch: {
        'form.is_it_subscription': function (newValue) {
            console.log('form.is_it_subscription changed:', newValue);
        },
        option(newVal) {
            this.updateFieldRequired();
        },
        options(newVal) {
            this.updateFieldRequired();
        },
        'form.provider_ids': function (newVal) {
            if (newVal && newVal.length > 0) {
                this.errors.clear('provider_ids');
            }

            // Handle provider selection
            if (newVal && newVal.id) {
                this.fetchProviderData(newVal.id);
            } else if (!newVal) {
                this.form.vendor_id = '';
                this.vendors = [];
            }
        },
        onSubmit() {
            // console.log(this.form.provider_ids);
            this.$refs.form.submit();
        },
        onProviderSelected(selectedProviders) {
            console.log(selectedProviders);
            this.form.provider_ids = selectedProviders;
            this.errors.clear('provider_ids');
        },
        'form.category_id': function (newServiceId) {
            if (newServiceId) {
                console.log('service_id', newServiceId);
                this.fetchServiceData(newServiceId.id);
            } else {
                this.form.service_id = '';
                this.services = [];
            }
        },
        // 'form.pickup_address': 'updateMap',
        // 'form.drop_locations': 'updateMap',
        'form.pickup_address': function (newVal) {
            if (newVal) {
                this.geocodeAddress(newVal, (latLng, formattedAddress) => {
                    this.form.customer_lat = latLng.lat();
                    this.form.customer_lon = latLng.lng();
                    this.updateMap();
                });
            }
        },
        'form.drop_locations': {
            handler(newVal) {
                if (Array.isArray(newVal) && newVal.length > 0 && newVal[0].drop_location) {
                    this.geocodeAddress(newVal[0].drop_location, (latLng, formattedAddress) => {
                        this.form.drop_lat = latLng.lat();
                        this.form.drop_lon = latLng.lng();
                        this.updateMap();
                    });
                }
            },
            deep: true
        },
        'form.service_id': function (newVal) {
            this.onchangeservice(newVal);
            if (newVal && newVal.verification_type) {
                const verificationTypes = newVal.verification_type.split(',');
                this.showDocumentUploader = verificationTypes.includes('4');
            } else {
                this.showDocumentUploader = false;
            }
        },
        joblocations: {
            immediate: true,
            handler(newJobLocations) {
                if (Array.isArray(newJobLocations)) {
                    this.form.drop_locations = this.initializeDropLocations(newJobLocations);
                }
                this.$nextTick(() => {
                    this.initializeAutocomplete();
                });
            }
        }
    },
    methods: {
        disableEnterKey(event) {
            if (event.key === 'Enter') {
                event.preventDefault(); // Prevent the default action of the Enter key
            }
        },
        getUserLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition((position) => {
                    this.userLocation.lat = position.coords.latitude;
                    this.userLocation.lng = position.coords.longitude;

                    // console.log('User Location:', this.userLocation); // Log the coordinates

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

                            // console.log('User Country:', country); // Log the country name

                            this.map.setCenter(this.userLocation);
                            this.map.setZoom(6.5);
                        } else {
                            console.error('Geocode was not successful for the following reason: ' + status);
                        }
                    });
                }, (error) => {
                    console.error('Error getting location:', error);
                    // Handle error (e.g., show alert)
                });
            } else {
                console.error('Geolocation is not supported by this browser.');
                // Handle unsupported case (e.g., show alert)
            }
        },
        onchangeservice(service) {
            // console.log('called', service);
            // Perform any additional logic you need here
        },
        updateFieldRequired() {
            // this.$nextTick(() => {
            //   const required = this.required &&
            //     (this.option == null || (Array.isArray(this.option) && this.option.length === 0)) &&
            //     this.options.length > 0;
            //   this.$refs.multiselect.$el.querySelector('input').required = required;
            // });

            this.$nextTick(() => {
                if (this.$refs.multiselect) {
                    const inputElement = this.$refs.multiselect.$el.querySelector('input');
                    if (inputElement) {
                        const required = this.required &&
                            (this.option == null || (Array.isArray(this.option) && this.option.length === 0)) &&
                            this.options.length > 0;
                        inputElement.required = required;
                    } else {
                        console.error('Input element not found within multiselect.');
                    }
                } else {
                    // console.error('this.$refs.multiselect is not available.');
                }
            });
        },
        onProviderSelected(selected) {
            // Handle selection logic here
            this.updateFieldRequired(); // Call this method to update the required status
        },
        fetchProviderData(providerId) {
            // alert('hdkba');
            if (!providerId) return;
            // console.log('provider data=',providerId);

            const url = this.data && this.data.id
            ? 'edit/data'
            : `/admin/jobs/data/${providerId}`;

            // console.log(`Fetching from URL: ${url}`);

            axios.get(url)
                .then(response => {
                    const data = response.data;
                    const matchedVendor = data.vendors.find(vendor => vendor.id === this.vendor_id);
                    const matchedcustomer = data.customers.find(customer => customer.id === this.customer_id);
                    const matchedroute = data.routes.find(route => route.id === this.route_id);
                    const matchedspecialassistant = data.specialassistants.find(special_assistant_id => special_assistant_id.id === this.special_assistant_id);

                    this.form.vendor_id = matchedVendor ? matchedVendor : (data.vendors.length ? data.vendors[0].id : '');
                    this.form.customer_id = matchedcustomer ? matchedcustomer : (data.customers.length ? data.customers[0].id : '');
                    this.form.route_id = matchedroute ? matchedroute : (data.routes.length ? data.routes[0].id : '');
                    this.form.special_assistant_id = matchedspecialassistant ? matchedspecialassistant : (data.specialassistants.length ? data.specialassistants[0].id : '');

                    this.vendors = data.vendors;
                    this.customers = data.customers;
                    this.routes = data.routes;
                    this.specialassistants = data.specialassistants;
                })
                .catch(error => {
                    console.error('Error fetching provider data:', error);
                });
        },
        fetchServiceData(category_id) {
            if (!category_id) return;

            const url = this.data && this.data.id
            ? 'edit/data'
            : `servicedata/${category_id}`;

            axios.get(url)
                .then(response => {
                    const data = response.data;

                    console.log(this.service_id);
                    const matchedservice = data.services.find(service => service.id === this.service_id);
                    this.form.service_id = matchedservice ? matchedservice : (data.services.length ? data.services[0].id : '');

                    this.services = data.services;
                })
                .catch(error => {
                    console.error('Error fetching services data:', error);
                });
        },
        formatDate(date) {
            // Format date to 'Y-m-d H:i:S'
            const year = date.getFullYear();
            const month = ('0' + (date.getMonth() + 1)).slice(-2);
            const day = ('0' + date.getDate()).slice(-2);
            const hours = ('0' + date.getHours()).slice(-2);
            const minutes = ('0' + date.getMinutes()).slice(-2);
            const seconds = ('0' + date.getSeconds()).slice(-2);
            return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
        },
        addDropLocation() {
            this.form.drop_locations.push({ drop_location: '', drop_lat: '', drop_lon: '' });
            this.$nextTick(() => {
                this.initializeAutocomplete();
                this.addDropMarker(this.form.drop_locations.length - 1);
            });
        },
        removeDropLocation(index) {
            // console.log('Removing drop location at index', index);
            this.form.drop_locations.splice(index, 1);
            if (this.dropMarkers[index]) {
                this.dropMarkers[index].setMap(null);
                this.dropMarkers.splice(index, 1);
            }
            this.$nextTick(() => {
                this.updateMap();
            });
        },
        updateRouteId(providerIds) {
            axios.get('/admin/jobs/get-route-id', { params: { provider_ids: providerIds } })
                .then(response => {
                    this.routes = response.data.route_id;
                })
                .catch(error => {
                    console.error('Error fetching route_id:', error);
                });
        },
        searchPlaces(type, index) {
            const input = (type === 'pickup') ? this.$refs.pickupAddress : this.$refs[`dropLocationInput_${index}`][0];
            const autocomplete = new google.maps.places.Autocomplete(input);
            google.maps.event.addListener(autocomplete, 'place_changed', () => {
                const place = autocomplete.getPlace();
                if (!place.geometry) {
                    console.error("Place not found");
                    return;
                }
                if (type === 'pickup') {
                    this.form.pickup_address = place.formatted_address;
                    this.form.customer_lat = place.geometry.location.lat();
                    this.form.customer_lon = place.geometry.location.lng();
                    console.log('pickup address', this.form.pickup_address);
                    this.updateMap();
                } else {
                    this.form.drop_locations[index].drop_location = place.formatted_address;
                    this.form.drop_locations[index].drop_lat = place.geometry.location.lat();
                    this.form.drop_locations[index].drop_lon = place.geometry.location.lng();
                    console.log('Drop address', this.form.drop_locations);
                    this.updateMap();
                }
            });
        },
        geocodeAddress(address, callback) {
            this.geocoder.geocode({ address: address }, (results, status) => {
                if (status === google.maps.GeocoderStatus.OK) {
                    callback(results[0].geometry.location, results[0].formatted_address);
                } else {
                    console.error('Geocode was not successful for the following reason:', status);
                }
            });
        },
        initializeMap() {
            const mapElement = document.getElementById('map');
            if (mapElement) {
                this.map = new google.maps.Map(mapElement, {
                    center: { lat: 41.203323, lng: -77.194527 }, // Centered on India
                    zoom: 5, // Adjust zoom level as needed
                });
                this.directionsRenderer = new google.maps.DirectionsRenderer();
                this.directionsRenderer.setMap(this.map);
                this.geocoder = new google.maps.Geocoder();
                this.updateMap();

                this.map.addListener('click', (event) => {
                    const lat = event.latLng.lat();
                    const lng = event.latLng.lng();
                    const latLng = new google.maps.LatLng(lat, lng);

                    this.geocodeAddress(`${lat}, ${lng}`, (latLng, formattedAddress) => {
                        if (this.selectingPickup) {
                            this.form.customer_lat = lat;
                            this.form.customer_lon = lng;
                            this.form.pickup_address = formattedAddress;
                            this.updateMap();
                            this.selectingPickup = false;
                        } else {
                            this.form.drop_lat = lat;
                            this.form.drop_lon = lng;
                            if (this.form.drop_locations.length > 0) {
                                this.form.drop_locations[0].drop_location = formattedAddress;
                            }
                            this.updateMap();
                            this.selectingPickup = true;
                        }
                    });
                });
            }
        },
        // udateMap() {
        //     if (!this.map) return;

        //     if (this.pickupMarker) this.pickupMarker.setMap(null);
        //     this.dropMarkers.forEach(marker => marker.setMap(null));
        //     this.dropMarkers = [];

        //     console.log(  this.dropMarkers);

        //     if (this.form.customer_lat && this.form.customer_lon) {
        //         const pickupLatLng = new google.maps.LatLng(this.form.customer_lat, this.form.customer_lon);
        //         const dropmarker = new google.maps.LatLng(this.form.drop_lat, this.form.drop_lon);

        //         this.pickupMarker = new google.maps.Marker({
        //             position: pickupLatLng,
        //             map: this.map,
        //             title: 'Pickup Address (P)',
        //             icon: 'http://maps.google.com/mapfiles/ms/icons/blue-dot.png', // Blue icon
        //             draggable: true
        //         });
        //         this.addDragEndListener(this.pickupMarker, 'pickup');
        //     }

        //     this.form.drop_locations.forEach((dropLocation, index) => {
        //         if (dropLocation.drop_lat && dropLocation.drop_lon) {
        //             this.addDropMarker(index);
        //         }
        //     });

        //     if (this.form.customer_lat && this.form.customer_lon && this.form.drop_locations.length > 0) {
        //         this.drawRoute();
        //     }
        // },

        //single A and B
        // updateMap() {

        //     if (!this.map) return;

        //     if (this.pickupMarker) this.pickupMarker.setMap(null);
        //     this.dropMarkers.forEach(marker => marker.setMap(null));
        //     this.dropMarkers = [];

        //     if (this.directionsRenderer) this.directionsRenderer.setDirections({ routes: [] });

        //     console.log(  this.dropMarkers);


        //         if (this.form.customer_lat && this.form.customer_lon && this.form.drop_lat && this.form.drop_lon) {
        //         const pickupLatLng = new google.maps.LatLng(this.form.customer_lat, this.form.customer_lon);
        //         const dropLatLng = new google.maps.LatLng(this.form.drop_lat, this.form.drop_lon);
        //         this.pickupMarker = new google.maps.Marker({
        //             position: pickupLatLng,
        //             map: this.map,
        //             title: 'Pickup Address',
        //             draggable: true
        //         });

        //         this.dropMarker = new google.maps.Marker({
        //             position: dropLatLng,
        //             map: this.map,
        //             title: 'Drop Address',
        //             draggable: true
        //         });

        //         this.addDragEndListener(this.pickupMarker, 'pickup');
        //         this.addDragEndListener(this.dropMarker, 'drop');

        //         const directionsService = new google.maps.DirectionsService();
        //         directionsService.route({
        //             origin: pickupLatLng,
        //             destination: dropLatLng,
        //             travelMode: google.maps.TravelMode.DRIVING // You can change to WALKING, BICYCLING, etc.
        //         }, (response, status) => {
        //             if (status === google.maps.DirectionsStatus.OK) {
        //                 this.directionsRenderer.setDirections(response);
        //             } else {
        //                 console.error('Directions request failed due to ' + status);
        //             }
        //         });

        //         const bounds = new google.maps.LatLngBounds();

        //         bounds.extend(pickupLatLng);

        //         bounds.extend(dropLatLng);

        //         this.map.fitBounds(bounds);

        //     }
        //     if (this.form.customer_lat && this.form.customer_lon && this.form.drop_locations.length > 0) {
        //         this.drawRoute();
        //     }
        // },

        // latest

        updateMap() {
            if (!this.map) return;

            // Clear existing markers and directions
            if (this.pickupMarker) this.pickupMarker.setMap(null);

            this.dropMarkers.forEach(marker => marker.setMap(null));

            this.dropMarkers = [];

            if (this.directionsRenderer) this.directionsRenderer.setDirections({ routes: [] });

            if (this.form.customer_lat && this.form.customer_lon && this.form.drop_lat && this.form.drop_lon) {
                const pickupLatLng = new google.maps.LatLng(this.form.customer_lat, this.form.customer_lon);
                const dropLatLng = new google.maps.LatLng(this.form.drop_lat, this.form.drop_lon);

                this.pickupMarker = new google.maps.Marker({
                    position: pickupLatLng,
                    map: this.map,
                    title: 'Pickup Address',
                    draggable: true
                });

                this.dropMarker = new google.maps.Marker({
                    position: dropLatLng,
                    map: this.map,
                    title: 'Drop Address',
                    draggable: true
                });

                this.addDragEndListener(this.pickupMarker, 'pickup');
                this.addDragEndListener(this.dropMarker, 'drop');

                const directionsService = new google.maps.DirectionsService();

                directionsService.route({
                    origin: pickupLatLng,
                    destination: dropLatLng,
                    travelMode: google.maps.TravelMode.DRIVING // Change as necessary
                }, (response, status) => {
                    if (status === google.maps.DirectionsStatus.OK) {
                        this.directionsRenderer.setDirections(response);

                        // Extract distance and duration from the response
                        const route = response.routes[0]; // Get the first route
                        const leg = route.legs[0]; // Get the first leg of the route

                        this.form.total_distance = leg.distance.text; // e.g., "12.3 km"
                        this.form.total_amount = leg.duration.text; // e.g., "15 mins"

                        // Calculate a position for the custom label
                        const midpointLatLng = new google.maps.LatLng(
                            (pickupLatLng.lat() + dropLatLng.lat()) / 2,
                            (pickupLatLng.lng() + dropLatLng.lng()) / 2
                        );

                        // Create a custom overlay for the distance and duration
                        this.createCustomLabel(midpointLatLng, `${this.form.total_distance} | ${this.form.total_amount}`);

                    } else {
                        console.error('Directions request failed due to ' + status);
                    }
                });

                const bounds = new google.maps.LatLngBounds();
                bounds.extend(pickupLatLng);
                bounds.extend(dropLatLng);
                this.map.fitBounds(bounds);
            }

            if (this.form.customer_lat && this.form.customer_lon && this.form.drop_locations.length > 0) {
                this.drawRoute();
            }
        },
        createCustomLabel(position, text) {
            // Create a custom div for the label
            const labelDiv = document.createElement('div');
            labelDiv.style.backgroundColor = 'rgba(0, 0, 255, 0.7)'; // Semi-transparent blue background
            labelDiv.style.color = 'white'; // Text color
            labelDiv.style.padding = '5px 10px'; // Padding
            labelDiv.style.borderRadius = '5px'; // Rounded corners
            labelDiv.style.position = 'absolute';
            labelDiv.style.fontSize = '16px';
            labelDiv.style.zIndex = '1000'; // Ensure it appears above the map

            labelDiv.innerHTML = text;

            // Set the position of the label on the map
            const overlay = new google.maps.OverlayView();
            overlay.onAdd = function () {
                const layer = document.createElement('div');
                layer.appendChild(labelDiv);
                this.getPanes().overlayLayer.appendChild(layer);

                // Set the overlay position
                overlay.draw = function () {
                    const projection = this.getProjection();
                    const point = projection.fromLatLngToDivPixel(position);
                    labelDiv.style.left = point.x + 'px';
                    labelDiv.style.top = point.y + 'px';
                };
            };
            overlay.setMap(this.map);
        },
        // updateMap() {
        //     if (!this.map) return;
        //     // Clear existing markers
        //     if (this.pickupMarker) this.pickupMarker.setMap(null);
        //     this.dropMarkers.forEach(marker => marker.setMap(null));
        //     this.dropMarkers = [];
        //     // Clear previous directions
        //     if (this.directionsRenderer) this.directionsRenderer.setDirections({ routes: [] });

        //     console.log(this.dropMarkers);

        //     // Create Pickup Marker (A)
        //     if (this.form.customer_lat && this.form.customer_lon) {
        //         const pickupLatLng = new google.maps.LatLng(this.form.customer_lat, this.form.customer_lon);
        //         this.pickupMarker = new google.maps.Marker({
        //             position: pickupLatLng,
        //             map: this.map,
        //             title: 'Pickup Address',
        //             draggable: true
        //         });
        //         this.addDragEndListener(this.pickupMarker, 'pickup');

        //         // Create Drop Marker (B)
        //         if (this.form.drop_lat && this.form.drop_lon) {
        //             const dropLatLng = new google.maps.LatLng(this.form.drop_lat, this.form.drop_lon);
        //             this.dropMarker = new google.maps.Marker({
        //                 position: dropLatLng,
        //                 map: this.map,
        //                 title: 'Drop Address',
        //                 draggable: true
        //             });
        //             this.addDragEndListener(this.dropMarker, 'drop');
        //         }

        //         // Add Multiple Drop Markers (C, D, etc.)
        //         this.form.drop_locations.forEach((dropLocation, index) => {
        //             if (dropLocation.drop_lat && dropLocation.drop_lon) {
        //                 const dropLatLng = new google.maps.LatLng(dropLocation.drop_lat, dropLocation.drop_lon);
        //                 const dropMarker = new google.maps.Marker({
        //                     position: dropLatLng,
        //                     map: this.map,
        //                     title: `Drop Address ${String.fromCharCode(67 + index)}`, // C, D, etc.
        //                     draggable: true
        //                 });
        //                 this.addDragEndListener(dropMarker, `drop-${index}`);
        //                 this.dropMarkers.push(dropMarker); // Store each drop marker in the array
        //             }
        //         });

        //         // Create bounds to fit all markers
        //         const bounds = new google.maps.LatLngBounds();
        //         bounds.extend(pickupLatLng); // Include the pickup location

        //         // Include the main drop location if it exists
        //         if (this.dropMarker) {
        //             bounds.extend(this.dropMarker.getPosition());
        //         }

        //         // Extend bounds for all additional drop markers
        //         this.dropMarkers.forEach(marker => bounds.extend(marker.getPosition()));

        //         // Fit the map to show all markers
        //         this.map.fitBounds(bounds);

        //         // Calculate and display the route if there are drop locations
        //         if (this.form.drop_locations.length > 0) {
        //             this.drawRoute(); // Ensure this function is called after markers are added
        //         }
        //     }
        // },
        drawRoute() {
            if (!this.map) return;

            const directionsService = new google.maps.DirectionsService();

            // Ensure drop locations exist before proceeding
            if (this.form.drop_locations.length === 0) {
                console.error('No drop locations available for routing.');
                return;
            }

            // Waypoints should include all drop locations except the last one
            const waypoints = this.form.drop_locations.slice(0, -1).map(location => ({
                location: new google.maps.LatLng(location.drop_lat, location.drop_lon),
                stopover: true
            }));

            const origin = new google.maps.LatLng(this.form.customer_lat, this.form.customer_lon);
            const destination = new google.maps.LatLng(
                this.form.drop_locations[this.form.drop_locations.length - 1].drop_lat,
                this.form.drop_locations[this.form.drop_locations.length - 1].drop_lon
            );

            const request = {
                origin: origin,
                destination: destination,
                waypoints: waypoints,
                travelMode: google.maps.TravelMode.DRIVING // Change if necessary
            };

            // console.log('Route Request:', request);

            directionsService.route(request, (result, status) => {
                if (status === google.maps.DirectionsStatus.OK) {
                    if (!this.directionsRenderer) {
                        this.directionsRenderer = new google.maps.DirectionsRenderer({
                            polylineOptions: {
                                strokeColor: '#0000FF', // Blue line for the route
                                strokeWeight: 5 // Adjust stroke weight for visibility
                            },
                            map: this.map, // Set the map during initialization
                            suppressMarkers: true // Optional: Suppress default markers for waypoints
                        });
                    }
                    this.directionsRenderer.setDirections(result);
                } else {
                    console.error('Directions request failed due to', status);
                }
            });
        },
        // updateMap() {
        //     if (!this.map) return;

        //     // Clear existing markers
        //     if (this.pickupMarker) this.pickupMarker.setMap(null);
        //     if (this.dropMarker) this.dropMarker.setMap(null);
        //     this.dropMarkers.forEach(marker => marker.setMap(null));
        //     this.dropMarkers = [];

        //     // Create Pickup Marker (A)
        //     if (this.form.customer_lat && this.form.customer_lon) {
        //         const pickupLatLng = new google.maps.LatLng(this.form.customer_lat, this.form.customer_lon);
        //         this.pickupMarker = new google.maps.Marker({
        //             position: pickupLatLng,
        //             map: this.map,
        //             title: 'Pickup Address (A)',
        //             icon: 'http://maps.google.com/mapfiles/ms/icons/blue-dot.png',
        //             draggable: true
        //         });
        //         this.addDragEndListener(this.pickupMarker, 'pickup');
        //     }

        //     // Create Drop Marker (B)
        //     if (this.form.drop_lat && this.form.drop_lon) {
        //         const dropLatLng = new google.maps.LatLng(this.form.drop_lat, this.form.drop_lon);
        //         this.dropMarker = new google.maps.Marker({
        //             position: dropLatLng,
        //             map: this.map,
        //             title: 'Drop Address (B)',
        //             icon: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png',
        //             draggable: true
        //         });
        //         this.addDragEndListener(this.dropMarker, 'drop');
        //     }

        //     // Add Multiple Drop Markers (C, D, etc.)
        //     this.form.drop_locations.forEach((dropLocation, index) => {
        //         if (dropLocation.drop_lat && dropLocation.drop_lon) {
        //             const dropLatLng = new google.maps.LatLng(dropLocation.drop_lat, dropLocation.drop_lon);
        //             const dropMarker = new google.maps.Marker({
        //                 position: dropLatLng,
        //                 map: this.map,
        //                 title: `Drop Address (${String.fromCharCode(67 + index)})`,
        //                 icon: 'http://maps.google.com/mapfiles/ms/icons/green-dot.png',
        //                 draggable: true
        //             });
        //             this.addDragEndListener(dropMarker, `drop-${index}`);
        //             this.dropMarkers.push(dropMarker);
        //         }
        //     });

        //     // Draw Route if applicable
        //     if (this.form.customer_lat && this.form.customer_lon && this.form.drop_locations.length > 0) {
        //         this.drawRoute();
        //     }
        // },
        async setDropLocations() {
            if (this.joblocations && this.joblocations.length > 0) {
                for (let i = 0; i < this.joblocations.length; i++) {
                    const location = this.joblocations[i];
                    const coords = await this.fetchCoordinates(location.drop_address);
                    this.$set(this.form.drop_locations, i, {
                        drop_location: location.drop_address,
                        drop_lat: coords.lat || '', // Default values if no coordinates
                        drop_lon: coords.lng || ''
                    });
                }
            }
        },
        // drawRoute() {
        //     if (!this.map) return;

        //     const directionsService = new google.maps.DirectionsService();
        //     const waypoints = this.form.drop_locations.slice(1).map(location => ({
        //         location: new google.maps.LatLng(location.drop_lat, location.drop_lon),
        //         stopover: true
        //     }));

        //     const request = {
        //         origin: new google.maps.LatLng(this.form.customer_lat, this.form.customer_lon),
        //         destination: new google.maps.LatLng(this.form.drop_locations[0].drop_lat, this.form.drop_locations[0].drop_lon),
        //         waypoints: waypoints,
        //         travelMode: google.maps.TravelMode.DRIVING
        //     };

        //     directionsService.route(request, (result, status) => {
        //         if (status === google.maps.DirectionsStatus.OK) {
        //             if (!this.directionsRenderer) {
        //                 this.directionsRenderer = new google.maps.DirectionsRenderer({
        //                     polylineOptions: {
        //                         strokeColor: '#0000FF'
        //                     }
        //                 });
        //                 this.directionsRenderer.setMap(this.map);
        //             } else {
        //                 this.directionsRenderer.setDirections(result);
        //             }
        //         } else {
        //             console.error('Directions request failed due to ', status);
        //         }
        //     });
        // },
        // drawRoute() {
        //     if (!this.map) return;

        //     const directionsService = new google.maps.DirectionsService();

        //     // Waypoints should include all drop locations except the last one
        //     const waypoints = this.form.drop_locations.slice(0, -1).map(location => ({
        //         location: new google.maps.LatLng(location.drop_lat, location.drop_lon),
        //         stopover: true
        //     }));

        //     const request = {
        //         origin: new google.maps.LatLng(this.form.customer_lat, this.form.customer_lon),
        //         destination: new google.maps.LatLng(this.form.drop_locations[this.form.drop_locations.length - 1].drop_lat, this.form.drop_locations[this.form.drop_locations.length - 1].drop_lon), // Last drop location as destination
        //         waypoints: waypoints,
        //         travelMode: google.maps.TravelMode.DRIVING
        //     };

        //     directionsService.route(request, (result, status) => {
        //         if (status === google.maps.DirectionsStatus.OK) {
        //             if (!this.directionsRenderer) {
        //                 this.directionsRenderer = new google.maps.DirectionsRenderer({
        //                     polylineOptions: {
        //                         strokeColor: '#0000FF' // Blue line for the route
        //                     }
        //                 });
        //                 this.directionsRenderer.setMap(this.map);
        //             } else {
        //                 this.directionsRenderer.setDirections(result);
        //             }
        //         } else {
        //             console.error('Directions request failed due to ', status);
        //         }
        //     });
        // },

        // drawRoute() {
        //     if (!this.map) return;

        //     const directionsService = new google.maps.DirectionsService();

        //     // Log the coordinates to verify
        //     console.log('Pickup Coordinates:', this.form.customer_lat, this.form.customer_lon);
        //     console.log('Drop Locations:', this.form.drop_locations);

        //     // Ensure drop locations exist before proceeding
        //     if (this.form.drop_locations.length === 0) {
        //         console.error('No drop locations available for routing.');
        //         return;
        //     }

        //     // Waypoints should include all drop locations except the last one
        //     const waypoints = this.form.drop_locations.slice(0, -1).map(location => ({
        //         location: new google.maps.LatLng(location.drop_lat, location.drop_lon),
        //         stopover: true
        //     }));

        //     const origin = new google.maps.LatLng(this.form.customer_lat, this.form.customer_lon);
        //     const destination = new google.maps.LatLng(
        //         this.form.drop_locations[this.form.drop_locations.length - 1].drop_lat,
        //         this.form.drop_locations[this.form.drop_locations.length - 1].drop_lon
        //     );

        //     const request = {
        //         origin: origin,
        //         destination: destination,
        //         waypoints: waypoints,
        //         travelMode: google.maps.TravelMode.DRIVING
        //     };

        //     // Log the request to ensure it has valid data
        //     console.log('Route Request:', request);

        //     directionsService.route(request, (result, status) => {
        //         if (status === google.maps.DirectionsStatus.OK) {
        //             if (!this.directionsRenderer) {
        //                 this.directionsRenderer = new google.maps.DirectionsRenderer({
        //                     polylineOptions: {
        //                         strokeColor: '#0000FF', // Blue line for the route
        //                         strokeWeight: 5 // Adjust stroke weight for visibility
        //                     },
        //                     map: this.map,
        //                     suppressMarkers: true
        //                 });
        //             }
        //             this.directionsRenderer.setDirections(result);
        //         } else {
        //             console.error('Directions request failed due to', status);
        //         }
        //     });
        // },

        // addDropMarker(index) {
        //     const dropLatLng = new google.maps.LatLng(this.form.drop_locations[index].drop_lat, this.form.drop_locations[index].drop_lon);
        //     const dropMarker = new google.maps.Marker({
        //         position: dropLatLng,
        //         map: this.map,
        //         title: `Drop Address ${index + 1} (D)`,
        //         icon: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png', // Red icon for drop markers
        //         draggable: true
        //     });
        //     this.dropMarkers.push(dropMarker);
        //     this.addDragEndListener(dropMarker, `drop_${index}`);
        // },
        addDropMarker(index) {
            const dropLatLng = new google.maps.LatLng(this.form.drop_locations[index].drop_lat, this.form.drop_locations[index].drop_lon);
            // console.log(`Adding Drop Marker ${index + 1}:`, dropLatLng);
            const dropMarker = new google.maps.Marker({
                position: dropLatLng,
                map: this.map,
                title: `Drop Address ${index + 1} (D)`,
                icon: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png', // Red icon for drop markers
                draggable: true
            });
            this.dropMarkers.push(dropMarker);
            this.addDragEndListener(dropMarker, `drop_${index}`);
        },
        addDragEndListener(marker, type) {
            // alert('dragged');
            google.maps.event.addListener(marker, 'dragend', (event) => {
                const lat = event.latLng.lat();
                const lng = event.latLng.lng();
                this.geocodeAddress(`${lat}, ${lng}`, (latLng, formattedAddress) => {
                    if (type === 'pickup') {
                        this.form.customer_lat = lat;
                        this.form.customer_lon = lng;
                        this.form.pickup_address = formattedAddress;
                    } else if (type.startsWith('drop')) {
                        const index = parseInt(type.split('_')[1]);
                        this.form.drop_locations[index].drop_lat = lat;
                        this.form.drop_locations[index].drop_lon = lng;
                        this.form.drop_locations[index].drop_location = formattedAddress;
                    }
                    this.updateMap();
                });
            });
        },
        initializeDropLocations(joblocations) {
            if (!Array.isArray(joblocations)) {
                return [{
                    drop_location: '',
                    drop_lat: '',
                    drop_lon: ''
                }];
            }
            return joblocations.map(location => ({
                drop_location: location.drop_address || '',
                drop_lat: location.drop_lat || '',
                drop_lon: location.drop_lon || ''
            }));
        },
        initializeAutocomplete() {
            const pickupInput = this.$refs.pickupAddress;
            if (pickupInput) {
                const pickupAutocomplete = new google.maps.places.Autocomplete(pickupInput);
                pickupAutocomplete.addListener('place_changed', () => {
                    const place = pickupAutocomplete.getPlace();
                    if (!place.geometry) return;
                    this.form.pickup_address = place.formatted_address;
                    this.form.customer_lat = place.geometry.location.lat();
                    this.form.customer_lon = place.geometry.location.lng();
                    this.updateMap();
                });
            }

            this.form.drop_locations.forEach((dropLocation, index) => {
                const dropInput = this.$refs[`dropLocationInput_${index}`][0];
                if (dropInput) {
                    // alert('drop locatins');
                    const dropAutocomplete = new google.maps.places.Autocomplete(dropInput);
                    dropAutocomplete.addListener('place_changed', () => {
                        const place = dropAutocomplete.getPlace();
                        if (!place.geometry) return;
                        this.form.drop_locations[index].drop_location = place.formatted_address;
                        this.form.drop_locations[index].drop_lat = place.geometry.location.lat();
                        this.form.drop_locations[index].drop_lon = place.geometry.location.lng();
                        this.updateMap();
                    });
                }
            });
        }
    },
    created() {
        this.form.drop_locations = Array.isArray(this.joblocations) ? this.joblocations.map(location => ({
            drop_location: location.drop_address,
            drop_lat: location.drop_lat || '',
            drop_lon: location.drop_lon || ''
        })) :

            this.form.drop_locations = this.initializeDropLocations(this.joblocations);

        if (this.data) {

            if (this.data.vendor_id) {
                this.form.vendor_id = this.data.vendor_id;
            }

            if (this.data.customer_id) {
                this.form.customer_id = this.data.customer_id;
            }

            if (this.data.special_assistant_id) {
                this.form.special_assistant_id = this.data.special_assistant_id;
            }

            if (this.data.route_id) {
                this.form.route_id = this.data.route_id;
            }
        }

        if (this.providerid) {
            this.fetchProviderData(this.providerid);
        }
    },
    mounted() {
        // console.log('Services:', this.services);
        this.form.drop_locations = this.initializeDropLocations(this.joblocations);

        this.initializeMap();
        this.initializeAutocomplete();
        if (this.form.provider_ids) {
            this.fetchProviderData(this.form.provider_ids);
        }
        if (this.form.category_id) {
            this.fetchServiceData(this.form.category_id);
        }

        this.updateFieldRequired();
        this.getUserLocation();
    },
    computed: {
        availableDays() {
            const selectedDays = this.form.map(f => f.days);
            return Object.entries(this.days).filter(([key]) => !selectedDays.includes(parseInt(key)));
        },
        isSubscription() {
            // console.log('isSubscription computed property called');
            return this.form.is_it_subscription === 1;
        }
    }
});
