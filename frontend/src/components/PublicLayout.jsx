import { Link, NavLink, Outlet, useNavigate } from 'react-router-dom'
import { useApp } from '../context/AppContext'

// Layout for the customer-facing site (top navigation + footer).
export default function PublicLayout() {
  const { user, logout } = useApp()
  const navigate = useNavigate()
  const dashboardPath = user?.role === 'admin' ? '/admin' : user?.role === 'employee' ? '/employee' : null

  return (
    <>
      <header className="topnav">
        <div className="container">
          <Link to="/" className="brand" id="brand-home"><span className="brand-mark">SH</span>SHCinema</Link>
          <nav aria-label="Main">
            <NavLink to="/" end className="navlink" id="nav-home">Home</NavLink>
            <NavLink to="/movies" className="navlink" id="nav-movies">Movies & Schedules</NavLink>
            {user?.role === 'customer' && <NavLink to="/my-reservations" className="navlink" id="nav-reservations">My Reservations</NavLink>}
          </nav>
          <div className="spacer" />
          {user ? (
            <div className="user-pill">
              {dashboardPath && <Link to={dashboardPath} className="btn btn-sm" id="nav-dashboard">Dashboard</Link>}
              <span className="avatar" title={user.email}>{user.name.split(' ').map((p) => p[0]).join('').slice(0, 2)}</span>
              <span className="muted">{user.name}</span>
              <button id="nav-logout" className="btn btn-sm btn-ghost" onClick={() => { logout(); navigate('/') }}>Log out</button>
            </div>
          ) : (
            <div className="row" style={{ gap: 8 }}>
              <Link to="/login" className="btn btn-ghost btn-sm" id="nav-login">Sign in</Link>
              <Link to="/register" className="btn btn-primary btn-sm" id="nav-register">Register</Link>
            </div>
          )}
        </div>
      </header>
      <main><Outlet /></main>
      <footer className="footer">
        <div className="container row">
          <span>© {new Date().getFullYear()} SHCinema — Movie Booking System</span>
          <span className="spacer" />
          <span>Static preview · data mirrors the Laravel seeder</span>
        </div>
      </footer>
    </>
  )
}
