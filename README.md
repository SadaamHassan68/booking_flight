# Flight Booking System

![Daalo Airlines Preview](assets/images/preview.png)

A complete Flight Booking and Reservation Management System built with PHP and MySQL.

## 📊 Data Flow Diagram (DFD)

The diagram below shows how data flows between users, the admin, the system, and the payment gateway.

![Data Flow Diagram](assets/images/data_flow_diagram.svg)

### DFD Overview
| Actor | Sends to System | Receives from System |
|---|---|---|
| 👤 **User** | Login, Search, Book, Pay | Flight Results, Confirmation |
| 🛡️ **Admin** | Manage Flights, Users | Reports, Dashboard Stats |
| 💳 **Payment Gateway** | Payment Status | Payment Request |

## 📐 UML Diagrams

### Use Case Diagram
Shows interactions between Users, Admin, and the Payment Gateway.

![UML Use Case Diagram](assets/images/uml_use_case.svg)

### Class Diagram
Shows the structure of all system classes, their attributes, methods, and relationships.

![UML Class Diagram](assets/images/uml_class_diagram.svg)

## Features
- **User Side**: 
  - Browse available flights on homepage
  - Search flights by route and date
  - Book tickets with real-time availability
  - Manage bookings and view history
  - View ticket details
  
- **Admin Side**: 
  - Dashboard with statistics
  - Manage airports (add/delete)
  - Manage flight routes (add/delete)
  - **Manage flight schedules** (add specific dates/times for flights)
  - Update flight status (Scheduled, Delayed, Cancelled, Landed)
  - View all bookings
  - Manage users
  
- **Homepage**: 
  - **Dynamic "Available Flights" section** displays upcoming scheduled flights
  - Shows flight details: route, times, price, seats available
  - Direct booking links for each flight
  
- **Design**: Modern, responsive UI with glassmorphism effects and premium styling.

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

## How It Works - Admin Workflow

1. **Add Airports** (`admin/airports.php`)
   - Add departure and arrival airports with codes (e.g., JFK, DXB)

2. **Create Flight Routes** (`admin/flights.php`)
   - Define flight routes between airports
   - Set flight number, airline, and base price

3. **Schedule Flights** (`admin/schedules.php`)
   - Select a flight route
   - Add specific departure and arrival times
   - Set seat capacity
   - Flights automatically appear on the homepage!

4. **Manage Flight Status** (`admin/schedules.php`)
   - Update status: Scheduled, Delayed, Cancelled, or Landed
   - Only "Scheduled" flights appear on the homepage

## Database Migration (For Existing Installations)

If you already have the database set up and need to add the `status` column to the `flight_schedule` table:

```bash
# Option 1: Run the migration file in phpMyAdmin
# Import: migration_add_status.sql

# Option 2: Run via MySQL command line
mysql -u root -p flight_booking < migration_add_status.sql
```

## Technology Stack
- PHP (Native)
- MySQL
- HTML5 / CSS3 (Custom "Premium" Design)

