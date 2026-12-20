<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Theater;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndAdminModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_registration_forms_render_and_authenticate_users(): void
    {
        $this->seed();

        // 1. Login form renders
        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('Sign In to SHCinema', false);

        // 2. Registration form renders
        $this->get('/register')
            ->assertStatus(200)
            ->assertSee('Register New SHCinema User', false);

        // 3. Register a new user
        $registerResponse = $this->post('/register', [
            'name' => 'Shane Cruz Dev',
            'email' => 'shane.dev@shcinema.com',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => 'on',
        ]);

        $registerResponse->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'shane.dev@shcinema.com',
            'role' => 'admin',
        ]);

        // 4. Logout and Login with existing seeded admin
        $this->post('/logout')->assertRedirect(route('login'));

        $loginResponse = $this->post('/login', [
            'email' => 'admin@shcinema.com',
            'password' => 'password123',
        ]);
        $loginResponse->assertRedirect(route('dashboard'));
    }

    public function test_customized_jetstream_profile_and_admin_dashboard_work(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        // Jetstream Profile view & update
        $this->get('/user/profile')
            ->assertStatus(200)
            ->assertSee('Account Settings & Customized Jetstream Profile', false);

        $this->post('/user/profile', [
            'name' => 'Shane Cruz (Updated Admin)',
            'email' => $admin->email,
            'role' => 'admin',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'user_id' => $admin->user_id,
            'name' => 'Shane Cruz (Updated Admin)',
        ]);

        // Admin Dashboard, Users, and Logs views
        $this->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Administrator Control Center & Jetstream Dashboard', false);

        $this->get('/admin/users')
            ->assertStatus(200)
            ->assertSee('User & Role Management', false);

        $this->get('/admin/logs')
            ->assertStatus(200)
            ->assertSee('System Audit Logs', false);
    }

    public function test_module_forms_and_display_views_create_and_render_records(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        // 1. Movies form submission, search module & customer/create views
        $this->get('/movies?search=Inception')
            ->assertStatus(200)
            ->assertSee('Inception', false)
            ->assertDontSee('Oppenheimer', false);

        $this->get('/movies/customer?search=Dune')
            ->assertStatus(200)
            ->assertSee('Dune: Part Two', false)
            ->assertDontSee('Inception', false);

        $this->get('/movies/create')
            ->assertStatus(200)
            ->assertSee('enctype="multipart/form-data"', false);

        $this->post('/movies', [
            'title' => 'Blade Runner 2049',
            'genre' => 'Sci-Fi',
            'duration' => 164,
            'release_date' => '2017-10-06',
            'description' => 'Young Blade Runner K discovery.',
        ])->assertRedirect(route('movies.index'));

        $this->assertDatabaseHas('movies', ['title' => 'Blade Runner 2049']);

        // 2. Theaters form & display view
        $this->get('/theaters')->assertStatus(200)->assertSee('Theater Table Records', false);
        $this->post('/theaters', [
            'theater_name' => 'VIP Director Club',
            'location' => 'Level 4 Penthouse',
            'capacity' => 20,
        ])->assertRedirect(route('theaters.index'));

        $newTheater = Theater::where('theater_name', 'VIP Director Club')->first();
        $this->assertNotNull($newTheater);
        $this->assertEquals(20, $newTheater->seats()->count());

        // 3. Showtimes form & display view
        $movie = Movie::first();
        $this->get('/showtimes')->assertStatus(200)->assertSee('Showtimes Schedule Display Table', false);
        $this->post('/showtimes', [
            'movie_id' => $movie->movie_id,
            'theater_id' => $newTheater->theater_id,
            'show_date' => '2026-12-01',
            'show_time' => '20:00',
            'price' => 18.00,
        ])->assertRedirect(route('showtimes.index'));

        // 4. Bookings form, display view & approval status update
        $showtime = Showtime::first();
        $this->get('/bookings')->assertStatus(200)->assertSee('Bookings Table Records & Approval Controls', false);
        $this->post('/bookings', [
            'user_id' => $admin->user_id,
            'showtime_id' => $showtime->showtime_id,
            'num_tickets' => 2,
            'status' => 'pending',
        ])->assertRedirect(route('bookings.index'));

        $booking = Booking::latest('booking_id')->first();
        $this->post("/bookings/{$booking->booking_id}/status", [
            'status' => 'approved',
        ])->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'booking_id' => $booking->booking_id,
            'status' => 'approved',
        ]);
    }

    public function test_role_based_access_control_enforces_admin_employee_and_customer_permissions(): void
    {
        $this->seed();

        $admin = User::where('role', 'admin')->firstOrFail();
        $employee = User::where('role', 'employee')->firstOrFail();
        $customer = User::where('role', 'customer')->firstOrFail();

        // Guest can see public catalog, redirected from protected dashboard
        $this->get('/')->assertStatus(200)->assertSee('Now Showing');
        $this->get('/dashboard')->assertRedirect(route('login'));

        // Customer can browse catalog & book on /my-bookings, blocked from staff/admin pages
        $this->actingAs($customer);
        $this->get('/movies/customer')->assertStatus(200);
        $this->get('/my-bookings')->assertStatus(200)->assertSee('My Reservations');
        $this->get('/dashboard')->assertStatus(403);
        $this->get('/admin/users')->assertStatus(403);
        $this->get('/admin/logs')->assertStatus(403);

        // Customer submits a pending reservation
        $showtime = Showtime::firstOrFail();
        $this->post('/my-bookings', [
            'showtime_id' => $showtime->showtime_id,
            'num_tickets' => 2,
        ])->assertRedirect(route('my.bookings'));

        $this->assertDatabaseHas('bookings', [
            'user_id' => $customer->user_id,
            'showtime_id' => $showtime->showtime_id,
            'status' => 'pending',
        ]);

        // Employee can access dashboard, movies, bookings; blocked from admin-only Users & Logs
        $this->actingAs($employee);
        $this->get('/dashboard')->assertStatus(200);
        $this->get('/movies')->assertStatus(200);
        $this->get('/bookings')->assertStatus(200);
        $this->get('/admin/users')->assertStatus(403);
        $this->get('/admin/logs')->assertStatus(403);

        // Admin has full access to everything
        $this->actingAs($admin);
        $this->get('/dashboard')->assertStatus(200);
        $this->get('/admin/users')->assertStatus(200);
        $this->get('/admin/logs')->assertStatus(200);
        $this->get('/tables')->assertStatus(200);
    }
}
