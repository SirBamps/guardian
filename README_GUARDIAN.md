# Guardian Health Pharmacy - Inventory Management System

## 📋 Overview

Guardian Health Pharmacy is a comprehensive inventory management system designed for pharmaceutical stores. The system manages medicine stock, tracks expiry dates, generates alerts for critical items, and provides detailed reports and analytics.

---

## ✨ Key Features

- **Medicine Inventory Management**: Add, view, edit, and manage medicines
- **Expiry Date Tracking**: Real-time expiry alerts with color-coded status
- **Stock Management**: Track quantities and low stock alerts
- **Alerts System**: Automated alerts for expiring and low stock medicines
- **Reports & Analytics**: Generate comprehensive reports on inventory, sales, and financial data
- **Staff Management**: Manage pharmacy staff roles and permissions
- **User Activity Logging**: Track all system activities for audit purposes
- **Multi-user Support**: Admin and Staff roles with different permissions

---

## 🖥️ System Requirements

- **PHP**: 8.0 or higher
- **Composer**: Latest version
- **Node.js** (optional, for CSS/JS compilation)
- **Database**: MySQL 5.7+ or SQLite
- **Web Server**: Apache, Nginx, or built-in PHP server

---

## 🚀 Installation & Setup Guide

### Step 1: Clone or Copy the Project
Copy the Guardian Health Pharmacy project to your desired location on your computer.

### Step 2: Install Dependencies

Open a terminal/command prompt in the project directory and run:

```bash
composer install
```

This will install all PHP dependencies required for the application.

### Step 3: Configure Environment

Copy the `.env.example` file to `.env`:

```bash
cp .env.example .env
```

Or on Windows:
```bash
copy .env.example .env
```

### Step 4: Generate Application Key

```bash
php artisan key:generate
```

### Step 5: Configure Database

Edit the `.env` file and update the database configuration:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=guardian_pharmacy
DB_USERNAME=root
DB_PASSWORD=
```

**For SQLite** (simpler for testing):
```
DB_CONNECTION=sqlite
```

### Step 6: Create Database

Create a new database named `guardian_pharmacy`:

**MySQL**:
```bash
mysql -u root -p -e "CREATE DATABASE guardian_pharmacy;"
```

**Or manually** using phpMyAdmin or MySQL Workbench.

### Step 7: Run Migrations & Seed Data

This is the crucial step that creates all tables and the default admin account:

```bash
php artisan migrate:fresh --seed
```

This command will:
- Create all database tables
- Automatically create the **default admin account**
- Create sample staff users

---

## 🔐 Default Login Credentials

After running the migrations, use these credentials to login:

### Admin Account
- **Email**: `admin@pharmacy.com`
- **Password**: `password123`
- **Role**: Administrator

### Staff Account (Optional)
- **Email**: `john@pharmacy.com`
- **Password**: `password123`
- **Role**: Staff

---

## ▶️ Running the Application

Start the development server:

```bash
php artisan serve
```

The application will be available at: **http://localhost:8000**

---

## 👥 User Roles & Permissions

### 1. **Admin**
- Full system access
- Add, edit, and manage medicines
- View all inventory and analytics
- Manage staff accounts
- View activity logs
- Generate and export reports
- Resolve medicine issues

### 2. **Staff/Pharmacist**
- View inventory
- View expiry alerts
- View basic reports
- Cannot delete or resolve items
- Limited report generation

---

## 📱 System Features Guide

### 1. **Dashboard**
- Quick overview of system statistics
- Total medicines count
- Low stock alerts
- Expiring soon count
- Total inventory value

### 2. **Medicine Centre (Inventory)**

#### Viewing Medicines
- Click on "Medicine Centre" in the sidebar
- View all medicines in table format
- See columns: Name, Batch Number, Manufacturer, Quantity, Expiry Date, Storage, Status, Price

#### Adding New Medicine
1. Click "Add New Medicine" button
2. Fill in the form:
   - **Medicine Name**: Name of the medicine
   - **Type**: Classification (e.g., Tablet, Syrup, Injection)
   - **Batch Number**: Manufacturer batch number
   - **Quantity**: Number of units in stock
   - **Unit Price**: Price per unit in UGX
   - **Expiry Date**: Date medicine expires
   - **Manufacturer**: Medicine manufacturer name
   - **Store Number**: Storage location code
   - **Shelf Number**: Shelf location code
3. Click "Save"

#### Editing Medicine
1. Click the edit icon (✏️) on the medicine row
2. Update the details
3. Click "Save Changes"

#### Viewing Medicine Details
- Click the view icon (👁️) to see full details

#### Resolving Issues
- Click the resolve button (✓) to mark items as resolved/removed from inventory

#### Exporting Data
- Click "Export" to download inventory as CSV/spreadsheet

---

### 3. **Expiry Status System** ⚠️

The system uses a color-coded status system for medicine expiry:

| Status | Days to Expiry | Color | Action |
|--------|---------------|-------|--------|
| **Critical** | ≤ 7 days | 🔴 Red | Urgent - Dispose or use immediately |
| **Warning** | 8-30 days | 🟠 Orange | Monitor - Plan for disposal |
| **Safe** | > 30 days | 🟢 Green | No action needed |
| **Expired** | Past expiry date | 🔴 Red | Must dispose immediately |

---

### 4. **Alerts Centre**

#### Types of Alerts
- **Expiry Alerts**: Medicines nearing expiration
- **Low Stock Alerts**: Medicines below safe quantity
- **Critical Alerts**: Medicines requiring immediate attention

#### Managing Alerts
- View all active alerts
- Filter by alert type
- Dismiss or resolve alerts
- View alert history

---

### 5. **Reports & Analytics Centre**

Generate detailed reports including:
- **Inventory Report**: Complete stock status
- **Expiry Report**: Medicines by expiry timeline
- **Financial Report**: Total inventory value, cost breakdown
- **Activity Report**: System usage and staff activities
- **Quick Reports**: Pre-built common reports

#### Exporting Reports
- Export as PDF
- Export as CSV
- Export as Excel

---

### 6. **Staff Management**

#### Admin Functions
- View all staff members
- Add new staff
- Edit staff details
- Deactivate staff accounts
- Assign roles

---

## 📊 Filters & Search

### Quick Filters
- **Search Bar**: Search medicines by name, batch number, or other details
- **Expiring within Week**: Filter medicines expiring in 7 days
- **Expiring within Month**: Filter medicines expiring in 30 days
- **Safe Stock**: Filter medicines with safe quantities

### Sort Options
- Sort by Name
- Sort by Batch Number
- Sort by Quantity
- Sort by Expiry Date
- Sort by Status

---

## 🎯 Common Tasks

### Task 1: Add a New Medicine

1. Go to **Medicine Centre**
2. Click **"Add New Medicine"**
3. Fill in all required fields:
   - Name: "Paracetamol 500mg"
   - Type: "Tablet"
   - Batch: "BATCH-001"
   - Quantity: "100"
   - Price: "500"
   - Expiry: Select date
   - Manufacturer: "Pharma Inc"
   - Store/Shelf: "STORE-01/SHELF-A1"
4. Click **"Save Medicine"**

### Task 2: Check Expiring Medicines

1. Go to **Alerts Centre**
2. View alert list
3. Filter by **"Expiring Soon"**
4. Review medicines expiring within 7 and 30 days

### Task 3: Export Inventory

1. Go to **Medicine Centre**
2. Click **"Export"** button
3. Download CSV file
4. Open in Excel or spreadsheet application

### Task 4: Generate a Report

1. Go to **Reports & Analytics Centre**
2. Select report type:
   - Financial Report
   - Inventory Report
   - Expiry Report
   - Quick Reports
3. Click **"Generate Report"**
4. View or export as needed

### Task 5: Resolve/Remove Medicine from Inventory

1. Find the medicine in **Medicine Centre**
2. Click the **resolve icon** (✓)
3. Fill in reason for disposal:
   - Reason: (e.g., "Expired")
   - Notes: (Any additional information)
4. Submit resolution

---

## 🔍 Understanding the Dashboard Statistics

- **Total Medicines**: Total number of medicine entries in system
- **Low Stock**: Medicines with quantity below threshold (< 50 units)
- **Expiring Soon**: Medicines expiring within 30 days
- **Total Stock Value**: Sum of (quantity × unit price) for all medicines

---

## 📲 Navigation Guide

### Sidebar Menu (Left)
```
📊 My Dashboard       → Main dashboard with stats
🏭 Medicine Centre    → Inventory management
🔔 Alerts Centre      → View and manage alerts
📈 Reports Centre     → Generate and view reports
👥 Manage Staff       → Staff administration (Admin only)
```

---

## ⚙️ Settings & Configuration

### To Change Default Values

Edit the `.env` file to customize:

```bash
# Application Name
APP_NAME=Guardian Health Pharmacy

# Timezone
APP_TIMEZONE=UTC

# Locale
APP_LOCALE=en
```

---

## 🐛 Troubleshooting

### Issue: "Database Connection Failed"

**Solution**:
1. Ensure MySQL/Database is running
2. Check `.env` file database credentials
3. Verify database exists: `guardian_pharmacy`
4. Run: `php artisan migrate:fresh --seed` again

### Issue: "404 Not Found"

**Solution**:
1. Ensure server is running: `php artisan serve`
2. Check URL: Should be `http://localhost:8000`
3. Clear application cache: `php artisan cache:clear`

### Issue: "Login Fails"

**Solution**:
1. Use correct credentials: `admin@pharmacy.com` / `password123`
2. Check if migrations were successful: `php artisan migrate:status`
3. Run seeders again: `php artisan db:seed --class=CreateAdminUserSeeder`

### Issue: "Expiry Dates Showing Incorrectly"

**Solution**:
1. Check system timezone in `.env`: `APP_TIMEZONE`
2. Clear cache: `php artisan cache:clear`

---

## 💾 Backup & Data Export

### Backup Database

```bash
mysqldump -u root -p guardian_pharmacy > backup.sql
```

### Export Inventory

1. Go to **Medicine Centre**
2. Click **"Export"**
3. Save CSV file

### Restore Database

```bash
mysql -u root -p guardian_pharmacy < backup.sql
```

---

## 🔐 Security Notes

⚠️ **Important for Examination**:

1. **Change Default Password** after examination setup:
   - Login as admin
   - Go to My Profile
   - Change password

2. **Database**: Store database backups safely

3. **Access**: Keep login credentials secure

---

## 📞 Support & Help

For issues or questions:
1. Check the Troubleshooting section above
2. Review error messages in application
3. Check system logs in `storage/logs/`

---

## 📝 System Architecture

**Technology Stack**:
- Backend: Laravel 9.x (PHP Framework)
- Frontend: Bootstrap 5, HTML5, CSS3, JavaScript
- Database: MySQL/SQLite
- ORM: Eloquent
- Authentication: Laravel Sanctum

**Database Tables**:
- users
- medicines
- alerts
- disposal_logs
- activities
- settings

---

## ✅ Quick Start Checklist

- [ ] Install Composer dependencies: `composer install`
- [ ] Copy `.env.example` to `.env`
- [ ] Generate application key: `php artisan key:generate`
- [ ] Configure database in `.env`
- [ ] Create database: `guardian_pharmacy`
- [ ] Run migrations & seed: `php artisan migrate:fresh --seed`
- [ ] Start server: `php artisan serve`
- [ ] Login with: `admin@pharmacy.com` / `password123`
- [ ] Start using the system!

---

## 📅 Version

**Version**: 1.0.0  
**Last Updated**: February 2026  
**Build**: Production Ready

---

**Thank you for using Guardian Health Pharmacy! 🏥💊**
