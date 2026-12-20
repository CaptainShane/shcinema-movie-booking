import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { useApp } from '../context/AppContext'
import { Poster, fmtDate, fmtDuration, fmtMoney, fmtTime } from '../components/ui'

export default function Home() {
  const { data, user, login } = useApp()
  const navigate = useNavigate()
  const [featuredIdx, setFeaturedIdx] = useState(0)

  const featured = data.movies[featuredIdx] || data.movies[0]
  const upcomingShowtimes = data.showtimes.slice(0, 4)

  const quickLoginAs = (role) => {
    const account = data.users.find((u) => u.role === role)
    if (account) {
      login(account.email, 'password123')
      if (role === 'admin') navigate('/admin')
      else if (role === 'employee') navigate('/employee')
      else navigate('/my-reservations')
    }
  }

  return (
    <div className="home-page">
      {/* Hero Showcase Carousel */}
      {featured && (
        <section className="hero">
          <div
            className="hero-bg"
            style={{
              backgroundImage: featured.poster ? `url(${featured.poster})` : 'none',
            }}
          />
          <div className="container hero-content fade-in" key={featured.movie_id}>
            <div className="eyebrow">
              <span>●</span> In Theaters Now · Dolby Atmos & IMAX
            </div>
            <h1>
              <span className="gradient-text">{featured.title}</span>
            </h1>
            <p>{featured.description}</p>
            <div className="meta">
              <span>Duration: {fmtDuration(featured.duration)}</span>
              <span>Genre: {featured.genre}</span>
              <span>Release: {featured.release_date}</span>
            </div>
            <div className="row" style={{ gap: 14 }}>
              <Link
                to="/movies"
                className="btn btn-primary btn-lg"
                id="hero-book-btn"
              >
                Book Tickets
              </Link>
              <Link
                to="/movies"
                className="btn btn-lg btn-ghost"
                id="hero-schedules-btn"
              >
                View Schedules
              </Link>
            </div>
            <div className="hero-dots">
              {data.movies.map((m, idx) => (
                <button
                  key={m.movie_id}
                  id={`hero-dot-${idx}`}
                  className={idx === featuredIdx ? 'active' : ''}
                  onClick={() => setFeaturedIdx(idx)}
                  aria-label={`Featured movie ${m.title}`}
                />
              ))}
            </div>
          </div>
        </section>
      )}

      <div className="container">
        {/* Role Quick Switch Demo Panel */}
        <section className="section" style={{ paddingTop: 32 }}>
          <div className="card card-pad fade-in" style={{ borderLeft: '4px solid var(--accent)' }}>
            <div className="row" style={{ flexWrap: 'wrap', gap: 16 }}>
              <div>
                <span className="eyebrow" style={{ color: 'var(--accent)' }}>Live System Demo</span>
                <h3 style={{ fontSize: 20, marginTop: 4 }}>Role-Based Access Control (RBAC)</h3>
                <p className="muted" style={{ fontSize: 14, maxWidth: 540, marginTop: 4 }}>
                  Switch between roles instantly to experience the 3 distinct permission tiers required by the specification:
                </p>
              </div>
              <span className="spacer" />
              <div className="row" style={{ gap: 10, flexWrap: 'wrap' }}>
                <button
                  id="quick-role-admin"
                  className={`btn btn-sm ${user?.role === 'admin' ? 'btn-primary' : ''}`}
                  onClick={() => quickLoginAs('admin')}
                >
                  Admin Dashboard
                </button>
                <button
                  id="quick-role-employee"
                  className={`btn btn-sm ${user?.role === 'employee' ? 'btn-primary' : ''}`}
                  onClick={() => quickLoginAs('employee')}
                >
                  Employee Panel
                </button>
                <button
                  id="quick-role-customer"
                  className={`btn btn-sm ${user?.role === 'customer' ? 'btn-primary' : ''}`}
                  onClick={() => quickLoginAs('customer')}
                >
                  Customer Mode
                </button>
              </div>
            </div>
          </div>
        </section>

        {/* Now Showing Section */}
        <section className="section">
          <div className="section-head">
            <div>
              <span className="eyebrow">Movie Catalog</span>
              <h2>Now Showing</h2>
            </div>
            <Link to="/movies" className="btn btn-ghost" id="view-all-movies">
              Explore All Movies & Schedules →
            </Link>
          </div>
          <div className="movie-grid">
            {data.movies.map((movie) => (
              <div key={movie.movie_id} className="movie-card">
                <Link to={`/movies#movie-${movie.movie_id}`}>
                  <Poster movie={movie}>
                    <div className="poster-cta">
                      <span className="btn btn-primary btn-sm" style={{ width: '100%' }}>
                        Reserve Seats
                      </span>
                    </div>
                  </Poster>
                </Link>
                <h3>{movie.title}</h3>
                <div className="sub row" style={{ justifyContent: 'space-between' }}>
                  <span>{movie.genre}</span>
                  <span className="mono">{fmtDuration(movie.duration)}</span>
                </div>
              </div>
            ))}
          </div>
        </section>

        {/* Featured Showtimes Section */}
        <section className="section" style={{ paddingBottom: 60 }}>
          <div className="section-head">
            <div>
              <span className="eyebrow">Schedules</span>
              <h2>Today & Tomorrow's Showtimes</h2>
            </div>
            <Link to="/movies" className="btn btn-ghost">
              All Showtimes →
            </Link>
          </div>
          <div className="showtime-strip">
            {upcomingShowtimes.map((st) => {
              const movie = data.movies.find((m) => m.movie_id === st.movie_id)
              const theater = data.theaters.find((t) => t.theater_id === st.theater_id)
              return (
                <div key={st.showtime_id} className="showtime-card">
                  {movie?.poster && (
                    <img src={movie.poster} alt={movie.title} className="thumb" />
                  )}
                  <div style={{ flex: 1, minWidth: 0 }}>
                    <strong>{movie?.title}</strong>
                    <div className="muted" style={{ fontSize: 13, margin: '4px 0' }}>
                      {theater?.theater_name}
                    </div>
                    <div className="row" style={{ fontSize: 13, gap: 8 }}>
                      <span className="mono">{fmtTime(st.show_time)}</span>
                      <span>·</span>
                      <span className="muted">{fmtDate(st.show_date)}</span>
                    </div>
                    <div className="row" style={{ marginTop: 10, justifyContent: 'space-between' }}>
                      <span style={{ fontWeight: 600, color: 'var(--accent-2)' }}>
                        {fmtMoney(st.price)}
                      </span>
                      <Link
                        to={`/reserve/${st.showtime_id}`}
                        id={`book-showtime-${st.showtime_id}`}
                        className="btn btn-primary btn-sm"
                      >
                        Select Seats
                      </Link>
                    </div>
                  </div>
                </div>
              )
            })}
          </div>
        </section>
      </div>
    </div>
  )
}
