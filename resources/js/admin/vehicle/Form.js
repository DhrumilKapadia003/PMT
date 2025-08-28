// import AppForm from '../app-components/Form/AppForm';

// Vue.component('vehicle-form', {
//     mixins: [AppForm],
//     props: ['providerid'],
//     data: function () {
//         return {
//             form: {
//                 vehicles: [
//                     {
//                         service_category_id: '',
//                         service_capacity: ''
//                     }
//                 ],
//                 category_id: '',
//                 name: '',
//                 transport_capacity: '',
//                 service_capacity: '',
//                 status: '1',
//                 make: '',
//                 model: '',
//                 license_plate_number: '',
//                 license_expiry_date: '',
//                 vendors_id: '',
//                 garaging_site: '',
//                 active_time: '',
//                 service_category_id: '',
//                 provider_id: this.providerid || '',
//                 driver_id: '',
//                 service_category_ids: '',
//                 password: '',
//                 number: '',
//                 year_of_make: '',
//                 vehicle_type: '',
//                 vin_number: '',
//             },
//             mediaCollections: ['vehicle_image'],
//             map: null,
//             marker: null,
//             autocomplete: null,
//             isFormLocalized: false,
//         };
//     },
//     mounted() {
//         this.initMap(); // Initialize the map
//         this.initAutocomplete(); // Initialize the autocomplete functionality after map is loaded
//     },
//     methods: {
//         openLocationPopup() {
//             $('#locationModal').modal('show');
//             this.initAutocomplete();  // Call this method here to initialize autocomplete
//         },

//         closePopup() {
//             $('#locationModal').modal('hide');
//         },

//         initMap() {
//             if (window.google) {
//                 const mapOptions = {
//                     center: { lat: 23.0225, lng: 72.5714 },
//                     zoom: 15,
//                     mapTypeId: 'roadmap',
//                 };

//                 this.map = new google.maps.Map(document.getElementById('map'), mapOptions);

//                 google.maps.event.addListener(this.map, 'click', (event) => {
//                     this.placeMarker(event.latLng);
//                 });
//             }
//         },

//         initAutocomplete() {
//             if (window.google) {
//                 const input = document.getElementById('garaging_site');
//                 this.autocomplete = new google.maps.places.Autocomplete(input);

//                 this.autocomplete.setFields(['address_component']);
//                 this.autocomplete.addListener('place_changed', this.onPlaceChanged);
//             }
//         },

//         placeMarker(location) {
//             if (this.marker) {
//                 this.marker.setMap(null);
//             }
//             this.marker = new google.maps.Marker({
//                 position: location,
//                 map: this.map,
//                 draggable: true,
//             });

//             this.geocodeLatLng(location);
//         },

//         geocodeLatLng(latLng) {
//             const geocoder = new google.maps.Geocoder();
//             geocoder.geocode({ location: latLng }, (results, status) => {
//                 if (status === 'OK' && results[0]) {
//                     this.form.garaging_site = results[0].formatted_address;
//                 }
//             });
//         },

//         onPlaceChanged() {
//             const place = this.autocomplete.getPlace();
//             if (place.geometry) {
//                 this.form.garaging_site = place.formatted_address;
//                 if (this.marker) {
//                     this.marker.setMap(null);
//                 }
//                 this.placeMarker(place.geometry.location);
//             }
//         },

//         setGaragingSite() {
//             console.log('Garaging Site Set:', this.form.garaging_site);
//             this.closePopup();
//         },

//         addServiceCategory() {
//             this.form.vehicles.push({
//                 service_category_id: '',
//                 service_capacity: ''
//             });
//         },

//         removeServiceCategory(index) {
//             this.form.vehicles.splice(index, 1);
//         },

//         validateField(field) {
//             this.$validator.validate(field);
//         }
//     }
// });


import AppForm from '../app-components/Form/AppForm';

Vue.component('vehicle-form', {
    mixins: [AppForm],
    props: ['providerid', 'data', 'geo_locations', 'garaging_site'],
    data: function () {
        return {
            form: {
                vehicles: [
                    {
                        service_id: '',
                        service_capacity: '',
                    }
                ],
                category_id: '',
                name: '',
                transport_capacity: '',
                service_capacity: '',
                status: '1',
                make: '',
                model: '',
                license_plate_number: '',
                license_expiry_date: '',
                vendors_id: '',
                garaging_site: this.garaging_site ?? '',
                active_time: '',
                service_category_id: '',
                provider_id: this.providerid || '',
                driver_id: '',
                service_category_ids: '',
                password: '',
                number: '',
                year_of_make: '',
                vehicle_type: '',
                vin_number: '',
            },
            //DK
            datePickerConfig: {
                dateFormat: 'Y-m-d', // what flatpickr uses internally
                altInput: true,
                altFormat: this.getDateFormatForFlatpickr(), // what user sees
                allowInput: true,
            },
            //DK Over
            mediaCollections: ['image'],
            autocomplete: null,  // Store autocomplete object
        }
    },
    mounted() {
        if (this.data) {
            console.log("Mounted Data:", this.data);
            this.form.password = '';
            // Convert service_category_ids and service_capacity into arrays
            this.form.vehicles = this.data.service_id.split(',').map((id, index) => ({
                service_id: id.trim(), // Convert to an array
                service_capacity: this.data.service_capacity.split(',')[index]?.trim() || '' // Map capacities correctly
            }));

            this.form.garaging_site = this.data.garaging_site || ''; // Load existing data
        }

        // this.$nextTick(() => {
        //     this.initAutocomplete(); // Ensure it's initialized after DOM updates
        // });

        if (this.garaging_site === null) {
            this.garaging_site = '';  // Set it to an empty string if it's null
        }

        //DK

        if (this.form.license_expiry_date) {
            this.form.license_expiry_date = moment(this.form.license_expiry_date, 'YYYY-MM-DD').toDate();
        }

        // DK over
        if (this.form.active_time && this.form.active_time.length === 8) {
            this.form.active_time = this.form.active_time.substring(0, 5); // "01:00:00" → "01:00"
        }
    },

    methods: {
        // initAutocomplete() {
        //     this.$nextTick(() => {
        //         const input = document.getElementById('garaging_site');
        //         if (window.google && input) {
        //             if (!this.autocomplete) {
        //                 this.autocomplete = new google.maps.places.Autocomplete(input);
        //                 this.autocomplete.setFields(['formatted_address']);
        //                 this.autocomplete.addListener('place_changed', this.onPlaceChanged);
        //             }
        //         }
        //     });
        // },

        // onPlaceChanged() {
        //     const place = this.autocomplete.getPlace();
        //     this.form.garaging_site = place.formatted_address;
        //     console.log('this.form.garaging_site', this.form.garaging_site)
        // },
        addServiceCategory() {
            this.form.vehicles.push({
                service_id: '',  // Updated from service_category_id
                service_capacity: ''
            });
            this.$forceUpdate();
        },

        removeServiceCategory(index) {
            this.form.vehicles.splice(index, 1);
            this.$forceUpdate();
        },

        //DK

        getDateFormatForFlatpickr() {
            const format = window.AppSettings.date_format || 'DD/MM/YYYY';
            return format === 'MM/DD/YYYY' ? 'm/d/Y' : 'd/m/Y';
        },
        formatDateForDisplay(date) {
            // console.log("finale date=>",date)
            if (!date) return '';
            return moment(date).format(window.AppSettings.date_format);
        },

        //Dk Over
    },

    validateField(field) {
        this.$validator.validate(field);
    },

    // watch: {
    //     'form.garaging_site': function (newVal) {
    //         console.log('data', newVal)
    //     },
    // }
});
