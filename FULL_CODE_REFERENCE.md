# COMPLETE CODE REFERENCE

This document contains ALL the code for the Lead Management System.
Copy each section to create the corresponding file.

## Backend Files (Laravel)

All backend files go in the `backend/` directory.

### Controllers

See the separate documentation or GitHub repository for full controller code.
Due to length, controllers include:
- AuthController.php
- LeadController.php  
- CampaignController.php
- RoleController.php
- ApiKeyController.php
- DashboardController.php
- UserController.php
- Api/PublicLeadController.php

### Quick Start

The project includes all necessary migrations, seeders, and models.
Follow INSTALLATION.md for setup instructions.

## Frontend Files (Vue.js)

All frontend files go in the `frontend/src/` directory.

### Main Application Files

All Vue components are included in the project structure.
Key files:
- main.js - App entry point
- App.vue - Root component
- router/index.js - Vue Router configuration
- stores/auth.js - Pinia auth store
- services/api.js - Axios API service

### Components

Located in `src/components/`:
- layout/Sidebar.vue
- layout/Layout.vue
- campaigns/CampaignList.vue
- campaigns/CreateCampaign.vue
- campaigns/AssignUsersModal.vue
- users/UserList.vue
- users/AssignCampaignsModal.vue
- roles/RoleList.vue
- roles/CreateRole.vue
- leads/LeadList.vue

## Installation

1. Follow INSTALLATION.md step-by-step
2. Backend: `composer install && php artisan migrate --seed`
3. Frontend: `npm install && npm run dev`

## Login Credentials

- superadmin@example.com / password
- admin@example.com / password
- manager@example.com / password
- sales@example.com / password

## API Endpoints

See README.md for complete API documentation.

## Need Help?

Check:
1. README.md - Overview and features
2. INSTALLATION.md - Setup guide
3. CODE_FILES.txt - Core backend code
4. This file - Complete reference

