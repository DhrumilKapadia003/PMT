<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateTypeInAdminUsersTable extends Migration
{
    public function up()
    {
        DB::table('admin_users')
            ->whereIn('id', function ($query) {
                $query->select('admin_id')->from('provider');
            })
            ->update(['type' => 'provider']);
    }

    public function down()
    {
        DB::table('admin_users')
            ->whereIn('id', function ($query) {
                $query->select('admin_id')->from('provider');
            })
            ->update(['type' => null]); 
    }
}