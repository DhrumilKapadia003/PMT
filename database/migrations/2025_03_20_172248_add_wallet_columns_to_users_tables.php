<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('drivers', function (Blueprint $table) {
            if (!Schema::hasColumn('drivers', 'driver_wallet')) {
                $table->decimal('driver_wallet', 10, 2)->default(0);
            }
        });

        Schema::table('admin_users', function (Blueprint $table) {
            if (!Schema::hasColumn('admin_users', 'admin_wallet')) {
                $table->decimal('admin_wallet', 10, 2)->default(0);
            }
        });
    }

    public function down() {
        Schema::table('drivers', function (Blueprint $table) {
            $table->dropColumn('driver_wallet');
        });

        Schema::table('admin_users', function (Blueprint $table) {
            $table->dropColumn('admin_wallet');
        });
    }
};
