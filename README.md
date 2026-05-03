# 🎓 Student Portal — Course Enrolment (Many-to-Many + Eager Loading)

A **Laravel 11** application demonstrating:

| Concept | Implementation |
|---|---|
| Many-to-Many relationship | `courses ↔ course_student ↔ students` |
| Eager Loading | `Course::with('students')` |
| N+1 elimination | ✅ Exactly **2 SQL queries** for the index page |
| Pivot table | `course_student` with `enrolled_at` column |
| Blade templating | Bootstrap 5 cards with dark-mode design |

---

## ⚡ Quick Start

```bash
# 1. Install dependencies
composer install

# 2. Copy environment file
cp .env.example .env

# 3. Generate app key
php artisan key:generate

# 4. Create the SQLite database file (or set up MySQL in .env)
touch database/database.sqlite

# 5. Run migrations
php artisan migrate

# 6. Seed the database with sample courses & students
php artisan db:seed

# 7. Start the development server
php artisan serve
```

Open **http://localhost:8000** → you are redirected to `/courses`.

---

## 🗄️ Database Architecture

```
students            course_student (PIVOT)      courses
──────────          ──────────────────────      ──────────────
id (PK)      ←──   student_id (FK)             id (PK)
name               course_id  (FK)      ──→    title
email              enrolled_at                 code
avatar             created_at                  description
created_at         updated_at                  instructor
updated_at                                     color
                                               created_at
                                               updated_at
```

### Why a pivot table?
One student can enrol in many courses; one course can contain many students.
A direct foreign key on either table cannot model this — we need a **junction/pivot table** (`course_student`) that holds one row per (student, course) pair.

---

## 📁 Key Files

```
app/
  Http/Controllers/CourseController.php   ← Eager Loading lives here
  Models/Course.php                       ← belongsToMany(Student::class)
  Models/Student.php                      ← belongsToMany(Course::class)

database/
  migrations/
    ..._create_students_table.php
    ..._create_courses_table.php
    ..._create_course_student_table.php   ← PIVOT TABLE migration
  seeders/
    DatabaseSeeder.php                    ← attach() calls wire up enrolments

resources/views/courses/
  index.blade.php                         ← Bootstrap 5 card grid, no extra queries

routes/web.php                            ← GET /courses → CourseController@index
```

---

## 🔍 How Eager Loading Eliminates N+1

### ❌ Without Eager Loading (N+1 — BAD)
```php
// Controller
$courses = Course::all();           // 1 query

// Blade template
@foreach ($courses as $course)
    {{ $course->students }}         // 1 query PER COURSE  ← N+1 !!!
@endforeach

// 5 courses = 6 total queries. 500 courses = 501 queries. 💀
```

### ✅ With Eager Loading (2 queries — GOOD)
```php
// Controller
$courses = Course::with('students')->get();
// Query 1: SELECT * FROM courses
// Query 2: SELECT * FROM students WHERE id IN (1,2,3,4,5) + pivot JOIN

// Blade template — $course->students is already an in-memory Collection
@foreach ($courses as $course)
    {{ $course->students }}         // zero queries ✅
@endforeach

// 5 courses = 2 queries. 500 courses = 2 queries. 🚀
```

---

## 🎨 Styling

The view uses **Bootstrap 5** cards in a responsive CSS Grid layout, with:
- Dark theme (`#0b0f1a` background)
- Per-course accent colour stripe
- Initials-based avatar badges for each student
- Live enrolment count badge per card
- N+1 elimination notice banner
