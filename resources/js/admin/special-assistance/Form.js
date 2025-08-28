import AppForm from '../app-components/Form/AppForm';

Vue.component('special-assistance-form', {
    mixins: [AppForm],
    props: {
        olddata: {
            type: Object,
            required: false,
            default: () => ({ city_prices: [] })
        },

        oldDocuments: {
            type: Array,
            required: false,
            default: () => []
        },

        service_id: {
            type: [String, Number],
            required: false
        },
        price_type: {
            type: String,
            required: false
        },
        price: {
            type: [String, Number],
            required: false
        },
        from: {
            type: String,
            required: false
        },
        to: {
            type: String,
            required: false
        },
        special_assistant: {
            type: String,
            required: false
        },
        services: {
            type: Array,
            required: false
        }
    },
    data: function () {
        return {
            lastEditedField: null,
            form: {
                name: '',
                status: '1',
                created_by: '',
                city_prices: this.olddata.city_prices.length > 0
                    ? this.olddata.city_prices.map(city => ({
                        ...city,
                        ranges: city.price_type === 'Range Wise'
                            ? (Array.isArray(city.ranges) && city.ranges.length > 0
                                ? city.ranges
                                : [{ from: '', to: '', price: '' }]
                            )
                            : []
                    }))
                    : [
                        {
                            city: '',
                            service_id: '',
                            price_type: '',
                            fixed_price: null,
                            base_price: null,
                            visit_price: null,
                            price_per_mile: null,
                            ranges: [{ from: '', to: '', price: '' }]
                        }
                    ],
                document_id: '',
                documents: this.oldDocuments.length ? [...this.oldDocuments] : [{ document_id: '', document_need_for: '' }],
                services: this.services,
            },
            // documents: this.documents
        }
    },
    methods: {
        removeRangePrice(index) {
            this.form.range_prices.splice(index, 1);
            this.$forceUpdate();
        },
        addRange(index) {
            if (!this.form.city_prices[index].ranges) {
                this.$set(this.form.city_prices[index], 'ranges', []);
            }
            this.form.city_prices[index].ranges.push({ from: '', to: '', price: '' });
            this.$forceUpdate();
        },
        removeRange(cityIndex, rangeIndex) {
            if (this.form.city_prices[cityIndex].ranges.length > 1) {
                this.form.city_prices[cityIndex].ranges.splice(rangeIndex, 1);
            }
            this.$forceUpdate();
        },

        handleServiceSelection(index, selectedServices) {
            this.$set(this.form.city_prices[index], 'service_id', selectedServices);
            this.$forceUpdate(); // Ensure Vue updates the UI
            console.log("Selected services updated:", this.form.city_prices[index].service_id);
        },


        loadVendorRangePricing() {
            if (this.vendorrange && this.form.range_prices.length) {
                for (let i = 0; i < this.vendorrange.length; i++) {
                    if (this.form.range_prices[0]) {
                        this.form.range_prices[0].from[i] = this.vendorrange[i].from;
                        this.form.range_prices[0].to[i] = this.vendorrange[i].to;
                        this.form.range_prices[0].price[i] = this.vendorrange[i].price;
                    }
                }
            }
        },
        handlePriceTypeChange(index) {
            let city = this.form.city_prices[index];

            // Store previous values before resetting
            if (!city._saved_data) {
                this.$set(city, '_saved_data', {
                    fixed_price: city.fixed_price,
                    base_price: city.base_price,
                    visit_price: city.visit_price,
                    price_per_mile: city.price_per_mile,
                    ranges: city.ranges ? [...city.ranges] : []
                });
            }

            if (city.price_type === 'Fixed') {
                // Restore fixed_price if switching back
                this.$set(city, 'fixed_price', city._saved_data.fixed_price || '');

                // Reset other fields
                this.$set(city, 'ranges', []);
                this.$set(city, 'base_price', null);
                this.$set(city, 'visit_price', null);
                this.$set(city, 'price_per_mile', null);
            }
            else if (city.price_type === 'Time & Distance') {
                // Restore Time & Distance values if switching back
                this.$set(city, 'base_price', city._saved_data.base_price || '');
                this.$set(city, 'visit_price', city._saved_data.visit_price || '');
                this.$set(city, 'price_per_mile', city._saved_data.price_per_mile || '');

                // Reset other fields
                this.$set(city, 'fixed_price', null);
                this.$set(city, 'ranges', []);
            }
            else if (city.price_type === 'Range Wise') {
                // Restore range values if switching back
                this.$set(city, 'ranges', city._saved_data.ranges.length > 0 ? city._saved_data.ranges : [{ from: '', to: '', price: '' }]);

                // Reset other fields
                this.$set(city, 'fixed_price', null);
                this.$set(city, 'base_price', null);
                this.$set(city, 'visit_price', null);
                this.$set(city, 'price_per_mile', null);
            }

            this.$forceUpdate();
            console.log("Updated city object:", city);
        },
        mapsserviceToObjects(service_ids) {
            if (service_ids) {
                if (this.special_assistant) {
                    const service_idsstring = this.special_assistant;
                    const idsArray = service_idsstring.split(',');
                    const matchingVehicles = idsArray
                        .map(id => this.services.find(vehicle => vehicle.id === parseInt(id)))
                        .filter(vehicle => vehicle !== undefined);

                    return matchingVehicles;
                }
                this.$forceUpdate();
            }
            return [];
        },
        addDocument() {
            if (!Array.isArray(this.form.documents)) {
                this.$set(this.form, 'documents', []);
            }
            this.form.documents.push({ document_id: '', document_need_for: '' });
            this.$forceUpdate();
        },
        removeDocument(index) {
            this.form.documents.splice(index, 1);
            this.$forceUpdate();
        },
        handleBlur(field, cityIndex, rangeIndex) {
            this.lastEditedField = field;
            this.validateSingleRange(cityIndex, rangeIndex);
        },
        validateSingleRange(cityIndex, rangeIndex) {
            const range = this.form.city_prices[cityIndex].ranges[rangeIndex];
            const from = parseFloat(range.from);
            const to = parseFloat(range.to);

            if (!isNaN(from) && !isNaN(to)) {
                if (from > to) {
                    alert("Start range must be smaller than end range");

                    if (this.lastEditedField === 'from') {
                        this.$set(range, 'from', '');
                    } else if (this.lastEditedField === 'to') {
                        this.$set(range, 'to', '');
                    }

                    this.$forceUpdate();
                }
            }
        }
    },
    created() {
        // Component lifecycle hook - no initialization needed
    },
    mounted() {

        // Initial oldDocuments loaded

        this.form.documents = this.oldDocuments.length
            ? this.oldDocuments.map(doc => ({
                document_id: String(doc.document_id),
                document_need_for: doc.document_need_for
            }))
            : [];


        // Form documents processed
        // Services loaded
        // Old documents processed

        if (this.oldDocuments.length > 0) {
            this.form.documents = this.oldDocuments.map(doc => ({
                document_id: String(doc.document_id), // Ensure it's a string for select dropdown
                document_need_for: doc.document_need_for
            }));
        } else {
            // 🛠️ Ensure fallback initialization
            this.form.documents = [{ document_id: '', document_need_for: '' }];
        }

        this.$forceUpdate();
        // Documents processed successfully

        // console.log("Old Service",form.documents);
        if (this.olddata.city_prices && this.olddata.city_prices.length > 0) {
            this.form.city_prices = Object.values(
                this.olddata.city_prices.reduce((acc, city) => {
                    let key = `${city.vendor_id}_${city.price_type}`;

                    if (!acc[key]) {
                        acc[key] = {
                            vendor_id: city.vendor_id,
                            service_id: city.service_id,
                            price_type: city.price_type,
                            base_price: city.base_price,
                            visit_price: city.visit_price,
                            price_per_mile: city.price_per_mile,
                            fixed_price: city.fixed_price,
                            ranges: []
                        };
                    }

                    if (city.price_type === 'Range Wise') {
                        const alreadyExists = acc[key].ranges.some(r =>
                            r.from === (city.from || '') &&
                            r.to === (city.to || '') &&
                            r.price === (city.price || '')
                        );

                        if (!alreadyExists) {
                            acc[key].ranges.push({
                                from: city.from || '',
                                to: city.to || '',
                                price: city.price || ''
                            });
                        }
                    }

                    return acc;
                }, {})
            );

            this.$forceUpdate();
        } else {
            this.form.city_prices = [
                {
                    city: '',
                    service_id: '',
                    price_type: '',
                    fixed_price: null,
                    base_price: null,
                    visit_price: null,
                    price_per_mile: null,
                    ranges: [{ from: '', to: '', price: '' }]
                }
            ];
            this.$forceUpdate();
        }

        if (this.service_id) {
            const serviceIds = this.service_id.split(',').map(id => parseInt(id.trim()));
            this.form.city_prices[0].service_id = this.services.filter(service =>
                serviceIds.includes(service.id)
            );
            this.$forceUpdate();
        }
        this.$forceUpdate();
        // Old data processed
        // Form data processed
    }


});
