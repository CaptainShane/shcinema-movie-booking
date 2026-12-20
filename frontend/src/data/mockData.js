// Static mock data that mirrors backend/laravel-api/database/seeders/DatabaseSeeder.php.
// Column names match the database tables exactly so this can later be swapped for API calls.

const dayOffset = (days) => {
  const d = new Date()
  d.setDate(d.getDate() + days)
  return d.toISOString().slice(0, 10)
}
const nowIso = () => new Date().toISOString().slice(0, 19).replace('T', ' ')

export const users = [
  { user_id: 1, name: 'Shane Cruz (Admin)', email: 'admin@shcinema.com', role: 'admin' },
  { user_id: 2, name: 'Theater Staff', email: 'employee@shcinema.com', role: 'employee' },
  { user_id: 3, name: 'John Moviegoer', email: 'customer@shcinema.com', role: 'customer' },
]

// `poster` is frontend-only (not a DB column).
export const movies = [
  { movie_id: 1, title: 'Inception', genre: 'Sci-Fi / Action', duration: 148, release_date: '2010-07-16', poster: '/posters/inception.jpg',
    description: 'A thief who steals corporate secrets through dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.' },
  { movie_id: 2, title: 'Interstellar', genre: 'Sci-Fi / Adventure', duration: 169, release_date: '2014-11-07', poster: '/posters/interstellar.jpg',
    description: 'When Earth becomes uninhabitable in the future, a farmer and ex-NASA pilot is tasked to pilot a spacecraft along with a team of researchers to find a new planet for humans.' },
  { movie_id: 3, title: 'Dune: Part Two', genre: 'Sci-Fi / Drama', duration: 166, release_date: '2024-03-01', poster: '/posters/dune.jpg',
    description: 'Paul Atreides unites with Chani and the Fremen while seeking revenge against the conspirators who destroyed his family.' },
  { movie_id: 4, title: 'The Dark Knight', genre: 'Action / Crime', duration: 152, release_date: '2008-07-18', poster: '/posters/dark-knight.jpg',
    description: 'When the menace known as the Joker wreaks havoc and chaos on Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.' },
  { movie_id: 5, title: 'Oppenheimer', genre: 'Biography / Drama', duration: 180, release_date: '2023-07-21', poster: '/posters/oppenheimer.jpg',
    description: 'The story of American scientist J. Robert Oppenheimer and his role in the development of the atomic bomb.' },
]

export const theaters = [
  { theater_id: 1, theater_name: 'Cinema Hall 1 - Dolby Atmos', location: 'Level 3, Grand Cineplex Mall', capacity: 30 },
  { theater_id: 2, theater_name: 'IMAX Mega Screen', location: 'Level 4, North Wing', capacity: 30 },
  { theater_id: 3, theater_name: 'VIP Premiere Lounge', location: 'Level 2, East Boulevard', capacity: 20 },
]

// Same algorithm as the seeder: exactly `capacity` seats, 10 per row.
export const seatsPerRow = 10
export const buildSeats = (theaterList, startId = 1) => {
  const list = []
  let id = startId
  for (const t of theaterList) {
    for (let i = 0; i < t.capacity; i++) {
      const row = String.fromCharCode(65 + Math.floor(i / seatsPerRow))
      list.push({ seat_id: id++, theater_id: t.theater_id, seat_number: `${row}${(i % seatsPerRow) + 1}`, seat_status: 'available' })
    }
  }
  return list
}
const seats = buildSeats(theaters)
const setStatus = (id, status) => { seats.find((s) => s.seat_id === id).seat_status = status }
setStatus(1, 'booked')    // Theater 1 A1
setStatus(2, 'booked')    // Theater 1 A2
setStatus(45, 'reserved') // Theater 2 B5
export { seats }

export const showtimes = [
  { showtime_id: 1, movie_id: 1, theater_id: 1, show_date: dayOffset(1), show_time: '14:30', available_seats: 28, price: 12.5 },
  { showtime_id: 2, movie_id: 2, theater_id: 2, show_date: dayOffset(1), show_time: '18:00', available_seats: 30, price: 15 },
  { showtime_id: 3, movie_id: 3, theater_id: 2, show_date: dayOffset(2), show_time: '20:30', available_seats: 29, price: 15 },
  { showtime_id: 4, movie_id: 4, theater_id: 3, show_date: dayOffset(2), show_time: '19:00', available_seats: 20, price: 20 },
]

export const bookings = [
  { booking_id: 1, showtime_id: 1, user_id: 3, seat_id: 1, booking_date: nowIso(), num_tickets: 2, status: 'approved', total_price: 25 },
  { booking_id: 2, showtime_id: 3, user_id: 3, seat_id: 45, booking_date: nowIso(), num_tickets: 1, status: 'pending', total_price: 15 },
]

export const booking_seats = [
  { id: 1, booking_id: 1, seat_id: 1, showtime_id: 1 },
  { id: 2, booking_id: 1, seat_id: 2, showtime_id: 1 },
  { id: 3, booking_id: 2, seat_id: 45, showtime_id: 3 },
]

export const logs = [
  { log_id: 1, user_id: 1, action: 'DATABASE_SEEDED', table_name: 'all', record_id: null, details: 'Initial database seed with default movies, theaters, showtimes, seats and RBAC users.', created_at: nowIso() },
  { log_id: 2, user_id: 2, action: 'APPROVE_RESERVATION', table_name: 'bookings', record_id: 1, details: 'Employee approved reservation #1 for customer John Moviegoer', created_at: nowIso() },
]

export const initialData = () => structuredClone({ users, movies, theaters, seats, showtimes, bookings, booking_seats, logs })

// Primary key for each table (matches the migrations).
export const primaryKeys = {
  users: 'user_id', movies: 'movie_id', theaters: 'theater_id', seats: 'seat_id',
  showtimes: 'showtime_id', bookings: 'booking_id', booking_seats: 'id', logs: 'log_id',
}

export const demoPassword = 'password123'
