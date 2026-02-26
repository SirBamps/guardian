<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // For MySQL, we need to modify the enum to include 'pharmacist'
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'staff', 'pharmacist') DEFAULT 'staff'");
    }

    public function down()
    {
        // Revert to original enum without 'pharmacist'
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'staff') DEFAULT 'staff'");
    }
};
