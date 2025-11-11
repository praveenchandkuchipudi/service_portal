# Job Portal with MySQL/PHP Backend

## Setup Instructions

### 1. Database Setup
1. Install XAMPP or WAMP server
2. Start Apache and MySQL services
3. Open phpMyAdmin (http://localhost/phpmyadmin)
4. Import the `database.sql` file to create the database and tables

### 2. Configuration
- Update `config.php` with your database credentials if different from defaults
- Default database: `job_portal`
- Default user: `root` with no password

### 3. File Structure
```
job portal/
├── index.html              # Login page
├── dashboard.html           # Main dashboard
├── bookings.html           # All workers listing
├── config.php              # Database configuration
├── login.php               # Login authentication
├── book_service.php        # Booking submission handler
├── get_workers.php         # Fetch workers by service
├── get_bookings.php        # Fetch all bookings (admin)
├── update_booking_status.php # Update booking status
├── admin.php               # Admin panel
├── booking.css             # Booking pages styling
├── database.sql            # Database schema and sample data
├── book-[service].html     # 14 individual booking pages
└── README.md               # This file
```

### 4. Booking Pages Created
1. book-ac-repair.html
2. book-appliance-repair.html
3. book-auto-mechanic.html
4. book-carpenter.html
5. book-electric-workers.html
6. book-tailoring.html
7. book-plumbing.html
8. book-chef.html
9. book-beauty-services.html
10. book-babysitting.html
11. book-welding.html
12. book-photographer.html
13. book-mehendi-artist.html
14. book-home-tutor.html

### 5. Features
- **User Authentication**: Login with email/password stored in database
- **Service Booking**: Select workers and book services with form validation
- **Real-time Data**: All bookings stored in MySQL database
- **Admin Panel**: View all bookings, update status, search functionality
- **Responsive Design**: Works on desktop and mobile devices
- **Status Management**: Pending → Confirmed → Completed workflow

### 6. Default Login Credentials
- Email: `2`
- Password: `123`

### 7. Admin Panel
- Access: `admin.php`
- View all bookings with statistics
- Update booking status (pending/confirmed/completed/cancelled)
- Search bookings by customer name, service, or phone

### 8. Database Tables
- **users**: User authentication
- **services**: Available services
- **workers**: Service providers
- **bookings**: Customer bookings with status tracking

### 9. Usage
1. Start XAMPP/WAMP
2. Place files in htdocs folder
3. Import database.sql
4. Access http://localhost/job-portal/
5. Login and start booking services!

### 10. Customization
- Add more workers in the database
- Modify service prices and descriptions
- Customize booking form fields
- Add email notifications
- Implement payment integration