<?php




public function getassistantuserdetails() {

    // dd('ok');

    $user = Auth::guard('assistant-api')->user();

    // dd($user);

    $assistant = Assistant::where('id', $user->id)->first();

    
    
    // dd($assistant->home_address);
    $assistant->address = $assistant->home_address;

    $role = DB::table('roles')->where('id', $assistant->role_id)->first(); 

    // Fetch the vehicle and driverproof data
    // $vehicles = Vehicle::where('assisatnt_id', $user->id)->get();
    $assistantproofs = AssistantCertificate::where('assistant_id', $user->id)->get();

    // foreach($assistantproofs as $assistantproof){
    //     $driverdocument_name = DriverDocument::find($driverproof->document_id);
    //     $driverproof->document_name = $driverdocument_name->document_name;
    // }

    $assistantavailability = AssistantAvailbility::where('assistant_id', $user->id)->get();

    // dd($assistantavailability);

    $routes = Route::where('assistant_id', $user->id)->get();

    // $serviceIds = explode(',', $a->service_ids);

    // $services = Service::whereIn('id', $assistant->serviceIds)->get();

    foreach($routes as $route){
        $jobs = Job::where('route_id', $route->id)->get();

        // Replace empty strings with null
        // foreach ($jobs as $job) {
        //     $job->service_id=(string)$job->service_id;
        //     foreach ($job->getAttributes() as $key => $value) {
        //         if ($value == null) {
        //             $job->$key = '';
        //         }
        //         // Format job date fields
        //         if (in_array($key, ['job_date', 'request_date'])) {
        //             $job->$key = $this->formatDateTime($value);
        //         }
        //     }
        //     $job->customer_id=(string)$job->customer_id;
        //     $job->category_id=(string)$job->category_id;
        //     $job->vendor_id=(string)$job->vendor_id;
        //     $job->created_by=(string)$job->created_by;
        //     $job->special_assistant_id=(string)$job->special_assistant_id;
        //     $job->route_id=(string)$job->route_id;
        //     $job->drop_lat=(string)$job->drop_lat;
        //     $job->drop_lon=(string)$job->drop_lon;
        //     $job->drop_location=(string)$job->drop_location;
        //     $job->status=(string)$job->status;
        //     $job->total_distance=(string)$job->total_distance;
        // }
        // $driver->jobs = $jobs;
    }

    foreach ($routes as $route) {
        foreach ($route->getAttributes() as $key => $value) {
            if ($value == null) {
                $route->$key = '';
            }
            if (in_array($key, ['created_at', 'updated_at'])) {
                $route->$key = $this->formatDateTime($value);
            }

            $route->driver_id=(string)$route->driver_id;
            $route->vehicle_id=(string)$route->vehicle_id;
            $route->provider_id=(string)$route->provider_id;
            $route->assistant_id=(string)$route->assistant_id;
            $route->status=(string)$route->status;
            $route->created_by=(string)$route->created_by;
        }

        $route->created_at = $this->formatDateTime($route->created_at);
        $route->updated_at = $this->formatDateTime($route->updated_at);
    }

    foreach ($assistantavailability as $assistantavailabilit) {
        foreach ($assistantavailabilit->getAttributes() as $key => $value) {
            if ($value == null) {
                $assistantavailabilit->$key = '';
            }

            $assistantavailabilit->driver_id=(string)$assistantavailabilit->driver_id;
            $assistantavailabilit->from_day=(string)$assistantavailabilit->from_day;
            $assistantavailabilit->to_day=(string)$assistantavailabilit->to_day;
            $assistantavailabilit->created_by=(string)$assistantavailabilit->created_by;
            $assistantavailabilit->days=(string)$assistantavailabilit->days;
        }
    }

    $assistant->assistantavailability= $assistantavailability;

    // foreach ($vehicles as $vehicle) {
    //     foreach ($vehicle->getAttributes() as $key => $value) {
    //         if ($value == null) {
    //             $vehicle->$key = '';
    //         }
    //     }
    // }

    foreach ($assistantproofs as $assistantproof) {
        foreach ($assistantproof->getAttributes() as $key => $value) {
            if ($value == null) {
                $assistantproof->$key = '';
            }

            $assistantproof->created_by=(string)$assistantproof->created_by;
            $assistantproof->status=(string)$assistantproof->status;
            $assistantproof->document_id=(string)$assistantproof->document_id;
            $assistantproof->driver_id=(string)$assistantproof->driver_id;
        }
    }

    $assistant->assistantproofs= $assistantproofs;
    $assistant->image_urls='https://plus.unsplash.com/premium_photo-1680553492268-516537c44d91?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D';
    $assistant->age=(string)$assistant->age;
    $assistant->special_assistant_id=(string)$assistant->special_assistant_id;
    $assistant->created_by=(string)$assistant->created_by;
    $assistant->role_id=(string)$assistant->role_id;
    $assistant->bank_location=(string)$assistant->bank_location;
    $assistant->isVerifiedDriver="";

    // dd($assistant);
    return $this->sendResponse($assistant, 'user details!');
}







