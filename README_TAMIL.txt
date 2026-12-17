CINEMA PLUS - Movie Ticket Booking Website
===========================================

TECHNOLOGY: PHP 8+, MySQL, HTML, CSS, JavaScript (XAMPP)

START:
1. Install XAMPP. Open XAMPP Control Panel.
2. Start Apache and MySQL.
3. Copy the CINEMA_PLUS folder into C:\\xampp\\htdocs\\
4. Open phpMyAdmin: http://localhost/phpmyadmin
5. Create/import database:
   - Click Import
   - Choose database.sql from this folder
   - Click Import
6. Open: http://localhost/CINEMA_PLUS/

DEFAULT ADMIN:
Email: admin@cinemaplus.com
Password: Admin@123

IMPORTANT:
- Change the admin password after first login.
- This is a college-project starter/MVP. Payment is simulated; it does not charge real money.
- For real deployment, configure HTTPS, secure secrets, email/SMS provider, and payment gateway.
- Database settings are in config.php. Default XAMPP settings: user root, blank password.

FEATURES:
- Tamil + English interface toggle
- User registration/login/logout
- Movie catalogue and details
- Shows and seat selection
- Group booking (up to 30 seats)
- Transaction-safe seat reservation to prevent double booking
- Booking history and ticket confirmation
- Admin dashboard: add/edit movies and shows, view bookings

If Apache/MySQL does not start, do not randomly change files. Send a screenshot of XAMPP Control Panel.
