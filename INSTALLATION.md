# Installation Guide

## Prerequisites

- PHP 8.2 or higher
- Composer
- PostgreSQL 14 or higher
- Node.js 18 or higher
- npm or yarn

## Step-by-Step Installation

### 1. Backend Setup (Laravel)

```bash
cd backend

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Edit .env and configure database
# DB_CONNECTION=pgsql
# DB_HOST=localhost
# DB_PORT=5432
# DB_DATABASE=lead_management
# DB_USERNAME=postgres
# DB_PASSWORD=your_password

# Generate application key
php artisan key:generate

# Run migrations and seed database
php artisan migrate --seed

# Start Laravel server
php artisan serve
```

### 2. Frontend Setup (Vue.js)

```bash
cd frontend

# Install Node dependencies
npm install

# Start development server
npm run dev
```

### 3. Access the Application

- Frontend: http://localhost:5173
- Backend API: http://localhost:8000

### 4. Login

Use these credentials:

- **Super Admin:** superadmin@example.com / password
- **Admin:** admin@example.com / password  
- **Sales Manager:** manager@example.com / password
- **Sales Rep:** sales@example.com / password

## Troubleshooting

### Database Connection Error

Make sure PostgreSQL is running:
```bash
sudo service postgresql start
```

Create database:
```bash
createdb lead_management
```

### CORS Issues

Make sure `config/cors.php` allows your frontend URL.

### Permission Errors

Run:
```bash
php artisan cache:clear
php artisan config:clear
```

## Production Deployment

### Backend

```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Frontend

```bash
npm run build
```

Serve the `dist` folder with Nginx or Apache.

## API Testing

Generate an API key from the dashboard, then test:

```bash
curl -X POST http://localhost:8000/api/public/leads \
  -H "Content-Type: application/json" \
  -H "X-API-Key: your_api_key" \
  -d '{
    "name": "Test Lead",
    "email": "test@example.com",
    "phone": "+1234567890",
    "company": "Test Company"
  }'
```

## Need Help?

Check the main README.md for more information.
