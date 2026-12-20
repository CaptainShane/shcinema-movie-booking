import { useMemo, useState } from 'react'
import { Link, useNavigate, useParams } from 'react-router-dom'
import { useApp } from '../context/AppContext'
import { Poster, fmtDate, fmtMoney, fmtTime } from '../components/ui'

export default function ReservePage() {
  const { showtimeId } = useParams()
  const navigate = useNavigate()
  const app = useApp()
  const { data, user, login, createBooking, seatStatesFor } = app

  const showtime = app.showtime(showtimeId)
  const movie = showtime ? app.movie(showtime.movie_id) : null
  const theater = showtime ? app.theater(showtime.theater_id) : null

  const [selectedSeatIds, setSelectedSeatIds] = useState([])
  const [submitting, setSubmitting] = useState(false)

  // Real-time dynamic seat states for this showtime
  const dynamicStates = useMemo(() => {
    return showtime ? seatStatesFor(showtime.showtime_id) : {}
  }, [seatStatesFor, showtime])

  // Get seats belonging to this theater, organized by rows
  const { rows, rowKeys } = useMemo(() => {
    if (!theater) return { rows: {}, rowKeys: [] }
    const theaterSeats = data.seats.filter((s) => s.theater_id === theater.theater_id)

    const grouped = {}
    for (const seat of theaterSeats) {
      const match = seat.seat_number.match(/^([A-Z]+)(\d+)$/)
      const rowKey = match ? match[1] : seat.seat_number[0]
      const seatNum = match ? parseInt(match[2], 10) : 0
      if (!grouped[rowKey]) grouped[rowKey] = []
      grouped[rowKey].push({ ...seat, num: seatNum })
    }

    const keys = Object.keys(grouped).sort()
    for (const k of keys) {
      grouped[k].sort((a, b) => a.num - b.num)
    }

    return { rows: grouped, rowKeys: keys }
  }, [data.seats, theater])

  if (!showtime || !movie || !theater) {
    return (
      <div className="container" style={{ padding: '80px 0', textAlign: 'center' }}>
        <h2>Showtime not found</h2>
        <p className="muted" style={{ marginTop: 8 }}>
          The requested movie showtime does not exist or has been removed.
        </p>
        <Link to="/movies" className="btn btn-primary" style={{ marginTop: 20 }}>
          ← Back to Movies & Schedules
        </Link>
      </div>
    )
  }

  const toggleSeat = (seatId, isAvailable) => {
    if (!isAvailable) return
    setSelectedSeatIds((prev) =>
      prev.includes(seatId) ? prev.filter((id) => id !== seatId) : [...prev, seatId]
    )
  }

  const handleBooking = () => {
    if (selectedSeatIds.length === 0) return
    if (!user) {
      // Auto login as demo customer if not logged in
      login('customer@moviebooking.com', 'password123')
    }
    setSubmitting(true)
    createBooking(showtime.showtime_id, selectedSeatIds)
    setTimeout(() => {
      navigate('/my-reservations')
    }, 400)
  }

  const totalPrice = selectedSeatIds.length * Number(showtime.price || 0)

  return (
    <div className="container" style={{ padding: '40px 0 80px' }}>
      {/* Back button and breadcrumb */}
      <div className="row" style={{ marginBottom: 24, gap: 8 }}>
        <Link to="/movies" className="btn btn-ghost btn-sm" id="reserve-back-btn">
          ← Back to Schedules
        </Link>
        <span className="muted">/</span>
        <span className="muted">{movie.title}</span>
        <span className="muted">/</span>
        <span className="muted">{fmtTime(showtime.show_time)}</span>
      </div>

      <div className="booking-layout">
        {/* Left Column: Interactive Seat Grid */}
        <section className="card card-pad fade-in">
          <div className="section-head" style={{ marginBottom: 12 }}>
            <div>
              <span className="eyebrow">{theater.theater_name}</span>
              <h2 style={{ fontSize: 24, marginTop: 4 }}>Select Your Seats</h2>
            </div>
            <div className="mono" style={{ fontSize: 14, color: 'var(--accent-2)' }}>
              Ticket: {fmtMoney(showtime.price)}
            </div>
          </div>

          {/* Curved Cinema Screen */}
          <div className="screen">CINEMA SCREEN</div>

          {/* Seat Grid */}
          <div className="seat-rows">
            {rowKeys.map((rowKey) => {
              const rowSeats = rows[rowKey]
              const half = Math.ceil(rowSeats.length / 2)
              const leftHalf = rowSeats.slice(0, half)
              const rightHalf = rowSeats.slice(half)

              return (
                <div key={rowKey} className="seat-row">
                  <span className="row-label">{rowKey}</span>

                  {leftHalf.map((seat) => {
                    const status = dynamicStates[seat.seat_id] || seat.seat_status || 'available'
                    const isSelected = selectedSeatIds.includes(seat.seat_id)
                    const isAvailable = status === 'available'

                    return (
                      <button
                        key={seat.seat_id}
                        id={`seat-${seat.seat_number}`}
                        type="button"
                        disabled={!isAvailable}
                        className={`seat ${status} ${isSelected ? 'selected' : ''}`}
                        onClick={() => toggleSeat(seat.seat_id, isAvailable)}
                        title={`Seat ${seat.seat_number} (${status})`}
                      >
                        {seat.seat_number}
                      </button>
                    )
                  })}

                  <div className="seat-gap" />

                  {rightHalf.map((seat) => {
                    const status = dynamicStates[seat.seat_id] || seat.seat_status || 'available'
                    const isSelected = selectedSeatIds.includes(seat.seat_id)
                    const isAvailable = status === 'available'

                    return (
                      <button
                        key={seat.seat_id}
                        id={`seat-${seat.seat_number}`}
                        type="button"
                        disabled={!isAvailable}
                        className={`seat ${status} ${isSelected ? 'selected' : ''}`}
                        onClick={() => toggleSeat(seat.seat_id, isAvailable)}
                        title={`Seat ${seat.seat_number} (${status})`}
                      >
                        {seat.seat_number}
                      </button>
                    )
                  })}

                  <span className="row-label">{rowKey}</span>
                </div>
              )
            })}
          </div>

          {/* Seat Legend */}
          <div className="legend">
            <span>
              <i /> Available
            </span>
            <span>
              <i className="selected" /> Selected
            </span>
            <span>
              <i className="reserved" /> Pending Approval
            </span>
            <span>
              <i className="booked" /> Booked / Sold
            </span>
          </div>
        </section>

        {/* Right Column: Reservation Summary Card */}
        <aside className="card card-pad summary fade-in">
          <div className="row" style={{ alignItems: 'flex-start', gap: 14, marginBottom: 20 }}>
            <Poster movie={movie} className="thumb" style={{ width: 64, height: 90 }} />
            <div>
              <h3 style={{ fontSize: 18, fontWeight: 700 }}>{movie.title}</h3>
              <p className="muted" style={{ fontSize: 13, marginTop: 4 }}>
                {theater.theater_name}
              </p>
              <div className="mono" style={{ fontSize: 12, color: 'var(--accent)', marginTop: 4 }}>
                {fmtDate(showtime.show_date)} · {fmtTime(showtime.show_time)}
              </div>
            </div>
          </div>

          <div style={{ borderTop: '1px solid var(--border)', paddingTop: 16 }}>
            <div className="summary-row">
              <span className="muted">Selected Seats</span>
              <strong>
                {selectedSeatIds.length > 0
                  ? selectedSeatIds
                      .map((id) => data.seats.find((s) => s.seat_id === id)?.seat_number)
                      .join(', ')
                  : 'None selected'}
              </strong>
            </div>
            <div className="summary-row">
              <span className="muted">Ticket Count</span>
              <span>{selectedSeatIds.length} ticket(s)</span>
            </div>
            <div className="summary-row">
              <span className="muted">Unit Price</span>
              <span>{fmtMoney(showtime.price)}</span>
            </div>
          </div>

          <div className="summary-total">
            <span style={{ fontSize: 15, color: 'var(--muted)' }}>Total Amount</span>
            <strong style={{ color: 'var(--accent-2)' }}>{fmtMoney(totalPrice)}</strong>
          </div>

          <div
            style={{
              padding: '12px 14px',
              borderRadius: 10,
              background: 'hsl(42 95% 58% / .1)',
              border: '1px solid hsl(42 95% 58% / .25)',
              fontSize: 12,
              color: 'var(--warn)',
              marginBottom: 20,
              lineHeight: 1.5,
            }}
          >
            <strong>RBAC Policy:</strong> Customer reservations enter <strong>Pending</strong>{' '}
            status and must be approved by an Employee or Admin.
          </div>

          {user ? (
            <button
              id="confirm-reservation-btn"
              type="button"
              className="btn btn-primary btn-lg"
              style={{ width: '100%' }}
              disabled={selectedSeatIds.length === 0 || submitting}
              onClick={handleBooking}
            >
              {submitting ? 'Submitting…' : `Confirm Reservation (${fmtMoney(totalPrice)})`}
            </button>
          ) : (
            <div style={{ display: 'grid', gap: 10 }}>
              <button
                id="guest-customer-reserve-btn"
                type="button"
                className="btn btn-primary"
                style={{ width: '100%' }}
                disabled={selectedSeatIds.length === 0 || submitting}
                onClick={handleBooking}
              >
                Reserve as John (Customer)
              </button>
              <Link
                to="/login"
                id="login-to-reserve-link"
                className="btn btn-ghost btn-sm"
                style={{ width: '100%', textAlign: 'center' }}
              >
                Sign in with another account
              </Link>
            </div>
          )}
        </aside>
      </div>
    </div>
  )
}
