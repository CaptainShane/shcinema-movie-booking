import { Link } from 'react-router-dom'
import { useApp } from '../context/AppContext'
import { Poster, StatusBadge, fmtDate, fmtMoney, fmtTime } from '../components/ui'

export default function MyReservationsPage() {
  const app = useApp()
  const { data, user, login } = useApp()

  if (!user) {
    return (
      <div className="container" style={{ padding: '80px 0', textAlign: 'center' }}>
        <div className="card card-pad" style={{ maxWidth: 520, margin: '0 auto' }}>
          <div className="empty-state">
            <div className="big">🔒</div>
            <h2>Sign in to view your reservations</h2>
            <p className="muted" style={{ marginTop: 8 }}>
              Please sign in with your customer account to track the approval status of your movie ticket reservations.
            </p>
            <div className="row" style={{ justifyContent: 'center', marginTop: 24, gap: 12 }}>
              <button
                id="reservations-signin-customer"
                className="btn btn-primary"
                onClick={() => login('customer@moviebooking.com', 'password123')}
              >
                Sign in as John (Customer)
              </button>
              <Link to="/login" className="btn btn-ghost">
                All accounts
              </Link>
            </div>
          </div>
        </div>
      </div>
    )
  }

  // Filter bookings for current logged-in user
  const userBookings = data.bookings
    .filter((b) => b.user_id === user.user_id)
    .slice()
    .reverse()

  return (
    <div className="container" style={{ padding: '48px 0 80px' }}>
      <div className="section-head" style={{ marginBottom: 28 }}>
        <div>
          <span className="eyebrow">Customer Portal</span>
          <h1 className="page-title">My Ticket Reservations</h1>
          <p className="muted" style={{ marginTop: 6, fontSize: 16 }}>
            Track the status of your seat reservations in real-time.
          </p>
        </div>
        <Link to="/movies" className="btn btn-primary btn-sm" id="book-more-tickets">
          ＋ Book More Tickets
        </Link>
      </div>

      {/* Interactive Simulation Help Box */}
      <div
        className="card card-pad fade-in"
        style={{
          borderLeft: '4px solid var(--warn)',
          marginBottom: 32,
          background: 'hsl(240 16% 11% / .8)',
        }}
      >
        <div className="row" style={{ flexWrap: 'wrap', gap: 14 }}>
          <div>
            <strong>⚡ Live RBAC Workflow Demo:</strong>
            <p className="muted" style={{ fontSize: 14, marginTop: 4 }}>
              Reservations are created with <code>pending</code> status. You can switch to the{' '}
              <strong>Employee Dashboard</strong> or <strong>Admin Dashboard</strong> to approve or
              reject any pending reservation and see the status badge update here instantly!
            </p>
          </div>
          <span className="spacer" />
          <div className="row" style={{ gap: 8 }}>
            <Link to="/employee" className="btn btn-sm btn-ghost" id="goto-employee-dash">
              Open Employee Panel →
            </Link>
            <Link to="/admin" className="btn btn-sm btn-ghost" id="goto-admin-dash">
              Open Admin Panel →
            </Link>
          </div>
        </div>
      </div>

      {/* Reservations List */}
      {userBookings.length === 0 ? (
        <div className="card card-pad empty-state fade-in">
          <div className="big mono" style={{ fontSize: 24, letterSpacing: '0.1em' }}>SH</div>
          <h2>No reservations yet</h2>
          <p className="muted" style={{ marginTop: 8 }}>
            You haven't reserved any movie tickets yet. Browse our movies to book your first seat!
          </p>
          <Link to="/movies" className="btn btn-primary" style={{ marginTop: 20 }}>
            Browse Movies & Schedules
          </Link>
        </div>
      ) : (
        <div className="res-list">
          {userBookings.map((b) => {
            const showtime = app.showtime(b.showtime_id)
            const movie = app.movie(showtime?.movie_id)
            const theater = app.theater(showtime?.theater_id)
            const seatList = data.booking_seats
              .filter((bs) => bs.booking_id === b.booking_id)
              .map((bs) => app.seat(bs.seat_id)?.seat_number)
              .filter(Boolean)

            return (
              <div key={b.booking_id} className="card res-card fade-in" id={`res-card-${b.booking_id}`}>
                <Poster movie={movie} className="thumb" />

                <div style={{ minWidth: 0 }}>
                  <div className="row" style={{ gap: 10, flexWrap: 'wrap' }}>
                    <h3 style={{ fontSize: 20 }}>{movie?.title || 'Unknown Title'}</h3>
                    <span className="mono muted" style={{ fontSize: 13 }}>
                      #{b.booking_id}
                    </span>
                  </div>

                  <div className="res-meta">
                    <span>Theater: {theater?.theater_name || 'Theater'}</span>
                    <span>Location: {theater?.location}</span>
                    <span>Date: {showtime ? fmtDate(showtime.show_date) : '—'}</span>
                    <span>Time: {showtime ? fmtTime(showtime.show_time) : '—'}</span>
                  </div>

                  <div className="row" style={{ marginTop: 12, gap: 16, flexWrap: 'wrap', fontSize: 14 }}>
                    <div>
                      <span className="muted">Reserved Seats: </span>
                      <strong className="mono" style={{ color: 'var(--accent-2)' }}>
                        {seatList.join(', ') || 'General Admission'}
                      </strong>
                    </div>
                    <div>
                      <span className="muted">Tickets: </span>
                      <strong>{b.num_tickets}</strong>
                    </div>
                    <div>
                      <span className="muted">Total Paid / Due: </span>
                      <strong style={{ color: 'var(--text)' }}>{fmtMoney(b.total_price)}</strong>
                    </div>
                  </div>

                  <div className="res-note">
                    Reserved on <span className="mono">{b.booking_date}</span>
                  </div>
                </div>

                <div style={{ textAlign: 'right', display: 'grid', gap: 8, justifyItems: 'end' }}>
                  <StatusBadge value={b.status} />
                  <span className="muted" style={{ fontSize: 12 }}>
                    {b.status === 'pending' && 'Awaiting staff review'}
                    {b.status === 'approved' && 'Confirmed & Ticket ready'}
                    {b.status === 'rejected' && 'Booking declined'}
                  </span>
                </div>
              </div>
            )
          })}
        </div>
      )}
    </div>
  )
}
