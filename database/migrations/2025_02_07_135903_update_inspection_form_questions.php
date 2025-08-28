<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

class UpdateInspectionFormQuestions extends Migration
{
    public function up()
    {
        // Loop through the first 10 rows where 'questions' is null or empty
        for ($i = 0; $i < 10; $i++) {
            DB::table('inspection_form')
                ->where(function ($query) {
                    $query->whereNull('questions')   // Check for NULL
                        ->orWhere('questions', ''); // Check for empty string
                })
                ->where('id', $i + 1) // Update specific rows, adjusting based on the ID
                ->update(['questions' => 'test' . ($i > 0 ? $i : '')]); // Set 'test' to 'test', 'test1', 'test2', ..., 'test10'
        }
    }

    public function down()
    {
        // Revert the changes by setting 'questions' back to null where it was null or empty before
        for ($i = 0; $i < 10; $i++) {
            DB::table('inspection_form')
                ->where(function ($query) {
                    $query->whereNull('questions')   // Check for NULL
                        ->orWhere('questions', ''); // Check for empty string
                })
                ->where('id', $i + 1)
                ->update(['questions' => null]); // Reset to NULL
        }
    }
}

