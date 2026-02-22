-- Migration: Add status column to flight_schedule table
-- Run this if you already have the database created

USE flight_booking;

-- Add status column if it doesn't exist
ALTER TABLE flight_schedule 
ADD COLUMN IF NOT EXISTS status ENUM('Scheduled', 'Delayed', 'Cancelled', 'Landed') DEFAULT 'Scheduled' 
AFTER seat_capacity;

-- Update existing records to have 'Scheduled' status
UPDATE flight_schedule SET status = 'Scheduled' WHERE status IS NULL;
