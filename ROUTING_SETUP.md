# Guardian Pharmacy - Routing & Pages Setup ✅

## Architecture Overview

### Web Routes (User-Facing Pages)
All routes defined in `routes/web.php` using PageController

### API Routes (Data Backend)  
All API endpoints defined in `routes/api.php` for AJAX calls

---

## Route Structure

### 1️⃣ Public Routes (No Authentication Required)
```
GET  /          → Home/Index page
GET  /login     → Login page
```

### 2️⃣ Protected Routes (Authentication Required)
```
GET  /inventory  → Medicine CRUD interface
GET  /alerts     → Alert management center
GET  /user       → Staff user dashboard
GET  /user-inventory  → Staff inventory view
GET  /user-alerts  → Staff alerts view
```

### 3️⃣ Admin-Only Routes (Admin Role Required)
```
GET  /admin      → Admin dashboard with statistics
GET  /staff      → Staff user management
GET  /reports    → Reports & analytics
```

---

## User Flow Diagram

```
┌─────────────────────────────────────────────────────────┐
│                    User Visits Site                       │
│                   (http://localhost:8000)                 │
└─────────────────┬───────────────────────────────────────┘
                  │
                  ▼
        ┌─────────────────────┐
        │   Authenticated?    │
        └─────────┬───────────┘
                  │
          ┌───────┴───────┐
          │               │
        NO               YES
          │               │
          ▼               ▼
      /login        Is Admin Role?
                   /       \
                  YES      NO
                 /           \
                ▼             ▼
            /admin        /inventory
            /staff        /alerts
            /reports      /user-inventory
                         /user-alerts
```

---

## Blade Files & Their Controllers

| URL | Blade File | Controller Method | Description |
|-----|-----------|-------------------|-------------|
| / | index.blade.php | PageController@index | Home page |
| /login | login.blade.php | PageController@login | Login form |
| /admin | admin.blade.php | PageController@admin | Admin dashboard |
| /inventory | inventory.blade.php | PageController@inventory | Medicine CRUD |
| /alerts | alerts.blade.php | PageController@alerts | Alert center |
| /staff | staff.blade.php | PageController@staff | Staff management |
| /reports | reports.blade.php | PageController@reports | Reports page |
| /user | nuser.blade.php | PageController@nuser | Staff dashboard |
| /user-inventory | ninventory.blade.php | PageController@ninventory | Staff inventory |
| /user-alerts | nalerts.blade.php | PageController@nalerts | Staff alerts |

---

## JavaScript Architecture

### Each Blade file includes:
```html
<script src="js/api.js"></script>          <!-- API client library -->
<script src="js/{page-specific}.js"></script>  <!-- Page logic -->
```

### Examples:
- `admin.blade.php` → `admin.js`
- `inventory.blade.php` → `inventory.js`
- `alerts.blade.php` → `alerts.js`
- `login.blade.php` → `auth.js`

---

## API Integration

### Data Flow:
```
Blade Template (View)
        ↓
JavaScript (admin.js, inventory.js, etc.)
        ↓
API Client (api.js)
        ↓
Laravel Controllers (AuthController, MedicineController, etc.)
        ↓
Eloquent Models
        ↓
MySQL Database
```

### Example API Call Flow:
```javascript
// 1. User clicks "Add Medicine" in admin.blade.php
// 2. admin.js captures the form data
// 3. inventory.js calls api.createMedicine(data)
// 4. api.js sends POST /api/medicines
// 5. MedicineController validates & stores
// 6. Medicine model persists to MySQL
// 7. Response returns to JavaScript
// 8. UI updates with new medicine
```

---

## Middleware Stack

### Unauthenticated Routes:
```
/login  → No middleware
/       → No middleware
```

### Authenticated Routes:
```
/inventory  → middleware('auth:sanctum')
/alerts     → middleware('auth:sanctum')
/user       → middleware('auth:sanctum')
```

### Admin Routes:
```
/admin      → middleware('auth:sanctum', 'admin')
/staff      → middleware('auth:sanctum', 'admin')
/reports    → middleware('auth:sanctum', 'admin')
```

---

## Authentication Flow

### 1. User Submits Login Form
```javascript
// login.blade.php → auth.js
const result = await api.login(email, password);
```

### 2. API Authenticates
```php
// routes/api.php → AuthController@login
// Validates credentials
// Creates Sanctum token
// Returns token to client
```

### 3. Client Stores Token
```javascript
// auth.js
localStorage.setItem('auth_token', result.token);
```

### 4. Subsequent API Calls
```javascript
// api.js automatically includes token:
headers: { 'Authorization': 'Bearer ' + this.token }
```

### 5. Access Protected Routes
```php
// PageController receives authenticated user
// Returns appropriate Blade view
```

---

## Current Status: ✅ READY FOR TESTING

### What's Set Up:
- ✅ Web routes configured (routes/web.php)
- ✅ PageController created (PageController.php)
- ✅ Admin middleware registered (Kernel.php)
- ✅ All Blade files present in resources/views/
- ✅ JavaScript files updated with API calls
- ✅ API controllers and routes configured
- ✅ Database migrations completed

### Next Step:
**Manual Smoke Test** - Verify everything works in browser:
1. Visit http://localhost:8000/login
2. Login with admin@pharmacy.com / password123
3. Navigate through pages
4. Test add/edit/delete operations
5. Verify alerts display correctly

---

## Test Credentials

| Email | Password | Role |
|-------|----------|------|
| admin@pharmacy.com | password123 | Admin |
| staff@pharmacy.com | password123 | Staff |

---

## File Checklist

- [x] PageController (app/Http/Controllers/PageController.php)
- [x] Web Routes (routes/web.php)
- [x] API Routes (routes/api.php)
- [x] API Controllers (7 controllers in app/Http/Controllers/Api/)
- [x] Models (6 models in app/Models/)
- [x] Blade Templates (11 files in resources/views/)
- [x] JavaScript Files (api.js, auth.js, admin.js, inventory.js, alerts.js, etc.)
- [x] Database Migrations (6 tables)
- [x] Middleware (IsAdmin.php registered in Kernel.php)

