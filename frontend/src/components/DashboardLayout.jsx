import { Link, NavLink, Navigate, Outlet, useNavigate } from 'react-router-dom'
import { useApp } from '../context/AppContext'

// Sidebar links for the ADMIN dashboard.
export const adminLinks = [
  { to: '', label: 'Overview', end: true },
  { to: 'movies', label: 'Movies' },
  { to: 'theaters', label: 'Theaters' },
  { to: 'showtimes', label: 'Showtimes' },
  { to: 'seats', label: 'Seats' },
  { to: 'bookings', label: 'Bookings', badge: 'pending' },
  { to: 'users', label: 'Users' },
  { to: 'logs', label: 'Logs' },
]

// EMPLOYEE dashboard = the admin sidebar duplicated, with Users and Logs removed.
export const employeeLinks = adminLinks.filter((l) => !['users', 'logs'].includes(l.to))

export default function DashboardLayout({ role }) {
  const { user, logout, data, resetData } = useApp()
  const navigate = useNavigate()

  if (!user) return <Navigate to="/login" replace />
  if (user.role !== role) return <Navigate to={user.role === 'customer' ? '/' : `/${user.role}`} replace />

  const links = role === 'admin' ? adminLinks : employeeLinks
  const pendingCount = data.bookings.filter((b) => b.status === 'pending').length

  return (
    <div className="dash">
      <aside className="sidebar">
        <Link to="/" className="brand" id="side-brand"><span className="brand-mark">SH</span>SHCinema</Link>
        <div className="role-tag">
          <span className="muted">{role === 'admin' ? 'Top level' : 'Mid level'}</span>
          <strong>{role === 'admin' ? 'Administrator' : 'Employee'}</strong>
        </div>
        <div className="side-label">Manage</div>
        {links.map((l) => (
          <NavLink key={l.to} to={l.to} end={l.end} className="side-link" id={`side-${l.to || 'overview'}`}>
            {l.label}
            {l.badge === 'pending' && pendingCount > 0 && <span className="count">{pendingCount}</span>}
          </NavLink>
        ))}
        <div className="sidebar-foot">
          <Link to="/" className="side-link" id="side-site">View customer site</Link>
          <button id="side-reset" className="btn btn-sm btn-ghost" onClick={resetData}>↺ Reset demo data</button>
          <div className="row" style={{ padding: '10px 4px' }}>
            <span className="avatar">{user.name.split(' ').map((p) => p[0]).join('').slice(0, 2)}</span>
            <div style={{ minWidth: 0 }}>
              <div style={{ fontSize: 14, fontWeight: 600 }}>{user.name}</div>
              <div className="muted" style={{ fontSize: 12, overflow: 'hidden', textOverflow: 'ellipsis' }}>{user.email}</div>
            </div>
          </div>
          <button id="side-logout" className="btn btn-sm" onClick={() => { logout(); navigate('/login') }}>Log out</button>
        </div>
      </aside>
      <main className="dash-main">
        <Outlet />
      </main>
    </div>
  )
}
