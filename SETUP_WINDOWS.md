# ⚡ Windows Setup Guide (XAMPP)

## Step 1 — Extract & Open Terminal

Right-click the zip → Extract All → choose a folder like `C:\portal_project\`

Open **PowerShell** or **CMD** in that folder:
```
cd C:\portal_project\portal
```

## Step 2 — Install dependencies
```
composer install
```
Wait ~2 minutes for all packages to download.

## Step 3 — Create your .env file
```
copy .env.example .env
```

## Step 4 — Generate app key
```
php artisan key:generate
```

## Step 5 — Create SQLite database
```
type nul > database\database.sqlite
```

## Step 6 — Run migrations
```
php artisan migrate
```
Expected output:
```
  INFO  Running migrations.
  create_students_table ........... DONE
  create_courses_table ............ DONE
  create_course_student_table ..... DONE
```

## Step 7 — Seed sample data
```
php artisan db:seed
```

## Step 8 — Start the server
```
php artisan serve
```

Open browser → http://127.0.0.1:8000

---

## 🔧 If something goes wrong

**"bootstrap/app.php not found"** → You forgot `composer install` — run Step 2.

**"No application encryption key"** → Run Step 4 again: `php artisan key:generate`

**"SQLSTATE: unable to open database"** → Fix your .env file:
```
DB_CONNECTION=sqlite
DB_DATABASE=C:\portal_project\portal\database\database.sqlite
```
Use the FULL absolute path with backslashes.

**"Session/Cache error"** → Your .env should have:
```
SESSION_DRIVER=file
CACHE_STORE=file
```

**Reset everything from scratch:**
```
php artisan migrate:fresh --seed
```

---

## ✅ One-liner (copy-paste all steps at once)

```powershell
composer install; copy .env.example .env; php artisan key:generate; type nul > database\database.sqlite; php artisan migrate; php artisan db:seed; php artisan serve
```
