<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Log;
use App\Models\Movie;
use App\Models\Seat;
use App\Models\Showtime;
use App\Models\Theater;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MovieBookingDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_tables_exist_with_required_columns(): void
    {
        // 1. Users table
        $this->assertTrue(Schema::hasTable('users'));
        $this->assertTrue(Schema::hasColumns('users', [
            'user_id', 'name', 'email', 'password', 'role', 'created_at', 'updated_at'
        ]));

        // 2. Movies table
        $this->assertTrue(Schema::hasTable('movies'));
        $this->assertTrue(Schema::hasColumns('movies', [
            'movie_id', 'title', 'genre', 'duration', 'release_date', 'description', 'image'
        ]));

        // 3. Theaters table
        $this->assertTrue(Schema::hasTable('theaters'));
        $this->assertTrue(Schema::hasColumns('theaters', [
            'theater_id', 'theater_name', 'location', 'capacity'
        ]));

        // 4. Seats table
        $this->assertTrue(Schema::hasTable('seats'));
        $this->assertTrue(Schema::hasColumns('seats', [
            'seat_id', 'theater_id', 'seat_number', 'seat_status'
        ]));

        // 5. Showtimes table
        $this->assertTrue(Schema::hasTable('showtimes'));
        $this->assertTrue(Schema::hasColumns('showtimes', [
            'showtime_id', 'movie_id', 'theater_id', 'show_date', 'show_time', 'available_seats'
        ]));

        // 6. Bookings table
        $this->assertTrue(Schema::hasTable('bookings'));
        $this->assertTrue(Schema::hasColumns('bookings', [
            'booking_id', 'showtime_id', 'user_id', 'movie_id', 'seat_id', 'booking_date', 'num_tickets', 'status'
        ]));

        // 7. Booking Seats pivot table
        $this->assertTrue(Schema::hasTable('booking_seats'));
        $this->assertTrue(Schema::hasColumns('booking_seats', [
            'booking_id', 'seat_id', 'showtime_id'
        ]));

        // 8. Logs table
        $this->assertTrue(Schema::hasTable('logs'));
        $this->assertTrue(Schema::hasColumns('logs', [
            'log_id', 'user_id', 'action', 'table_name', 'record_id', 'details'
        ]));
    }

    public function test_database_seeder_creates_data_and_relationships_accurately(): void
    {
        $this->seed();

        // Check seeded users
        $admin = User::where('role', 'admin')->first();
        $employee = User::where('role', 'employee')->first();
        $customer = User::where('role', 'customer')->first();

        $this->assertNotNull($admin);
        $this->assertTrue($admin->isAdmin());

        $this->assertNotNull($employee);
        $this->assertTrue($employee->isEmployee());

        $this->assertNotNull($customer);
        $this->assertTrue($customer->isCustomer());

        // Check movies
        $this->assertGreaterThan(0, Movie::count());
        $movie = Movie::with('showtimes')->first();
        $this->assertNotNull($movie);
        $this->assertNotEmpty($movie->title);
        $this->assertNotEmpty($movie->genre);

        // Check theaters and seats
        $theater = Theater::with('seats')->first();
        $this->assertNotNull($theater);
        $this->assertGreaterThan(0, $theater->seats->count());

        // Every theater must have exactly `capacity` seats
        foreach (Theater::withCount('seats')->get() as $t) {
            $this->assertEquals($t->capacity, $t->seats_count, "Theater {$t->theater_id} seat count != capacity");
        }

        // Check showtime relationships
        $showtime = Showtime::with(['movie', 'theater', 'bookings'])->first();
        $this->assertNotNull($showtime);
        $this->assertEquals($showtime->movie_id, $showtime->movie->movie_id);
        $this->assertEquals($showtime->theater_id, $showtime->theater->theater_id);

        // Check booking relationships
        $booking = Booking::with(['user', 'showtime', 'movie', 'seats'])->first();
        $this->assertNotNull($booking);
        $this->assertEquals($customer->user_id, $booking->user_id);
        $this->assertContains($booking->status, ['pending', 'approved', 'rejected']);

        // Check logs
        $log = Log::with('user')->first();
        $this->assertNotNull($log);
        $this->assertNotNull($log->user);
    }

    public function test_movies_view_renders_successfully_with_seeded_data(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get('/movies');
        $response->assertStatus(200);
        $response->assertSee('Active Records');
        $response->assertSee('Inception');
        $response->assertSee('Interstellar');
    }
}
