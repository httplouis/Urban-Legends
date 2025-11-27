# Paano i-Run ang UrbanLegendDB

## Quick Start (PowerShell)

### Option 1: Gamit ang Setup Script
```powershell
.\setup.ps1
```

### Option 2: Manual Steps

#### 1. Install Dependencies
```powershell
composer install
npm install
```

#### 2. Create .env File
Kung wala pa, create ng `.env` file:
```powershell
# Kung may .env.example:
Copy-Item .env.example .env

# O kaya create manually:
# Copy yung content sa baba at paste sa .env file
```

**Content ng .env:**
```env
APP_NAME="UrbanLegendDB"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=urbanlegenddb
DB_USERNAME=root
DB_PASSWORD=
```

#### 3. Generate Key
```powershell
php artisan key:generate
```

#### 4. Setup Database
**IMPORTANT:** Dapat naka-start ang XAMPP MySQL!

1. Open XAMPP Control Panel
2. Start MySQL
3. Open phpMyAdmin (http://localhost/phpmyadmin)
4. Create database: `urbanlegenddb`

#### 5. Run Migrations
```powershell
php artisan migrate --seed
```

#### 6. Create Storage Link
```powershell
php artisan storage:link
```

#### 7. Build Assets
```powershell
npm run build
```

#### 8. Start Server
```powershell
php artisan serve
```

#### 9. Open Browser
Visit: **http://localhost:8000**

---

## Default Login Credentials

**Admin:**
- Email: `admin@urbanlegenddb.com`
- Password: `password`

**User:**
- Email: `user@urbanlegenddb.com`
- Password: `password`

---

## Troubleshooting

### Error: "vendor/composer/autoload_real.php not found"
**Solution:** Run `composer install`

### Error: "Database connection failed"
**Solution:**
1. Check kung naka-start ang MySQL sa XAMPP
2. Verify database name sa `.env` file
3. Check kung existing na ang database sa phpMyAdmin

### Error: "Storage link failed"
**Solution:** OK lang yan kung existing na. Pwede mo i-skip.

### Images hindi nagdi-display
**Solution:** Run `php artisan storage:link`

---

## Complete Command Sequence

```powershell
# 1. Install dependencies
composer install
npm install

# 2. Setup environment
php artisan key:generate
php artisan storage:link

# 3. Setup database (make sure MySQL is running!)
php artisan migrate --seed

# 4. Build assets
npm run build

# 5. Start server
php artisan serve
```

---

## Development Mode

Para sa development (auto-reload):
```powershell
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server (optional, for hot reload)
npm run dev
```

---

## Notes

- Dapat naka-install ang Composer globally
- Dapat naka-install ang Node.js at npm
- Dapat running ang XAMPP MySQL
- Database name dapat: `urbanlegenddb`

