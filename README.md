# Alamat

Laravel web application para sa pag-explore at pag-submit ng urban legends na may interactive map.

## 📋 Prerequisites (Kailangan)

Bago mo i-run ang project, siguraduhin na mayroon ka ng:

- **PHP 8.2 o mas mataas** - [Download PHP](https://www.php.net/downloads.php)
- **Composer** - [Download Composer](https://getcomposer.org/download/)
- **Node.js 18+ at npm** - [Download Node.js](https://nodejs.org/)
- **Git** (optional, para sa version control)

## 🚀 Setup Instructions (Paano i-setup)

### Step 1: I-clone o i-download ang project

Kung naka-Git ka:
```bash
git clone <repository-url>
cd Finals
```

O kung naka-download mo lang, i-extract at pumunta sa project folder.

### Step 2: I-install ang dependencies

**PHP Dependencies (Composer):**
```bash
composer install
```

**JavaScript Dependencies (npm):**
```bash
npm install
```

### Step 3: I-configure ang environment file

Gumawa ng `.env` file mula sa `.env.example` (kung meron) o gumawa ng bago:

**Para sa SQLite (Recommended - mas madali):**
```env
APP_NAME="Alamat"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

**Para sa MySQL (Kung gusto mo MySQL):**
```env
APP_NAME="Alamat"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=urbanlegenddb
DB_USERNAME=root
DB_PASSWORD=
```

**Important:** 
- Para sa SQLite: Siguraduhin na mayroon `database/database.sqlite` file. Kung wala, gumawa:
  ```bash
  touch database/database.sqlite
  # O sa Windows PowerShell:
  New-Item database/database.sqlite -ItemType File
  ```
- Para sa MySQL: Gumawa ng database na `urbanlegenddb` sa phpMyAdmin o MySQL.

### Step 4: Generate ang application key

```bash
php artisan key:generate
```

### Step 5: I-run ang migrations at seeders

Ito ang magse-setup ng database tables at maglalagay ng sample data:

```bash
php artisan migrate --seed
```

### Step 6: I-link ang storage (para sa images)

```bash
php artisan storage:link
```

### Step 7: I-build ang frontend assets

```bash
npm run build
```

## ▶️ Paano i-run ang Project

### Option 1: Gamit ang Laravel's built-in server (Recommended)

```bash
php artisan serve
```

Pagkatapos, buksan ang browser at pumunta sa: `http://localhost:8000`

### Option 2: Gamit ang PHP's built-in server (Para sa Windows)

Pwede mo rin gamitin ang `START_SERVER.bat` file:
- I-double click ang `START_SERVER.bat` file
- O i-run sa terminal:
  ```bash
  php -S localhost:8000 -t public
  ```

### Option 3: Development mode (para sa live reload)

Kung gusto mo ng live reload habang nagde-develop:

**Terminal 1:**
```bash
php artisan serve
```

**Terminal 2:**
```bash
npm run dev
```

## 👤 Default Accounts

Pagkatapos ng migration at seeding, pwede mo gamitin ang mga account na ito:

- **Admin Account:**
  - Email: `admin@urbanlegenddb.com`
  - Password: `password`

- **User Account:**
  - Email: `user@urbanlegenddb.com`
  - Password: `password`

## 📁 Project Structure

```
Finals/
├── app/                    # Application logic
│   ├── Http/Controllers/   # Controllers
│   └── Models/             # Eloquent models
├── database/
│   ├── migrations/         # Database migrations
│   ├── seeders/            # Database seeders
│   └── database.sqlite     # SQLite database file
├── public/                 # Public assets
│   └── images/             # Image files
├── resources/
│   ├── views/              # Blade templates
│   ├── css/                # CSS files
│   └── js/                 # JavaScript files
├── routes/                 # Route definitions
└── storage/                # Storage for uploads
```

## 🛠️ Useful Commands

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Run migrations only (walang seed)
php artisan migrate

# Run seeders only
php artisan db:seed

# Create new migration
php artisan make:migration create_table_name

# Create new controller
php artisan make:controller ControllerName
```

## ⚠️ Troubleshooting

### Problem: "SQLSTATE[HY000] [14] unable to open database file"
**Solution:** Siguraduhin na mayroon `database/database.sqlite` file at may write permissions.

### Problem: "Class 'PDO' not found"
**Solution:** I-enable ang PDO extension sa `php.ini`:
```ini
extension=pdo_sqlite
extension=pdo_mysql
```

### Problem: "npm: command not found"
**Solution:** I-install ang Node.js at npm mula sa [nodejs.org](https://nodejs.org/)

### Problem: "Composer: command not found"
**Solution:** I-install ang Composer mula sa [getcomposer.org](https://getcomposer.org/)

### Problem: Images hindi nagdi-display
**Solution:** I-run ang `php artisan storage:link` para ma-link ang storage folder.

## 📝 Notes

- Ang project ay gumagamit ng **SQLite** by default (mas madali, walang kailangan ng separate database server)
- Kung gusto mo ng MySQL, i-change lang ang `DB_CONNECTION` sa `.env` file
- Ang images ay naka-store sa `public/images/` folder
- Para sa production, i-set ang `APP_DEBUG=false` at `APP_ENV=production` sa `.env`

## 📄 License

MIT License

---

**Happy Coding! 🎉**

*************
.env to 

APP_NAME="Alamat"
APP_ENV=local
APP_KEY=base64:jtKzVMdhiX/W9ME3x/4bbO+a1ndM4JzkrMSBQEMoFMY=
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=urbanlegenddb
DB_USERNAME=root
DB_PASSWORD=

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US

APP_MAINTENANCE_DRIVER=file
# APP_MAINTENANCE_STORE=database

# PHP_CLI_SERVER_WORKERS=4

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug


SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=public
QUEUE_CONNECTION=database

CACHE_STORE=database
# CACHE_PREFIX=

MEMCACHED_HOST=127.0.0.1

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=log
MAIL_SCHEME=null
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

VITE_APP_NAME="${APP_NAME}"
