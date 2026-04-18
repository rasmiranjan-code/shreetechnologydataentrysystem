# Shree Technology — Data Entry Management System
## Installation Guide

---

### Requirements
- PHP 7.4+
- MySQL 5.7+ / MariaDB 10.3+
- Apache / Nginx with mod_rewrite
- XAMPP / WAMP / LAMP (local dev)

---

### Step 1 — Copy Files
Place the `shree_app/` folder inside your web root:
- XAMPP: `C:/xampp/htdocs/shree_app/`
- Linux: `/var/www/html/shree_app/`

---

### Step 2 — Create Database
1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Create a new database named `shree_app`
3. Import `config/setup.sql`

---

### Step 3 — Configure DB Connection
Edit `config/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'shree_app');
define('DB_USER', 'root');       // your MySQL username
define('DB_PASS', '');           // your MySQL password
define('BASE_URL', 'http://localhost/shree_app');
```

---

### Step 4 — Open in Browser
```
http://localhost/shree_app/
```

---

### Default Login Credentials

| Role     | Email                     | Password   |
|----------|---------------------------|------------|
| Admin    | admin@shreetech.com       | password   |
| Employee | rasmi@shreetech.com       | password   |
| Employee | amit@shreetech.com        | password   |
| Client   | client1@acme.com          | password   |
| Client   | client2@buildright.com    | password   |

> **Note:** The seed data uses the default bcrypt hash for "password".  
> Change all passwords after first login via the Users panel.

---

### File Structure
```
shree_app/
├── index.php               ← Root redirect
├── login.php               ← Unified login page
├── logout.php              ← Session destroyer
│
├── config/
│   ├── db.php              ← Database connection + helpers
│   ├── layout.php          ← Shared topbar, sidebar, footer
│   └── setup.sql           ← Full database schema + seed data
│
├── assets/
│   ├── css/style.css       ← Main stylesheet (purple-pink theme)
│   └── js/main.js          ← Frontend JS helpers
│
├── admin/
│   ├── dashboard.php       ← Admin analytics dashboard
│   ├── users.php           ← Create/manage users
│   ├── clients.php         ← Manage client organisations
│   ├── applications.php    ← View/filter all applications
│   ├── view_application.php← Approve / reject with PDF viewer
│   └── import.php          ← Bulk CSV import of App IDs
│
├── employee/
│   ├── dashboard.php       ← Performance dashboard
│   ├── application.php     ← Create Order (App ID search + PDF + form)
│   └── my_applications.php ← All orders by this employee
│
└── client/
    ├── dashboard.php       ← Client home (approved apps)
    ├── my_data.php         ← All applications list
    └── view_application.php← View single approved app + data
```

---

### Key Features
- ✅ Role-based access: Admin / Employee / Client
- ✅ Admin creates all users (no public signup)
- ✅ Application ID-based workflow
- ✅ Google Drive PDF viewer embedded
- ✅ Dynamic form fields per client
- ✅ Save as Draft / Submit / Reject
- ✅ Admin Approve / Reject with reason
- ✅ Client sees ONLY their own approved applications
- ✅ Full audit log per application
- ✅ Employee performance tracking
- ✅ Bulk CSV import of application IDs
- ✅ SQL injection prevention (PDO prepared statements)
- ✅ Password hashing (bcrypt)
- ✅ Session-based authentication

---

### Adding Google Drive PDF Links
1. Upload PDF to Google Drive
2. Right-click → **Share** → Anyone with the link → Copy link
3. Paste into Import page or CSV
4. System auto-converts `/view` → `/preview` for embedding

### CSV Import Format
```
APP-2024-001,https://drive.google.com/file/d/FILEID/view
APP-2024-002,https://drive.google.com/file/d/FILEID/view
```

---

### Security Notes
- All DB queries use PDO prepared statements
- Passwords hashed with `password_hash()` (bcrypt)
- Session checked on every protected page
- Client data isolation enforced at query level
- Admin-only user creation (no public registration)
