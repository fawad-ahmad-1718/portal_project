<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Course Portal — Enrolment Overview</title>

    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet" />

    <style>
        /* ── Base ──────────────────────────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; }

        :root {
            --bg:        #0b0f1a;
            --surface:   #111827;
            --surface2:  #1a2235;
            --border:    rgba(255,255,255,.07);
            --text:      #e8ecf4;
            --muted:     #8694b0;
            --font-head: 'Syne', sans-serif;
            --font-body: 'DM Sans', sans-serif;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--font-body);
            min-height: 100vh;
        }

        /* ── Noise grain overlay ────────────────────────────────────────────── */
        body::before {
            content: '';
            position: fixed; inset: 0; z-index: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none;
        }

        /* ── Header ─────────────────────────────────────────────────────────── */
        .site-header {
            position: relative; z-index: 1;
            padding: 3.5rem 0 2.5rem;
            border-bottom: 1px solid var(--border);
        }

        .site-header::after {
            content: '';
            position: absolute; bottom: -1px; left: 0; right: 0; height: 1px;
            background: linear-gradient(90deg, transparent, rgba(99,102,241,.5), transparent);
        }

        .header-eyebrow {
            font-family: var(--font-body);
            font-size: .7rem;
            font-weight: 500;
            letter-spacing: .25em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: .5rem;
        }

        .header-title {
            font-family: var(--font-head);
            font-size: clamp(2rem, 5vw, 3.2rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -.02em;
            margin: 0;
        }

        .header-title .accent {
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            background-image: linear-gradient(135deg, #818cf8, #38bdf8);
        }

        .header-sub {
            color: var(--muted);
            font-size: .95rem;
            max-width: 520px;
            line-height: 1.6;
            margin-top: .75rem;
        }

        .stats-pill {
            display: inline-flex; align-items: center; gap: .4rem;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: .35rem .85rem;
            font-size: .78rem;
            font-weight: 500;
            color: var(--muted);
            letter-spacing: .03em;
        }
        .stats-pill .dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: #10b981;
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1);   }
            50%       { opacity: .5; transform: scale(1.5); }
        }

        /* ── Grid layout ────────────────────────────────────────────────────── */
        .courses-grid {
            position: relative; z-index: 1;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 1.5rem;
            padding: 2.5rem 0 4rem;
        }

        /* ── Course Card ────────────────────────────────────────────────────── */
        .course-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .course-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 60px -10px rgba(0,0,0,.6);
        }

        /* Coloured top stripe */
        .card-stripe {
            height: 4px;
            width: 100%;
        }

        /* Card header */
        .card-head {
            padding: 1.4rem 1.5rem 1rem;
        }

        .course-code {
            font-family: var(--font-body);
            font-size: .7rem;
            font-weight: 600;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: .35rem;
        }

        .course-title {
            font-family: var(--font-head);
            font-size: 1.15rem;
            font-weight: 700;
            line-height: 1.3;
            margin: 0 0 .5rem;
        }

        .course-desc {
            font-size: .83rem;
            color: var(--muted);
            line-height: 1.55;
            margin: 0;
        }

        /* Instructor row */
        .instructor-row {
            display: flex; align-items: center; gap: .5rem;
            padding: .6rem 1.5rem;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            background: var(--surface2);
        }

        .instructor-row i { color: var(--muted); font-size: .85rem; }
        .instructor-name {
            font-size: .8rem;
            color: var(--muted);
            font-weight: 500;
        }

        /* Enrolment section */
        .enrolment-head {
            display: flex; align-items: center; justify-content: space-between;
            padding: 1rem 1.5rem .6rem;
        }

        .enrolment-label {
            font-family: var(--font-body);
            font-size: .7rem;
            font-weight: 600;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .enrolment-badge {
            font-size: .7rem;
            font-weight: 700;
            padding: .2rem .55rem;
            border-radius: 999px;
            letter-spacing: .04em;
        }

        /* Student list */
        .student-list {
            list-style: none;
            margin: 0;
            padding: 0 1.5rem 1.4rem;
            display: flex;
            flex-direction: column;
            gap: .45rem;
        }

        .student-item {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .55rem .75rem;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 10px;
            transition: background .15s ease;
        }

        .student-item:hover { background: rgba(255,255,255,.05); }

        .avatar {
            width: 32px; height: 32px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: .65rem;
            font-weight: 800;
            font-family: var(--font-head);
            flex-shrink: 0;
            color: #fff;
            letter-spacing: .03em;
        }

        .student-name  { font-size: .85rem; font-weight: 500; flex: 1; }
        .student-email { font-size: .7rem;  color: var(--muted); }

        /* Empty state */
        .empty-state {
            padding: 1rem 1.5rem 1.4rem;
            text-align: center;
            color: var(--muted);
            font-size: .85rem;
        }

        /* ── N+1 Notice banner ──────────────────────────────────────────────── */
        .notice-banner {
            position: relative; z-index: 1;
            background: linear-gradient(135deg, rgba(16,185,129,.1), rgba(14,165,233,.1));
            border: 1px solid rgba(16,185,129,.25);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-bottom: 0;
            font-size: .82rem;
            color: #6ee7b7;
            display: flex; gap: .75rem; align-items: flex-start;
        }
        .notice-banner i { flex-shrink: 0; margin-top: 2px; font-size: 1rem; }
        .notice-banner strong { color: #34d399; }

        /* ── Footer ─────────────────────────────────────────────────────────── */
        .site-footer {
            position: relative; z-index: 1;
            text-align: center;
            padding: 1.5rem;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: .78rem;
        }
    </style>
</head>
<body>

    
    <header class="site-header">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-md-end
                        justify-content-md-between gap-3">
                <div>
                    <p class="header-eyebrow">
                        <i class="bi bi-mortarboard me-1"></i> Student Portal
                    </p>
                    <h1 class="header-title">
                        Course <span class="accent">Enrolment</span><br>Overview
                    </h1>
                    <p class="header-sub">
                        Every course and its enrolled students, loaded in
                        <strong style="color:var(--text)">exactly 2 queries</strong>
                        via Eloquent Eager Loading — zero N+1 overhead.
                    </p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <span class="stats-pill">
                        <span class="dot"></span>
                        <?php echo e($courses->count()); ?> Courses
                    </span>
                    <span class="stats-pill">
                        <i class="bi bi-people" style="color:#818cf8"></i>
                        <?php echo e($courses->sum(fn($c) => $c->students->count())); ?> Enrolments
                    </span>
                </div>
            </div>
        </div>
    </header>

    
    <main class="container">

        
        <div class="notice-banner mt-4">
            <i class="bi bi-lightning-charge-fill"></i>
            <div>
                <strong>N+1 Eliminated.</strong>
                The controller calls
                <code style="color:#67e8f9;background:rgba(255,255,255,.07);
                             padding:.1rem .35rem;border-radius:4px;font-size:.78rem">
                    Course::with('students')
                </code>
                once. Laravel fires <em>one</em> query for all courses and
                <em>one</em> query for all their students — regardless of how
                many courses exist. The Blade template never touches the
                database.
            </div>
        </div>

        
        
        <div class="courses-grid">
            <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                <?php
                    $color = $course->color ?? '#6366f1';
                    // Deterministic avatar colours cycling through an accent palette
                    $avatarPalette = [
                        '#6366f1','#0ea5e9','#10b981','#f59e0b',
                        '#ec4899','#8b5cf6','#ef4444','#14b8a6',
                    ];
                ?>

                <div class="course-card">

                    
                    <div class="card-stripe"
                         style="background: linear-gradient(90deg, <?php echo e($color); ?>, <?php echo e($color); ?>88)">
                    </div>

                    
                    <div class="card-head">
                        <p class="course-code"><?php echo e($course->code); ?></p>
                        <h2 class="course-title"><?php echo e($course->title); ?></h2>
                        <?php if($course->description): ?>
                            <p class="course-desc"><?php echo e($course->description); ?></p>
                        <?php endif; ?>
                    </div>

                    
                    <?php if($course->instructor): ?>
                        <div class="instructor-row">
                            <i class="bi bi-person-badge"></i>
                            <span class="instructor-name"><?php echo e($course->instructor); ?></span>
                        </div>
                    <?php endif; ?>

                    
                    <div class="enrolment-head">
                        <span class="enrolment-label">
                            <i class="bi bi-people me-1"></i>Enrolled Students
                        </span>
                        <span class="enrolment-badge"
                              style="background:<?php echo e($color); ?>22;color:<?php echo e($color); ?>">
                            <?php echo e($course->students->count()); ?>

                        </span>
                    </div>

                    
                    <?php if($course->students->isNotEmpty()): ?>
                        <ul class="student-list">
                            <?php $__currentLoopData = $course->students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="student-item">
                                    <div class="avatar"
                                         style="background:<?php echo e($avatarPalette[$index % count($avatarPalette)]); ?>33;
                                                border:1px solid <?php echo e($avatarPalette[$index % count($avatarPalette)]); ?>55;
                                                color:<?php echo e($avatarPalette[$index % count($avatarPalette)]); ?>">
                                        <?php echo e(strtoupper(substr($student->name, 0, 1))); ?><?php echo e(strtoupper(substr(strrchr($student->name, ' ') ?: $student->name, 1, 1))); ?>

                                    </div>
                                    <div>
                                        <div class="student-name"><?php echo e($student->name); ?></div>
                                        <div class="student-email"><?php echo e($student->email); ?></div>
                                    </div>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="bi bi-inbox me-1"></i>No students enrolled yet.
                        </div>
                    <?php endif; ?>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p style="color:var(--muted);grid-column:1/-1;text-align:center;padding:3rem 0">
                    No courses found. Run the seeder first:
                    <code>php artisan db:seed</code>
                </p>
            <?php endif; ?>
        </div>

    </main>

    
    <footer class="site-footer">
        Student Portal &middot; Many-to-Many &middot; Eager Loading &middot; Zero N+1
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH D:\portal_project\portal\resources\views/courses/index.blade.php ENDPATH**/ ?>