<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Log;
use App\Models\User;
use Illuminate\Database\Seeder;

class LogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds audit logs visible only to Admin.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $employee = User::where('role', 'employee')->first();
        $booking = Booking::first();

        if ($admin) {
            Log::create([
                'user_id' => $admin->user_id,
                'action' => 'DATABASE_SEEDED',
                'table_name' => 'all',
                'record_id' => null,
                'details' => 'Initial database seed with default movies, theaters, showtimes, seats and RBAC users.',
                'ip_address' => '127.0.0.1',
            ]);
        }

        if ($employee && $booking) {
            Log::create([
                'user_id' => $employee->user_id,
                'action' => 'APPROVE_RESERVATION',
                'table_name' => 'bookings',
                'record_id' => $booking->booking_id,
                'details' => 'Employee approved reservation #' . $booking->booking_id . ' for customer.',
                'ip_address' => '127.0.0.1',
            ]);
        }
    }
}
