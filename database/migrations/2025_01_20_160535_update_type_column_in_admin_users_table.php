<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Perform the update to set the 'type' column in 'admin_users'
        DB::statement('
            UPDATE admin_users
            JOIN provider ON admin_users.id = provider.admin_id
            SET admin_users.type = "provider"
        ');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Optionally, you can define how to reverse this migration.
        // For example, you might want to reset 'type' to null or a default value.
        DB::statement('UPDATE admin_users SET type = NULL');
    }
};