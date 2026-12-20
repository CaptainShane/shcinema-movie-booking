import { createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react'
import { buildSeats, demoPassword, initialData, primaryKeys } from '../data/mockData'

// Static, in-browser stand-in for the Laravel API. Data persists in localStorage
// so the demo survives page reloads. Swap these actions for fetch() calls later.

const DATA_KEY = 'shcinema-data-v1'
const USER_KEY = 'shcinema-user-v1'
const AppContext = createContext(null)

const load = (key, fallback) => {
  try {
    const raw = localStorage.getItem(key) || localStorage.getItem(key.replace('shcinema', 'cinebook'))
    return raw ? JSON.parse(raw) : fallback()
  } catch {
    return fallback()
  }
}
const nextId = (rows, pk) => rows.reduce((max, r) => Math.max(max, r[pk]), 0) + 1
const nowIso = () => new Date().toISOString().slice(0, 19).replace('T', ' ')

export function AppProvider({ children }) {
  const [data, setData] = useState(() => load(DATA_KEY, initialData))
  const [user, setUser] = useState(() => load(USER_KEY, () => null))
  const [toasts, setToasts] = useState([])

  useEffect(() => { localStorage.setItem(DATA_KEY, JSON.stringify(data)) }, [data])
  useEffect(() => {
    if (user) localStorage.setItem(USER_KEY, JSON.stringify(user))
    else localStorage.removeItem(USER_KEY)
  }, [user])

  const notify = useCallback((message) => {
    const id = Math.random()
    setToasts((t) => [...t, { id, message }])
    setTimeout(() => setToasts((t) => t.filter((x) => x.id !== id)), 3200)
  }, [])

  // ---- Auth (static / stand-in for Laravel Sanctum) ----
  const login = (email, password) => {
    const found = data.users.find((u) => u.email.toLowerCase() === email.trim().toLowerCase())
    if (!found || password !== (found.password ?? demoPassword)) return null
    const { password: _omit, ...safe } = found
    setUser(safe)
    return safe
  }
  const logout = () => setUser(null)

  const register = (name, email, password, role = 'customer') => {
    const existing = data.users.find((u) => u.email.toLowerCase() === email.trim().toLowerCase())
    if (existing) return { success: false, error: 'Email address is already in use.' }
    const newUser = {
      user_id: nextId(data.users, 'user_id'),
      name: name.trim(),
      email: email.trim().toLowerCase(),
      password,
      role,
      created_at: nowIso(),
    }
    setData((d) => withLog(
      { ...d, users: [...d.users, newUser] },
      'USER_REGISTER', 'users', newUser.user_id, `New user ${newUser.name} (${newUser.role}) registered`
    ))
    const { password: _omit, ...safe } = newUser
    setUser(safe)
    notify(`Welcome to SHCinema, ${newUser.name}!`)
    return { success: true, user: safe }
  }

  // Appends an audit-log row (mirrors the `logs` table).
  const withLog = (d, action, table_name, record_id, details) => ({
    ...d,
    logs: [...d.logs, {
      log_id: nextId(d.logs, 'log_id'), user_id: user?.user_id ?? null,
      action, table_name, record_id, details, created_at: nowIso(),
    }],
  })

  // ---- Generic add / edit used by every dashboard table ----
  const addRecord = (table, record) => {
    setData((d) => {
      const pk = primaryKeys[table]
      const row = { ...record, [pk]: nextId(d[table], pk) }
      let next = { ...d, [table]: [...d[table], row] }
      if (table === 'theaters') {
        // Auto-generate seats for a new theater, same as the seeder.
        next.seats = [...next.seats, ...buildSeats([row], nextId(next.seats, 'seat_id'))]
      }
      return withLog(next, `ADD_${table.toUpperCase().replace(/S$/, '')}`, table, row[pk], `Created ${table} #${row[pk]}`)
    })
    notify(`Added to ${table}`)
  }

  const updateRecord = (table, record) => {
    const pk = primaryKeys[table]
    setData((d) => withLog(
      { ...d, [table]: d[table].map((r) => (r[pk] === record[pk] ? { ...r, ...record } : r)) },
      `UPDATE_${table.toUpperCase().replace(/S$/, '')}`, table, record[pk], `Updated ${table} #${record[pk]}`,
    ))
    notify(`Saved ${table} #${record[pk]}`)
  }

  // ---- Seats per showtime ----
  // Returns { [seat_id]: 'reserved' | 'booked' } for one showtime, based on its bookings.
  const seatStatesFor = useCallback((showtimeId) => {
    const states = {}
    for (const bs of data.booking_seats) {
      if (bs.showtime_id !== showtimeId) continue
      const b = data.bookings.find((x) => x.booking_id === bs.booking_id)
      if (b?.status === 'pending') states[bs.seat_id] = 'reserved'
      if (b?.status === 'approved') states[bs.seat_id] = 'booked'
    }
    return states
  }, [data.booking_seats, data.bookings])

  // ---- Customer: reserve seats (creates a PENDING booking) ----
  const createBooking = (showtimeId, seatIds) => {
    const st = data.showtimes.find((s) => s.showtime_id === showtimeId)
    const bookingId = nextId(data.bookings, 'booking_id')
    setData((d) => {
      let bsId = nextId(d.booking_seats, 'id')
      return withLog({
        ...d,
        bookings: [...d.bookings, {
          booking_id: bookingId, showtime_id: showtimeId, user_id: user.user_id, seat_id: seatIds[0],
          booking_date: nowIso(), num_tickets: seatIds.length, status: 'pending', total_price: +(st.price * seatIds.length).toFixed(2),
        }],
        booking_seats: [...d.booking_seats, ...seatIds.map((seat_id) => ({ id: bsId++, booking_id: bookingId, seat_id, showtime_id: showtimeId }))],
        seats: d.seats.map((s) => (seatIds.includes(s.seat_id) ? { ...s, seat_status: 'reserved' } : s)),
        showtimes: d.showtimes.map((s) => (s.showtime_id === showtimeId ? { ...s, available_seats: s.available_seats - seatIds.length } : s)),
      }, 'CREATE_RESERVATION', 'bookings', bookingId, `${user.name} reserved ${seatIds.length} seat(s) for showtime #${showtimeId}`)
    })
    notify('Reservation submitted — waiting for approval')
    return bookingId
  }

  // ---- Employee/Admin: approve or reject a reservation ----
  const setBookingStatus = (bookingId, status) => {
    setData((d) => {
      const b = d.bookings.find((x) => x.booking_id === bookingId)
      const seatIds = d.booking_seats.filter((bs) => bs.booking_id === bookingId).map((bs) => bs.seat_id)
      const releasing = status === 'rejected' || status === 'cancelled'
      const customer = d.users.find((u) => u.user_id === b.user_id)
      return withLog({
        ...d,
        bookings: d.bookings.map((x) => (x.booking_id === bookingId ? { ...x, status } : x)),
        seats: d.seats.map((s) => (seatIds.includes(s.seat_id) ? { ...s, seat_status: releasing ? 'available' : 'booked' } : s)),
        showtimes: releasing && !['rejected', 'cancelled'].includes(b.status)
          ? d.showtimes.map((s) => (s.showtime_id === b.showtime_id ? { ...s, available_seats: s.available_seats + seatIds.length } : s))
          : d.showtimes,
      }, `${status === 'approved' ? 'APPROVE' : 'REJECT'}_RESERVATION`, 'bookings', bookingId,
      `${user?.name} ${status} reservation #${bookingId} for ${customer?.name}`)
    })
    notify(`Reservation #${bookingId} ${status}`)
  }

  const resetData = () => { setData(initialData()); notify('Demo data reset') }

  // ---- Lookup helpers ----
  const helpers = useMemo(() => ({
    movie: (id) => data.movies.find((m) => m.movie_id === Number(id)),
    theater: (id) => data.theaters.find((t) => t.theater_id === Number(id)),
    showtime: (id) => data.showtimes.find((s) => s.showtime_id === Number(id)),
    userById: (id) => data.users.find((u) => u.user_id === Number(id)),
    seat: (id) => data.seats.find((s) => s.seat_id === Number(id)),
  }), [data])

  const value = {
    data, user, login, register, logout, addRecord, updateRecord, createBooking, setBookingStatus,
    seatStatesFor, resetData, notify, ...helpers,
  }

  return (
    <AppContext.Provider value={value}>
      {children}
      <div className="toast-stack" aria-live="polite">
        {toasts.map((t) => <div key={t.id} className="toast">✓ {t.message}</div>)}
      </div>
    </AppContext.Provider>
  )
}

// eslint-disable-next-line react-refresh/only-export-components
export const useApp = () => useContext(AppContext)
