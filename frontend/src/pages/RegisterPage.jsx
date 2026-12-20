import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { useApp } from '../context/AppContext'

export default function RegisterPage() {
  const { register } = useApp()
  const navigate = useNavigate()

  const [name, setName] = useState('')
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [confirmPassword, setConfirmPassword] = useState('')
  const [role, setRole] = useState('customer')
  const [error, setError] = useState('')

  const handleSubmit = (e) => {
    e.preventDefault()
    setError('')

    if (password !== confirmPassword) {
      setError('Passwords do not match.')
      return
    }

    if (password.length < 6) {
      setError('Password must be at least 6 characters.')
      return
    }

    const res = register(name, email, password, role)
    if (!res.success) {
      setError(res.error)
      return
    }

    if (res.user.role === 'admin') navigate('/admin')
    else if (res.user.role === 'employee') navigate('/employee')
    else navigate('/movies')
  }

  return (
    <div className="auth-wrap">
      <div className="card auth-card fade-in">
        {/* Left Side: Cinematic Art */}
        <div
          className="auth-art"
          style={{
            backgroundImage: 'url(/posters/dune2.jpg)',
          }}
        >
          <div className="caption">
            <span className="eyebrow" style={{ color: 'var(--accent-2)' }}>
              SHCinema Experience
            </span>
            <h2 style={{ marginTop: 8, color: '#fff' }}>
              Join SHCinema Today
            </h2>
            <p className="muted" style={{ marginTop: 10, fontSize: 14 }}>
              Create your account to unlock instant seat reservations, real-time schedule updates,
              and exclusive screening experiences.
            </p>
          </div>
        </div>

        {/* Right Side: Registration Form */}
        <div className="auth-form">
          <div>
            <h1 style={{ fontSize: 26, fontWeight: 700 }}>Create an Account</h1>
            <p className="muted" style={{ fontSize: 14, marginTop: 4 }}>
              Register as a customer to browse movies and reserve seats.
            </p>
          </div>

          {error && <div className="error-text">{error}</div>}

          <form onSubmit={handleSubmit} style={{ display: 'grid', gap: 14 }}>
            <div className="field">
              <label htmlFor="reg-name">Full Name</label>
              <input
                id="reg-name"
                className="input"
                type="text"
                required
                placeholder="e.g. Shane Cruz"
                value={name}
                onChange={(e) => setName(e.target.value)}
              />
            </div>

            <div className="field">
              <label htmlFor="reg-email">Email Address</label>
              <input
                id="reg-email"
                className="input"
                type="email"
                required
                placeholder="e.g. shane@shcinema.com"
                value={email}
                onChange={(e) => setEmail(e.target.value)}
              />
            </div>

            <div className="field">
              <label htmlFor="reg-role">Account Type</label>
              <select
                id="reg-role"
                className="input"
                value={role}
                onChange={(e) => setRole(e.target.value)}
              >
                <option value="customer">Customer (Browse & Book Seats)</option>
                <option value="employee">Employee (Manage Schedules & Reservations)</option>
              </select>
            </div>

            <div className="field">
              <label htmlFor="reg-password">Password</label>
              <input
                id="reg-password"
                className="input"
                type="password"
                required
                placeholder="At least 6 characters"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
              />
            </div>

            <div className="field">
              <label htmlFor="reg-confirm">Confirm Password</label>
              <input
                id="reg-confirm"
                className="input"
                type="password"
                required
                placeholder="Confirm password"
                value={confirmPassword}
                onChange={(e) => setConfirmPassword(e.target.value)}
              />
            </div>

            <button id="register-submit-btn" type="submit" className="btn btn-primary" style={{ marginTop: 4 }}>
              Create SHCinema Account
            </button>
          </form>

          <div style={{ textAlign: 'center', fontSize: 13, display: 'flex', flexDirection: 'column', gap: 6 }} className="muted">
            <div>
              Already have an account?{' '}
              <Link to="/login" style={{ color: 'var(--accent)', fontWeight: 600 }}>
                Sign In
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
