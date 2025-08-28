<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\Route; // Import your Route model
use App\Models\DriverAvailiblity; // Import your DriverAvailability model
use Carbon\Carbon;

/**
 * Validation rule to check driver availability for a specific time and route
 * 
 * This rule validates that a driver is available for a scheduled job
 * based on their availability schedule and the job requirements.
 * 
 * @package App\Rules
 * @author PMT Development Team
 * @version 1.0
 */
class CheckDriverAvailability implements Rule
{
    /**
     * The scheduled time for the job
     * 
     * @var string
     */
    protected $scheduledTime;

    /**
     * The route ID for the job
     * 
     * @var int|array
     */
    protected $routeId;

    /**
     * The day of the week for the job
     * 
     * @var int
     */
    protected $dayOfWeek;

    /**
     * Constructor for CheckDriverAvailability rule
     * 
     * @param string $scheduledTime The scheduled time for the job
     * @param int|array $routeId The route ID or route data
     * @param string $job_date The job date to determine day of week
     */
    public function __construct($scheduledTime, $routeId, $job_date)
    {


        $date = Carbon::parse($job_date);
        $dayOfWeek = $date->dayOfWeek;

        $this->dayOfWeek = $dayOfWeek;
        $this->scheduledTime = $scheduledTime;
        $this->routeId  = $routeId;
    }

    /**
     * Determine if the validation rule passes
     * 
     * @param string $attribute The attribute being validated
     * @param mixed $value The value being validated
     * @return bool True if driver is available, false otherwise
     */
    public function passes($attribute, $value)
    {
        $routeid = $this->routeId;

        if (is_array($this->routeId) && isset($this->routeId['id'])) {
            $routeid = $this->routeId['id'];
        }


        // dd($this->routeId);
        $route = Route::find($routeid); // Assuming route_id is provided
        if (!$route) {
            return false;
        }

        return DriverAvailiblity::where('driver_id', $route->driver_id)
            ->where(function ($query) {
                $query
                    ->where('days',  $this->dayOfWeek)
                    ->where('start_time', '<=', $this->scheduledTime)

                    ->where('end_time', '>=', $this->scheduledTime);
            })
            ->exists();
    }

    /**
     * Get the validation error message
     * 
     * @return string The validation error message
     */
    public function message()
    {
        return 'Driver is not available for the selected time.';
    }
}
