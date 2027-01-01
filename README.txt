BUS TICKET RESERVATION SYSTEM - Group 20

Group members
1. Hassan Mukhtar Hassan - C1231003
2. Abdullahi Jimacale - ------------

Project information
This MVC-style PHP application manages buses, routes, schedules, passenger
bookings, payments, and reports. It uses PHP with PDO, MySQL/MariaDB,
Bootstrap 5, and Chart.js. No PHP framework is required.

Run with XAMPP
1. Place this folder at C:\xampp\htdocs\bus_ticket.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open phpMyAdmin, choose Import, and import database/bus_ticket.sql.
   The export creates and selects the bus_ticket_mvc database.
4. If your local MySQL credentials differ from the XAMPP defaults, update
   config/database.php.
5. Open http://localhost/bus_ticket/ in your browser.

Bootstrap 5 and Chart.js are loaded from CDNs, so an internet connection is
needed for those assets.

Local demo accounts (password: 123456)
Admin:     admin@bus.com
Staff:     staff@bus.com
Passenger: hodan@bus.com

These are development-only demo credentials. Change or remove them before
making the application publicly accessible.
