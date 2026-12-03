# Lost & Found Management System (Laravel + MySQL)

A new Laravel 12 project starter matching the supplied red-and-white design.

## Requirements
- PHP 8.2 or newer
- Composer
- MySQL (XAMPP is fine)
- Node.js is not required for this starter because the CSS is included.

## 1. Install dependencies
```bash
composer install
```

## 2. Configure environment
```bash
cp .env.example .env
php artisan key:generate
```
Edit `.env` and set your MySQL database name, username, and password. Example:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_lostandfound
DB_USERNAME=root
DB_PASSWORD=
```
Create the database first in phpMyAdmin or MySQL:
```sql
CREATE DATABASE db_lostandfound;
```

## 3. Create database tables and starter records
```bash
php artisan migrate --seed
```

## 4. Storage for uploaded photos
Run once:
```bash
php artisan storage:link
```
If Laravel says `The [public/storage] link already exists.`, the link is already present; do not run it again. Check with:
```bash
ls -la public/storage
```

## 5. Start the application
```bash
php artisan serve
```
Open http://127.0.0.1:8000

## Admin login
- Email: `admin@example.com`
- Password: `Admin@12345`

Change this password after first login. Public registration always creates a regular user; only the seeded admin account has the admin role.

## Workflow
1. A regular user registers and submits a lost/found report.
2. New reports are saved as `pending`.
3. Admin opens `/admin/dashboard` and changes the report to `approved`.
4. Approved reports appear on the public browse page.
5. A signed-in user can submit a claim for a found item.
6. Admin can approve/reject claims. Approving a claim marks the item as returned.

## Notes
This is a starter implementation. It includes authentication, roles, item reports, photo uploads, browse/search, claims, profile editing, and basic admin management. Email notifications, password reset, production hardening, and advanced analytics can be added next.
# lost-found-v2
# lost-found-v2
