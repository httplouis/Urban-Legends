# UrbanLegendDB Setup Instructions

## Quick Setup Guide

### Step 1: Database Setup
1. Start XAMPP
2. Start MySQL service
3. Open phpMyAdmin (http://localhost/phpmyadmin)
4. Create database: `urbanlegenddb`

### Step 2: Environment Configuration
1. Create `.env` file in project root (copy from `.env.example` if exists)
2. Set these values:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=urbanlegenddb
DB_USERNAME=root
DB_PASSWORD=

APP_NAME="UrbanLegendDB"
```

### Step 3: Install Dependencies
```bash
composer install
npm install
```

### Step 4: Generate Key and Setup
```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

### Step 5: Build Assets
```bash
npm run build
```

### Step 6: Run Server
```bash
php artisan serve
```

Visit: http://localhost:8000

## Default Login Credentials

**Admin:**
- Email: admin@urbanlegenddb.com
- Password: password

**User:**
- Email: user@urbanlegenddb.com
- Password: password

## Features to Test

1. **User Registration/Login**
   - Register new account
   - Login with credentials

2. **Submit Legend**
   - Click "Submit Legend"
   - Fill form with location on map
   - Upload image (optional)
   - Submit (will be pending)

3. **Admin Dashboard**
   - Login as admin
   - Go to Admin Dashboard
   - Approve/reject pending legends
   - Manage categories

4. **Browse Legends**
   - View map with all approved legends
   - Click markers to see details
   - Use search and filters
   - View legend details page

5. **CRUD Operations**
   - Create: Submit new legend
   - Read: View legends list and details
   - Update: Edit own legends or all (admin)
   - Delete: Remove legends (admin or owner)

## Troubleshooting

**Images not showing:**
- Run: `php artisan storage:link`
- Check `storage/app/public/legends/` exists

**Database errors:**
- Ensure MySQL is running in XAMPP
- Check database name matches in `.env`
- Run: `php artisan migrate:fresh --seed`

**Map not loading:**
- Check internet connection (uses OpenStreetMap)
- Check browser console for errors

## Project Structure

```
app/
  Http/Controllers/     - All controllers
  Models/                - Eloquent models
database/
  migrations/            - Database migrations
  seeders/              - Seed data
resources/
  views/                - Blade templates
    layouts/            - Layout files
    legends/            - Legend views
    admin/              - Admin views
    auth/               - Auth views
routes/
  web.php               - All routes
public/
  storage/              - Symlinked to storage/app/public
```

## Presentation Tips

1. **Demo Flow:**
   - Show home page
   - Register new user
   - Submit a legend
   - Login as admin
   - Approve the legend
   - Show map with legend
   - Demonstrate search/filter
   - Show admin dashboard statistics

2. **Highlight Features:**
   - Interactive map with Leaflet.js
   - Full CRUD operations
   - Admin moderation system
   - Image uploads
   - Search and filtering
   - Responsive design

3. **Technical Points:**
   - MVC architecture
   - Eloquent ORM
   - Blade templating
   - Middleware for admin routes
   - File storage system
   - Database relationships

