## Warehouse Management System (WMS) - PHP + MySQL (XAMPP)

### Requirements
- XAMPP (Apache + MySQL)
- PHP 8.x (recommended)

### Setup (Database)
1. Start **Apache** and **MySQL** in XAMPP Control Panel.
2. Open phpMyAdmin: `http://localhost/phpmyadmin`
3. Create a database (example): `wms`
4. Import the SQL schema:
   - File: `database/schema.sql`
5. Import seed data (roles/users/default locations):
   - File: `database/seed.sql`

### Configure App
1. Edit `config/config.php` (mysqli style):
   - `$host`, `$user`, `$password`, `$database`
   - `app.base_path` should match your URL path under htdocs.
2. Ensure Apache DocumentRoot points to `xampp/htdocs` (default).
3. Open the app in your browser:
   - `http://localhost/warehouse%20management/public/`

### Default Users (after seeding)
Seed script is in `database/seed.sql`. Import it after schema.
- Admin: `admin@example.com` / `Admin@12345`
- Warehouse staff: `staff@example.com` / `Staff@12345`
- Shipper: `shipper@example.com` / `Shipper@12345`

### Modules (MVP)
- Auth + Role-based access (admin / staff / shipper)
- Products
- Locations
- Inventory transactions: IN / OUT / MOVE
- Barcode scan logs
- Inventory report

