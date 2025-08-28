<?php

return [
    'admin-user' => [
        'title' => 'Users',

        'actions' => [
            'index' => 'Users',
            'create' => 'New User',
            'edit' => 'Edit :name',
            'edit_profile' => 'Edit Profile',
            'edit_password' => 'Edit Password',
        ],

        'columns' => [
            'id' => 'ID',
            'last_login_at' => 'Last login',
            'first_name' => 'First name',
            'last_name' => 'Last name',
            'email' => 'Email',
            'password' => 'Password',
            'password_repeat' => 'Password Confirmation',
            'activated' => 'Activated',
            'forbidden' => 'Forbidden',
            'language' => 'Language',

            //Belongs to many relations
            'roles' => 'Roles',

        ],
    ],

    'customer' => [
        'title' => 'Riders',

        'actions' => [
            'index' => 'Riders',
            'create' => 'New Rider',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'first_name' => 'First name',
            'last_name' => 'Last name',
            'password' => 'Password',
            'social_id' => 'Social',
            'social_type' => 'Social type',
            'avatar' => 'Avatar',
            'email' => 'Email',
            'country_code' => 'Country code',
            'phone_number' => 'Phone number',
            'birth_date' => 'Birth date',
            'gender' => 'Gender',
            'phone_verified' => 'Phone verified',
            'email_verified' => 'Email verified',
            'address' => 'Address',
            'city' => 'City',
            'state_id' => 'State',
            'country_id' => 'Country',
            'postal_code' => 'Postal code',
            'device_type' => 'Device type',
            'device_token' => 'Device token',
            'login_token' => 'Login token',
            'reset_pass_token' => 'Reset pass token',
            'language' => 'Language',
            'currency' => 'Currency',
            'wallet_balance' => 'Wallet balance',
            'last_seen' => 'Last seen',
            'login_status' => 'Login status',
            'status' => 'Status',
            'referral_code' => 'Referral code',
            'invite_code' => 'Invite code',
            'salt' => 'Salt',
            'otp' => 'Otp',
            'strip_id' => 'Strip',
            'delete_status' => 'Delete status',

        ],
    ],

    'event' => [
        'title' => 'Events',

        'actions' => [
            'index' => 'Events',
            'create' => 'New Event',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',

        ],
    ],

    'driver' => [
        'title' => 'Employees',

        'actions' => [
            'index' => 'Employees',
            'create' => 'New Employees',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'employee_type',
            'first_name' => 'First name',
            'last_name' => 'Last name',
            'password' => 'Password',
            'business_name' => 'Business name',
            'business_address' => 'Business address',
            'main_line_phone' => 'Main line phone',
            'business_tdlr' => 'Business tdlr',
            'business_ein' => 'Business ein',
            'agent_contact_info' => 'Agent contact info',
            'hear_about_tug' => 'Hear about tug',
            'request_territory' => 'Request territory',
            'dispatch_system' => 'Dispatch system',
            'year_business' => 'Year business',
            'electronic_signature' => 'Electronic signature',
            'social_id' => 'Social',
            'social_type' => 'Social type',
            'avatar' => 'Avatar',
            'email' => 'Email',
            'country_code' => 'Country code',
            'phone_number' => 'Phone number',
            'birth_date' => 'Birth date',
            'gender' => 'Gender',
            'driver_certificate' => 'Driver certificate',
            'phone_verified' => 'Phone verified',
            'email_verified' => 'Email verified',
            'service_ids' => 'Service ids',
            'availble_slots' => 'Availble slots',
            'address' => 'Address',
            'city' => 'City',
            'state_id' => 'State',
            'country_id' => 'Country',
            'postal_code' => 'Postal code',
            'device_type' => 'Device type',
            'device_token' => 'Device token',
            'login_token' => 'Login token',
            'reset_pass_token' => 'Reset pass token',
            'language' => 'Language',
            'service_description' => 'Service description',
            'currency' => 'Currency',
            'wallet_balance' => 'Wallet balance',
            'last_seen' => 'Last seen',
            'login_status' => 'Login status',
            'payment_email' => 'Payment email',
            'account_holder_name' => 'Account holder name',
            'bank_name' => 'Bank name',
            'bank_location' => 'Bank location',
            'bank_code' => 'Bank code',
            'bank_account_number' => 'Bank account number',
            'profile_description' => 'Profile description',
            'status' => 'Status',
            'check_all' => 'Check all',
            'bank_state_id' => 'Bank state',
            'approv_status' => 'Approv status',
            'referral_code' => 'Referral code',
            'invite_code' => 'Invite code',
            'salt' => 'Salt',
            'otp' => 'Otp',
            'earn_cash' => 'Earn cash',
            'earnings' => 'Earnings',
            'driver_paid' => 'Driver paid',
            'delete_status' => 'Delete status',

        ],
    ],

    'service-category' => [
        'title' => 'Service Categories',

        'actions' => [
            'index' => 'Service Categories',
            'create' => 'New Service Category',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'service_category_id' => 'Service category',
            'category_name' => 'Category name',
            'category_name_french' => 'Category name french',
            'category_name_spanish' => 'Category name spanish',
            'category_name_swati' => 'Category name swati',
            'category_image' => 'Category image',
            'category_type' => 'Category type',
            'level_type' => 'Level type',
            'level_amount' => 'Level amount',
            'priority' => 'Priority',
            'status' => 'Status',

        ],
    ],

    'driver-document' => [
        'title' => 'Driver Documents',

        'actions' => [
            'index' => 'Driver Documents',
            'create' => 'New Driver Document',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'document_name' => 'Document name',
            'status' => 'Status',

        ],
    ],

    'driver-proof' => [
        'title' => 'Driver Proofs',

        'actions' => [
            'index' => 'Driver Proofs',
            'create' => 'New Driver Proof',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'driver_id' => 'Driver',
            'document_id' => 'Document',
            'expiry_date' => 'Expiry date',
            'status' => 'Status',

        ],
    ],

    'promocode' => [
        'title' => 'Promocodes',

        'actions' => [
            'index' => 'Promocodes',
            'create' => 'New Promocode',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'coupon_code' => 'Coupon code',
            'description' => 'Description',
            'discount' => 'Discount',
            'discount_type' => 'Discount type',
            'validity' => 'Validity',
            'activation_date' => 'Activation date',
            'expiry_date' => 'Expiry date',
            'usage_limit' => 'Usage limit',
            'status' => 'Status',

        ],
    ],

    'service' => [
        'title' => 'Services',

        'actions' => [
            'index' => 'Services',
            'create' => 'New Service',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'category_id' => 'Category',
            'service_name' => 'Service name',
            'service_name_french' => 'Service name french',
            'service_name_spanish' => 'Service name spanish',
            'service_name_swati' => 'Service name swati',
            'service_image' => 'Service image',
            'fixed_fare' => 'Fixed fare',
            'base_fare' => 'Base fare',
            'visit_fare' => 'Visit fare',
            'price_per_hour' => 'Price per hour',
            'price_per_km' => 'Price per mi',
            'price_per_min' => 'Price per min',
            'user_cancellation_charge' => 'User cancellation charge',
            'user_cancellation_time' => 'User cancellation time',
            'admin_commission' => 'Admin commission',
            'surge_price' => 'Surge price',
            'start_time' => 'Start time',
            'end_time' => 'End time',
            'surge_type' => 'Surge type',
            'surge_value' => 'Surge value',
            'amount_type' => 'Amount type',
            'night_surcharge' => 'Night surcharge',
            'night_surcharge_start' => 'Night surcharge start',
            'night_surcharge_stop' => 'Night surcharge stop',
            'night_surchare_rate' => 'Night surchare rate',
            'peektime_surcharge' => 'Peektime surcharge',
            'monday_start_time' => 'Monday start time',
            'monday_stop_time' => 'Monday stop time',
            'monday_surcharge' => 'Monday surcharge',
            'tuesday_start_time' => 'Tuesday start time',
            'tuesday_stop_time' => 'Tuesday stop time',
            'tuesday_surcharge' => 'Tuesday surcharge',
            'wednesday_start_time' => 'Wednesday start time',
            'wednesday_stop_time' => 'Wednesday stop time',
            'wednesday_surcharge' => 'Wednesday surcharge',
            'thursday_start_time' => 'Thursday start time',
            'thursday_stop_time' => 'Thursday stop time',
            'thursday_surcharge' => 'Thursday surcharge',
            'friday_start_time' => 'Friday start time',
            'friday_stop_time' => 'Friday stop time',
            'friday_surcharge' => 'Friday surcharge',
            'saturday_start_time' => 'Saturday start time',
            'saturday_stop_time' => 'Saturday stop time',
            'saturday_surcharge' => 'Saturday surcharge',
            'sunday_start_time' => 'Sunday start time',
            'sunday_stop_time' => 'Sunday stop time',
            'sunday_surcharge' => 'Sunday surcharge',
            'status' => 'Status',
            'has_level' => 'Has level',
            'Level_entry' => 'Level entry',

        ],
    ],

    'company' => [
        'title' => 'Companies',
        'placeholder_vendor' => 'Select Vendor',
        'placeholder_provider' => 'Select Provider',

        'actions' => [
            'index' => 'Companies',
            'create' => 'New Companies',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'vendor_id' => 'Vendor',
            'provider_id' => 'Provider',
            'address_for_the_business' => 'Address For Business',
            'address_line_2' => 'Address Line 2',
            'phone_number' => 'Contact Number',
            'vendor_account_manager' => 'Vendor Account Manager',
            'email_address' => 'Email',
            'fax_number' => 'Fax Number',
            'state_of_operation' => 'State of Operation',
            'provider_type' => 'Provider Type',
            'provider_status' => 'Provider Status',
            'RSD_solution' => 'RSD Solution',
            'api_trip_integration' => 'Api Trip Intigration',
            'business_type' => 'business_type',
            'minority_owned' => 'Minority Owned',
            'woman_owned' => 'Women Owned',
            'disadvantage_owned' => 'Disadvantage Owned',
            'veteran_owned' => 'Veteran',
            'phone_numbers' => 'Phone Number',
            'email' => 'Email',
            'npi_number' => 'NPI Number',
            'medicaid_number' => 'Medicaid Number',
            'tax_id' => 'TAX ID',
            'status' => 'Status',

        ],
    ],


    'bank-detail' => [
        'title' => 'Bank Details',

        'actions' => [
            'index' => 'Bank Details',
            'create' => 'New Bank Detail',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'account_holder_name' => 'Account holder name',
            'bank_name' => 'Bank name',
            'bank_location' => 'Bank location',
            'bank_code' => 'Bank code',
            'bank_account_number' => 'Bank account number',

        ],
    ],

    'banner' => [
        'title' => 'Banners',

        'actions' => [
            'index' => 'Banners',
            'create' => 'New Banner',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'category_id' => 'Category',
            'title' => 'Title',
            'description' => 'Description',
            'status' => 'Status',

        ],
    ],

    'transaction' => [
        'title' => 'Transactions',

        'actions' => [
            'index' => 'Transactions',
            'create' => 'New Transaction',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'transaction_token' => 'Transaction token',
            'customer_id' => 'Customer',
            'driver_id' => 'Driver',
            'transaction_type' => 'Transaction type',
            'transaction_date' => 'Transaction date',
            'transaction_amount' => 'Transaction amount',
            'transaction_mode' => 'Transaction mode',
            'card_number' => 'Card number',
            'transaction_notes' => 'Transaction notes',
            'transaction_notes_ar' => 'Transaction notes ar',
            'strip_response' => 'Strip response',
            'transaction_status' => 'Transaction status',

        ],
    ],

    'banner-category' => [
        'title' => 'Banner Categories',

        'actions' => [
            'index' => 'Banner Categories',
            'create' => 'New Banner Category',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'category_name' => 'Category name',
            'status' => 'Status',

        ],
    ],

    'vehicle-category' => [
        'title' => 'Vehicle Category',

        'actions' => [
            'index' => 'Vehicle Category',
            'create' => 'New Vehicle Category',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'category_name' => 'Category name',
            'status' => 'Status',

        ],
    ],

    'vehicle' => [
        'title' => 'Vehicle',

        'actions' => [
            'index' => 'Vehicle',
            'create' => 'New Vehicle',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'category_id' => 'Category',
            'name' => 'Name',
            'transport_capacity' => 'Transport capacity',
            'towing_capacity' => 'Towing capacity',
            'status' => 'Status',

        ],
    ],

    'driver-feedback' => [
        'title' => 'Driver Feedbacks',

        'actions' => [
            'index' => 'Driver Feedbacks',
            'create' => 'New Driver Feedback',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'from_id' => 'From',
            'to_id' => 'To',
            'job_id' => 'Job',
            'rating' => 'Rating',
            'feedback' => 'Feedback',
            'status' => 'Status',

        ],
    ],

    'job' => [
        'title' => 'Jobs',

        'actions' => [
            'index' => 'Jobs',
            'create' => 'New Job',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'job_number' => 'Job number',
            'job_date' => 'Job date',
            'surge_status' => 'Surge status',
            'surge_value' => 'Surge value',
            'surge_type' => 'Surge type',
            'customer_id' => 'Customer',
            'service_id' => 'Service',
            'customer_location' => 'Customer location',
            'customer_lat' => 'Customer lat',
            'customer_lon' => 'Customer lon',
            'category_id' => 'Category',
            'paid_id' => 'Paid',
            'paid_status' => 'Paid status',
            'request_status' => 'Request status',
            'request_type' => 'Request type',
            'contact_name' => 'Contact name',
            'contact_email' => 'Contact email',
            'contact_phone_number' => 'Contact phone number',
            'est_amount' => 'Est amount',
            'est_distance' => 'Est distance',
            'est_duration' => 'Est duration',
            'est_amount_driver' => 'Est amount driver',
            'car_brand' => 'Car brand',
            'car_damage' => 'Car damage',
            'comments_notes' => 'Comments notes',
            'location_details' => 'Location details',
            'vehicle_id' => 'Vehicle',
            'location_type' => 'Location type',
            'drop_lat' => 'Drop lat',
            'drop_lon' => 'Drop lon',
            'drop_location' => 'Drop location',
            'request_date' => 'Request date',
            'request_time' => 'Request time',
            'accept_time' => 'Accept time',
            'start_time' => 'Start time',
            'reach_time' => 'Reach time',
            'service_start_time' => 'Service start time',
            'service_end_time' => 'Service end time',
            'service_status' => 'Service status',
            'cancel_service_status' => 'Cancel service status',
            'driver_id' => 'Driver',
            'total_distance' => 'Total distance',
            'total_amount' => 'Total amount',
            'unit_price' => 'Unit price',
            'level_type' => 'Level type',
            'main_level_amount' => 'Main level amount',
            'sub_level_amount' => 'Sub level amount',
            'visit_fare' => 'Visit fare',
            'price_per_km' => 'Price per mi',
            'site_commission' => 'Site commission',
            'extra_charge' => 'Extra charge',
            'misc_charge' => 'Misc charge',
            'driver_discount' => 'Driver discount',
            'distance_rate' => 'Distance rate',
            'cancel_reason' => 'Cancel reason',
            'current_satus' => 'Current satus',
            'cancel_job_satus' => 'Cancel job satus',
            'payment_satus' => 'Payment satus',
            'currency' => 'Currency',
            'card_number' => 'Card number',
            'payment_type' => 'Payment type',
            'balance_amount' => 'Balance amount',
            'strip_name' => 'Strip name',
            'strip_id' => 'Strip',
            'stripe_token' => 'Stripe token',
            'language' => 'Language',
            'provider_ids' => 'Provider ids',
            'sub_service' => 'Sub service',
            'sub_service_ar' => 'Sub service ar',
            'bank_state_id' => 'Bank state',
            'status' => 'Status',
            'customer_signature' => 'Customer signature',
            'coupon_id' => 'Coupon',
            'promo_discount' => 'Promo discount',
            'admin_cash' => 'Admin cash',
            'special_instruction' => 'Special instruction',
            'cancellation_amount' => 'Cancellation amount',
            'cancellation_percentage' => 'Cancellation percentage',
            'refund_status' => 'Refund status',
            'additional_amount' => 'Additional amount',
            'mark_paid' => 'Mark paid',

        ],
    ],

    'customer-feedback' => [
        'title' => 'Customer Feedbacks',

        'actions' => [
            'index' => 'Customer Feedbacks',
            'create' => 'New Customer Feedback',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'from_id' => 'From',
            'to_id' => 'To',
            'job_id' => 'Job',
            'rating' => 'Rating',
            'feedback' => 'Feedback',
            'status' => 'Status',

        ],
    ],

    'vendor' => [
        'title' => 'Vendors',

        'actions' => [
            'index' => 'Vendors',
            'create' => 'New Vendor',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'name' => 'Name',
            'email' => 'Email',
            'number' => 'Number',
            'address' => 'Address',
            'status' => 'Status',

        ],
    ],

    'page' => [
        'title' => 'Pages',

        'actions' => [
            'index' => 'Pages',
            'create' => 'New Page',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'page_name' => 'Page name',
            'page_title' => 'Page title',
            'description' => 'Description',
            'status' => 'Status',

        ],
    ],

    'emergency-contact' => [
        'title' => 'Emergency Contacts',

        'actions' => [
            'index' => 'Emergency Contacts',
            'create' => 'New Emergency Contact',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'customer_id' => 'Customer',
            'driver_id' => 'Driver',
            'contact_name' => 'Contact name',
            'phone_number' => 'Phone number',
            'status' => 'Status',

        ],
    ],

    'assistant' => [
        'title' => 'Assistant',

        'actions' => [
            'index' => 'Assistant',
            'create' => 'New Assistant',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'first_name' => 'First name',
            'middle_name' => 'Middle name',
            'last_name' => 'Last name',
            'ssn' => 'Ssn',
            'dob' => 'Dob',
            'age' => 'Age',
            'assistant_pin' => 'Assistant pin',
            'driver_license_number' => 'Driver license number',
            'home_address' => 'Home address',
            'payroll_number' => 'Payroll number',
            'phone_number' => 'Phone number',
            'email' => 'Email',
            'contract_start_date' => 'Contract start date',
            'contract_end_date' => 'Contract end date',
            'salary_type' => 'Composition',
            'salary' => 'Rate',
            'services_provided' => 'Services provided',
            'schedule' => 'Schedule',

        ],
    ],

    'vendor-service-price' => [
        'title' => 'Vendor Service Price',

        'actions' => [
            'index' => 'Vendor Service Price',
            'create' => 'New Vendor Service Price',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'vendor_id' => 'Vendor',
            'special_assistant_id' => 'Special assistant',
            'city_id' => 'City',
            'service_id' => 'Service',
            'price_type' => 'Price type',
            'price' => 'Price',
            'from' => 'From',
            'to' => 'To',

        ],
    ],

    'profile-setting' => [
        'title' => 'Profile Setting',
        'web_setting_title' => 'Web Setting',
        'tab_1_heading' => 'Account Setting',
        'tab_2_heading' => 'Web Setting',


        'actions' => [
            'index' => 'Profile Settings',
            'create' => 'New Profile Settings',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'provider_id' => 'Provider ID',
            'provider_name' => 'Provider Name',
            'primary_phone_number' => 'Primary Phone Number',
            'secondary_phone_number' => 'Secondary Phone Number',
            'primary_voice_number' => 'Primary Voice Number',
            'secondary_voice_number' => 'Secondary Voice Number',
            'primary_email_address' => 'Primary Email Address',
            'secondary_email_address' => 'Secondary Email Address',
            'fax_number' => 'Fax Number',
            'medicaid_id' => 'Medicaid ID',
            'tax_id' => 'Tax ID',
            'npi_number' => 'NPI Number',
            'description' => 'Description',
            'logo' => 'Logo',
            'business_type' => 'Business Type'
        ],

        'web-setting-column' => [
            'payment_method' => 'Payment Method',
            'tax_rate' => 'Tax Rate (%)',
            'zip_code' => 'Zip Code',
            'date_format' => 'Date Format',
            'time_format' => 'Time Format',
            'currency_format' => 'Currency Format',
            'time_zone' => 'Time Zone',
            'billing_address' => 'Billing Address',
            'language' => 'Language',
        ],
    ],

    'working-hour' => [
        'title' => 'Working Hours',

        'actions' => [
            'index' => 'Workin Hours',
            'create' => 'Working Hours',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'provider_id' => 'Provider ID',
            'vendor_id' => 'Vendor ID',
            'day' => 'Day',
            'start_time' => 'Start Time',
            'end_time' => 'End Time',


        ],
    ],
    'daily-attendance' => [
        'title' => 'Daily Attendance',

        'actions' => [
            'index' => 'Daily Attendance',
            'details' => 'Daily Attendance Details',
            'back' => 'Back',
            'create' => 'Add Attendance Report'
        ],

        'columns' => [
            'id' => 'ID',
            'provider_id' => 'Provider ID',
            'address' => 'Address',
            'buliding_name' => 'Buliding Name',
            'city' => 'City',
            'state' => 'State',
            'postal_code' => 'Postal Code',
            'country' => 'Country',
            'driver_name' => 'Driver Name',
            'punch_in' => 'In Time',
            'punch_out' => 'Out Time',
            'total' => 'Period',
            'status' => 'Status',
        ],
    ],

    'inspection-form' => [
        'title' => 'Inspection Form',
        'service_label' => 'Services',
        'actions' => [
            'index' => 'Inspection Form',
            'create' => 'New Inspection Form',
            'edit' => 'Edit :name',
        ],
        'columns' => [
            'id' => 'ID',
            'service_id' => 'Service ID',
            'questions' => 'Questions',
            'questions_type' => 'Question Type',
            'type' => ' Type',
            'status' => 'Status',

        ],
    ],

    'punch-report' => [
        'title' => 'Daily Attendance',

        'actions' => [
            'index' => 'Daily Attendance',
            'details' => 'Daily Attendance Details',
            'back' => 'Back',
            'create' => 'Add Attendance Report'
        ],

        'columns' => [
            'id' => 'ID',
            'driver_id' => 'Driver ID',
            'driver_name' => 'Driver Name',
            'punch_in' => 'In Time',
            'punch_out' => 'Out Time',
            'total' => 'Period',
            'status' => 'Status',
        ],

    ],

    'location-setting' => [
        'title' => 'Location Setting',


        'actions' => [
            'index' => 'Location Settings',
            'create' => 'New Location Settings',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'provider_id' => 'Provider ID',
            'address' => 'Address',
            'buliding_name' => 'Buliding Name',
            'city' => 'City',
            'state' => 'State',
            'postal_code' => 'Postal Code',
            'country' => 'Country',
            'driver_id' => 'Driver ID',
            'driver_name' => 'Driver Name',
            'punch_in' => 'In Time',
            'punch_out' => 'Out Time',
            'total' => 'Period',
            'status' => 'Status',
        ],
    ],
    'geo-location' => [
        'title' => 'Geo Location',
        'title2' => 'Geo-Location',

        'actions' => [
            'index' => 'Geo Location',
            'details' => 'Geo Location Details',
            'back' => 'Back',
            'create' => 'Add Geo Location',
            'edit' => 'Edit Geo Location'
        ],

        'columns' => [
            'id' => 'ID',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
            'geo_fence' => 'Geo Fence',
            'location_name' => 'Location Name',
            'driver_id' => 'Driver Id',
            'address' => 'Address'
        ],

    ],

    'cancellation-policy' => [
        'title' => 'Cancellation Policy',
        'actions' => [
            'index' => 'Cancellation Policy ',
            'create' => 'New Cancellation Policy',
            'edit' => 'Edit :name',
        ],
        'columns' => [
            'id' => 'ID',
            'provider_id' => 'Provider',
            'job_id' => 'Job ID',
            'type' => 'Type',
            'time_base_hour' => 'Time Base Hours',
            'time_base_minutes' => 'Time Base Minutes',
            'fixed_amount_hour' => 'Fixed Amount Hours',
            'fixed_amount_minutes' => 'Fixed Amount Minutes',
            'percentage_fee' => 'Fee (%)',
            'fixed_fee' => 'Fixed Fee',
            'cancelled_by' => 'Cancelled By',
            'cancelled_by_id' => 'Cancelled By ID',
            'notes' => 'Notes',
            'status' => 'Status',
        ],
    ],


    'vendor-set-pricing' => [
        'title' => 'Vendor Set Pricing',
        'actions' => [
            'index' => 'Vendor Set Pricing',
            'create' => 'New Vendor Set Pricing',
            'edit' => 'Edit :name',
        ],
        'columns' => [
            'id' => 'ID',
            'provider_id' => 'Provider ID',
            'created_by' => 'Created By',
            'city' => 'City',
            'service_id' => 'Service',
            'price_type' => 'Price Type',
            'from' => 'From',
            'to' => 'To',
            'price' => 'Price',
            'base_price' => 'Base Price',
            'visit_price' => 'Visit Price',
            'price_per_mile' => 'Price Per Mile',
            'fixed_price' => 'Fixed Price',
            'status' => 'Status',
        ],
        // Do not delete me :) I'm used for auto-generation
    ],

    'user-document-upload' => [
        'title' => 'Document Upload',

        'actions' => [
            'index' => 'Document Upload',
            'details' => 'Document Upload Details',
            'back' => 'Back',
            'create' => 'Add Document',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'document_name' => 'Document Name',
            'role' => 'Role',
            'admin_id' => 'Admin Name',

        ],

    ],

    'vehicle-proof' => [
        'title' => 'Vehicle Upload',

        'actions' => [
            'index' => 'Vehicle Document Upload',
            'details' => 'Vehicle Document Upload Details',
            'back' => 'Back',
            'create' => 'Add Vehicle Document',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'document_id' => 'Document',
            'expiry_date' => 'Expire Date',
            'driver_id' => 'Vehicle',
            'created_by' => 'Cretaed',
            'issue_date' => 'Issue Date',
            'status' => 'Status',
        ],

    ],
    'settings' => [
        'title' => 'System Configurations',

        'actions' => [
            'index' => 'System Configurations',
            'create' => 'Create'
        ],

        'columns' => [
            'admin_commission' => 'Admin Commission',
            'vendor_commission' => 'Vendor Charge',
            'provider_commission' => 'Provider Charge',
            'free_lancer_commission' => 'Free Lancer Charge'
        ],
    ],
    'overall-pricing' => [
        'title' => 'Admin Pricing',

        'actions' => [
            'index' => 'Admin Pricing',
            'create' => 'Create',
            'edit' => 'Edit'
        ],

        'columns' => [],
    ],

    'pluggable-job' => [
        'title' => 'Vehicle Upload',

        'actions' => [
            'index' => 'Pluggable Jobs',
            'details' => 'Vehicle Document Upload Details',
            'back' => 'Back',
            'create' => 'Create Job',
            'edit' => 'Edit Pluggable Jobs',
        ],

        'columns' => [
            'id' => 'ID',
            'customer_id' => 'Rider',
            'pick_up_address' => 'Picup Address',
            'drop_address' => 'Drop Address',
            'notes' => 'Notes',
            // 'issue_date' => 'Issue Date',
            // 'status' => 'Status',
        ],

    ],
];
