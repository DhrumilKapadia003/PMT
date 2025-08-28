<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

/**
 * Validation rule to check for overlapping time slots
 * 
 * This rule validates that time slots do not overlap with existing
 * availability schedules for drivers or assistants.
 * 
 * @package App\Rules
 * @author PMT Development Team
 * @version 1.0
 */
class NoOverlappingTimes implements Rule
{
    /**
     * Array of existing availability time slots
     * 
     * @var array
     */
    protected $availabilities;

    /**
     * Constructor for NoOverlappingTimes rule
     * 
     * @param array $availabilities Array of existing availability time slots
     */
    public function __construct($availabilities)
    {
        $this->availabilities = $availabilities;
    }

    /**
     * Determine if the validation rule passes
     * 
     * @param string $attribute The attribute being validated
     * @param mixed $value The value being validated
     * @return bool True if validation passes, false otherwise
     */
    public function passes($attribute, $value)
    {
        // dd($this->availabilities);
        $times = [];

        foreach ($this->availabilities as $availability) {
            if (isset($availability['days']) && isset($availability['start_time']) && isset($availability['end_time'])) {
                $times[$availability['days']][] = [
                    'start' => $availability['start_time'],
                    'end' => $availability['end_time'],
                ];
            }
        }

        foreach ($times as $day => $slots) {
            usort($slots, function ($a, $b) {
                return strcmp($a['start'], $b['start']);
            });

            $slotsCount = count($slots);
            for ($i = 1; $i < $slotsCount; $i++) {
                if ($slots[$i]['start'] < $slots[$i - 1]['end']) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Get the validation error message
     * 
     * @return string The validation error message
     */
    public function message()
    {
        return 'The time slots cannot overlap for the same day.';
    }
}
