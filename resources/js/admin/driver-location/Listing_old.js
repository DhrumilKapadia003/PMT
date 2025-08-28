// import AppListing from '../app-components/Listing/AppListing';

// Vue.component('driver-location-listing', {
//     mixins: [AppListing],
//     mounted() {
//         // Check if Google Maps API is loaded before initializing the map
//         if (typeof google === 'undefined') {
//             // Load Google Maps API asynchronously
//             this.loadGoogleMaps(() => {
//                 this.initMap();
//             });
//         } else {
//             this.initMap();
//         }
//     },
//     methods: {
//         loadGoogleMaps(callback) {
//             const googleMapsScript = document.createElement('script');
//             googleMapsScript.setAttribute('src', `https://maps.googleapis.com/maps/api/js?key=AIzaSyBtc9rWeVXZWZ7H0Iaf30hGWM59D5otv2w&libraries=places`);
//             googleMapsScript.onload = callback;
//             document.head.appendChild(googleMapsScript);
//         },
//         initMap() {
//             let map = new google.maps.Map(document.getElementById('map'), {
//                 center: { lat: 20.947940, lng: 72.955786},
//                 zoom: 1.5
//             });

//             // Optionally, add markers or other functionalities here
//             this.data.forEach(location => {
//                 new google.maps.Marker({
//                     position: { lat: location.latitude, lng: location.longitude },
//                     map: map,
//                     title: location.name // assuming you have a name field
//                 });
//             });
//         }
//     }
// });

import AppListing from '../app-components/Listing/AppListing';

Vue.component('driver-location-listing', {
    props:['data','map_drivers'],
    mixins: [AppListing],
    mounted() {
        console.log("map_drivers => ",this.map_drivers);
        // location.reload();
        // Check if Google Maps API is loaded before initializing the map
        if (typeof google === 'undefined') {
            // Load Google Maps API asynchronously
            this.loadGoogleMaps(() => {
                this.initMap();
            });
        } else {
            this.initMap();
        }
    },
    methods: {
        loadGoogleMaps(callback) {
            const googleMapsScript = document.createElement('script');
            googleMapsScript.setAttribute('src', 'https://maps.googleapis.com/maps/api/js?key=AIzaSyBtc9rWeVXZWZ7H0Iaf30hGWM59D5otv2w&libraries=places');
            googleMapsScript.onload = callback;
            document.head.appendChild(googleMapsScript);
        },
        initMap() {
            let map = new google.maps.Map(document.getElementById('map'), {
                center: { lat: 	41.203323, lng: -77.194527},
                zoom: 6
            });

            // Define the icon image for the markers (car icon, for example)
            // const iconBase = 'https://maps.gstatic.com/consumer/images/icons/2x/directions_car_filled_blue900_24dp.png';
            const iconBase = '/images/car-placeholder.png';
            const icon = {
                url: iconBase,
                scaledSize: new google.maps.Size(50, 50)  // Size of the icon
            };

            // Add markers to the map for each location in data
            const infoWindow = new google.maps.InfoWindow();

            // Add markers to the map for each location in data
            this.data.data.forEach(location => {
                const markerPosition = { lat: parseFloat(location.current_latitude), lng: parseFloat(location.current_longitude) };
                const marker = new google.maps.Marker({
                    position: markerPosition,
                    map: map,
                    icon: icon,
                    title: 'driver'
                });

                marker.addListener('click', () => {
                    const contentString = `
                        <div class="map_driver_detail">
                            <ul class="list-unstyled mb-0">
                                <li><i class="fa fa-address-card" aria-hidden="true"></i>: ${location.driver.first_name} ${location.driver.middle_name} ${location.driver.last_name}</li>
                                <li><i class="fa fa-phone" aria-hidden="true"></i>: ${location.driver.phone_number}</li>
                                <li><i class="fa fa-taxi" aria-hidden="true"></i>: ${location.driver.service_ids}</li>
                                <li><i class="fa fa-info" aria-hidden="true"></i>: ${location.updated_at}</li>
                            </ul>
                        </div>
                    `;
                    console.log('service=',location.driver.service);
                    infoWindow.setContent(contentString);
                    infoWindow.open(map, marker);
                });
            });
        },
        refreshPage() {
            // console.log('called');
            location.reload();
        }
    },
    created(){
        console.log(this.data.data);
    }
});
