# Quick Start Guide

## 🚀 Get Running in 5 Minutes

### Prerequisites
- PHP 8.2+
- Composer
- PostgreSQL
- Node.js 18+
- npm

### Step 1: Setup Backend (2 minutes)

```bash
cd backend

# Install dependencies
composer install

# Setup environment
cp .env.example .env

# Edit .env - Set your database credentials
# DB_DATABASE=lead_management
# DB_USERNAME=postgres
# DB_PASSWORD=your_password

# Generate key
php artisan key:generate

# Run migrations and create demo users
php artisan migrate --seed

# Start server
php artisan serve
```

Backend runs at: http://localhost:8000

### Step 2: Setup Frontend (2 minutes)

```bash
cd frontend

# Install dependencies
npm install

# Start dev server
npm run dev
```

Frontend runs at: http://localhost:5173

### Step 3: Login (1 minute)

Open http://localhost:5173

Login with:
- Email: admin@example.com
- Password: password

## ✅ You're Done!

### What You Can Do Now:

1. **View Dashboard** - See leads analytics
2. **Create Campaigns** - Click "Campaigns" → "+ Create Campaign"
3. **Add Users** - Go to "Users" → "+ Create User"
4. **Assign to Campaigns** - Click "Assign Campaigns" on any user
5. **Create Roles** - Go to "Roles & Permissions" → "+ Create Role"
6. **Generate API Key** - Go to "API Keys" → "+ Create API Key"
7. **Submit External Lead** - Use the API key to submit leads from external forms

### Test API

```bash
# Get an API key from dashboard first, then:

curl -X POST http://localhost:8000/api/public/leads \
  -H "Content-Type: application/json" \
  -H "X-API-Key: YOUR_API_KEY" \
  -d '{
    "name": "Test Lead",
    "email": "test@example.com",
    "phone": "+1234567890",
    "company": "Test Company"
  }'
```

## 🎯 Common Tasks

### Create a Campaign
1. Go to "Campaigns"
2. Click "+ Create Campaign"
3. Fill in details
4. Click "Create Campaign"

### Assign Users to Campaign
1. Go to "Campaigns"
2. Click ⋮ menu on a campaign
3. Click "Assign Users"
4. Check users or "Select All"
5. Click "Assign Users"

### Create Custom Role
1. Go to "Roles & Permissions"
2. Click "+ Create Role"
3. Enter role name
4. Select permissions
5. Click "Create Role"

### Assign Campaigns to User
1. Go to "Users"
2. Click "Assign Campaigns" on a user
3. Check campaigns or "Select All"
4. Click "Assign Campaigns"

## 📝 Demo Accounts

| Email | Password | Role | Can Do |
|-------|----------|------|---------|
| superadmin@example.com | password | Super Admin | Everything |
| admin@example.com | password | Admin | Most features |
| manager@example.com | password | Sales Manager | View/Edit leads |
| sales@example.com | password | Sales Rep | Only assigned leads |

## 🔧 Troubleshooting

**Can't connect to database?**
```bash
# Create database
createdb lead_management

# Or using psql
psql -U postgres
CREATE DATABASE lead_management;
```

**Port already in use?**
```bash
# Backend - use different port
php artisan serve --port=8001

# Frontend - edit vite.config.js
server: { port: 5174 }
```

**Permission errors?**
```bash
php artisan cache:clear
php artisan config:clear
```

## 📚 Next Steps

- Read README.md for full features
- Check API documentation
- Explore the codebase
- Customize for your needs

## 🆘 Need Help?

1. Check INSTALLATION.md for detailed setup
2. Review FULL_CODE_REFERENCE.md for code
3. See README.md for API docs

Happy coding! 🎉
