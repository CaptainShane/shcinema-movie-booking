import { StatusBadge, fmtDate, fmtDuration, fmtMoney, fmtTime } from '../../components/ui'

// Column + form definitions for each database table shown in the dashboards.
// Column keys match the Laravel migrations.

const movieOptions = (app) => app.data.movies.map((m) => ({ value: m.movie_id, label: m.title }))
const theaterOptions = (app) => app.data.theaters.map((t) => ({ value: t.theater_id, label: t.theater_name }))

export const resources = {
  movies: {
    title: 'Movies', singular: 'Movie',
    description: 'Movie catalogue shown to customers.',
    columns: [
      { key: 'movie_id', label: 'ID' },
      { key: 'title', label: 'Title', render: (r) => <strong>{r.title}</strong> },
      { key: 'genre', label: 'Genre' },
      { key: 'duration', label: 'Duration', render: (r) => fmtDuration(r.duration) },
      { key: 'release_date', label: 'Release date' },
      { key: 'description', label: 'Description', render: (r) => <span className="muted" title={r.description}>{(r.description ?? '').slice(0, 48)}{r.description?.length > 48 ? '…' : ''}</span> },
    ],
    fields: () => [
      { key: 'title', label: 'Title', required: true },
      { key: 'genre', label: 'Genre', required: true },
      { key: 'duration', label: 'Duration (minutes)', type: 'number', min: 1, required: true },
      { key: 'release_date', label: 'Release date', type: 'date', required: true },
      { key: 'description', label: 'Description', type: 'textarea' },
    ],
  },

  theaters: {
    title: 'Theaters', singular: 'Theater',
    description: 'Cinema halls. Adding a theater auto-generates its seats.',
    columns: [
      { key: 'theater_id', label: 'ID' },
      { key: 'theater_name', label: 'Theater name', render: (r) => <strong>{r.theater_name}</strong> },
      { key: 'location', label: 'Location' },
      { key: 'capacity', label: 'Capacity' },
      { key: 'seat_count', label: 'Seats', render: (r, app) => app.data.seats.filter((s) => s.theater_id === r.theater_id).length },
    ],
    fields: () => [
      { key: 'theater_name', label: 'Theater name', required: true },
      { key: 'location', label: 'Location', required: true },
      { key: 'capacity', label: 'Capacity', type: 'number', min: 1, required: true },
    ],
  },

  showtimes: {
    title: 'Showtimes', singular: 'Showtime',
    description: 'Movie schedules per theater.',
    columns: [
      { key: 'showtime_id', label: 'ID' },
      { key: 'movie_id', label: 'Movie', render: (r, app) => <strong>{app.movie(r.movie_id)?.title}</strong>, text: (r, app) => app.movie(r.movie_id)?.title },
      { key: 'theater_id', label: 'Theater', render: (r, app) => app.theater(r.theater_id)?.theater_name, text: (r, app) => app.theater(r.theater_id)?.theater_name },
      { key: 'show_date', label: 'Date', render: (r) => fmtDate(r.show_date) },
      { key: 'show_time', label: 'Time', render: (r) => <span className="mono">{fmtTime(r.show_time)}</span> },
      { key: 'available_seats', label: 'Available', render: (r, app) => `${r.available_seats} / ${app.theater(r.theater_id)?.capacity ?? '?'}` },
      { key: 'price', label: 'Price', render: (r) => fmtMoney(r.price) },
    ],
    fields: (app) => [
      { key: 'movie_id', label: 'Movie', type: 'select', options: movieOptions(app), numeric: true, required: true },
      { key: 'theater_id', label: 'Theater', type: 'select', options: theaterOptions(app), numeric: true, required: true },
      { key: 'show_date', label: 'Show date', type: 'date', required: true },
      { key: 'show_time', label: 'Show time', type: 'time', required: true },
      { key: 'available_seats', label: 'Available seats', type: 'number', min: 0, required: true },
      { key: 'price', label: 'Ticket price', type: 'number', step: '0.01', min: 0, required: true },
    ],
  },

  seats: {
    title: 'Seats', singular: 'Seat',
    description: 'Physical seats in each theater.',
    filter: { key: 'seat_status', options: ['available', 'reserved', 'booked'] },
    columns: [
      { key: 'seat_id', label: 'ID' },
      { key: 'theater_id', label: 'Theater', render: (r, app) => app.theater(r.theater_id)?.theater_name, text: (r, app) => app.theater(r.theater_id)?.theater_name },
      { key: 'seat_number', label: 'Seat', render: (r) => <strong className="mono">{r.seat_number}</strong> },
      { key: 'seat_status', label: 'Status', render: (r) => <StatusBadge value={r.seat_status} /> },
    ],
    fields: (app) => [
      { key: 'theater_id', label: 'Theater', type: 'select', options: theaterOptions(app), numeric: true, required: true },
      { key: 'seat_number', label: 'Seat number (e.g. D1)', required: true },
      { key: 'seat_status', label: 'Status', type: 'select', default: 'available', required: true,
        options: ['available', 'reserved', 'booked'].map((v) => ({ value: v, label: v })) },
    ],
  },

  bookings: {
    title: 'Bookings', singular: 'Booking', sortDesc: true,
    description: 'Customer reservations. Approve or reject pending ones.',
    filter: { key: 'status', options: ['pending', 'approved', 'rejected'] },
    columns: [
      { key: 'booking_id', label: 'ID' },
      { key: 'user_id', label: 'Customer', render: (r, app) => app.userById(r.user_id)?.name, text: (r, app) => app.userById(r.user_id)?.name },
      { key: 'showtime_id', label: 'Showtime', text: (r, app) => app.movie(app.showtime(r.showtime_id)?.movie_id)?.title, render: (r, app) => {
        const st = app.showtime(r.showtime_id)
        return st ? <span><strong>{app.movie(st.movie_id)?.title}</strong><br /><small className="muted">{fmtDate(st.show_date)} · {fmtTime(st.show_time)}</small></span> : '—'
      } },
      { key: 'seats', label: 'Seats', render: (r, app) => <span className="mono">{app.data.booking_seats.filter((b) => b.booking_id === r.booking_id).map((b) => app.seat(b.seat_id)?.seat_number).join(', ') || '—'}</span> },
      { key: 'num_tickets', label: 'Tickets' },
      { key: 'total_price', label: 'Total', render: (r) => fmtMoney(r.total_price) },
      { key: 'booking_date', label: 'Booked at', render: (r) => <span className="muted">{r.booking_date}</span> },
      { key: 'status', label: 'Status', render: (r) => <StatusBadge value={r.status} /> },
    ],
    rowActions: (r, app) => r.status === 'pending' && (
      <>
        <button id={`bookings-approve-${r.booking_id}`} className="btn btn-sm btn-ok" onClick={() => app.setBookingStatus(r.booking_id, 'approved')}>Approve</button>
        <button id={`bookings-reject-${r.booking_id}`} className="btn btn-sm btn-bad" onClick={() => app.setBookingStatus(r.booking_id, 'rejected')}>Reject</button>
      </>
    ),
    fields: (app) => [
      { key: 'user_id', label: 'Customer', type: 'select', numeric: true, required: true,
        options: app.data.users.filter((u) => u.role === 'customer').map((u) => ({ value: u.user_id, label: u.name })) },
      { key: 'showtime_id', label: 'Showtime', type: 'select', numeric: true, required: true,
        options: app.data.showtimes.map((s) => ({ value: s.showtime_id, label: `#${s.showtime_id} ${app.movie(s.movie_id)?.title} — ${s.show_date} ${s.show_time}` })) },
      { key: 'num_tickets', label: 'Number of tickets', type: 'number', min: 1, required: true, default: 1 },
      { key: 'total_price', label: 'Total price', type: 'number', step: '0.01', min: 0 },
      { key: 'status', label: 'Status', type: 'select', required: true, default: 'pending',
        options: ['pending', 'approved', 'rejected', 'cancelled'].map((v) => ({ value: v, label: v })) },
    ],
  },

  users: {
    title: 'Users', singular: 'User',
    description: 'Accounts and roles. Admin only.',
    filter: { key: 'role', options: ['admin', 'employee', 'customer'] },
    columns: [
      { key: 'user_id', label: 'ID' },
      { key: 'name', label: 'Name', render: (r) => <strong>{r.name}</strong> },
      { key: 'email', label: 'Email' },
      { key: 'role', label: 'Role', render: (r) => <StatusBadge value={r.role} /> },
    ],
    fields: () => [
      { key: 'name', label: 'Full name', required: true },
      { key: 'email', label: 'Email', type: 'email', required: true },
      { key: 'password', label: 'Password', type: 'password', required: true, newOnly: true },
      { key: 'role', label: 'Role', type: 'select', required: true, default: 'customer',
        options: ['admin', 'employee', 'customer'].map((v) => ({ value: v, label: v })) },
    ],
  },

  logs: {
    title: 'Logs', singular: 'Log', readOnly: true, sortDesc: true,
    description: 'Audit trail of every change. Admin only, read-only.',
    columns: [
      { key: 'log_id', label: 'ID' },
      { key: 'created_at', label: 'When', render: (r) => <span className="muted">{r.created_at}</span> },
      { key: 'user_id', label: 'User', render: (r, app) => app.userById(r.user_id)?.name ?? '—', text: (r, app) => app.userById(r.user_id)?.name },
      { key: 'action', label: 'Action', render: (r) => <span className="mono" style={{ fontSize: 12 }}>{r.action}</span> },
      { key: 'table_name', label: 'Table' },
      { key: 'record_id', label: 'Record' },
      { key: 'details', label: 'Details', render: (r) => <span className="muted">{r.details}</span> },
    ],
  },
}
