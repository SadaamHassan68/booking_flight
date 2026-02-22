# Testing the Available Flights Feature

## Step-by-Step Guide

### 1. Run the Database Migration (If you already have the database)
If you already have the `flight_booking` database set up, you need to add the `status` column:

**Option A: Using phpMyAdmin**
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Select `flight_booking` database
3. Click "Import" tab
4. Choose file: `migration_add_status.sql`
5. Click "Go"

**Option B: Using MySQL Command Line**
```bash
mysql -u root -p flight_booking < migration_add_status.sql
```

### 2. Login as Admin
1. Go to: `http://localhost/Booking%20flight/admin/schedules.php`
2. Login with:
   - Email: `admin@flight.com`
   - Password: `password`

### 3. Add Airports (if not already added)
1. Go to: `http://localhost/Booking%20flight/admin/airports.php`
2. Add at least 2 airports, for example:
   - **Airport 1**: JFK, New York, USA, Code: JFK
   - **Airport 2**: DXB, Dubai, UAE, Code: DXB

### 4. Create a Flight Route
1. Go to: `http://localhost/Booking%20flight/admin/flights.php`
2. Add a flight route:
   - Flight Number: AA100
   - Airline: American Airlines
   - Departure: JFK
   - Arrival: DXB
   - Price: 850.00

### 5. Schedule the Flight
1. Go to: `http://localhost/Booking%20flight/admin/schedules.php`
2. Add a schedule:
   - Select Route: AA100 (New York -> Dubai)
   - Departure Time: Choose a future date and time (e.g., tomorrow at 10:00 AM)
   - Arrival Time: Choose a time after departure (e.g., tomorrow at 8:00 PM)
   - Seat Capacity: 150
3. Click "Add Schedule"

### 6. View the Homepage
1. Go to: `http://localhost/Booking%20flight/`
2. Scroll down past the search section
3. You should now see the **"Available Flights"** section with your scheduled flight!

## What You Should See

The homepage will display:
- **Section Title**: "Available Flights"
- **Flight Cards** showing:
  - Airline badge (top right)
  - Flight number
  - Route (departure → arrival with airport codes)
  - Flight duration
  - Departure date and time
  - Arrival date and time
  - Available seats (green badge)
  - Price
  - "Book Now" button

## Troubleshooting

### "No Flights Scheduled Yet" message appears
- This means there are no upcoming scheduled flights in the database
- Make sure you added a flight schedule with a **future** departure time
- Check that the flight status is "Scheduled" (not Cancelled or Landed)

### Database error appears
- Run the migration script: `migration_add_status.sql`
- This adds the `status` column to the `flight_schedule` table

### Flights don't appear after adding schedules
- Make sure the departure time is in the **future**
- Check that the status is "Scheduled"
- Try refreshing the homepage (Ctrl + F5)

## Notes

- Only flights with status "Scheduled" and future departure times appear on the homepage
- The homepage shows a maximum of 6 upcoming flights
- Flights are ordered by departure time (earliest first)
- Each flight card has a direct "Book Now" link to the booking page
