@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Reports'))

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">

<!-- Include Choices.js JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />


<style>
    .choices__list--multiple .choices__item {
        position: relative;
        display: inline-block;
        padding: 4px 26px 4px 10px;
        border-radius: 5px;
        margin-right: 10px;
        color: #fff;
        line-height: 1;
        background: #41b883;
        margin-bottom: 5px;
        white-space: nowrap;
        overflow: hidden;
        max-width: 100%;
        text-overflow: ellipsis;
        border: none
    }

    .choices__inner {
        border: 1px solid #b9c8de;
        border-radius: 0;
        padding-right: 2.2rem !important;
        background-repeat: no-repeat;
        background-position: center right 0.52344rem;
        background-size: 1.04688rem 1.04688rem;
        min-height: 34px;
        height: auto;
        background-color: white;
    }

    .form-control {
        height: calc(1.5em + 0.75rem + 14px) !important;
    }
</style>

@section('body')
    <div class="card">
        <div class="card-header">
            <i class="fa fa-align-justify"></i> {{ trans('Report') }}
        </div>

        <div class="container-fluid" style="max-width: 89%">
            <div class="row">
                <div class="col-6">
                    <div class="card-body">
                        <label for="">Select Table</label>
                        <select id="tableDropdown" class="form-control">
                            <option value="">Select Table</option>
                            @foreach ($formattedTables as $table)
                                <option value="{{ $table['original'] }}">{{ $table['formatted'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-6">
                    <div class="card-body">
                        <label for="">Search In Column</label>
                        <select id="columnDropdown" class="form-control" multiple>
                            <div id="columnLoader" class="text-center" style="display:none;">
                                <i class="fa fa-spinner fa-spin fa-2x"></i> Loading columns...
                            </div>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">

                <div class="col-6" id="dateField" style="display: none;">
                    <div class="card-body">
                        <label for="punchDate">Select Date</label>
                        <input type="date" id="punchDate" name="punch_date" class="form-control"
                            placeholder="Select Date">
                    </div>
                </div>

                <div class="col-6">
                    <div class="card-body">
                        <label for="searchInput">Search</label>
                        <input type="text" id="searchInput" class="form-control" placeholder="Enter search keyword">
                    </div>
                </div>

                <div class="col-6">
                    <div class="card-body">
                        <label for="">Select Date Range</label>
                        <input type="text" id="dateRange" class="form-control" placeholder="Select Date Range">
                    </div>
                </div>
            </div>

            <div class="card-body d-flex justify-content-center">
                <button id="getDataBtn" class="btn btn-primary">Get Data</button>
                <button id="resetBtn" class="btn btn-warning ml-2">Reset</button>
            </div>

            <!-- Loading Spinner -->
            <div id="loadingSpinner" class="text-center" style="display:none;">
                <i class="fa fa-spinner fa-spin fa-2x"></i> Loading...
            </div>


            <!-- Table Container -->
            <div class="card-body" id="resultsContainer" style="display: none;">
                <div class="d-flex justify-content-end align-items-center mb-3">
                    <!-- Column Selector Dropdown -->
                    <div class="dropdown me-3">
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="columnSelectorDropdown"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-table-columns"></i> Select Columns
                        </button>
                        <ul class="dropdown-menu" id="columnSelectorMenu" aria-labelledby="columnSelectorDropdown">
                            <!-- Column checkboxes will be dynamically added here -->
                        </ul>
                    </div>

                    <!-- Excel Button -->
                    <button id="downloadExcelBtn" class="btn" style="border:none !important" fdprocessedid="10svu"
                        title="Download in Excel">
                        <i class="fa-solid fa-file-excel fa-2xl" style="color: rgb(4, 255, 0);"></i>
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="resultsTable">
                        <thead class="thead-dark">
                            <tr id="tableHead">
                                <th>Sr No</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>


    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script>
        $(document).ready(function() {
            const tableDropdown = $('#tableDropdown');
            const columnDropdown = $('#columnDropdown');
            const searchInput = $('#searchInput');
            const dateRange = $('#dateRange');
            $('#columnDropdown').on('change', function() {
                const selectedColumns = $(this).val();
                const dateField = $('#dateField'); // New date input field
                const dateRange = $('#dateRange'); // Existing date range input
                const searchInput = $('#searchInput'); // Search field

                if (selectedColumns.includes('punch_in') || selectedColumns.includes('punch_out')) {
                    dateField.show();
                    dateRange.hide();
                    searchInput.hide();
                } else {
                    dateField.hide();
                    dateRange.show();
                    searchInput.show();
                }
            });
            const getDataBtn = $('#getDataBtn');
            const downloadExcelBtn = $('#downloadExcelBtn');
            const resultsContainer = $('#resultsContainer');
            const tableHead = $('#tableHead');
            const tableBody = $('#tableBody');
            const columnSelectorMenu = $('#columnSelectorMenu');

            let currentData = []; // Store the current data for Excel download
            let allColumns = []; // Store all columns fetched from the server
            let filteredColumns = []; // Store columns to display in the dropdown

            // Initialize Choices.js for the column dropdown
            const columnChoices = new Choices(columnDropdown[0], {
                removeItemButton: true,
                searchEnabled: false,
            });

            // Initialize Date Range Picker
            dateRange.daterangepicker({
                autoUpdateInput: false,
                alwaysShowCalendars: true,
                locale: {
                    format: 'YYYY-MM-DD',
                    cancelLabel: 'Clear'
                },
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1,
                        'month').endOf('month')]
                }
            });

            dateRange.on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('YYYY-MM-DD') + ' to ' + picker.endDate.format(
                    'YYYY-MM-DD'));
            });

            dateRange.on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
            });

            function formatColumnName(column) {
                const columnLabels = {
                    'customer_id': 'Customer',
                    'service_id': 'Service',
                    'category_id': 'Category',
                    'provider_id': 'Provider',
                    'vendor_id': 'Vendor',
                    'driver_id': 'Driver',
                    'vehicle_id': 'Vehicle',
                    'route_id': 'Route',
                    'created_by': 'Created By',
                    'created_at': 'Created At',
                    'job_date': 'Job Date',
                    'price': 'Price',
                    // 'is_it_subscription': 'Is Subscription',
                    'pickup_address': 'Pickup Address',
                    'total_ride_time': 'Total Ride Time',
                    'schedule_time': 'Schedule Time',
                    'status': 'Status',
                    'first_name': 'First Name',
                    'last_name': 'Last Name',
                    'phone_number': 'Phone Number',
                    'dob': 'Date of Birth',
                    'gender': 'Gender',
                    'address': 'Address',
                    'insurance_plan': 'Insurance Plan',
                    'notes': 'Notes',
                    'ssn': 'SSN',
                    'middle_name': 'Middle Name',
                    'email': 'Email',
                    'birth_date': 'Birth Date',
                    'age': 'Age',
                    'name': 'Name',
                    'pincode': 'Pincode',
                    'assistant_id': 'Assistant',
                    'service_name': 'Service Name',
                    'category_name': 'Category Name',
                    'transport_capacity': 'Transport Capacity',
                    'service_capacity': 'Service Capacity',
                    'make': 'Make',
                    'model': 'Model',
                    'license_plate_number': 'License Plate Number',
                    'vendors_id': 'Vendor',
                    'garaging_site': 'Garaging Site',
                    'number': 'Number',
                    'year_of_make': 'Year of Make',
                    'vehicle_type': 'Vehicle Type',
                    'vin_number': 'VIN Number',
                    'code': 'Code',
                    'agency': 'Agency',
                    'special_assistant_ids': 'Special Assistant',
                };

                // Return the human-readable label if it exists, otherwise format the column name
                return columnLabels[column] || column
                    .replace(/_/g, ' ') // Replace underscores with spaces
                    .replace(/\b\w/g, char => char.toUpperCase()); // Capitalize each word
            }

            // Fetch columns when table changes
            // Fetch columns when table changes
            tableDropdown.on('change', function() {
                const tableName = tableDropdown.val();
                if (!tableName) {
                    columnChoices.clearChoices();
                    return;
                }

                // Show loader while fetching columns
                $('#columnLoader').show();
                columnChoices.clearChoices(); // Clear any existing choices before fetching new ones

                // Fetch columns defined in getColumns for the selected table
                fetch(`/admin/new-reports/columns/${tableName}`)
                    .then(response => response.json())
                    .then(columns => {
                        // Format column names for the dropdown using the formatColumnName function
                        const formattedColumns = columns.map(col => ({
                            value: col, // Use the original column name as the value
                            label: formatColumnName(
                                col), // Use the human-readable label as the display text
                        }));

                        // Set new choices in the dropdown
                        columnChoices.setChoices(formattedColumns);

                        // Hide loader once columns are loaded
                        $('#columnLoader').hide();
                    })
                    .catch(error => {
                        console.error('Error fetching columns:', error);
                        $('#columnLoader').hide();
                        alert('Error fetching columns. Please try again.');
                    });
            });

            // Function to fetch all columns for the table
            function fetchAllColumns(tableName) {
                fetch(`/admin/new-reports/all-columns/${tableName}`)
                    .then(response => response.json())
                    .then(columns => {
                        allColumns = columns; // Store all columns
                    })
                    .catch(error => console.error('Error fetching all columns:', error));
            }

            // Get Data Button Click
            getDataBtn.on('click', function() {
                $('#loadingSpinner').show();
                const tableName = tableDropdown.val();
                const searchTerm = searchInput.val().trim();
                const selectedDateRange = dateRange.val();

                if (!tableName) {
                    alert('Please select a table.');
                    return;
                }

                // Fetch columns defined in getAllColumns for the selected table
                fetch(`/admin/new-reports/all-columns/${tableName}`)
                    .then(response => response.json())
                    .then(columns => {
                        // Send the search request with the defined columns
                        $.ajax({
                            url: '/admin/new-reports/search',
                            type: 'POST',
                            contentType: 'application/json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: JSON.stringify({
                                table: tableName,
                                search: searchTerm || null,
                                date_range: selectedDateRange || null,
                                punch_date: $('#punchDate').val(),
                                column: columnDropdown.val() || null
                            }),
                            success: function(data) {
                                $('#loadingSpinner').hide();
                                console.log('Fetched Data:',
                                    data); // Debugging: Log the fetched data
                                currentData = data; // Store the data for Excel download
                                renderTable(data); // Render the table with the fetched data
                            },
                            error: function(xhr, status, error) {
                                console.error('Error fetching data:', error);
                                alert('Error fetching data. Please try again.');
                            }
                        });
                    })
                    .catch(error => console.error('Error fetching columns:', error));
            });


            // Render Table Function
            // Define the status mapping
            const statusMapping = {
                1: "Pending",
                2: "In Progress",
                3: "Accepted",
                4: "Active",
                5: "Arriving",
                6: "Arrived",
                7: "Canceled",
                8: "Completed",
                9: "Upcoming",
                10: "New Ride Requested",
                11: "Scheduled"
            };

            // Render Table Function
            function renderTable(data) {
                tableHead.html('<th>Sr No</th>'); // Reset table headers
                tableBody.html(''); // Clear existing table rows

                if (data.length > 0) {
                    resultsContainer.show(); // Show the table container

                    // Add table headers dynamically based on the fetched data
                    Object.keys(data[0]).forEach(column => {
                        tableHead.append(`<th>${column}</th>`);
                    });

                    // Add table rows dynamically
                    data.forEach((row, index) => {
                        let rowHtml = `<tr><td>${index + 1}</td>`; // Add serial number
                        Object.keys(row).forEach(column => {
                            // Check if the column is 'status' and map the value
                            if (column.toLowerCase() === 'status') { // Case-insensitive check
                                const statusValue = parseInt(row[
                                    column]); // Convert to number if necessary
                                console.log(
                                    `Status Value: ${statusValue}, Mapped Status: ${statusMapping[statusValue]}`
                                ); // Debugging
                                rowHtml += `<td>${statusMapping[statusValue] || row[column]}</td>`;
                            } else {
                                rowHtml += `<td>${row[column] || ''}</td>`; // Add column values
                            }
                        });
                        rowHtml += '</tr>';
                        tableBody.append(rowHtml);
                    });

                    // Render the column selector dropdown with all columns
                    renderColumnSelector(Object.keys(data[0])); // Pass the column names to the function
                } else {
                    resultsContainer.hide(); // Hide the table container if no data
                    alert('No records found.');
                }
            }

            // Function to render the column selector dropdown
            function renderColumnSelector(columns) {
                console.log('Columns for Selector:', columns); // Debugging: Log the columns
                columnSelectorMenu.html(''); // Clear existing options

                columns.forEach((column, index) => {
                    const checkboxId = `columnCheckbox${index}`;
                    console.log('Adding Checkbox:', column); // Debugging: Log each column being added
                    columnSelectorMenu.append(`
            <li>
                <div class="form-check">
                    <input class="form-check-input column-checkbox" type="checkbox" value="${column}" id="${checkboxId}" checked>
                    <label class="form-check-label" for="${checkboxId}">${column}</label>
                </div>
            </li>
        `);
                });

                // Add event listener to column checkboxes
                $('.column-checkbox').on('change', function() {
                    console.log('Checkbox Changed:', $(this).val()); // Debugging: Log the changed checkbox
                    const selectedColumns = $('.column-checkbox:checked').map(function() {
                        return $(this).val();
                    }).get();

                    console.log('Selected Columns:',
                        selectedColumns); // Debugging: Log the selected columns

                    // Hide/show columns in the table
                    $('#resultsTable th, #resultsTable td').each(function() {
                        const columnIndex = $(this).index(); // Get the column index
                        const columnName = $('#resultsTable th').eq(columnIndex).text()
                            .trim(); // Get column name from header
                        if (columnName !== 'Sr No' && !selectedColumns.includes(columnName)) {
                            $(this).hide(); // Hide the column
                        } else {
                            $(this).show(); // Show the column
                        }
                    });
                });
            }

            // Download Excel Button Click

            downloadExcelBtn.on('click', function() {
                if (currentData.length === 0) {
                    alert('No data to download. Please fetch data first.');
                    return;
                }

                const tableName = tableDropdown.val();
                const searchTerm = searchInput.val().trim();
                const selectedDateRange = dateRange.val();
                const selectedColumns = columnDropdown.val();

                // Create a form dynamically to submit the data
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/admin/new-reports/export';

                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = $('meta[name="csrf-token"]').attr('content');
                form.appendChild(csrfToken);

                const tableInput = document.createElement('input');
                tableInput.type = 'hidden';
                tableInput.name = 'table';
                tableInput.value = tableName;
                form.appendChild(tableInput);

                const searchInputHidden = document.createElement('input');
                searchInputHidden.type = 'hidden';
                searchInputHidden.name = 'search';
                searchInputHidden.value = searchTerm;
                form.appendChild(searchInputHidden);

                const dateRangeInput = document.createElement('input');
                dateRangeInput.type = 'hidden';
                dateRangeInput.name = 'date_range';
                dateRangeInput.value = selectedDateRange;
                form.appendChild(dateRangeInput);

                if (selectedColumns && selectedColumns.length > 0) {
                    selectedColumns.forEach((column, index) => {
                        const columnInput = document.createElement('input');
                        columnInput.type = 'hidden';
                        columnInput.name = `columns[${index}]`;
                        columnInput.value = column;
                        form.appendChild(columnInput);
                    });
                }

                document.body.appendChild(form);
                form.submit();
            });

            $('#resetBtn').on('click', function() {
                // Clear the table dropdown
                $('#tableDropdown').val('').trigger('change');

                // Clear the column dropdown
                columnChoices.clearChoices(); // Clear selected choices
                columnChoices.removeActiveItems(); // Remove active items
                columnChoices.setChoices([]); // Remove all options

                // Clear the search input
                $('#searchInput').val('');

                // Clear the date range picker
                $('#dateRange').val('');

                // Hide the results container and clear the table
                $('#resultsContainer').hide();
                $('#tableHead').html('<th>Sr No</th>'); // Reset table headers
                $('#tableBody').html(''); // Clear table rows

                // Clear the current data
                currentData = [];

                // Reset the column selector menu
                $('#columnSelectorMenu').html('');

                // Optionally, show a message or log to the console
                console.log('Form and table have been reset.');
            });
        }); // End of $(document).ready

        // Reset Button Click
    </script>

@endsection
