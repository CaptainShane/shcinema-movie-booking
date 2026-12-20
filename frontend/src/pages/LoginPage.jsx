import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { useApp } from '../context/AppContext'

export default function LoginPage() {
  const { login } = useApp()
  const navigate = useNavigate()

  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [error, setError] = useState('')

  const demoAccounts = [
    {
      role: 'admin',
      name: 'Shane Cruz (Admin)',
      email: 'admin@shcinema.com',
      badge: 'Top Level',
      desc: 'Full CRUD on all tables, users & audit logs',
      initials: 'AD',
      target: '/admin',
    },
    {
      role: 'employee',
      name: 'Theater Staff',
      email: 'employee@shcinema.com',
      badge: 'Mid Level',
      desc: 'Manage movies, schedules & approve bookings',
      initials: 'EM',
      target: '/employee',
    },
    {
      role: 'customer',
      name: 'John Moviegoer',
      email: 'customer@shcinema.com',
      badge: 'Customer',
      desc: 'Browse schedules, reserve seats & view status',
      initials: 'CU',
      target: '/my-reservations',
    },
  ]

  const handleDemoLogin = (account) => {
    setError('')
    const user = login(account.email, 'password123')
    if (user) {
      navigate(account.target)
    }
  }

  const handleSubmit = (e) => {
    e.preventDefault()
    setError('')
    const user = login(email, password)
    if (!user) {
      setError('Invalid email or password. You can use password123 with any demo email.')
      return
    }
    if (user.role === 'admin') navigate('/admin')
    else if (user.role === 'employee') navigate('/employee')
    else navigate('/my-reservations')
  }

  return (
    <div className="auth-wrap">
      <div className="card auth-card fade-in">
        {/* Left Side: Cinematic Art */}
        <div
          className="auth-art"
          style={{
            backgroundImage: 'url(/posters/interstellar.jpg)',
          }}
        >
          <div className="caption">
            <span className="eyebrow" style={{ color: 'var(--accent-2)' }}>
              SHCinema Platform
            </span>
            <h2 style={{ marginTop: 8, color: '#fff' }}>
              Relational Movie Booking with 3-Tier RBAC
            </h2>
            <p className="muted" style={{ marginTop: 10, fontSize: 14 }}>
              Demonstrating Administrator, Employee, and Customer roles with automated database constraints,
              auditing, and reservation state machine workflows.
            </p>
          </div>
        </div>

        {/* Right Side: Auth Form & Demo Accounts */}
        <div className="auth-form">
          <div>
            <h1 style={{ fontSize: 26, fontWeight: 700 }}>Welcome Back</h1>
            <p className="muted" style={{ fontSize: 14, marginTop: 4 }}>
              Select a 1-click demo role or sign in with your credentials.
            </p>
          </div>

          {/* Quick 1-Click Demo Accounts */}
          <div className="demo-accounts">
            {demoAccounts.map((acc) => (
              <button
                key={acc.role}
                id={`demo-login-${acc.role}`}
                type="button"
                className="demo-btn"
                onClick={() => handleDemoLogin(acc)}
              >
                <div className="avatar" style={{ width: 34, height: 34, fontSize: 12, fontWeight: 700 }}>
                  {acc.initials}
                </div>
                <div style={{ flex: 1, minWidth: 0 }}>
                  <div className="row" style={{ justifyContent: 'space-between', gap: 6 }}>
                    <strong>{acc.name}</strong>
                    <span className="badge badge-info" style={{ fontSize: 11 }}>
                      {acc.badge}
                    </span>
                  </div>
                  <small>{acc.desc}</small>
                  <span className="mono" style={{ fontSize: 11, color: 'var(--accent-2)' }}>
                    {acc.email}
                  </span>
                </div>
              </button>
            ))}
          </div>

          <div className="divider">or sign in manually</div>

          {error && <div className="error-text">{error}</div>}

          <form onSubmit={handleSubmit} style={{ display: 'grid', gap: 14 }}>
            <div className="field">
              <label htmlFor="login-email">Email Address</label>
              <input
                id="login-email"
                className="input"
                type="email"
                required
                placeholder="e.g. admin@moviebooking.com"
                value={email}
                onChange={(e) => setEmail(e.target.value)}
              />
            </div>

            <div className="field">
              <label htmlFor="login-password">Password</label>
              <input
                id="login-password"
                className="input"
                type="password"
                required
                placeholder="Default: password123"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
              />
            </div>

            <button id="login-submit-btn" type="submit" className="btn btn-primary" style={{ marginTop: 4 }}>
              Sign In to SHCinema
            </button>
          </form>

          <div style={{ textAlign: 'center', fontSize: 13, display: 'flex', flexDirection: 'column', gap: 6 }} className="muted">
            <div>
              Don't have an account?{' '}
              <Link to="/register" style={{ color: 'var(--accent)', fontWeight: 600 }}>
                Register here
              </Link>
            </div>
            <div>
              <Link to="/" style={{ color: 'var(--muted)' }}>
                ← Return to Cinema Home
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}
