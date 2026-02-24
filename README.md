# Lead Management System

A complete lead management system with role-based permissions built with Laravel (Backend) and Vue.js (Frontend).

## Features

✅ Role & Permission Management (Admin creates custom roles)
✅ Lead Management (Create, View, Edit, Delete with permissions)
✅ Campaign Management (Assign users to campaigns)
✅ Public API for external lead submission
✅ Dashboard with analytics
✅ User assignment to leads/campaigns
✅ API Key generation for external integrations

## Tech Stack

**Backend:**
- Laravel 11
- PostgreSQL
- Spatie Laravel Permission
- Laravel Sanctum (API Authentication)

**Frontend:**
- Vue.js 3
- Tailwind CSS
- Vue Router
- Pinia (State Management)
- Axios

## Installation

### Backend Setup

1. Navigate to backend directory:
```bash
cd backend
```

2. Install dependencies:
```bash
composer install
```

3. Copy environment file:
```bash
cp .env.example .env
```

4. Configure database in `.env`:
```
DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=lead_management
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

5. Generate application key:
```bash
php artisan key:generate
```

6. Run migrations and seeders:
```bash
php artisan migrate --seed
```

7. Start the server:
```bash
php artisan serve
```

Backend will run on: `http://localhost:8000`

### Frontend Setup

1. Navigate to frontend directory:
```bash
cd frontend
```

2. Install dependencies:
```bash
npm install
```

3. Start development server:
```bash
npm run dev
```

Frontend will run on: `http://localhost:5173`

## Default Login Credentials

- **Super Admin:** superadmin@example.com / password
- **Admin:** admin@example.com / password
- **Sales Manager:** manager@example.com / password
- **Sales Rep:** sales@example.com / password

## API Documentation

### Authentication

**Login:**
```bash
POST /api/login
Content-Type: application/json

{
  "email": "admin@example.com",
  "password": "password"
}
```

### Public Lead Submission

**Submit Lead (No Auth Required):**
```bash
POST /api/public/leads
X-API-Key: your_api_key
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "phone": "+1234567890",
  "company": "Acme Corp",
  "notes": "Interested in product"
}
```

### Protected Endpoints (Requires Bearer Token)

**Get Leads:**
```bash
GET /api/leads
Authorization: Bearer {token}
```

**Create Campaign:**
```bash
POST /api/campaigns
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Summer Sale 2024",
  "description": "Summer campaign",
  "status": "active"
}
```

**Assign Users to Campaign:**
```bash
POST /api/campaigns/{id}/assign-users
Authorization: Bearer {token}
Content-Type: application/json

{
  "user_ids": [1, 2, 3]
}
```

**Create Role:**
```bash
POST /api/roles
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Marketing Manager",
  "permissions": ["view-leads", "create-leads", "view-campaigns"]
}
```

## Project Structure

```
lead-management-system/
├── backend/                 # Laravel Backend
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   └── Middleware/
│   │   └── Models/
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   └── routes/
│       └── api.php
│
├── frontend/                # Vue.js Frontend
│   ├── src/
│   │   ├── components/
│   │   │   ├── campaigns/
│   │   │   ├── leads/
│   │   │   ├── roles/
│   │   │   └── users/
│   │   ├── router/
│   │   ├── stores/
│   │   └── views/
│   └── package.json
│
└── README.md
```

## Permissions

Available permissions:
- `view-leads`, `create-leads`, `edit-leads`, `delete-leads`, `assign-leads`
- `view-campaigns`, `create-campaigns`, `edit-campaigns`, `delete-campaigns`, `assign-campaigns`
- `view-users`, `manage-users`
- `manage-roles`
- `manage-api-keys`
- `view-dashboard`

## External Lead Form Integration

Example HTML form that submits leads to your system:

```html
<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
</head>
<body>
    <form id="leadForm">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="tel" name="phone" placeholder="Phone">
        <input type="text" name="company" placeholder="Company">
        <textarea name="notes" placeholder="Message"></textarea>
        <button type="submit">Submit</button>
    </form>
    
    <script>
        document.getElementById('leadForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);
            
            const response = await fetch('http://localhost:8000/api/public/leads', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-API-Key': 'YOUR_API_KEY_HERE'
                },
                body: JSON.stringify(data)
            });
            
            if (response.ok) {
                alert('Thank you! We will contact you soon.');
                e.target.reset();
            }
        });
    </script>
</body>
</html>
```

## License

MIT

## Support

For issues and questions, please create an issue in the repository.
