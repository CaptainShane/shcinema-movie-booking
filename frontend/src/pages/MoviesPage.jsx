import { useMemo, useState } from 'react'
import { Link } from 'react-router-dom'
import { useApp } from '../context/AppContext'
import { Poster, fmtDate, fmtDuration, fmtMoney, fmtTime } from '../components/ui'

export default function MoviesPage() {
  const { data } = useApp()
  const [query, setQuery] = useState('')
  const [selectedGenre, setSelectedGenre] = useState('all')

  const genres = useMemo(() => {
    const list = new Set(data.movies.map((m) => m.genre))
    return ['all', ...Array.from(list)]
  }, [data.movies])

  const filteredMovies = useMemo(() => {
    const q = query.trim().toLowerCase()
    return data.movies.filter((m) => {
      const matchGenre = selectedGenre === 'all' || m.genre === selectedGenre
      const matchQuery =
        !q ||
        m.title.toLowerCase().includes(q) ||
        m.genre.toLowerCase().includes(q) ||
        (m.description && m.description.toLowerCase().includes(q))
      return matchGenre && matchQuery
    })
  }, [data.movies, query, selectedGenre])

  return (
    <div className="container" style={{ padding: '48px 0 80px' }}>
      <div className="section-head" style={{ marginBottom: 32 }}>
        <div>
          <span className="eyebrow">Browse Cinema Catalogue</span>
          <h1 className="page-title">Movies & Schedules</h1>
          <p className="muted" style={{ marginTop: 6, fontSize: 16 }}>
            Browse current movies and select showtimes to reserve your seats in real-time.
          </p>
        </div>
      </div>

      {/* Filter and Search Bar */}
      <div
        className="card card-pad fade-in"
        style={{
          display: 'flex',
          flexWrap: 'wrap',
          gap: 16,
          alignItems: 'center',
          marginBottom: 40,
        }}
      >
        <div style={{ flex: '1 1 260px' }}>
          <input
            id="movies-search-input"
            className="input"
            type="search"
            placeholder="Search movie title, genre, keyword..."
            value={query}
            onChange={(e) => setQuery(e.target.value)}
          />
        </div>
        <div className="row" style={{ gap: 8, flexWrap: 'wrap' }}>
          {genres.map((g) => (
            <button
              key={g}
              id={`genre-filter-${g.replace(/\s+/g, '-').toLowerCase()}`}
              className={`chip ${selectedGenre === g ? 'active' : ''}`}
              onClick={() => setSelectedGenre(g)}
              style={{ textTransform: 'capitalize' }}
            >
              {g}
            </button>
          ))}
        </div>
      </div>

      {/* Movie List with Showtimes */}
      <div style={{ display: 'grid', gap: 40 }}>
        {filteredMovies.map((movie) => {
          const movieShowtimes = data.showtimes.filter((s) => s.movie_id === movie.movie_id)
          // Group showtimes by show_date
          const groupedByDate = movieShowtimes.reduce((acc, st) => {
            acc[st.show_date] = acc[st.show_date] || []
            acc[st.show_date].push(st)
            return acc
          }, {})

          return (
            <div
              key={movie.movie_id}
              id={`movie-${movie.movie_id}`}
              className="card card-pad fade-in"
              style={{ overflow: 'hidden' }}
            >
              <div
                style={{
                  display: 'grid',
                  gridTemplateColumns: 'minmax(180px, 220px) 1fr',
                  gap: 32,
                  alignItems: 'start',
                }}
              >
                <Poster movie={movie} />

                <div>
                  <div className="row" style={{ justifyContent: 'space-between', alignItems: 'flex-start' }}>
                    <div>
                      <h2 style={{ fontSize: 26, fontWeight: 700 }}>{movie.title}</h2>
                      <div className="row muted" style={{ marginTop: 6, fontSize: 14, gap: 14 }}>
                        <span>⏱ {fmtDuration(movie.duration)}</span>
                        <span>•</span>
                        <span>🎭 {movie.genre}</span>
                        <span>•</span>
                        <span>📅 Released {movie.release_date}</span>
                      </div>
                    </div>
                  </div>

                  <p style={{ marginTop: 16, color: 'var(--muted)', lineHeight: 1.6, fontSize: 15 }}>
                    {movie.description}
                  </p>

                  <div style={{ marginTop: 28 }}>
                    <h3 style={{ fontSize: 17, fontWeight: 600, marginBottom: 16, display: 'flex', alignItems: 'center', gap: 8 }}>
                      <span>🕒 Available Schedules</span>
                      <span className="muted" style={{ fontSize: 13, fontWeight: 400 }}>
                        ({movieShowtimes.length} {movieShowtimes.length === 1 ? 'showtime' : 'showtimes'})
                      </span>
                    </h3>

                    {movieShowtimes.length === 0 ? (
                      <p className="muted" style={{ fontSize: 14 }}>
                        No showtimes currently scheduled for this title. Check back soon!
                      </p>
                    ) : (
                      <div style={{ display: 'grid', gap: 20 }}>
                        {Object.entries(groupedByDate).map(([date, stList]) => (
                          <div key={date} className="date-group" style={{ marginTop: 0 }}>
                            <h4 style={{ fontSize: 14, color: 'var(--accent-2)', textTransform: 'uppercase', letterSpacing: '0.08em', marginBottom: 10 }}>
                              {fmtDate(date)}
                            </h4>
                            <div className="row" style={{ flexWrap: 'wrap', gap: 12 }}>
                              {stList.map((st) => {
                                const theater = data.theaters.find((t) => t.theater_id === st.theater_id)
                                return (
                                  <Link
                                    key={st.showtime_id}
                                    to={`/reserve/${st.showtime_id}`}
                                    id={`schedule-showtime-${st.showtime_id}`}
                                    className="time-btn"
                                  >
                                    <strong>{fmtTime(st.show_time)}</strong>
                                    <small>{theater?.theater_name}</small>
                                    <div className="row" style={{ width: '100%', justifyContent: 'space-between', marginTop: 4, fontSize: 12 }}>
                                      <span style={{ color: 'var(--ok)' }}>{st.available_seats} seats</span>
                                      <span style={{ fontWeight: 600 }}>{fmtMoney(st.price)}</span>
                                    </div>
                                  </Link>
                                )
                              })}
                            </div>
                          </div>
                        ))}
                      </div>
                    )}
                  </div>
                </div>
              </div>
            </div>
          )
        })}

        {filteredMovies.length === 0 && (
          <div className="card card-pad empty-state">
            <div className="big mono" style={{ fontSize: 24, letterSpacing: '0.1em' }}>SH</div>
            <h3>No movies found</h3>
            <p className="muted" style={{ marginTop: 6 }}>
              No titles match your search criteria. Try a different genre or keyword.
            </p>
            <button
              className="btn btn-sm"
              style={{ marginTop: 16 }}
              onClick={() => {
                setQuery('')
                setSelectedGenre('all')
              }}
            >
              Reset filters
            </button>
          </div>
        )}
      </div>
    </div>
  )
}
