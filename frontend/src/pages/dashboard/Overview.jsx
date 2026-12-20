import { Link } from 'react-router-dom'
import { useApp } from '../../context/AppContext'
import { StatusBadge, Thumb, fmtDate, fmtMoney, fmtTime } from '../../components/ui'

export default function Overview({ role }) {
  const app = useApp()
  const { data, user } = app
  const pending = data.bookings.filter((b) => b.status === 'pending')
  const revenue = data.bookings.filter((b) => b.status === 'approved').reduce((s, b) => s + Number(b.total_price ?? 0), 0)
  const upcoming = [...data.showtimes].sort((a, b) => `${a.show_date}${a.show_time}`.localeCompare(`${b.show_date}${b.show_time}`)).slice(0, 5)

  const stats = [
    { label: 'Movies', value: data.movies.length },
    { label: 'Showtimes', value: data.showtimes.length },
    { label: 'Pending approvals', value: pending.length },
    { label: 'Approved revenue', value: fmtMoney(revenue) },
  ]

  return (
    <>
      <div className="dash-header">
        <div>
          <h1>Welcome back, {user.name.split(' ')[0]}</h1>
          <p>{role === 'admin' ? 'Full access to every table, users and audit logs.' : 'Manage movies, schedules and approve customer reservations.'}</p>
        </div>
        <Link to="bookings" className="btn btn-primary" id="overview-review">Review bookings</Link>
      </div>

      <div className="stats">
        {stats.map((s, i) => (
          <div key={s.label} className="card stat" style={{ animationDelay: `${i * 70}ms` }}>
            <small>{s.label}</small>
            <strong style={{ marginTop: 4 }}>{s.value}</strong>
          </div>
        ))}
      </div>

      <div className="dash-grid">
        <section className="card card-pad fade-in">
          <div className="row" style={{ marginBottom: 16 }}>
            <h2 style={{ fontSize: 18 }}>Waiting for approval</h2>
            <span className="spacer" />
            <Link to="bookings" className="muted" style={{ fontSize: 14 }}>View all →</Link>
          </div>
          {pending.length === 0 && <p className="muted">No pending reservations.</p>}
          <div style={{ display: 'grid', gap: 12 }}>
            {pending.map((b) => {
              const st = app.showtime(b.showtime_id)
              const movie = app.movie(st?.movie_id)
              const seats = data.booking_seats.filter((x) => x.booking_id === b.booking_id).map((x) => app.seat(x.seat_id)?.seat_number)
              return (
                <div key={b.booking_id} className="showtime-card" style={{ alignItems: 'center' }}>
                  <Thumb movie={movie} />
                  <div style={{ flex: 1, minWidth: 0 }}>
                    <strong>{movie?.title}</strong>
                    <div className="muted" style={{ fontSize: 13, marginTop: 4 }}>
                      #{b.booking_id} · {app.userById(b.user_id)?.name} · {seats.join(', ')} · {fmtMoney(b.total_price)}
                    </div>
                  </div>
                  <button id={`overview-approve-${b.booking_id}`} className="btn btn-sm btn-ok" onClick={() => app.setBookingStatus(b.booking_id, 'approved')}>Approve</button>
                  <button id={`overview-reject-${b.booking_id}`} className="btn btn-sm btn-bad" onClick={() => app.setBookingStatus(b.booking_id, 'rejected')}>Reject</button>
                </div>
              )
            })}
          </div>
        </section>

        <section className="card card-pad fade-in">
          <h2 style={{ fontSize: 18, marginBottom: 16 }}>Upcoming showtimes</h2>
          <div style={{ display: 'grid', gap: 10 }}>
            {upcoming.map((s) => {
              const t = app.theater(s.theater_id)
              const pct = t ? Math.round(((t.capacity - s.available_seats) / t.capacity) * 100) : 0
              return (
                <div key={s.showtime_id}>
                  <div className="row" style={{ fontSize: 14 }}>
                    <strong>{app.movie(s.movie_id)?.title}</strong>
                    <span className="spacer" />
                    <span className="muted mono" style={{ fontSize: 12 }}>{fmtDate(s.show_date)} · {fmtTime(s.show_time)}</span>
                  </div>
                  <div style={{ height: 6, borderRadius: 6, background: 'var(--surface-2)', margin: '8px 0 4px', overflow: 'hidden' }}>
                    <div style={{ width: `${pct}%`, height: '100%', background: 'var(--gradient)', transition: 'width .6s' }} />
                  </div>
                  <small className="muted">{t?.theater_name} · {pct}% filled</small>
                </div>
              )
            })}
          </div>
        </section>
      </div>

      <section className="card card-pad fade-in" style={{ marginTop: 20 }}>
        <h2 style={{ fontSize: 18, marginBottom: 16 }}>Recent bookings</h2>
        <div className="table-scroll">
          <table className="data">
            <thead><tr><th>ID</th><th>Customer</th><th>Movie</th><th>Tickets</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
              {[...data.bookings].reverse().slice(0, 6).map((b) => (
                <tr key={b.booking_id}>
                  <td className="td-id">{b.booking_id}</td>
                  <td>{app.userById(b.user_id)?.name}</td>
                  <td>{app.movie(app.showtime(b.showtime_id)?.movie_id)?.title}</td>
                  <td>{b.num_tickets}</td>
                  <td>{fmtMoney(b.total_price)}</td>
                  <td><StatusBadge value={b.status} /></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </section>
    </>
  )
}
