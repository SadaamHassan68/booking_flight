# Flight Booking System

![Daalo Airlines Preview](assets/images/preview.png)

A complete Flight Booking and Reservation Management System built with PHP and MySQL.

## Features
- **User Side**: Search flights, book tickets, manage bookings, view history.
- **Admin Side**: Dashboard stats, manage airports, flight routes, schedules, and view bookings.
- **Design**: Modern, responsive UI with glassmorphism effects.

## Setup Instructions

1. **Database**: 
   - The database `flight_booking` has been automatically created.
   - If needed, import `database.sql` into MySQL.

2. **Configuration**:
   - Database credentials are in `config/db.php`. Default is User: `root`, Pass: `` (Empty).

3. **Running the App**:
   - Visit `http://localhost/Booking%20flight/` in your browser.

## Login Credentials

### Admin Account
- **Email**: `admin@flight.com`
- **Password**: `password`

### User Account
- You can register a new account via the "Register" button.

## Directory Structure
- `admin/`: Admin panel files
- `user/`: User panel files
- `auth/`: Login/Register logic
- `config/`: Database connection
- `includes/`: Header/Footer templates
- `assets/`: CSS/JS resources

## Technology Stack
- PHP (Native)
- MySQL
- HTML5 / CSS3 (Custom "Premium" Design)
