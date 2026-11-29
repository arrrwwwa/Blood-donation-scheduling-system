#  Blood Donation Scheduling System

A web application that streamlines blood donation coordination across
government hospitals and private blood banks. It replaces manual
scheduling with an automated system for donor registration, appointment
booking, donation-gap tracking, and certificate issuance.

## Features

**Public**
- Browse available blood bank centers (name, city, address, contact, type)

**Donor**
- Register and log in
- View donation types and blood bank locations
- Book a donation appointment and receive a unique reservation number
- Booking is blocked until the minimum gap for that donation type has passed
- Receive a digital certificate after completing the required sessions

**Admin**
- Manage cities, blood bank centers, and donation types
- Create login credentials for centers
- Search centers by city to edit or delete them
- View all registered donors

**Blood Bank Center**
- Look up donors by reservation number and confirm completed sessions
- View today's scheduled donors
- Upload completion certificates to donor profiles

## Tech Stack

- PHP (OOP, MVC architecture)
- MySQL with PDO prepared statements
- Singleton pattern for the database connection
- Password hashing with `password_hash()` / `password_verify()`
- Role-based authentication and authorization

## Project Structure

app/
  controllers/
  models/
  views/
  core/        # Database (Singleton), Router, Auth
public/
  index.php
  uploads/certificates/
docs/          # SRS, UML diagrams, database schema


## Documentation

The `docs/` folder contains the SRS (functional and non-functional
requirements), use case, class, activity, sequence, and state diagrams,
and the database schema.

## Getting Started

1. Clone the repository
2. Import `database/schema.sql` into MySQL
3. Configure the database credentials in `app/core/Database.php`
4. Serve the `public/` directory with Apache/Nginx or `php -S localhost:8000 -t public`

