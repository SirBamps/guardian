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

## 🚀 Quick Setup (For our Examiner)

### Step 1: Installation
```bash
composer install
```

### Step 2: Configure Environment
```bash
cp .env.example .env
php artisan key:generate
```

### Step 3: Database Setup
Edit `.env` file with your database credentials, then run:
```bash
php artisan migrate:fresh --seed
```

### Step 4: Run the Application
```bash
php artisan serve
```

Access at: **http://localhost:8000**

---

## 🔐 Default Login Credentials

- **Email**: `admin@pharmacy.com`
- **Password**: `password123`

---

## 📱 Main Features

### 1. **Dashboard** 📊
Quick overview of total medicines, low stock, expiring items, and inventory value.

### 2. **Medicine Centre** 🏭
- Add, edit, view, and manage medicines
- Search and filter options
- Export inventory as CSV

### 3. **Expiry Status System** ⚠️
- **Critical** (Red): ≤ 7 days to expiry
- **Warning** (Orange): 8-30 days to expiry
- **Safe** (Green): > 30 days to expiry
- **Expired** (Red): Past expiry date

### 4. **Alerts Centre** 🔔
- Monitor expiring medicines
- Track low stock alerts
- Manage critical alerts

### 5. **Reports & Analytics** 📈
- Inventory reports
- Expiry reports
- Financial reports
- Activity reports
- Export as PDF/CSV/Excel

### 6. **Staff Management** 👥
- Add and manage staff
- Assign roles
- Track user activities

---

## 📖 Common Tasks

### Add a Medicine
1. Go to **Medicine Centre**
2. Click **"Add New Medicine"**
3. Fill in details and save

### Check Expiring Items
1. Go to **Alerts Centre**
2. View medicines by expiry status

### Export Inventory
1. Go to **Medicine Centre**
2. Click **"Export"** button

### Generate Report
1. Go to **Reports & Analytics Centre**
2. Select report type and generate

---

## 🔧 Configuration

Edit `.env` for basic settings:
```
APP_NAME=Guardian Health Pharmacy
APP_TIMEZONE=UTC
DB_CONNECTION=mysql
DB_DATABASE=guardian_pharmacy
```

---

## 🐛 Troubleshooting

| Issue | Solution |
|-------|----------|
| Database Connection Failed | Ensure MySQL is running and `.env` is correct |
| Login Fails | Use: `admin@pharmacy.com` / `password123` |
| 404 Error | Run `php artisan serve` and check URL |
| Expiry Dates Wrong | Check `APP_TIMEZONE` in `.env` |

---

## 💾 Backup & Export

### Backup Database
```bash
mysqldump -u root -p guardian_pharmacy > backup.sql
```

### Export Inventory
Use the "Export" button in Medicine Centre

---

## ✅ Setup Checklist

- [ ] `composer install`
- [ ] Copy `.env.example` → `.env`
- [ ] `php artisan key:generate`
- [ ] Configure database in `.env`
- [ ] `php artisan migrate:fresh --seed`
- [ ] `php artisan serve`
- [ ] Login with default credentials
- [ ] Start using the system!

---

## 📅 System Information

- **Version**: 1.0.0
- **Built with**: Laravel 9.x, Bootstrap 5, MySQL
- **Status**: Production Ready
- **Last Updated**: February 2026

---

**Guardian Health Pharmacy System** - Comprehensive Inventory Management Solution 🏥💊
