import Timepicker from 'vue2-timepicker';
import 'vue2-timepicker/dist/VueTimepicker.css';

Vue.component('Timepicker', Timepicker);
import AppForm from "../app-components/Form/AppForm";
import axios from "axios";
// netsofters
Vue.component("job-form", {
    props: [
        "selectedRouteId",
        "joblocations",
        "providerid",
        "data",
        "vendor_id",
        "customer_id",
        "route_id",
        "special_assistant_id",
        "service_id",
        "subscriptions",
        "vendor_login_id",
        "customers",
        "job",
        "time_format",
        "specialassistants_new",
        "vendor_role",
        "today_date",
        "specialassistants"
    ],
    mixins: [AppForm],
    data: function () {
        return {
            form: {
                job_number: "",
                vendor_contract: '',
                special_assistant_contract: '',
                job_date: this.today_date || '',
                surge_status: "",
                surge_value: "",
                notes: "",
                surge_type: "",
                customer_id: "",
                service_id: "",
                customer_location: "",
                customer_lat: "",
                customer_lon: "",
                category_id: "",
                paid_id: "",
                paid_status: "",
                request_status: "",
                request_type: "",
                contact_name: "",
                contact_email: "",
                contact_phone_number: "",
                est_amount: "",
                est_distance: "",
                est_duration: "",
                est_amount_driver: "",
                car_brand: "",
                car_damage: "",
                comments_notes: "",
                location_details: "",
                vehicle_id: "",
                location_type: "",
                drop_lat: "",
                drop_lon: "",
                drop_locations: Array.isArray(this.joblocations)
                    ? this.joblocations.map((location) => ({
                        drop_location: location.drop_address,
                        drop_lat: location.drop_lat || "",
                        drop_lon: location.drop_lon || "",
                    }))
                    : [
                        {
                            drop_location: "",
                            drop_lat: "",
                            drop_lon: "",
                        },
                    ],
                tempDropLocation: null,
                currentDropLocationIndex: null,
                request_date: "",
                request_time: "",
                accept_time: "",
                start_time: "",
                reach_time: "",
                service_start_time: "",
                service_end_time: "",
                service_status: "",
                cancel_service_status: "",
                driver_id: "",
                total_distance: "",
                total_amount: "",
                unit_price: "",
                level_type: "",
                main_level_amount: "",
                sub_level_amount: "",
                visit_fare: "",
                price_per_km: "",
                site_commission: "",
                extra_charge: "",
                misc_charge: "",
                driver_discount: "",
                distance_rate: "",
                cancel_reason: "",
                current_status: "",
                cancel_job_status: "",
                payment_status: "",
                currency: "",
                card_number: "",
                payment_type: "",
                balance_amount: "",
                stripe_name: "",
                stripe_id: "",
                stripe_token: "",
                language: "",
                provider_ids: this.providerid || "",
                sub_service: "",
                sub_service_ar: "",
                bank_state_id: "",
                status: "",
                customer_signature: "",
                coupon_id: "",
                promo_discount: "",
                admin_cash: "",
                special_instruction: "",
                cancellation_amount: "",
                cancellation_percentage: "",
                refund_status: "",
                additional_amount: "",
                mark_paid: false,
                start_date_time: "",
                v: "",
                price: "",
                is_it_subscription: 0,
                vendor_id: this.vendor_id || "",
                created_by: "",
                priority_time: "",
                priority: "",
                requested_pu_time: "",
                pickup_address: "",
                special_assistant_id: [],
                route_id: "",
                is_payment_received: 0,
                total_ride_time: "",
                ride_end_time: "",
                ride_arrived_time: "",
                ride_start_time: "",
                scheduled_time: "",
                subscription_scheduled_time: "",
                description: "",
                days: {
                    sunday: true,
                    monday: true,
                    tuesday: true,
                    wednesday: true,
                    thursday: true,
                    friday: true,
                    saturday: true,
                },
                customer_address_checked: false,
                time_format: this.time_format,
            },
            isUpdatingRoute: false,
            isUpdatingAssistant: false,
            lastRouteRequestId: 0,
            directionsService: null,
            directionsRenderer: null,
            mapOverlays: [],
            formError: '',
            formInitialized: false,
            scheduledTime12Hour: '',
            ROUND_TRIP_THRESHOLD_METERS: 100,
            // datePickerConfig: {
            //     dateFormat: this.getDateFormatForFlatpickr(),
            //     altInput: true,
            //     altFormat: this.getDateFormatForFlatpickr(),
            //     allowInput: true,
            // },

            //DK
            datePickerConfig: {
                altInput: true,
                altFormat: this.getDateFormatForFlatpickr(), // This is for DISPLAY only
                dateFormat: 'Y-m-d', // <- IMPORTANT: backend-friendly format
                allowInput: true,
            },
            //DK Over


            customerAddress: '',
            mediaCollections: [
                "signature",
                "signature_image_driver",
                "document",
                "documentapp",
            ],
            distanceTimeText: '',
            providerName: "",
            userLocation: { lat: null, lng: null },
            routes: [],
            autocompleteInstances: [],
            map: null,
            pickupMarker: null,
            dropMarkers: [],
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
            selectedRouteDetails: null,
            autoSetSpecialAssistant: false,
            isUpdatingCustomerOrAssistant: false,
            fetchProviderDataTimeout: null,
            isFetchingProviderData: false,
            alreadyAutoSelectedSpecialAssistant: false,
            routeChangeTriggeredManually: false,
            // fetchProviderDataTimeout: null,

        };
    },

    // async loadFormData() {
    //     try {
    //         data = [];

    //         // Ensure form.days is populated correctly for editing
    //         this.form.days = {
    //             sunday: data.days?.sunday ?? true,  // Default to true if undefined
    //             monday: data.days?.monday ?? true,  // Default to true if undefined
    //             tuesday: data.days?.tuesday ?? true, // Default to true if undefined
    //             wednesday: data.days?.wednesday ?? true, // Default to true if undefined
    //             thursday: data.days?.thursday ?? true, // Default to true if undefined
    //             friday: data.days?.friday ?? true,   // Default to true if undefined
    //             saturday: data.days?.saturday ?? true // Default to true if undefined
    //         };
    //     } catch (error) {
    //         console.error('Error loading form data:', error);
    //     }
    // },

    watch: {

        routes(newRoutes) {
            const routeId = this.form.route_id?.id || this.form.route_id;
            const matchedRoute = newRoutes.find(route => route.id == routeId);
            this.selectedRouteDetails = matchedRoute || null;
            // Routes after fetch

        },

        'form.customer_address_checked': function (checked) {
            if (checked && this.form.customer_id?.address_name) {
                this.form.pickup_address = this.form.customer_id.address_name;
                this.form.customer_lat = this.form.customer_id.lat || '';
                this.form.customer_lon = this.form.customer_id.lon || '';
            }
        },

        scheduledTime12Hour(newVal) {
            this.form.scheduled_time = this.convertTo24Hour(newVal);
        },

        'form.customer_id': function (newVal) {
            this.formInitialized = true;

            if (this.form.customer_address_checked && newVal?.address_name) {
                this.form.pickup_address = newVal.address_name;
                this.form.customer_lat = newVal.lat || '';
                this.form.customer_lon = newVal.lon || '';
            }

            // ✅ Only auto-fill assistants once in create mode
            if (!this.data?.id && !this.alreadyAutoSelectedSpecialAssistant && newVal?.special_assistant_ids) {
                const selectedIds = newVal.special_assistant_ids
                    .split(',')
                    .map(id => parseInt(id.trim()))
                    .filter(id => !isNaN(id));

                const autoSelected = this.specialassistants.filter(sa =>
                    selectedIds.includes(sa.id)
                );

                this.isUpdatingCustomerOrAssistant = true;
                this.form.special_assistant_id = autoSelected;
                this.isUpdatingCustomerOrAssistant = false;

                this.alreadyAutoSelectedSpecialAssistant = true; // 💡 Prevent future auto-fills
            }

            // ✅ Clear assistants if customer has none (only in create)
            if (!this.data?.id && !newVal?.special_assistant_ids) {
                this.isUpdatingCustomerOrAssistant = true;
                this.form.special_assistant_id = [];
                this.isUpdatingCustomerOrAssistant = false;
            }

            this.safeFetchProviderData();
        },
        'form.route_id': {
            handler(newRoute, oldRoute) {
                if (!this.routeChangeTriggeredManually) return;

                this.routeChangeTriggeredManually = false; // reset flag after user trigger
                const providerId = this.form.provider_ids?.id || this.form.provider_ids;
                if (providerId) {
                    this.fetchProviderData(providerId);
                }
            }
        },
        "form.is_it_subscription": function (newValue) {
            // Always reset time when subscription is toggled
            this.form.scheduled_time = this.data.scheduled_time;

            // Reset 12-hour input model too if you're using that
            // this.scheduledTime12Hour = "";

            // Set days
            if (newValue && this.data && this.data.subscriptions) {
                this.form.days = {
                    sunday: this.data.subscriptions?.sunday ?? true,
                    monday: this.data.subscriptions?.monday ?? true,
                    tuesday: this.data.subscriptions?.tuesday ?? true,
                    wednesday: this.data.subscriptions?.wednesday ?? true,
                    thursday: this.data.subscriptions?.thursday ?? true,
                    friday: this.data.subscriptions?.friday ?? true,
                    saturday: this.data.subscriptions?.saturday ?? true,
                };
            } else {
                this.form.days = {
                    sunday: true,
                    monday: true,
                    tuesday: true,
                    wednesday: true,
                    thursday: true,
                    friday: true,
                    saturday: true,
                };
            }
        },
        option(newVal) {
            this.updateFieldRequired();
        },
        options(newVal) {
            this.updateFieldRequired();
        },
        "form.provider_ids": function (newVal) {
            if (newVal && newVal.length > 0) {
                this.errors.clear("provider_ids");
            }

            // Handle provider selection
            if (newVal && newVal.id) {
                this.fetchProviderData(newVal.id);
            } else if (!newVal) {
                this.form.vendor_id = "";
                this.vendors = [];
            }
        },

        'form.job_date': {
            handler(newJobDate) {
                if (newJobDate) {
                    this.fetchProviderData(this.form.provider_ids?.id || this.form.provider_ids);
                }
            },
            immediate: false,
        },

        "form.scheduled_time": function (newScheduledTime) {

            if (newScheduledTime) {
                // this.form.scheduled_time = newScheduledTime;
                this.form.scheduled_time = newScheduledTime.slice(0, 5);
                if (this.form.provider_ids.id) {
                    this.fetchProviderData(this.form.provider_ids.id);
                } else {
                    this.fetchProviderData(this.form.provider_ids);
                }
            } else {
                this.form.scheduled_time = "";
                if (this.form.provider_ids.id) {
                    this.fetchProviderData(this.form.provider_ids.id);
                } else {
                    this.fetchProviderData(this.form.provider_ids);
                }
            }
        },
        "form.subscription_scheduled_time": function (newSubScheduledTime) {
            if (newSubScheduledTime) {
                this.form.subscription_scheduled_time = newSubScheduledTime.slice(0, 5);
                this.fetchProviderData(this.form.provider_ids.id);
            } else {
                this.form.subscription_scheduled_time = "";
            }
        },

        onSubmit() {
            this.$refs.form.submit();
        },
        onProviderSelected(selectedProviders) {
            this.form.provider_ids = selectedProviders;
            this.errors.clear("provider_ids");
        },
        "form.category_id": function (newServiceId) {
            if (newServiceId) {
                this.fetchServiceData(newServiceId.id);
            } else {
                this.form.service_id = "";
                this.services = [];
            }
        },
        // 'form.pickup_address': 'updateMap',
        // 'form.drop_locations': 'updateMap',
        "form.pickup_address": function (newVal) {
            this.distanceTimeText = '';
            if (newVal) {
                this.geocodeAddress(newVal, (latLng, formattedAddress) => {
                    this.form.customer_lat = latLng.lat();
                    this.form.customer_lon = latLng.lng();
                    this.updateMap();
                });
            }
        },
        "form.drop_locations": {
            handler(newVal) {
                if (
                    Array.isArray(newVal) &&
                    newVal.length > 0 &&
                    newVal[0].drop_location
                ) {
                    this.distanceTimeText = '';
                    this.geocodeAddress(
                        newVal[0].drop_location,
                        (latLng, formattedAddress) => {
                            this.form.drop_lat = latLng.lat();
                            this.form.drop_lon = latLng.lng();
                            this.updateMap();
                        }
                    );
                }
            },
            deep: true,
        },
        "form.service_id": function (newVal) {
            if (newVal) {
                if (this.form.provider_ids.id) {
                    this.fetchProviderData(this.form.provider_ids.id);
                } else {
                    this.fetchProviderData(this.form.provider_ids);
                }
            } else {
                if (this.form.provider_ids.id) {
                    this.fetchProviderData(this.form.provider_ids.id);
                } else {
                    this.fetchProviderData(this.form.provider_ids);
                }
            }
            // this.fetchServiceData(newVal);
            this.onchangeservice(newVal);
            if (newVal && newVal.verification_type) {
                const verificationTypes = newVal.verification_type.split(",");
                this.showDocumentUploader = verificationTypes.includes("4");
            } else {
                this.showDocumentUploader = false;
            }
        },
        'form.special_assistant_id': {
            handler(newVal, oldVal) {
                if (this.isUpdatingCustomerOrAssistant) return;

                const newIds = Array.isArray(newVal) ? newVal.map(a => a.id) : [];
                const oldIds = Array.isArray(oldVal) ? oldVal.map(a => a.id) : [];

                const changed = JSON.stringify(newIds) !== JSON.stringify(oldIds);
                if (!changed) return;

                // If all assistants removed, and in edit mode, avoid triggering API
                if (this.data?.id && newIds.length === 0) {
                    return;
                }

                this.safeFetchProviderData(this.form.provider_ids?.id || this.form.provider_ids);
            },
            deep: true
        },
        joblocations: {
            immediate: true,
            handler(newJobLocations) {
                if (Array.isArray(newJobLocations) && !this.formInitialized) {
                    this.form.drop_locations = this.initializeDropLocations(newJobLocations);
                    this.$forceUpdate();
                }
                this.$nextTick(() => {
                    this.initializeAutocomplete();
                });
            },
        },

    },
    methods: {

        onRouteSelected(selectedRoute) {
            this.routeChangeTriggeredManually = true;
            this.form.route_id = selectedRoute;
        },

        safeFetchProviderData(providerId) {
            // alert("HELLO")
            // Safe fetch provider data
            if (!providerId) return;

            if (this.fetchProviderDataTimeout) {
                clearTimeout(this.fetchProviderDataTimeout);
            }

            this.fetchProviderDataTimeout = setTimeout(() => {
                if (this.isFetchingProviderData) return;

                this.isFetchingProviderData = true;

                this.fetchProviderData(providerId);

                setTimeout(() => {
                    this.isFetchingProviderData = false;
                }, 500);
            }, 300);
        },

        convertTo24Hour(time12h) {
            if (!time12h) return '';
            const [time, modifier] = time12h.split(' ');
            let [hours, minutes] = time.split(':');

            if (modifier === 'PM' && hours !== '12') {
                hours = String(+hours + 12);
            }
            if (modifier === 'AM' && hours === '12') {
                hours = '00';
            }
            return `${hours.padStart(2, '0')}:${minutes}`;
        },
        getFullNameLabel(customer) {
            if (!customer || typeof customer !== 'object') return '';
            return `${customer.first_name} ${customer.last_name}`;
        },
        getFirstNameLabel(customer) {
            if (!customer || typeof customer !== 'object') return '';
            return `${customer.first_name} ${customer.last_name}`;
        },
        formatTo12Hour(time24h) {
            if (!time24h) return '';
            let [hour, minute] = time24h.split(':');
            const h = +hour % 12 || 12;
            const ampm = +hour >= 12 ? 'PM' : 'AM';
            return `${h.toString().padStart(2, '0')}:${minute} ${ampm}`;
        },

        //DK

        getDateFormatForFlatpickr() {
            const format = window.AppSettings.date_format || 'DD/MM/YYYY';
            return format
                .replace('YYYY', 'Y')
                .replace('YY', 'y')
                .replace('DD', 'd')
                .replace('MM', 'm')
                .replace('M', 'n');
        },
        formatDateForDisplay(date) {
            if (!date) return '';
            return moment(date).format(window.AppSettings.date_format);
        },

        //Dk Over

        disableEnterKey(event) {
            if (event.key === "Enter") {
                event.preventDefault(); // Prevent the default action of the Enter key
            }
        },
        getUserLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        this.userLocation.lat = position.coords.latitude;
                        this.userLocation.lng = position.coords.longitude;

                        // Reverse geocode the user location to get country name
                        this.geocoder.geocode(
                            { location: this.userLocation },
                            (results, status) => {
                                if (status === "OK" && results[0]) {
                                    let country = "";
                                    for (let i = 0; i < results.length; i++) {
                                        const addressComponents =
                                            results[i].address_components;
                                        const countryComponent =
                                            addressComponents.find(
                                                (component) =>
                                                    component.types.includes(
                                                        "country"
                                                    )
                                            );
                                        if (countryComponent) {
                                            country =
                                                countryComponent.long_name; // Get the country name
                                            break;
                                        }
                                    }

                                    this.map.setCenter(this.userLocation);
                                    this.map.setZoom(6.5);

                                    this.map2.setCenter(this.userLocation);
                                    this.map2.setZoom(6.5);

                                    this.map3.setCenter(this.userLocation);
                                    this.map3.setZoom(6.5);
                                } else {
                                    // Geocode was not successful
                                }
                            }
                        );
                    },
                    (error) => {
                        // Error getting location
                    }
                );
            } else {
                // Geolocation is not supported by this browser
            }
        },
        onchangeservice(service) {
            // Service changed, no additional processing needed
        },
        updateFieldRequired() {
            this.$nextTick(() => {
                if (this.$refs.multiselect) {
                    const inputElement =
                        this.$refs.multiselect.$el.querySelector("input");
                    if (inputElement) {
                        const required =
                            this.required &&
                            (this.option == null ||
                                (Array.isArray(this.option) &&
                                    this.option.length === 0)) &&
                            this.options.length > 0;
                        inputElement.required = required;
                    } else {
                        // Input element not found within multiselect
                    }
                } else {
                    // console.error('this.$refs.multiselect is not available.');
                }
            });
        },
        onProviderSelected(selected) {
            // alert("DK");
            // Handle selection logic here
            this.updateFieldRequired(); // Call this method to update the required status
        },
        fetchProviderData(providerId) {
            if (!providerId) return;
            // Fetch provider data
            this.isUpdatingRoute = true;

            const url = this.data && this.data.id
                ? 'edit/data'
                : `/admin/jobs/data/${providerId}`;

            const selectedVendor = this.form.vendor_id;
            const selectedCustomer = this.form.customer_id;
            const selectedRoute = this.form.route_id;
            const selectedAssistant = this.form.special_assistant_id;

            const assistantIds = this.form.special_assistant_id;

            const params = {
                scheduled_time: this.form.scheduled_time,
                job_date: this.form.job_date,
                route_id: this.form.route_id ? this.form.route_id.id || this.form.route_id : null,
                service: this.form.service_id?.id || '',
                special_assistant: Array.isArray(assistantIds)
                    ? (assistantIds.length > 0 ? assistantIds.map(a => a.id).join(',') : '')
                    : (assistantIds?.id || '')
            };

            axios
                .get(url, { params })
                .then((response) => {
                    const data = response.data;
                    // Data fetched

                    const matchedVendor = data.vendors.find(
                        (vendor) => vendor.id === (this.form.vendor_id?.id || this.form.vendor_id)
                    );
                    const matchedCustomer = data.customers.find(
                        (customer) => customer.id === (this.form.customer_id?.id || this.form.customer_id)
                    );
                    const currentRouteId = this.form.route_id?.id || this.form.route_id;
                    const matchedRoute = data.routes.find(route => route.id === currentRouteId);

                    // ✅ Always sync route_id with available route
                    if (matchedRoute) {
                        this.form.route_id = matchedRoute;
                        this.selectedRouteDetails = matchedRoute;
                    } else {
                        this.form.route_id = null;
                        this.selectedRouteDetails = null;
                    };

                    // ✅ Only assign in CREATE mode
                    if (!this.data?.id && matchedVendor) {
                        this.form.vendor_id = matchedVendor;
                    }

                    if (!this.data?.id && matchedCustomer) {
                        this.form.customer_id = matchedCustomer;
                    }


                    if (!this.data?.id && matchedRoute) {
                        this.form.route_id = matchedRoute;
                    }

                    // ✅ Only update special assistant if in create mode
                    this.isUpdatingAssistant = true;

                    if (!this.data?.id) {
                        if (!selectedAssistant || selectedAssistant.length === 0) {
                            this.form.special_assistant_id = [];
                        } else if (Array.isArray(selectedAssistant)) {
                            const validAssistants = selectedAssistant
                                .map(a => data.specialassistants.find(sa => sa.id === a.id))
                                .filter(Boolean);
                            this.form.special_assistant_id = validAssistants;
                        }
                    }

                    this.isUpdatingAssistant = false;

                    // ✅ Replace dropdown list data
                    this.vendors = data.vendors.length ? data.vendors : this.vendors;
                    this.customers = data.customers.length ? data.customers : this.customers;
                    if (data.routes.length == 0) {
                        // alert("Hello WORLD")
                        this.routes = data.routes
                    } else {
                        // alert(" WORLD")
                        this.routes = data.routes.length ? data.routes : this.routes;
                    }
                    // Routes data processed
                    // ✅ Now update selectedRouteDetails AFTER routes are updated
                    if (this.form.route_id) {
                        const routeId = this.form.route_id?.id || this.form.route_id;
                        const matchedRoute = this.routes.find(route => route.id == routeId);
                        this.selectedRouteDetails = matchedRoute || null;
                    }
                    this.specialassistants = data.specialassistants.length ? data.specialassistants : this.specialassistants;
                })
                .catch((error) => {
                    // Error fetching provider data
                })
                .finally(() => {
                    this.isUpdatingRoute = false;
                });
        },
        // formatForFlatpickr(format) {
        //     if (!format) return "Y-m-d"; // Default fallback

        //     return format
        //         .replace("YYYY", "Y")
        //         .replace("YY", "y")
        //         .replace("MM", "m")
        //         .replace("DD", "d");
        // },

        // formatJobDate(date) {
        //     console.log("📌 User Timezone =>", this.$appSettings.time_zone);
        //     console.log("📌 User Date Format =>", this.$appSettings.date_format);
        //     console.log("📌 Original Date =>", date);

        //     if (!date) return null; // Prevent errors if no date

        //     const userTimeZone = this.$appSettings?.time_zone || "UTC";

        //     try {
        //         // Parse stored UTC date
        //         let localDate = moment.tz(date, "YYYY-MM-DD HH:mm:ss", "UTC");

        //         if (!localDate.isValid()) {
        //             console.error("❌ Invalid Date Format:", date);
        //             return null;
        //         }

        //         console.log("✅ Local Date Parsed =>", localDate.format());

        //         // Convert to user timezone
        //         let convertedDate = localDate.tz(userTimeZone);

        //         console.log("✅ Converted Date =>", convertedDate.format());

        //         return convertedDate.toDate(); // Return as Date object for Flatpickr
        //     } catch (error) {
        //         console.error("⚠️ Error Formatting Job Date:", error);
        //         return null;
        //     }
        // },

        fetchServiceData(category_id) {
            if (!category_id) return;

            const url =
                this.data && this.data.id
                    ? `edit/data/${category_id}`
                    : `servicedata/${category_id}`;
            const wasCheckboxChecked = this.form.customer_address_checked;
            axios
                .get(url)
                .then((response) => {
                    const data = response.data;
                    // ✅ Preserve currently selected vendor & customer before updating form
                    const selectedVendor = this.form.vendor_id;
                    const selectedCustomer = this.form.customer_id;

                    const matchedservice = data.services.find(
                        (service) => service.id === this.service_id
                    );

                    if (!this.form.service_id) {
                        this.form.service_id = matchedservice
                            ? matchedservice
                            : data.services.length
                                ? data.services[0].id
                                : "";
                    }
                    // ? data.services[0].id
                    // : "";
                    this.services = data.services;

                    // ✅ Restore previous selections if still valid
                    const matchedVendor = this.vendors.find(vendor => vendor.id === selectedVendor);
                    const matchedCustomer = this.customers.find(customer => customer.id === selectedCustomer);

                    this.form.vendor_id = matchedVendor ? matchedVendor.id : selectedVendor;
                    this.form.customer_id = matchedCustomer ? matchedCustomer.id : selectedCustomer;
                    this.form.customer_address_checked = wasCheckboxChecked;
                })
                .catch((error) => {
                    // Error fetching services data
                });
        },
        formatDate(date) {
            // Format date to 'Y-m-d H:i:S'
            const year = date.getFullYear();
            const month = ("0" + (date.getMonth() + 1)).slice(-2);
            const day = ("0" + date.getDate()).slice(-2);
            const hours = ("0" + date.getHours()).slice(-2);
            const minutes = ("0" + date.getMinutes()).slice(-2);
            const seconds = ("0" + date.getSeconds()).slice(-2);
            return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
        },
        addDropLocation() {
            this.form.drop_locations.push({
                drop_location: "",
                drop_lat: "",
                drop_lon: "",
            });
            this.$nextTick(() => {
                setTimeout(() => {
                    this.initializeAutocomplete(); // Delay lets DOM fully render
                    this.addDropMarker(this.form.drop_locations.length - 1);
                }, 100); // A short delay (100ms) is often enough
                this.$forceUpdate();
            });
        },
        removeDropLocation(index) {
            this.form.drop_locations.splice(index, 1);
            if (this.dropMarkers[index]) {
                this.dropMarkers[index].setMap(null);
                this.dropMarkers.splice(index, 1);
            }
            this.$nextTick(() => {
                this.updateMap();
            });
            this.$forceUpdate();
        },
        updateRouteId(providerIds) {
            axios
                .get("/admin/jobs/get-route-id", {
                    params: { provider_ids: providerIds },
                })
                .then((response) => {
                    this.routes = response.data.route_id;
                })
                .catch((error) => {
                    // Error fetching route_id
                });
        },

        searchPlaces(type, index) {
            const input =
                type === "pickup"
                    ? this.$refs.pickupAddress
                    : this.$refs[`dropLocationInput_${index}`][0];
            const autocomplete = new google.maps.places.Autocomplete(input);
            google.maps.event.addListener(autocomplete, "place_changed", () => {
                const place = autocomplete.getPlace();
                if (!place.geometry) {
                    // Place not found
                    return;
                }
                if (type === "pickup") {
                    this.form.pickup_address = place.formatted_address;
                    this.form.customer_lat = place.geometry.location.lat();
                    this.form.customer_lon = place.geometry.location.lng();
                    this.updateMap();
                } else {
                    this.form.drop_locations[index].drop_location =
                        place.formatted_address;
                    this.form.drop_locations[index].drop_lat =
                        place.geometry.location.lat();
                    this.form.drop_locations[index].drop_lon =
                        place.geometry.location.lng();
                    this.updateMap();
                }
            });
            this.$forceUpdate();
        },
        geocodeAddress(address, callback) {
            this.geocoder.geocode({ address: address }, (results, status) => {
                if (status === google.maps.GeocoderStatus.OK) {
                    callback(
                        results[0].geometry.location,
                        results[0].formatted_address
                    );
                } else {
                    // Geocode was not successful
                }
            });
            this.$forceUpdate();
        },

        openLocationPopup() {
            $("#locationModal").modal("show");
            this.initMap();
        },

        closePopup() {
            // console.log("Closing popup...");
            $("#locationModal").modal("hide");
        },

        opendroplocation(index) {
            this.currentDropLocationIndex = index;
            $("#droplocation").modal("show");
        },

        closePopup2() {
            $("#droplocation").modal("hide");
        },

        initializeMap() {
            const mapElement = document.getElementById("map");
            const modelPickupAddressElement = document.getElementById("map2");
            const modelDropAddressElement = document.getElementById("map3");

            this.markers = {
                map2: null,
                map3: null,
            };

            if (mapElement) {
                this.map = new google.maps.Map(mapElement, {
                    center: { lat: 41.203323, lng: -77.194527 },
                    zoom: 5,
                });

                this.directionsRenderer = new google.maps.DirectionsRenderer();
                this.directionsRenderer.setMap(this.map);
                this.directionsService = new google.maps.DirectionsService(); // Add DirectionsService
                this.geocoder = new google.maps.Geocoder();
                this.updateMap();

                google.maps.event.addListener(this.map, "click", (event) => {
                    event.stop();
                });
            }

            if (modelPickupAddressElement) {
                this.map2 = new google.maps.Map(modelPickupAddressElement, {
                    center: { lat: 41.203323, lng: -77.194527 },
                    zoom: 5,
                });

                this.map2.addListener("click", (event) => {
                    const lat = event.latLng.lat();
                    const lng = event.latLng.lng();
                    const latLng = new google.maps.LatLng(lat, lng);

                    // Store temporarily until the user clicks "Set"
                    this.tempPickupLocation = { lat, lng, latLng };

                    // Optionally clear previous marker
                    if (this.markers.map2) this.markers.map2.setMap(null);
                    this.markers.map2 = new google.maps.Marker({
                        position: latLng,
                        map: this.map2,
                    });
                });
            }

            if (modelDropAddressElement) {
                this.map3 = new google.maps.Map(modelDropAddressElement, {
                    center: { lat: 41.203323, lng: -77.194527 },
                    zoom: 5,
                });

                this.map3.addListener("click", (event) => {
                    const lat = event.latLng.lat();
                    const lng = event.latLng.lng();
                    const latLng = new google.maps.LatLng(lat, lng);

                    // Store temporarily until the user clicks "Set"
                    this.tempDropLocation = { lat, lng, latLng };

                    // Optionally clear previous marker
                    if (this.markers.map3) this.markers.map3.setMap(null);
                    this.markers.map3 = new google.maps.Marker({
                        position: latLng,
                        map: this.map3,
                    });
                });
            }
        },

        setPickupAddress() {
            if (this.tempPickupLocation) {
                const { lat, lng, latLng } = this.tempPickupLocation;

                // Use geocodeAddress to get the formatted address
                this.geocodeAddress(
                    `${lat}, ${lng}`,
                    (latLng, formattedAddress) => {
                        this.form.customer_lat = lat;
                        this.form.customer_lon = lng;
                        this.form.pickup_address = formattedAddress;

                        // Optionally clear the temp location
                        this.tempPickupLocation = null;

                        // Update the map to reflect the changes
                        this.updateMap();
                        this.calculateTravelTime();
                        this.closePopup();
                    }
                );

            }
        },

        setDropAddress() {
            if (this.tempDropLocation) {
                const { lat, lng } = this.tempDropLocation;

                // Use geocodeAddress to get the formatted address
                this.geocodeAddress(
                    `${lat}, ${lng}`,
                    (latLng, formattedAddress) => {
                        const index = this.currentDropLocationIndex; // Get the stored index
                        this.form.drop_locations[index].drop_lat = lat;
                        this.form.drop_locations[index].drop_lon = lng;
                        this.form.drop_locations[index].drop_location =
                            formattedAddress;
                        this.$forceUpdate();
                        // Optionally clear the temp location and current index
                        this.tempDropLocation = null;
                        this.currentDropLocationIndex = null;

                        // Update the map to reflect the changes
                        this.updateMap();
                        this.calculateTravelTime();
                        this.closePopup2();
                    }
                );
            }
        },

        calculateTravelTime() {
            if (!this.form.customer_lat || this.form.drop_locations.length === 0) return;

            const origin = new google.maps.LatLng(this.form.customer_lat, this.form.customer_lon); // Pickup location
            const waypoints = this.form.drop_locations.map((location) => ({
                location: new google.maps.LatLng(location.drop_lat, location.drop_lon),
                stopover: true
            }));
            const destination = new google.maps.LatLng(
                this.form.drop_locations[this.form.drop_locations.length - 1].drop_lat,
                this.form.drop_locations[this.form.drop_locations.length - 1].drop_lon
            ); // Last drop location

            const request = {
                origin: origin,
                destination: destination,
                waypoints: waypoints,
                travelMode: google.maps.TravelMode.DRIVING, // Can be WALKING, BICYCLING, or TRANSIT
                unitSystem: google.maps.UnitSystem.METRIC, // or IMPERIAL
            };

            this.directionsService.route(request, (result, status) => {
                if (status === google.maps.DirectionsStatus.OK) {
                    this.directionsRenderer.setDirections(result);

                    // Extracting estimated time from the result
                    const legs = result.routes[0].legs;
                    let totalDuration = 0;

                    legs.forEach((leg) => {
                        totalDuration += leg.duration.value; // Duration in seconds
                    });

                    // Convert total duration to minutes
                    const minutes = Math.round(totalDuration / 60);

                    // Optionally, you can display this on the map or on the UI
                    this.displayEstimatedTime(minutes);
                } else {
                    // Directions request failed
                }
            });
        },
        displayEstimatedTime(minutes) {
            // You can display this time on your UI, for example in a div with id 'time-display'
            const timeDisplayElement = document.getElementById("time-display");
            if (timeDisplayElement) {
                timeDisplayElement.innerHTML = `Estimated time: ${minutes} minutes`;
            }
        },

        // updateMap() {
        //     if (!this.map) return;

        //     // Clear existing markers and directions
        //     if (this.pickupMarker) this.pickupMarker.setMap(null);

        //     this.dropMarkers.forEach((marker) => marker.setMap(null));

        //     this.dropMarkers = [];

        //     if (this.directionsRenderer)
        //         this.directionsRenderer.setDirections({ routes: [] });

        //     if (
        //         this.form.customer_lat &&
        //         this.form.customer_lon &&
        //         this.form.drop_lat &&
        //         this.form.drop_lon
        //     ) {
        //         const pickupLatLng = new google.maps.LatLng(
        //             this.form.customer_lat,
        //             this.form.customer_lon
        //         );
        //         const dropLatLng = new google.maps.LatLng(
        //             this.form.drop_lat,
        //             this.form.drop_lon
        //         );

        //         this.pickupMarker = new google.maps.Marker({
        //             position: pickupLatLng,
        //             map: this.map,
        //             title: "Pickup Address",
        //             draggable: true,
        //         });

        //         this.dropMarker = new google.maps.Marker({
        //             position: dropLatLng,
        //             map: this.map,
        //             title: "Drop Address",
        //             draggable: true,
        //         });

        //         this.addDragEndListener(this.pickupMarker, "pickup");
        //         this.addDragEndListener(this.dropMarker, "drop");

        //         const directionsService = new google.maps.DirectionsService();

        //         directionsService.route(
        //             {
        //                 origin: pickupLatLng,
        //                 destination: dropLatLng,
        //                 travelMode: google.maps.TravelMode.DRIVING, // Change as necessary
        //             },
        //             (response, status) => {
        //                 if (status === google.maps.DirectionsStatus.OK) {
        //                     this.directionsRenderer.setDirections(response);

        //                     // Extract distance and duration from the response
        //                     const route = response.routes[0]; // Get the first route
        //                     const leg = route.legs[0]; // Get the first leg of the route

        //                     this.form.total_distance = leg.distance.text; // e.g., "12.3 km"
        //                     this.form.total_amount = leg.duration.text; // e.g., "15 mins"

        //                     // Calculate a position for the custom label
        //                     const midpointLatLng = new google.maps.LatLng(
        //                         (pickupLatLng.lat() + dropLatLng.lat()) / 2,
        //                         (pickupLatLng.lng() + dropLatLng.lng()) / 2
        //                     );

        //                     // Create a custom overlay for the distance and duration
        //                     this.createCustomLabel(
        //                         midpointLatLng,
        //                         `${this.form.total_distance} | ${this.form.total_amount}`
        //                     );
        //                 } else {
        //                     console.error(
        //                         "Directions request failed due to " + status
        //                     );
        //                 }
        //             }
        //         );

        //         const bounds = new google.maps.LatLngBounds();
        //         bounds.extend(pickupLatLng);
        //         bounds.extend(dropLatLng);
        //         this.map.fitBounds(bounds);
        //     }

        //     if (
        //         this.form.customer_lat &&
        //         this.form.customer_lon &&
        //         this.form.drop_locations.length > 0
        //     ) {
        //         this.drawRoute();
        //     }
        // },

        // updateMap() {
        //     if (!this.map) return;

        //     // Clear existing markers and directions
        //     if (this.pickupMarker) this.pickupMarker.setMap(null);

        //     this.dropMarkers.forEach((marker) => marker.setMap(null));
        //     this.dropMarkers = [];

        //     if (this.directionsRenderer)
        //         this.directionsRenderer.setDirections({ routes: [] });

        //     // Create markers for pickup and drop locations
        //     if (this.form.customer_lat && this.form.customer_lon) {
        //         const pickupLatLng = new google.maps.LatLng(
        //             this.form.customer_lat,
        //             this.form.customer_lon
        //         );

        //         this.pickupMarker = new google.maps.Marker({
        //             position: pickupLatLng,
        //             map: this.map,
        //             title: "Pickup Address",
        //             draggable: true,
        //         });

        //         this.addDragEndListener(this.pickupMarker, "pickup");
        //     }

        //     this.form.drop_locations.forEach((dropLocation, index) => {
        //         if (dropLocation.drop_lat && dropLocation.drop_lon) {
        //             const dropLatLng = new google.maps.LatLng(
        //                 dropLocation.drop_lat,
        //                 dropLocation.drop_lon
        //             );

        //             const marker = new google.maps.Marker({
        //                 position: dropLatLng,
        //                 map: this.map,
        //                 title: `Drop Location ${index + 1}`,
        //                 draggable: true,
        //             });

        //             this.addDragEndListener(marker, `drop_${index}`);
        //             this.dropMarkers.push(marker);
        //         }
        //     });

        //     this.drawRoute();
        // },
        updateMap() {
            if (!this.map) return;

            /* ----- pickup & drop markers ----- */
            if (this.pickupMarker) this.pickupMarker.setMap(null);
            this.dropMarkers.forEach(m => m.setMap(null));
            this.dropMarkers = [];

            /* add (or re‑add) the pickup marker */
            // if (this.form.customer_lat && this.form.customer_lon) {
            //     const pickup = new google.maps.LatLng(this.form.customer_lat, this.form.customer_lon);
            //     this.pickupMarker = new google.maps.Marker({
            //         position: pickup,
            //         map: this.map,
            //         title: 'Pickup',
            //         draggable: true
            //     });
            //     // this.addDragEndListener(this.pickupMarker, 'pickup');
            // }

            // /* add drop markers */
            // this.form.drop_locations.forEach((loc, i) => {
            //     if (!loc.drop_lat || !loc.drop_lon) return;
            //     const p = new google.maps.LatLng(loc.drop_lat, loc.drop_lon);
            //     const m = new google.maps.Marker({
            //         position: p,
            //         map: this.map,
            //         title: `Drop ${i + 1}`,
            //         draggable: true
            //     });
            //     // this.addDragEndListener(m, `drop_${i}`);
            //     this.dropMarkers.push(m);
            // });

            /* ----- only clear + redraw the polyline when we have enough data ----- */
            const haveRoute =
                this.form.customer_lat && this.form.customer_lon &&
                this.form.drop_locations.some(l => l.drop_lat && l.drop_lon);

            if (haveRoute) {
                /* completely clear previous route & overlays */
                if (this.directionsRenderer) this.directionsRenderer.setDirections({ routes: [] });
                this.clearOverlays();
                /* draw the fresh route */
                this.drawRoute();
            }
        },

        // updateMap_test() {
        //     if (!this.map) return;

        //     // Clear existing markers and routes
        //     if (this.pickupMarker) this.pickupMarker.setMap(null);
        //     this.dropMarkers.forEach((marker) => marker.setMap(null));
        //     this.dropMarkers = [];
        //     if (this.directionsRenderer)
        //         this.directionsRenderer.setDirections({ routes: [] });

        //     const pickupLatLng = new google.maps.LatLng(
        //         this.form.customer_lat,
        //         this.form.customer_lon
        //     );

        //     // Add Pickup Marker
        //     if (this.form.customer_lat && this.form.customer_lon) {
        //         this.pickupMarker = new google.maps.Marker({
        //             position: pickupLatLng,
        //             map: this.map,
        //             title: "Pickup Address",
        //             draggable: true,
        //         });
        //         this.addDragEndListener(this.pickupMarker, "pickup");
        //     }

        //     // Add Drop Markers
        //     this.form.drop_locations.forEach((location, index) => {
        //         const dropLatLng = new google.maps.LatLng(
        //             location.drop_lat,
        //             location.drop_lon
        //         );
        //         const dropMarker = new google.maps.Marker({
        //             position: dropLatLng,
        //             map: this.map,
        //             title: `Drop Address ${index + 1}`,
        //             draggable: true,
        //         });
        //         this.dropMarkers.push(dropMarker);
        //         this.addDragEndListener(dropMarker, `drop_${index}`);
        //     });

        //     // Render Route
        //     const directionsService = new google.maps.DirectionsService();
        //     if (
        //         this.form.customer_lat &&
        //         this.form.customer_lon &&
        //         this.form.drop_locations.length > 0
        //     ) {
        //         const waypoints = this.form.drop_locations
        //             .slice(0, -1)
        //             .map((location) => ({
        //                 location: new google.maps.LatLng(
        //                     location.drop_lat,
        //                     location.drop_lon
        //                 ),
        //                 stopover: true,
        //             }));
        //         const destination = new google.maps.LatLng(
        //             this.form.drop_locations[
        //                 this.form.drop_locations.length - 1
        //             ].drop_lat,
        //             this.form.drop_locations[
        //                 this.form.drop_locations.length - 1
        //             ].drop_lon
        //         );
        //         directionsService.route(
        //             {
        //                 origin: pickupLatLng,
        //                 destination: destination,
        //                 waypoints: waypoints,
        //                 travelMode: google.maps.TravelMode.DRIVING,
        //             },
        //             (response, status) => {
        //                 if (status === google.maps.DirectionsStatus.OK) {
        //                     this.directionsRenderer.setDirections(response);
        //                     const leg = response.routes[0].legs[0];
        //                     this.form.total_distance = leg.distance.text;
        //                     this.form.total_amount = leg.duration.text;
        //                     this.createCustomLabel(
        //                         pickupLatLng,
        //                         `${this.form.total_distance} | ${this.form.total_amount}`
        //                     );
        //                 } else {
        //                     console.error(
        //                         `Directions request failed: ${status}`
        //                     );
        //                 }
        //             }
        //         );
        //     }

        //     // Adjust Bounds
        //     const bounds = new google.maps.LatLngBounds();
        //     bounds.extend(pickupLatLng);
        //     this.form.drop_locations.forEach((location) => {
        //         bounds.extend(
        //             new google.maps.LatLng(location.drop_lat, location.drop_lon)
        //         );
        //     });
        //     this.map.fitBounds(bounds);
        // },

        createCustomLabel(position, text) {
            // Create a custom div for the label
            const labelDiv = document.createElement("div");
            labelDiv.style.backgroundColor = "rgba(0, 0, 255, 0.7)"; // Semi-transparent blue background
            labelDiv.style.color = "white"; // Text color
            labelDiv.style.padding = "5px 10px"; // Padding
            labelDiv.style.borderRadius = "5px"; // Rounded corners
            labelDiv.style.position = "absolute";
            labelDiv.style.fontSize = "16px";
            labelDiv.style.zIndex = "1000"; // Ensure it appears above the map

            labelDiv.innerHTML = text;

            // Set the position of the label on the map
            const overlay = new google.maps.OverlayView();
            overlay.onAdd = function () {
                const layer = document.createElement("div");
                layer.appendChild(labelDiv);
                this.getPanes().overlayLayer.appendChild(layer);

                // Set the overlay position
                overlay.draw = function () {
                    const projection = this.getProjection();
                    const point = projection.fromLatLngToDivPixel(position);
                    labelDiv.style.left = point.x + "px";
                    labelDiv.style.top = point.y + "px";
                };
            };
            overlay.setMap(this.map);
        },

        // drawRoute() {
        //     if (!this.map) return;

        //     const directionsService = new google.maps.DirectionsService();

        //     // Ensure drop locations exist before proceeding
        //     if (this.form.drop_locations.length === 0) {
        //         console.error("No drop locations available for routing.");
        //         return;
        //     }

        //     // Waypoints should include all drop locations except the last one
        //     const waypoints = this.form.drop_locations
        //         .slice(0, -1)
        //         .map((location) => ({
        //             location: new google.maps.LatLng(
        //                 location.drop_lat,
        //                 location.drop_lon
        //             ),
        //             stopover: true,
        //         }));

        //     const origin = new google.maps.LatLng(
        //         this.form.customer_lat,
        //         this.form.customer_lon
        //     );
        //     const destination = new google.maps.LatLng(
        //         this.form.drop_locations[
        //             this.form.drop_locations.length - 1
        //         ].drop_lat,
        //         this.form.drop_locations[
        //             this.form.drop_locations.length - 1
        //         ].drop_lon
        //     );

        //     const request = {
        //         origin: origin,
        //         destination: destination,
        //         waypoints: waypoints,
        //         travelMode: google.maps.TravelMode.DRIVING, // Change if necessary
        //     };

        //     // console.log('Route Request:', request);

        //     directionsService.route(request, (result, status) => {
        //         if (status === google.maps.DirectionsStatus.OK) {
        //             if (!this.directionsRenderer) {
        //                 this.directionsRenderer =
        //                     new google.maps.DirectionsRenderer({
        //                         polylineOptions: {
        //                             strokeColor: "#0000FF", // Blue line for the route
        //                             strokeWeight: 5, // Adjust stroke weight for visibility
        //                         },
        //                         map: this.map, // Set the map during initialization
        //                         suppressMarkers: true, // Optional: Suppress default markers for waypoints
        //                     });
        //             }
        //             this.directionsRenderer.setDirections(result);
        //         } else {
        //             console.error("Directions request failed due to", status);
        //         }
        //     });
        // },

        drawRoute_old() {
            if (!this.form.customer_lat || !this.form.customer_lon) return;

            const directionsService = new google.maps.DirectionsService();

            const origin = new google.maps.LatLng(
                this.form.customer_lat,
                this.form.customer_lon
            );
            // Directions service and drop locations processed
            const waypoints = this.form.drop_locations
                .slice(0, -1)
                .map((location) => ({
                    location: new google.maps.LatLng(location.drop_lat, location.drop_lon),
                    stopover: true,
                }));

            const destination = new google.maps.LatLng(
                this.form.drop_locations.slice(-1)[0].drop_lat,
                this.form.drop_locations.slice(-1)[0].drop_lon
            );
            if (waypoints.length == 0 && origin.equals(destination)) {
                // Pickup and drop are same. Skipping route draw.
                this.directionsRenderer.set('directions', null);
                this.form.total_distance = '0 mi';
                this.form.total_amount = '0 mins';
                return;
            }

            // Response and status processed
            directionsService.route(
                {
                    origin: origin,
                    destination: destination,
                    waypoints: waypoints,
                    travelMode: google.maps.TravelMode.DRIVING,
                },
                (response, status) => {
                    // Response data received
                    if (status === google.maps.DirectionsStatus.OK) {
                        this.directionsRenderer.setDirections(response);

                        // Optional: Extract and display total distance and duration
                        const route = response.routes[0];

                        // const totalDistance = route.legs.reduce(
                        //     (sum, leg) => sum + leg.distance.value,
                        //     0
                        // );
                        // const totalDuration = route.legs.reduce(
                        //     (sum, leg) => sum + leg.duration.value,
                        //     0
                        // );
                        let totalDistance = 0;
                        let totalDuration = 0;
                        // Total distance calculated
                        route.legs.forEach((leg, index) => {
                            totalDistance += leg.distance.value; // Distance in meters
                            totalDuration += leg.duration.value; // Duration in seconds

                            // Get midpoint of the route segment
                            const midpoint = this.getMidpoint(leg.start_location, leg.end_location);

                            // Format distance & time: e.g., "12 km | 20 mins"
                            this.distanceTimeText = `${(leg.distance.value / 1609.34).toFixed(2)} mi | ${leg.duration.text}`;


                            // Add label on the map
                            this.addDistanceTimeLabel(midpoint, this.distanceTimeText);
                        });

                        // Store & display total estimated values
                        this.form.total_distance = (totalDistance / 1609.34).toFixed(2) + " mi"; // Convert meters to miles
                        this.form.total_amount = Math.ceil(totalDuration / 60) + " mins";

                    } else {
                        // Directions request failed
                    }
                }
            );
        },
        // drawRoute() {
        //     if (!this.form.customer_lat || !this.form.customer_lon) return;
        //     this.clearOverlays();
        //     const dropList = this.form.drop_locations;
        //     console.log("dropList =>",dropList);
        //     if (!Array.isArray(dropList) || !dropList.length) return;

        //     // ⚠️ Skip if any drop point is missing lat/lon
        //     const allValid = dropList.every(loc => loc.drop_lat && loc.drop_lon);
        //     if (!allValid) return;
        //     const directionsService = new google.maps.DirectionsService();
        //     const origin = new google.maps.LatLng(this.form.customer_lat, this.form.customer_lon);

        //     const waypoints = dropList.slice(0, -1).map(loc => ({
        //         location: new google.maps.LatLng(loc.drop_lat, loc.drop_lon),
        //         stopover: true,
        //     }));
        //     const destination = new google.maps.LatLng(
        //         dropList[dropList.length - 1].drop_lat,
        //         dropList[dropList.length - 1].drop_lon
        //     );

        //     console.log("origin => ",origin);
        //     console.log("destination => ",destination);
        //     console.log("waypoints => ",waypoints);
        //     // 🆕 Track request so we ignore late/stale replies
        //     const reqId = ++this.lastRouteRequestId;

        //     directionsService.route(
        //         {
        //             origin: origin,
        //             destination: destination,
        //             waypoints: waypoints,
        //             travelMode: google.maps.TravelMode.DRIVING,
        //             optimizeWaypoints: false,
        //         },
        //         (response, status) => {
        //             console.log("response =>",response);
        //             if (reqId !== this.lastRouteRequestId) return;

        //             if (status === google.maps.DirectionsStatus.OK) {
        //                 this.directionsRenderer.setDirections(response);

        //                 const route = response.routes[0];
        //                 let totalDistance = 0;
        //                 let totalDuration = 0;

        //                 route.legs.forEach((leg, index) => {
        //                     totalDistance += leg.distance.value;
        //                     totalDuration += leg.duration.value;

        //                     const midpoint = this.getMidpoint(leg.start_location, leg.end_location);
        //                     this.distanceTimeText = `${(leg.distance.value / 1609.34).toFixed(2)} mi | ${leg.duration.text}`;
        //                     this.addDistanceTimeLabel(midpoint, this.distanceTimeText);
        //                 });

        //                 this.form.total_distance = (totalDistance / 1609.34).toFixed(2) + " mi";
        //                 this.form.total_amount = Math.ceil(totalDuration / 60) + " mins";
        //             } else {
        //                 console.error("Directions request failed due to", status);
        //             }
        //         }
        //     );
        // },
        distanceMeters(pt1, pt2) {
            const R = 6371000;                          // Earth radius
            const toRad = deg => deg * Math.PI / 180;
            const dLat = toRad(pt2.lat() - pt1.lat());
            const dLng = toRad(pt2.lng() - pt1.lng());
            const a = Math.sin(dLat / 2) ** 2 +
                Math.cos(toRad(pt1.lat())) *
                Math.cos(toRad(pt2.lat())) *
                Math.sin(dLng / 2) ** 2;
            return 2 * R * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        },

        drawRoute() {
            if (!this.form.customer_lat || !this.form.customer_lon) return;

            const drops = this.form.drop_locations.filter(d => d.drop_lat && d.drop_lon);
            if (!drops.length) return;

            const origin = new google.maps.LatLng(this.form.customer_lat, this.form.customer_lon);
            const lastDrop = new google.maps.LatLng(
                drops[drops.length - 1].drop_lat,
                drops[drops.length - 1].drop_lon
            );

            /* tolerant round‑trip check (≤ threshold metres) */
            const isRoundTrip =
                this.distanceMeters(origin, lastDrop) <= this.ROUND_TRIP_THRESHOLD_METERS;

            /* ----- build outward leg ----- */
            let outwardDest = lastDrop;
            let outwardWaypoints = [];

            if (isRoundTrip && drops.length >= 2) {
                /* keep everything up to (but not incl.) the real final stop */
                outwardDest = new google.maps.LatLng(
                    drops[drops.length - 2].drop_lat,
                    drops[drops.length - 2].drop_lon
                );
                outwardWaypoints = drops.slice(0, -2).map(l => ({
                    location: new google.maps.LatLng(l.drop_lat, l.drop_lon),
                    stopover: true
                }));
            } else {
                outwardWaypoints = drops.slice(0, -1).map(l => ({
                    location: new google.maps.LatLng(l.drop_lat, l.drop_lon),
                    stopover: true
                }));
            }

            const reqId = ++this.lastRouteRequestId;
            const ds = new google.maps.DirectionsService();

            /* first (outward) request */
            ds.route({
                origin,
                destination: outwardDest,
                waypoints: outwardWaypoints,
                travelMode: google.maps.TravelMode.DRIVING,
                optimizeWaypoints: false,
            }, (outRes, outStat) => {
                if (reqId !== this.lastRouteRequestId) return;
                if (outStat !== google.maps.DirectionsStatus.OK) {
                    // Outward leg failed
                    return;
                }

                if (!isRoundTrip) {
                    this.renderFullRoute([outRes]);            // open trip
                    return;
                }

                /* second (return) request */
                ds.route({
                    origin: outwardDest,
                    destination: origin,
                    travelMode: google.maps.TravelMode.DRIVING
                }, (backRes, backStat) => {
                    if (backStat !== google.maps.DirectionsStatus.OK) {
                        // Return leg failed
                        this.renderFullRoute([outRes]);
                    } else {
                        this.renderFullRoute([outRes, backRes]); // full loop
                    }
                });
            });
        },
        renderFullRoute(routeArr) {
            const allLegs = routeArr.flatMap(r => r.routes[0].legs);

            // 1. Outward polyline (blue)
            if (!this.directionsRenderer) {
                this.directionsRenderer = new google.maps.DirectionsRenderer({
                    suppressMarkers: true,
                    polylineOptions: { strokeWeight: 5, strokeColor: '#4285F4' },
                });
                this.directionsRenderer.setMap(this.map);
            }
            this.directionsRenderer.setDirections(routeArr[0]);

            // 2. Return polyline (red)
            if (routeArr.length === 2) {
                if (!this.directionsRendererReturn) {
                    this.directionsRendererReturn = new google.maps.DirectionsRenderer({
                        suppressMarkers: true,
                        polylineOptions: {
                            strokeWeight: 4,
                            strokeColor: '#EA4335',
                            strokeOpacity: 0.7
                        }
                    });
                    this.directionsRendererReturn.setMap(this.map);
                }
                this.directionsRendererReturn.setDirections(routeArr[1]);
            } else if (this.directionsRendererReturn) {
                this.directionsRendererReturn.setDirections({ routes: [] });
            }

            // 3. Clear overlays and add custom markers
            this.clearOverlays();
            const labels = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            const markerPoints = [
                allLegs[0].start_location,
                ...allLegs.map(leg => leg.end_location)
            ];
            markerPoints.forEach((pt, idx) => {
                const marker = new google.maps.Marker({
                    position: pt,
                    map: this.map,
                    label: labels[idx] || '',
                    title: `Stop ${labels[idx] || ''}`,
                    zIndex: idx,
                });
                this.mapOverlays.push(marker);
            });

            // 4. Calculate total distance and duration (no per-leg labels)
            let totalDist = 0, totalDur = 0;
            allLegs.forEach((leg) => {
                totalDist += leg.distance.value;  // in meters
                totalDur += leg.duration.value;  // in seconds
            });

            // 5. Center label: Total summary
            const bounds = new google.maps.LatLngBounds();
            routeArr.forEach(r => {
                r.routes[0].overview_path.forEach(p => bounds.extend(p));
            });
            this.map.fitBounds(bounds);

            const center = bounds.getCenter();
            const totalText = `Total: ${(totalDist / 1609.344).toFixed(2)} mi | ${Math.round(totalDur / 60)} mins`;
            this.addDistanceTimeLabel(center, totalText);

            // 6. Set form fields
            this.form.total_distance = (totalDist / 1609.344).toFixed(2) + ' mi';
            this.form.total_amount = Math.round(totalDur / 60) + ' mins';
        },
        addDistanceTimeLabel(position, text) {
            const labelDiv = document.createElement("div");
            labelDiv.style.backgroundColor = "rgba(0, 51, 153, 0.9)";
            labelDiv.style.color = "#FFFFFF";
            labelDiv.style.padding = "6px 12px";
            labelDiv.style.borderRadius = "8px";
            labelDiv.style.fontSize = "14px";
            labelDiv.style.fontWeight = "bold";
            labelDiv.style.boxShadow = "2px 2px 8px rgba(0, 0, 0, 0.3)";
            labelDiv.style.border = "1px solid #002366";
            labelDiv.style.textAlign = "center";
            labelDiv.style.position = "absolute";
            labelDiv.innerHTML = text;

            const overlay = new google.maps.OverlayView();
            overlay.onAdd = function () {
                const layer = document.createElement("div");
                layer.appendChild(labelDiv);
                this.getPanes().overlayLayer.appendChild(layer);

                overlay.draw = function () {
                    const projection = this.getProjection();
                    const point = projection.fromLatLngToDivPixel(position);
                    labelDiv.style.left = `${point.x}px`;
                    labelDiv.style.top = `${point.y}px`;
                };
            };

            overlay.onRemove = function () {
                labelDiv.parentNode?.removeChild(labelDiv);
            };

            overlay.setMap(this.map);
            this.mapOverlays.push(overlay); // Track overlay
        },
        // clearOverlays() {
        //     this.mapOverlays.forEach((overlay) => {
        //         overlay.setMap(null); // Triggers onRemove
        //     });
        //     this.mapOverlays = []; // Reset
        // },
        clearOverlays() {
            this.mapOverlays.forEach(o => o.setMap(null));
            this.mapOverlays = [];
        },
        getMidpoint(latLng1, latLng2) {
            return new google.maps.LatLng(
                (latLng1.lat() + latLng2.lat()) / 2,
                (latLng1.lng() + latLng2.lng()) / 2
            );
        },
        async setDropLocations() {
            if (this.joblocations && this.joblocations.length > 0) {
                for (let i = 0; i < this.joblocations.length; i++) {
                    const location = this.joblocations[i];
                    const coords = await this.fetchCoordinates(
                        location.drop_address
                    );
                    this.$set(this.form.drop_locations, i, {
                        drop_location: location.drop_address,
                        drop_lat: coords.lat || "", // Default values if no coordinates
                        drop_lon: coords.lng || "",
                    });
                }
            }
        },

        addDropMarker(index) {
            const dropLatLng = new google.maps.LatLng(
                this.form.drop_locations[index].drop_lat,
                this.form.drop_locations[index].drop_lon
            );
            // console.log(`Adding Drop Marker ${index + 1}:`, dropLatLng);
            const dropMarker = new google.maps.Marker({
                position: dropLatLng,
                map: this.map,
                title: `Drop Address ${index + 1} (D)`,
                icon: "http://maps.google.com/mapfiles/ms/icons/red-dot.png", // Red icon for drop markers
                draggable: true,
            });
            this.dropMarkers.push(dropMarker);
            this.addDragEndListener(dropMarker, `drop_${index}`);
        },
        addDragEndListener(marker, type) {
            // alert('dragged');
            google.maps.event.addListener(marker, "dragend", (event) => {
                const lat = event.latLng.lat();
                const lng = event.latLng.lng();
                this.geocodeAddress(
                    `${lat}, ${lng}`,
                    (latLng, formattedAddress) => {
                        if (type === "pickup") {
                            this.form.customer_lat = lat;
                            this.form.customer_lon = lng;
                            this.form.pickup_address = formattedAddress;
                        } else if (type.startsWith("drop")) {
                            const index = parseInt(type.split("_")[1]);
                            this.form.drop_locations[index].drop_lat = lat;
                            this.form.drop_locations[index].drop_lon = lng;
                            this.form.drop_locations[index].drop_location =
                                formattedAddress;
                        }
                        this.updateMap();
                    }
                );
            });
        },
        initializeDropLocations(joblocations) {
            if (!Array.isArray(joblocations)) {
                return [
                    {
                        drop_location: "",
                        drop_lat: "",
                        drop_lon: "",
                    },
                ];
            }
            return joblocations.map((location) => ({
                drop_location: location.drop_address || "",
                drop_lat: location.drop_lat ? parseFloat(location.drop_lat) : "", // Convert to number
                drop_lon: location.drop_long ? parseFloat(location.drop_long) : "", // Convert to number
            }));
        },
        // initializeAutocomplete() {
        //     const pickupInput = this.$refs.pickupAddress;
        //     if (pickupInput) {
        //         const pickupAutocomplete = new google.maps.places.Autocomplete(
        //             pickupInput
        //         );
        //         pickupAutocomplete.addListener("place_changed", () => {
        //             const place = pickupAutocomplete.getPlace();
        //             if (!place.geometry) return;
        //             this.form.pickup_address = place.formatted_address;
        //             this.form.customer_lat = place.geometry.location.lat();
        //             this.form.customer_lon = place.geometry.location.lng();
        //             this.updateMap();
        //         });
        //     }

        //     this.form.drop_locations.forEach((dropLocation, index) => {
        //         const dropInput = this.$refs[`dropLocationInput_${index}`][0];
        //         if (dropInput) {
        //             // alert('drop locatins');
        //             const dropAutocomplete =
        //                 new google.maps.places.Autocomplete(dropInput);
        //             dropAutocomplete.addListener("place_changed", () => {
        //                 const place = dropAutocomplete.getPlace();
        //                 if (!place.geometry) return;
        //                 this.form.drop_locations[index].drop_location =
        //                     place.formatted_address;
        //                 this.form.drop_locations[index].drop_lat =
        //                     place.geometry.location.lat();
        //                 this.form.drop_locations[index].drop_lon =
        //                     place.geometry.location.lng();
        //                 this.updateMap();
        //             });
        //         }
        //     });
        // },

        initializeAutocomplete() {
            const pickupInput = this.$refs.pickupAddress;
            if (pickupInput) {
                const pickupAutocomplete = new google.maps.places.Autocomplete(
                    pickupInput
                );
                pickupAutocomplete.addListener("place_changed", () => {
                    const place = pickupAutocomplete.getPlace();
                    if (!place.geometry) return;
                    this.form.pickup_address = place.formatted_address;
                    this.form.customer_lat = place.geometry.location.lat();
                    this.form.customer_lon = place.geometry.location.lng();
                    this.updateMap();
                });
            }

            this.form.drop_locations.forEach((_, index) => {
                const refItem = this.$refs[`dropLocationInput_${index}`];
                const dropInput = Array.isArray(refItem) ? refItem[0] : refItem;

                if (dropInput) {
                    const dropAutocomplete = new google.maps.places.Autocomplete(dropInput);
                    dropAutocomplete.addListener("place_changed", () => {
                        const place = dropAutocomplete.getPlace();
                        if (!place.geometry) return;
                        this.form.drop_locations[index].drop_location = place.formatted_address;
                        this.form.drop_locations[index].drop_lat = place.geometry.location.lat();
                        this.form.drop_locations[index].drop_lon = place.geometry.location.lng();
                        this.updateMap();
                    });
                }
            });
            this.$forceUpdate();
        },
        mapSpecialAssistantToObjects(special_assistant_ids) {
            if (special_assistant_ids) {
                if (special_assistant_ids) {
                    const specialAssistantsString = special_assistant_ids;
                    const matchingSpecialAssistant = specialAssistantsString
                        .map(id => this.specialassistants_new.find(special_assistant => special_assistant.id === parseInt(id)))
                        .filter(special_assistant => special_assistant !== undefined);

                    return matchingSpecialAssistant;
                }
            }
            return [];
        },

    },
    created() {
        this.form.days = this.form.days || {
            sunday: true,
            monday: true,
            tuesday: true,
            wednesday: true,
            thursday: true,
            friday: true,
            saturday: true,
        };

        if (this.time_format) {
            this.form.time_format = this.time_format;
        }

        // Check if `data` and `subscriptions` exist before accessing
        if (this.data && this.data.subscriptions) {
            this.form.days = {
                sunday: this.data.subscriptions.sunday ?? true,
                monday: this.data.subscriptions.monday ?? true,
                tuesday: this.data.subscriptions.tuesday ?? true,
                wednesday: this.data.subscriptions.wednesday ?? true,
                thursday: this.data.subscriptions.thursday ?? true,
                friday: this.data.subscriptions.friday ?? true,
                saturday: this.data.subscriptions.saturday ?? true,
            };
            this.form.start_date_time = this.data.subscriptions.start_date_time || '';
            this.form.end_date_time = this.data.subscriptions.end_date_time || '';
        }
        this.form.drop_locations = Array.isArray(this.joblocations)
            ? this.joblocations.map((location) => ({
                drop_location: location.drop_address,
                drop_lat: location.drop_lat || "",
                drop_lon: location.drop_lon || "",
            }))
            : (this.form.drop_locations = this.initializeDropLocations(
                this.joblocations
            ));

        if (this.data) {
            if (this.data.vendor_id) {
                this.form.vendor_id = this.data.vendor_id;
            }

            if (this.data.customer_id) {
                this.form.customer_id = this.data.customer_id;
            }

            // if (this.data.special_assistant_id) {
            //     this.form.special_assistant_id = this.data.special_assistant_id;
            // }

            if (this.data.route_id) {
                this.form.route_id = this.data.route_id;
            }
        }

        if (this.providerid) {
            this.fetchProviderData(this.providerid);
        }
    },
    mounted() {



        // Today date processed
        if (this.form.scheduled_time) {
            this.scheduledTime12Hour = this.formatTo12Hour(this.form.scheduled_time);
        }
        if (this.data && this.data.subscriptions) {
            this.form.days = {
                sunday: this.data.subscriptions?.sunday ?? true,
                monday: this.data.subscriptions?.monday ?? true,
                tuesday: this.data.subscriptions?.tuesday ?? true,
                wednesday: this.data.subscriptions?.wednesday ?? true,
                thursday: this.data.subscriptions?.thursday ?? true,
                friday: this.data.subscriptions?.friday ?? true,
                saturday: this.data.subscriptions?.saturday ?? true,
            };
            this.form.start_date_time = this.data.subscriptions.start_date_time || '';
            this.form.end_date_time = this.data.subscriptions.end_date_time || '';
        }
        this.initializeMap();
        this.initializeAutocomplete();
        this.form.drop_locations = this.initializeDropLocations(
            this.joblocations
        );
        this.formInitialized = true;

        if (this.form.provider_ids) {
            this.fetchProviderData(this.form.provider_ids);
        }
        if (this.form.category_id) {
            this.fetchServiceData(this.form.category_id);
        }

        this.updateFieldRequired();
        this.getUserLocation();
        // Special assistant IDs processed
        this.form.special_assistant_id = this.mapSpecialAssistantToObjects(this.special_assistant_id);
        // if (this.form.job_date) {
        //     this.form.job_date = this.formatJobDate(this.form.job_date);
        //     console.log("📅 Final Job Date:", this.form.job_date);
        // }

        //

        //

        // if (this.data && this.data.scheduled_time) {
        //     console.log("DHRUMIL TESTING:",this.data)
        //     console.log("DHRUMIL TESTING 2:",this.data.scheduled_time)

        //     // scheduled_time is like "11:30:00" (assumed to be UTC)
        //     const [hours, minutes] = this.data.scheduled_time.split(':');
        //     // Input type="time" expects "HH:MM"
        //     this.form.scheduled_time = `${hours}:${minutes}`;
        // }

        if (this.job?.scheduled_time) {
            this.form.scheduled_time = this.job.scheduled_time.substring(0, 5);
        }

        // console.log("job_date",form.job_date);
        if (this.data?.special_assistant_id) {
            // ✅ Load only the saved assistant(s) from the DB
            const ids = this.data.special_assistant_id
                .split(',')
                .map(id => parseInt(id.trim()))
                .filter(id => !isNaN(id));

            this.form.special_assistant_id = this.specialassistants.filter(sa =>
                ids.includes(sa.id)
            );
        }

    },
    computed: {
        availableDays() {
            const selectedDays = this.form.map((f) => f.days);
            return Object.entries(this.days).filter(
                ([key]) => !selectedDays.includes(parseInt(key))
            );
        },
        isSubscription() {
            return this.form.is_it_subscription === 1;
        },
        isCheckboxDisabled() {
            return !this.form.customer_id; // Disable checkbox if no customer is selected
        }
    },
});
