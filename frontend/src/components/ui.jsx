// Small shared UI pieces and formatters.

export const fmtDate = (iso) =>
  new Date(`${iso.slice(0, 10)}T00:00:00`).toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' })

export const fmtTime = (t) => {
  const [h, m] = t.split(':').map(Number)
  return `${((h + 11) % 12) + 1}:${String(m).padStart(2, '0')} ${h < 12 ? 'AM' : 'PM'}`
}

export const fmtDuration = (min) => `${Math.floor(min / 60)}h ${min % 60}m`
export const fmtMoney = (n) => `₱${Number(n ?? 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`

const statusTone = {
  approved: 'ok', available: 'ok',
  pending: 'warn', reserved: 'warn',
  rejected: 'bad', cancelled: 'bad', booked: 'bad',
  admin: 'bad', employee: 'warn', customer: 'info',
}

export function StatusBadge({ value }) {
  return <span className={`badge badge-${statusTone[value] ?? 'info'}`}>{value}</span>
}

export function Poster({ movie, className = '', children }) {
  return (
    <div className={`poster ${className}`}>
      {movie?.poster
        ? <img src={movie.poster} alt={`${movie.title} poster`} loading="lazy" />
        : <div className="poster-fallback">{movie?.title?.[0] ?? '?'}</div>}
      {children}
    </div>
  )
}

export function Thumb({ movie }) {
  return movie?.poster
    ? <img src={movie.poster} alt="" />
    : <div className="thumb poster-fallback" style={{ fontSize: 22 }}>{movie?.title?.[0]}</div>
}

export function Modal({ title, onClose, children, footer }) {
  return (
    <div className="modal-backdrop" onMouseDown={(e) => e.target === e.currentTarget && onClose()}>
      <div className="modal card" role="dialog" aria-modal="true" aria-label={title}>
        <div className="modal-head">
          <h3>{title}</h3>
          <button id="modal-close" className="icon-btn" onClick={onClose} aria-label="Close">✕</button>
        </div>
        <div className="modal-body">{children}</div>
        {footer && <div className="modal-foot">{footer}</div>}
      </div>
    </div>
  )
}
