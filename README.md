# Cit-E Cycling

A dynamic, responsive web portal for the Cit-E Cycling national indoor cycling competition, built with PHP, MySQL, and Bootstrap 5.

## Features

- **Register Interest** - Users can sign up for future cycling events
- **Admin Login** - Secure session-based authentication for admin staff
- **Search** - Find participants by name or clubs by name with statistics
- **Edit Scores** - Update power output and distance for participants
- **Delete Participants** - Remove participants with confirmation step
- **Club Statistics** - View total and average distance/power per club
- **Responsive Design** - Works on desktop, tablet, and mobile devices

## Technologies Used

- PHP 7.4+
- MySQL / MariaDB
- Bootstrap 5.3.0
- Bootstrap Icons
- HTML5 / CSS3

## Setup Instructions

1. Start XAMPP (Apache + MySQL)
2. Create a database named `cycling` in phpMyAdmin
3. Import `cycling.sql` into the database
4. Place files in `C:\xampp\htdocs\cycling\`
5. Open `http://localhost/cycling/` in your browser

## Admin Credentials

- **Username:** admin
- **Password:** password123

## Database Structure

- `club` - Cycling clubs (id, name, location)
- `participant` - Participants (id, firstname, surname, email, power_output, distance, club_id)
- `interest` - Registration interest (id, firstname, surname, email, terms)
- `user` - Admin users (id, username, password)
