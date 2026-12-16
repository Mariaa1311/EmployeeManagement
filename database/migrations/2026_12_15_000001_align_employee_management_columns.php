<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->string('status', 20)->change();
        });

        Schema::table('salaries', function (Blueprint $table) {
            $table->date('payment_date')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Keep the relaxed column definitions when rolling back this compatibility migration.
        // Reverting to NOT NULL / ENUM could fail when existing records contain null or Half Day.
    }
};
