import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom'
import { AppProvider } from './context/AppContext'
import PublicLayout from './components/PublicLayout'
import DashboardLayout from './components/DashboardLayout'
import Overview from './pages/dashboard/Overview'
import ResourcePage from './pages/dashboard/ResourcePage'
import Home from './pages/Home'
import MoviesPage from './pages/MoviesPage'
import ReservePage from './pages/ReservePage'
import MyReservationsPage from './pages/MyReservationsPage'
import LoginPage from './pages/LoginPage'
import RegisterPage from './pages/RegisterPage'

export default function App() {
  return (
    <AppProvider>
      <BrowserRouter>
        <Routes>
          {/* Public Customer Site Routes */}
          <Route element={<PublicLayout />}>
            <Route index element={<Home />} />
            <Route path="movies" element={<MoviesPage />} />
            <Route path="reserve/:showtimeId" element={<ReservePage />} />
            <Route path="my-reservations" element={<MyReservationsPage />} />
            <Route path="login" element={<LoginPage />} />
            <Route path="register" element={<RegisterPage />} />
          </Route>

          {/* Top Level: Admin Dashboard (All 7 tables + Users + Audit Logs) */}
          <Route path="admin" element={<DashboardLayout role="admin" />}>
            <Route index element={<Overview role="admin" />} />
            <Route path="movies" element={<ResourcePage table="movies" />} />
            <Route path="theaters" element={<ResourcePage table="theaters" />} />
            <Route path="showtimes" element={<ResourcePage table="showtimes" />} />
            <Route path="seats" element={<ResourcePage table="seats" />} />
            <Route path="bookings" element={<ResourcePage table="bookings" />} />
            <Route path="users" element={<ResourcePage table="users" />} />
            <Route path="logs" element={<ResourcePage table="logs" />} />
          </Route>

          {/* Mid Level: Employee Dashboard (All tables EXCEPT Users & Logs) */}
          <Route path="employee" element={<DashboardLayout role="employee" />}>
            <Route index element={<Overview role="employee" />} />
            <Route path="movies" element={<ResourcePage table="movies" />} />
            <Route path="theaters" element={<ResourcePage table="theaters" />} />
            <Route path="showtimes" element={<ResourcePage table="showtimes" />} />
            <Route path="seats" element={<ResourcePage table="seats" />} />
            <Route path="bookings" element={<ResourcePage table="bookings" />} />
          </Route>

          {/* Fallback */}
          <Route path="*" element={<Navigate to="/" replace />} />
        </Routes>
      </BrowserRouter>
    </AppProvider>
  )
}
