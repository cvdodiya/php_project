# PHP Core Login/Register + Category CRUD Module

A complete PHP interview project featuring:
- **Login & Register** with Bootstrap 5 responsive design
- **Category CRUD** with DataTable, AJAX, image upload
- **PDO prepared statements** — SQL injection protected throughout
- **SweetAlert2** toasts for all feedback messages
- **Password hashing** with `password_hash()` / `password_verify()`

---

## 📁 Project Structure

```
php_crud_demo/
├── index.php                   ← Redirects to login/dashboard
├── login.php                   ← Login page
├── register.php                ← Register page
├── dashboard.php               ← Dashboard (protected)
├── categories.php              ← Category CRUD (protected)
├── logout.php                  ← Destroys session
├── database.sql                ← SQL schema — run this first
│
├── includes/
│   ├── db.php                  ← PDO connection (singleton)
│   └── auth.php                ← Session helpers, sanitize, upload
│
├── ajax/
│   └── category_ajax.php       ← All CRUD AJAX endpoints
│
└── uploads/
    └── categories/             ← Uploaded category images
```

---

## ⚙️ Setup Instructions

### 1. Requirements
- PHP 7.4+ (PHP 8.x recommended)
- MySQL 5.7+ / MariaDB 10+
- Apache/Nginx with mod_rewrite
- GD extension enabled (for images)

### 2. Create Database
Open phpMyAdmin or MySQL CLI and run:
```sql
SOURCE /path/to/database.sql;
```
Or paste the contents of `database.sql` directly.

### 3. Configure Database
Edit `includes/db.php` and update:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_mysql_user');
define('DB_PASS', 'your_mysql_password');
define('DB_NAME', 'php_crud_demo');
```

### 4. Set Permissions
```bash
chmod 755 uploads/
chmod 755 uploads/categories/
```

### 5. Run
Place the project folder in your web root:
- XAMPP: `C:/xampp/htdocs/php_crud_demo/`
- Linux: `/var/www/html/php_crud_demo/`

Open: `http://localhost/php_crud_demo/`

---

## 🔐 Security Features

| Feature | Implementation |
|---------|---------------|
| SQL Injection | PDO prepared statements with named placeholders |
| XSS | `htmlspecialchars()` on all output |
| Password Storage | `password_hash(BCRYPT)` + `password_verify()` |
| File Upload | MIME type check + size limit + random filename |
| Session | Session destroy on logout (cookie cleared) |
| Auth Guard | `requireLogin()` on every protected page |
| Input Validation | `filter_input(FILTER_VALIDATE_INT/EMAIL)` |

---

## 🎯 Category AJAX Endpoints

All requests are POST to `ajax/category_ajax.php`:

| `action` | Description | Required POST fields |
|----------|-------------|---------------------|
| `list`   | Get all categories (DataTable) | — |
| `get`    | Get single category | `id` |
| `insert` | Create new category | `name`, `parent_id`?, `status`, `image`? |
| `update` | Update category | `id`, `name`, `parent_id`?, `status`, `image`? |
| `delete` | Delete category + image | `id` |

### Sample JSON Responses
```json
// Success
{ "success": true, "message": "Category added successfully!", "id": 5 }

// Error
{ "success": false, "message": "Category name already exists." }

// List
{ "success": true, "data": [ { "id":1, "name":"Mobile", "image":"cat_xyz.jpg", ... } ] }
```

---

## 📦 Libraries Used (CDN — no npm needed)

| Library | Purpose |
|---------|---------|
| Bootstrap 5.3 | Responsive layout & components |
| Font Awesome 6.5 | Icons |
| jQuery 3.7 | AJAX + DataTables |
| DataTables 1.13 | Table with search/sort/pagination |
| SweetAlert2 11 | Beautiful alerts & toasts |

---

## 💡 Key Interview Talking Points

1. **PDO vs MySQLi** — PDO supports multiple DB drivers; prepared statements prevent SQL injection
2. **password_hash()** — Uses bcrypt by default; never store plain text
3. **Session security** — Always regenerate session ID on login; clear all data on logout
4. **AJAX CRUD pattern** — Single endpoint file, `action` parameter routing, JSON responses
5. **File upload security** — Validate MIME type (not just extension), limit size, rename file
6. **XSS prevention** — `htmlspecialchars()` with `ENT_QUOTES` on every output

---

*Built for PHP core interview demonstration*
