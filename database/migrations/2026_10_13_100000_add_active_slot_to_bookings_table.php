<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('bookings', 'active_slot')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->unsignedTinyInteger('active_slot')->nullable()->after('status');
            });
        }

        DB::table('bookings')
            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
            ->update(['active_slot' => 1]);

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropUnique('bookings_doctor_id_appointment_date_start_time_unique');
            $table->unique(
                ['doctor_id', 'appointment_date', 'start_time', 'active_slot'],
                'bookings_active_slot_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropUnique('bookings_active_slot_unique');
            $table->unique(
                ['doctor_id', 'appointment_date', 'start_time'],
                'bookings_doctor_id_appointment_date_start_time_unique'
            );
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('active_slot');
        });
    }
};