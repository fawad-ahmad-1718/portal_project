<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Student Portal') — EduPortal</title>

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --portal-navy:   #0d1b2a;
            --portal-indigo: #1b4f8a;
            --portal-sky:    #3b82f6;
            --portal-accent: #f59e0b;
            --portal-soft:   #f0f4ff;
            --portal-card:   #ffffff;
            --portal-muted:  #64748b;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--portal-soft);
            color: var(--portal-navy);
            min-height: 100vh;
        }

        /* ── Navbar ─────────────────────────────────────── */
        .portal-navbar {
            background: var(--portal-navy);
            padding: 1rem 2rem;
            box-shadow: 0 2px 16px rgba(13,27,42,.35);
        }
        .portal-navbar .brand {
            font-family: 'DM Serif Display', serif;
            font-size: 1.5rem;
            color: #fff;
            text-decoration: none;
            letter-spacing: -.01em;
        }
        .portal-navbar .brand span { color: var(--portal-accent); }
        .portal-navbar .nav-badge {
            background: rgba(255,255,255,.1);
            color: rgba(255,255,255,.75);
            font-size: .72rem;
            padding: .25rem .6rem;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,.15);
        }

        /* ── Hero banner ────────────────────────────────── */
        .portal-hero {
            background: linear-gradient(135deg, var(--portal-navy) 0%, var(--portal-indigo) 100%);
            padding: 3.5rem 2rem 3rem;
            position: relative;
            overflow: hidden;
        }
        .portal-hero::after {
            content: '';
            position: absolute;
            bottom: -60px; left: -80px;
            width: 420px; height: 420px;
            background: radial-gradient(circle, rgba(59,130,246,.18) 0%, transparent 70%);
            pointer-events: none;
        }
        .portal-hero h1 {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(2rem, 4vw, 2.9rem);
            color: #fff;
            margin-bottom: .4rem;
            position: relative;
        }
        .portal-hero p {
            color: rgba(255,255,255,.65);
            font-size: 1.05rem;
            max-width: 540px;
            position: relative;
        }
        .portal-hero .stats-pill {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.2);
            backdrop-filter: blur(8px);
            color: #fff;
            font-size: .82rem;
            font-weight: 500;
            padding: .4rem 1rem;
            border-radius: 30px;
        }

        /* ── Course Cards ───────────────────────────────── */
        .course-card {
            background: var(--portal-card);
            border: 1px solid rgba(59,130,246,.12);
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(13,27,42,.07);
            transition: transform .22s ease, box-shadow .22s ease;
            overflow: hidden;
            height: 100%;
        }
        .course-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 36px rgba(13,27,42,.14);
        }
        .course-card .card-header {
            background: linear-gradient(135deg, var(--portal-indigo), var(--portal-sky));
            padding: 1.25rem 1.4rem;
            border-bottom: none;
            position: relative;
        }
        .course-card .card-header .course-code {
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: rgba(255,255,255,.7);
            margin-bottom: .25rem;
        }
        .course-card .card-header h5 {
            font-family: 'DM Serif Display', serif;
            font-size: 1.15rem;
            color: #fff;
            margin: 0;
            line-height: 1.3;
        }
        .course-card .card-header .credits-badge {
            position: absolute;
            top: 1rem; right: 1rem;
            background: rgba(255,255,255,.18);
            border: 1px solid rgba(255,255,255,.25);
            color: #fff;
            font-size: .7rem;
            font-weight: 600;
            padding: .25rem .55rem;
            border-radius: 8px;
        }
        .course-card .meta-row {
            padding: .9rem 1.4rem .5rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            flex-wrap: wrap;
        }
        .course-card .meta-item {
            display: flex;
            align-items: center;
            gap: .35rem;
            font-size: .79rem;
            color: var(--portal-muted);
        }
        .course-card .meta-item i { font-size: .9rem; }

        /* Student list group */
        .course-card .list-group {
            border-radius: 0;
        }
        .course-card .list-group-item {
            border-left: none;
            border-right: none;
            border-color: #f1f5f9;
            padding: .6rem 1.4rem;
            display: flex;
            align-items: center;
            gap: .7rem;
            font-size: .87rem;
            font-weight: 500;
            color: var(--portal-navy);
        }
        .course-card .list-group-item:first-child { border-top: none; }
        .course-card .list-group-item:last-child   { border-bottom: none; }
        .course-card .list-group-item .avatar {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--portal-sky), var(--portal-indigo));
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .7rem;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }
        .course-card .empty-state {
            padding: 1.5rem 1.4rem;
            text-align: center;
            color: var(--portal-muted);
            font-size: .85rem;
        }
        .course-card .card-footer {
            background: #f8faff;
            border-top: 1px solid #f1f5f9;
            padding: .7rem 1.4rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .course-card .enrollment-count {
            font-size: .79rem;
            color: var(--portal-muted);
            display: flex;
            align-items: center;
            gap: .3rem;
        }
        .course-card .enrollment-count strong { color: var(--portal-sky); }

        /* ── Query proof banner ──────────────────────────── */
        .query-proof {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: .75rem 1.1rem;
            font-size: .82rem;
            color: #166534;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        /* ── Footer ─────────────────────────────────────── */
        .portal-footer {
            background: var(--portal-navy);
            color: rgba(255,255,255,.4);
            text-align: center;
            padding: 1.5rem;
            font-size: .8rem;
            margin-top: 4rem;
        }

        @media (max-width: 576px) {
            .portal-hero { padding: 2.5rem 1.25rem 2rem; }
        }
    </style>

    @stack('styles')
</head>
<body>

    {{-- ── Navbar ── --}}
    <nav class="portal-navbar d-flex align-items-center justify-content-between">
        <a href="{{ url('/') }}" class="brand">Edu<span>Portal</span></a>
        <span class="nav-badge"><i class="bi bi-mortarboard-fill me-1"></i>Academic Portal</span>
    </nav>

    {{-- ── Page Content ── --}}
    @yield('content')

    {{-- ── Footer ── --}}
    <footer class="portal-footer">
        &copy; {{ date('Y') }} EduPortal &mdash; Student Course Management System
    </footer>

    {{-- Bootstrap 5 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
