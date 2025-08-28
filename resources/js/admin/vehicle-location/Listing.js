import AppListing from '../app-components/Listing/AppListing';

Vue.component('vehicle-location-listing', {
    props: ['data', 'map_vehicles'],
    mixins: [AppListing],
    data() {
        return {
            search: "",
            filters: {
                search: "",
                job_status: null,
            },
            mapInstance: null,
            markerMap: {}, // Track markers by vehicle_id
            localMapVehicles: [],
            hasFitBoundsOnce: false,
        };
    },
    mounted() {
        console.log("data => ", this.data);
        console.log("map_vehicles => ", this.map_vehicles);
        this.localMapVehicles = [...this.map_vehicles];

        if (typeof google === 'undefined') {
            this.loadGoogleMaps(() => this.initMap());
        } else {
            this.initMap();
        }

        // Poll every 8 seconds to update locations without reloading
        this.pollInterval = setInterval(this.fetchVehicleLocations, 5000);
    },
    beforeDestroy() {
        if (this.pollInterval) {
            clearInterval(this.pollInterval);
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
            const defaultCenter = { lat: 41.203323, lng: -77.194527 }; // India
            const defaultZoom = 7;
            this.createMap(defaultCenter, defaultZoom);
        },
        createMap(center, zoom) {
            this.mapInstance = new google.maps.Map(document.getElementById('map'), {
                center: center,
                zoom: zoom,
                minZoom: 3,
            });

            this.addZoomToAllButton(this.mapInstance);
            this.addMarkers();
        },
        fetchVehicleLocations() {
            fetch(`${this.url}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            })
            .then(res => res.json())
            .then(response => {
                if (response.map_vehicles) {
                    this.localMapVehicles = [...response.map_vehicles];
                    this.addMarkers();
                }
            })
            .catch(err => {
                console.error("Error fetching vehicle locations:", err);
            });
        },
        addMarkers() {
            if (!this.mapInstance) return;

            const bounds = new google.maps.LatLngBounds();
            const icons = {
                black: '/images/vehicle-placeholder.png',
                red: '/images/vehicle-busy.png',
                green: '/images/car-placeholder_available.png',
            };

            const updatedIds = new Set();

            this.localMapVehicles.forEach(vehicle => {
                const lat = parseFloat(vehicle.latitude);
                const lng = parseFloat(vehicle.longitude);
                const id = vehicle.vehicle_id;

                if (isNaN(lat) || isNaN(lng)) return;

                const iconUrl = icons[vehicle.vehicle_status] || icons.black;
                const position = new google.maps.LatLng(lat, lng);

                if (this.markerMap[id]) {
                    const marker = this.markerMap[id];
                    if (
                        marker.getPosition().lat() !== lat ||
                        marker.getPosition().lng() !== lng
                    ) {
                        marker.setPosition(position);
                    }
                    updatedIds.add(id);
                } else {
                    const marker = new google.maps.Marker({
                        position,
                        map: this.mapInstance,
                        icon: {
                            url: iconUrl,
                            scaledSize: new google.maps.Size(40, 40),
                        },
                        title: `${vehicle.license_plate_number} - ${vehicle.model}`,
                    });

                    const contentHtml = `
                        <div class="custom-iw">
                            <div class="vehicle-popup">
                                <div class="map_driver_detail">
                                    <p style="margin: 0 0 6px;"><i class="fa fa-car"></i> <strong>${vehicle.license_plate_number}</strong></p>
                                    <p style="margin: 0;">Model: ${vehicle.model}</p>
                                </div>
                            </div>
                        </div>
                    `;
                    const infoWindow = new google.maps.InfoWindow({
                        content: contentHtml,
                        maxWidth: 200,
                        pixelOffset: new google.maps.Size(0, -30),
                    });

                    marker.addListener('click', () => {
                        infoWindow.open(this.mapInstance, marker);

                        // Force override after InfoWindow renders
                        setTimeout(() => {
                            const iwOuter = document.querySelector('.gm-style-iw');
                            if (iwOuter) {
                                iwOuter.style.maxWidth = '200px';
                                iwOuter.style.minWidth = 'unset';
                                iwOuter.style.maxHeight = 'unset';
                                iwOuter.style.padding = '6px 8px';
                                iwOuter.style.fontSize = '13px';
                                iwOuter.style.lineHeight = '1.4em';
                                iwOuter.style.fontFamily = 'Arial, sans-serif';
                                iwOuter.style.borderRadius = '8px';
                                iwOuter.style.overflow = 'hidden';
                            }

                            const iwContent = document.querySelector('.gm-style-iw-d');
                            if (iwContent) {
                                iwContent.style.maxHeight = 'unset';
                                iwContent.style.overflow = 'hidden';
                            }

                            const closeBtn = document.querySelector('.gm-ui-hover-effect');
                            if (closeBtn) {
                                closeBtn.style.width = '24px';
                                closeBtn.style.height = '24px';
                                closeBtn.style.top = '4px';
                                closeBtn.style.right = '4px';
                            }
                        }, 0);
                    });

                    this.markerMap[id] = marker;
                    updatedIds.add(id);
                }

                bounds.extend(position);
            });

            // Remove markers for vehicles no longer in the list
            Object.keys(this.markerMap).forEach(id => {
                if (!updatedIds.has(parseInt(id))) {
                    this.markerMap[id].setMap(null);
                    delete this.markerMap[id];
                }
            });

            // Fit to new bounds
            // if (!bounds.isEmpty()) {
            if (!this.hasFitBoundsOnce && !bounds.isEmpty()) {
                this.mapInstance.fitBounds(bounds);
                this.hasFitBoundsOnce = true;
            }
            //     this.mapInstance.fitBounds(bounds);
            // }
        },
        addZoomToAllButton(map) {
            const zoomControlDiv = document.createElement('div');
            const zoomControl = new ZoomToAllControl(zoomControlDiv, map, this.markerMap);

            zoomControlDiv.index = 1;
            map.controls[google.maps.ControlPosition.TOP_RIGHT].push(zoomControlDiv);

            function ZoomToAllControl(controlDiv, map, markerMap) {
                controlDiv.style.padding = '5px';
                const controlUI = document.createElement('div');
                controlUI.style.backgroundColor = 'white';
                controlUI.style.border = '1px solid #ccc';
                controlUI.style.cursor = 'pointer';
                controlUI.style.textAlign = 'center';
                controlUI.title = 'Zoom to show all drivers';
                controlDiv.appendChild(controlUI);

                const controlText = document.createElement('div');
                controlText.style.fontFamily = 'Arial,sans-serif';
                controlText.style.fontSize = '12px';
                controlText.style.paddingLeft = '4px';
                controlText.style.paddingRight = '4px';
                controlText.innerHTML = '<b>Show All Drivers</b>';
                controlUI.appendChild(controlText);

                google.maps.event.addDomListener(controlUI, 'click', function () {
                    const bounds = new google.maps.LatLngBounds();
                    Object.values(markerMap).forEach(marker => bounds.extend(marker.getPosition()));
                    map.fitBounds(bounds);
                });
            }
        }
    },
    watch: {
        localMapVehicles: {
            handler() {
                if (this.mapInstance) {
                    this.addMarkers();
                }
            },
            deep: true
        }
    }
});
