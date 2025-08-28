<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('inspection_form', function (Blueprint $table) {
            DB::table('inspection_form')->insert([
                [
                    'service_id' => 1,
                    'questions' => 'any damaged by customer',
                    'questions_type' => 'post job',
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'type' => 0,
                    'checkbox_question' => null,
                ],
                [
                    'service_id' => 1,
                    'questions' => 'any item stolen',
                    'questions_type' => 'pre job',
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'type' => 0,
                    'checkbox_question' => null,
                ],
                [
                    'service_id' => 1,
                    'questions' => 'customer do payment successful',
                    'questions_type' => 'post job',
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'type' => 0,
                    'checkbox_question' => null,
                ],
                [
                    'service_id' => 1,
                    'questions' => null,
                    'questions_type' => 'post job',
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'type' => 1,
                    'checkbox_question' => 'check air,check petrol,check coolent',
                ],
                [
                    'service_id' => 1,
                    'questions' => null,
                    'questions_type' => 'pre job',
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'type' => 1,
                    'checkbox_question' => 'check petrol,check extra wheel',
                ],
                [
                    'service_id' => 1,
                    'questions' => null,
                    'questions_type' => 'pre job',
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'type' => 1,
                    'checkbox_question' => 'wear helmet,wear jacket',
                ]
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspection_form', function (Blueprint $table) {
            DB::table('inspection_form')->whereIn('service_id', [1, 2])->delete();
        });
    }
};
