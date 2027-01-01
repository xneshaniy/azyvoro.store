# Deploying Azyvoro (azyvoro.store) on Hostinger Shared Hosting

## 1. Prepare MySQL Database in Hostinger hPanel
1. Open **Databases → Management** in Hostinger hPanel.
2. Create a new MySQL database, user, and strong password.
3. Note the database name, username, and password.

## 2. Upload Project Files
- Connect via **Git** (or upload ZIP via File Manager) into your domain directory (e.g., `domains/azyvoro.store/`).
- Point your domain's document root to `domains/azyvoro.store/public` (or symlink `public_html` to `public`).

## 3. Configure Environment (`.env`)
Copy `.env.production.example` to `.env` and fill in your MySQL credentials:
```env
APP_NAME="Azyvoro"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://azyvoro.store

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_hostinger_db
DB_USERNAME=your_hostinger_user
DB_PASSWORD=your_hostinger_password
```

## 4. Run Artisan Commands via SSH
```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --seed --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 5. Default Accounts (Change Immediately After Login)
- **Admin Panel**: `https://azyvoro.store/admin`
  - Email: `admin@azyvoro.store`
  - Password: `Admin@12345`
- **Demo Customer**:
  - Email: `customer@azyvoro.store`
  - Password: `Customer@12345`
