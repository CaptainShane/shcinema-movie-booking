const express = require('express')
const http = require('http')
const { Server } = require('socket.io')
const cors = require('cors')
require('dotenv').config()

const app = express()
const server = http.createServer(app)

const PORT = process.env.PORT || 5000

app.use(cors())
app.use(express.json())

// Health check endpoint
app.get('/health', (req, res) => {
  res.json({
    status: 'ok',
    service: 'movie-booking-node-api',
    timestamp: new Date().toISOString(),
  })
})

app.get('/api/status', (req, res) => {
  res.json({
    status: 'healthy',
    uptime: process.uptime(),
    redis: process.env.REDIS_URL ? 'configured' : 'disabled',
    database: process.env.DATABASE_URL ? 'configured' : 'disabled',
  })
})

// Setup Socket.IO for real-time seat locks and reservation updates
const io = new Server(server, {
  cors: {
    origin: '*',
    methods: ['GET', 'POST'],
  },
})

io.on('connection', (socket) => {
  console.log(`[Socket.io] Client connected: ${socket.id}`)

  // Join a showtime room for real-time seat updates
  socket.on('join_showtime', (showtimeId) => {
    socket.join(`showtime_${showtimeId}`)
    console.log(`[Socket.io] ${socket.id} joined showtime_${showtimeId}`)
  })

  // Leave showtime room
  socket.on('leave_showtime', (showtimeId) => {
    socket.leave(`showtime_${showtimeId}`)
  })

  // Broadcast seat selection lock
  socket.on('seat_selected', (data) => {
    // data: { showtimeId, seatId, userId }
    socket.to(`showtime_${data.showtimeId}`).emit('seat_locked', data)
  })

  // Broadcast reservation status changed (e.g. approved / rejected)
  socket.on('reservation_updated', (data) => {
    io.emit('reservation_changed', data)
  })

  socket.on('disconnect', () => {
    console.log(`[Socket.io] Client disconnected: ${socket.id}`)
  })
})

// Webhook endpoint called by Laravel or microservices
app.post('/api/events/reservation-updated', (req, res) => {
  const { bookingId, status, showtimeId, seatIds } = req.body
  io.emit('reservation_changed', { bookingId, status, showtimeId, seatIds })
  res.json({ success: true, message: 'Broadcast emitted' })
})

server.listen(PORT, () => {
  console.log(`SHCinema Node.js Real-time Service running on port ${PORT}`)
})
