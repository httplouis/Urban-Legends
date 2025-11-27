# UrbanLegendDB - Geolocated Folklore Map

A Laravel web application that allows users to submit and explore local myths, haunted places, and urban legends pinned on an interactive map.

## Features

- Interactive map with Leaflet.js showing all approved legends
- Full CRUD operations for legends
- User authentication and registration
- Admin moderation dashboard
- Category management
- Image uploads for legends
- Search and filter functionality
- View counter for each legend
- Related legends suggestions
- Responsive design with Tailwind CSS

## Requirements

- PHP 8.2 or higher
- Composer
- MySQL (XAMPP)
- Node.js and npm

## Installation

1. Clone the repository or extract the project files

2. Install PHP dependencies:
```bash
composer install
```

3. Install Node dependencies:
```bash
npm install
```

4. Copy `.env.example` to `.env` (if it exists) or create a new `.env` file:
```bash
cp .env.example .env
```

5. Generate application key:
```bash
php artisan key:generate
```

6. Configure your `.env` file with database settings:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=urbanlegenddb
DB_USERNAME=root
DB_PASSWORD=

APP_NAME="UrbanLegendDB"
```

7. Create the database in phpMyAdmin:
   - Open XAMPP and start MySQL
   - Go to phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `urbanlegenddb`

8. Run migrations and seeders:
```bash
php artisan migrate --seed
```

9. Create storage link for images:
```bash
php artisan storage:link
```

10. Build assets:
```bash
npm run build
```

11. Start the development server:
```bash
php artisan serve
```

12. Visit http://localhost:8000 in your browser

## Default Admin Account

- Email: `admin@urbanlegenddb.com`
- Password: `password`

## Default User Account

- Email: `user@urbanlegenddb.com`
- Password: `password`

## Project Structure

- `app/Http/Controllers/` - All controllers
- `app/Models/` - Eloquent models
- `database/migrations/` - Database migrations
- `database/seeders/` - Database seeders
- `resources/views/` - Blade templates
- `routes/web.php` - Web routes
- `public/storage/` - Public storage for images (symlinked)

## Technologies Used

- Laravel 12
- MySQL
- Tailwind CSS 4.0
- Leaflet.js
- Vite

## Features Breakdown

### For Users
- Browse legends on interactive map
- Search and filter legends
- Submit new legends (pending approval)
- View legend details with map location
- Edit/delete own submissions

### For Admins
- Approve/reject legend submissions
- Manage all legends
- Create/edit/delete categories
- View dashboard with statistics
- View analytics and popular legends

## CRUD Operations

### Legends
- **Create**: Submit new legend with location, image, and details
- **Read**: View all legends on map and list, view individual legend details
- **Update**: Edit legend information (admin or owner)
- **Delete**: Remove legend (admin or owner)

### Categories
- **Create**: Admin can create new categories
- **Read**: View all categories
- **Update**: Admin can edit categories
- **Delete**: Admin can delete categories (if no legends exist)

## Notes

- All user-submitted legends start with "pending" status
- Only admins can approve/reject submissions
- Images are stored in `storage/app/public/legends/`
- Map uses OpenStreetMap tiles
- Responsive design works on mobile, tablet, and desktop

## Troubleshooting

If images don't display:
- Run `php artisan storage:link` to create the symbolic link
- Check that `storage/app/public/legends/` directory exists and is writable

If database connection fails:
- Ensure XAMPP MySQL is running
- Check database credentials in `.env`
- Verify database `urbanlegenddb` exists

## License

This project is created for educational purposes.
