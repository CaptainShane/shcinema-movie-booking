<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Log;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    // Active Records View: Display active movies with Search Module
    public function index(Request $request)
    {
        $search = $request->input('search');

        $movies = Movie::query()
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('genre', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('movie_id')
            ->get();

        $archivedCount = Movie::onlyTrashed()->count();

        return view('movies.displayactive', compact('movies', 'search', 'archivedCount'));
    }

    // Archived Records View: Display soft-deleted movies using onlyTrashed() with Search
    public function archived(Request $request)
    {
        $search = $request->input('search');

        $movies = Movie::onlyTrashed()
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('genre', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('deleted_at')
            ->get();

        $activeCount = Movie::count();

        return view('movies.displayarchived', compact('movies', 'search', 'activeCount'));
    }

    // Joining Tables: Join bookings, users, showtimes, movies, theaters, and seats
    public function joined(Request $request)
    {
        $search = $request->input('search');

        $joinedRecords = Booking::query()
            ->select(
                'bookings.*',
                'users.name as customer_name',
                'users.email as customer_email',
                'movies.title as movie_title',
                'movies.genre as movie_genre',
                'movies.image as movie_image',
                'theaters.theater_name',
                'theaters.location as theater_location',
                'showtimes.show_date',
                'showtimes.show_time',
                'seats.seat_number'
            )
            ->join('users', 'users.user_id', '=', 'bookings.user_id')
            ->join('showtimes', 'showtimes.showtime_id', '=', 'bookings.showtime_id')
            ->join('movies', 'movies.movie_id', '=', 'showtimes.movie_id')
            ->join('theaters', 'theaters.theater_id', '=', 'showtimes.theater_id')
            ->leftJoin('seats', 'seats.seat_id', '=', 'bookings.seat_id')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('users.name', 'like', "%{$search}%")
                        ->orWhere('movies.title', 'like', "%{$search}%")
                        ->orWhere('theaters.theater_name', 'like', "%{$search}%")
                        ->orWhere('bookings.status', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('bookings.booking_id')
            ->get();

        return view('movies.joined', compact('joinedRecords', 'search'));
    }

    // Customer View: Display movie catalog with Search Module
    public function customerIndex(Request $request)
    {
        $search = $request->input('search');

        $movies = Movie::when($search, function ($query, $search) {
            return $query->where('title', 'like', "%{$search}%")
                ->orWhere('genre', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        })->get();

        return view('movies.customer', compact('movies', 'search'));
    }

    // Form View: Show dedicated form with image upload input
    public function create()
    {
        return view('movies.create');
    }

    // Retrieve movies using get()
    public function getMovies()
    {
        $movies = Movie::get();
        $archivedCount = Movie::onlyTrashed()->count();
        return view('movies.displayactive', compact('movies', 'archivedCount'));
    }

    // Display specific movie details by ID
    public function show($id)
    {
        $movie = Movie::findOrFail($id);
        return view('movies.show', compact('movie'));
    }

    // Store a newly created movie and handle image upload to storage/app/public/movies
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'genre' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'integer', 'min:1'],
            'release_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('movies', 'public');
            $validated['image'] = $imagePath;
        }

        $movie = Movie::create($validated);

        Log::create([
            'user_id' => Auth::id(),
            'action' => 'CREATE_MOVIE',
            'table_name' => 'movies',
            'record_id' => $movie->movie_id,
            'details' => "Created movie '{$movie->title}' ({$movie->genre}, {$movie->duration} mins) with image: " . ($movie->image ?? 'none'),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('movies.index')
            ->with('success', "Movie '{$movie->title}' added successfully!");
    }

    // Update an existing movie record (including optional new image upload)
    public function update(Request $request, $id)
    {
        $movie = Movie::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'genre' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'integer', 'min:1'],
            'release_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($movie->image && Storage::disk('public')->exists($movie->image)) {
                Storage::disk('public')->delete($movie->image);
            }
            $validated['image'] = $request->file('image')->store('movies', 'public');
        }

        $movie->update($validated);

        Log::create([
            'user_id' => Auth::id(),
            'action' => 'UPDATE_MOVIE',
            'table_name' => 'movies',
            'record_id' => $movie->movie_id,
            'details' => "Updated movie '{$movie->title}' (ID #{$movie->movie_id}).",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('movies.show', $movie->movie_id)
            ->with('success', "Movie '{$movie->title}' updated successfully!");
    }

    // Soft Delete a movie record (sets deleted_at timestamp)
    public function destroy(Request $request, $id)
    {
        $movie = Movie::findOrFail($id);
        $title = $movie->title;
        $movie->delete();

        Log::create([
            'user_id' => Auth::id(),
            'action' => 'SOFT_DELETE_MOVIE',
            'table_name' => 'movies',
            'record_id' => $id,
            'details' => "Soft deleted (archived) movie '{$title}' (ID #{$id}).",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('movies.archived')
            ->with('success', "Record deleted successfully. '{$title}' was moved to Archived Records.");
    }

    // Restore a soft-deleted movie record (returns deleted_at to NULL)
    public function restore(Request $request, $id)
    {
        $movie = Movie::onlyTrashed()->findOrFail($id);
        $title = $movie->title;
        $movie->restore();

        Log::create([
            'user_id' => Auth::id(),
            'action' => 'RESTORE_MOVIE',
            'table_name' => 'movies',
            'record_id' => $id,
            'details' => "Restored soft-deleted movie '{$title}' (ID #{$id}) back to Active Records.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('movies.index')
            ->with('success', "Record restored successfully. '{$title}' is back in Active Records.");
    }
}
