#  Online Flight Booking Management System

A comprehensive web-based flight booking system built with HTML, CSS, JavaScript, Bootstrap, PHP, and MySQL. This system allows passengers to search, book, and manage flights, while providing admins with tools to manage airlines, flights, users, and bookings.

##  System Architecture

The system follows a **Three-Tier Architecture**:

- **Presentation Layer (Frontend)**: HTML, CSS, JavaScript, Bootstrap
- **Application Layer (Backend)**: PHP (XAMPP Server)
- **Database Layer**: MySQL

##  Project Structure

```
Online-Flight-Booking-System/
│
├── frontend/
│   ├── index.html
│   ├── login.html
│   ├── register.html
│   ├── search_flight.html
│   ├── booking.html
│   ├── ticket.html
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── main.js
│
├── backend/
│   ├── config/
│   │   └── db.php
│   ├── login.php
│   ├── register.php
│   ├── search_flight.php
│   ├── book_flight.php
│   ├── payment.php
│   ├── ticket.php
│   └── admin/
│       ├── add_flight.php
│       ├── manage_users.php
│       ├── reports.php
│
├── database/
│   └── flight_booking.sql
│
├── docs/
│   └── Project_Report.md
│
├── TODO.md
└── README.md
```

##  Modules

### Admin Module
- Airline Management
- Flight Schedule Management
- User Management
- Booking Management
- Reports & Analytics

### Passenger Module
- Registration & Login
- Flight Search
- Ticket Booking
- Payment Processing
- Ticket Viewing & Download
- Notifications

##  Setup Instructions

### Prerequisites
- XAMPP (Apache, MySQL, PHP)
- Web browser

### Installation Steps
1. Clone or download this repository to your local machine.
2. Move the `Online-Flight-Booking-System` folder to `C:/xampp/htdocs/` (for Windows) or `/opt/lampp/htdocs/` (for Linux/Mac).
3. Start XAMPP and ensure Apache and MySQL are running.
4. Open phpMyAdmin (http://localhost/phpmyadmin) and create a new database named `flight_booking`.
5. Import the `database/flight_booking.sql` file into the database.
6. Open your browser and navigate to `http://localhost/Online-Flight-Booking-System/frontend/index.html`.

### Default Admin Credentials
- Username: admin
- Password: admin123

##  Database Schema

Main tables:
- `users` (id, name, email, password, role)
- `airlines` (id, name, code)
- `flights` (id, airline_id, flight_number, origin, destination, departure_time, arrival_time, price, seats_available)
- `bookings` (id, user_id, flight_id, booking_date, status)
- `payments` (id, booking_id, amount, payment_date, status)

##  Features

### For Passengers
- User registration and login
- Search flights by origin, destination, and date
- Book tickets with seat selection
- Secure payment processing
- View and download e-tickets
- Booking history and notifications

### For Admins
- Add, update, and delete flights
- Manage airlines
- View and manage user accounts
- Generate reports on bookings and revenue
- Manage booking statuses

##  Security Features
- Password hashing using bcrypt
- Session management
- Input validation and sanitization
- CSRF protection
- SQL injection prevention
