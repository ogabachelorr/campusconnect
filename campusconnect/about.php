<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About CampusConnect</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --glass-bg: rgba(255,255,255,0.07);
            --glass-border: rgba(255,255,255,0.15);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }
        body {
            background: linear-gradient(135deg, rgba(15,23,42,0.85) 0%, rgba(0,0,0,0.9) 100%), url('images/campus_bg_black.png') center/cover no-repeat fixed;
            min-height: 100vh;
            color: #f3f4f6;
        }
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 5%;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--glass-border);
        }
        .logo {
            font-size: 1.6rem;
            font-weight: 800;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .nav-links { display: flex; gap: 1.5rem; align-items: center; }
        .nav-links a {
            color: #f3f4f6;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s;
        }
        .nav-links a:hover { color: #fff; text-shadow: 0 0 10px rgba(255,255,255,0.4); }
        .btn-nav {
            background: rgba(255,255,255,0.15);
            padding: 0.6rem 1.5rem;
            border-radius: 30px;
            border: 1px solid var(--glass-border);
        }
        .btn-nav:hover { background: #fff; color: var(--secondary) !important; }

        /* Hero Banner */
        .about-hero {
            text-align: center;
            padding: 5rem 5% 3rem;
        }
        .about-hero .badge {
            display: inline-block;
            background: rgba(102,126,234,0.25);
            border: 1px solid rgba(102,126,234,0.5);
            color: #a5b4fc;
            padding: 0.4rem 1.2rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
        }
        .about-hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            color: #fff;
            line-height: 1.15;
            margin-bottom: 1.5rem;
        }
        .about-hero h1 span {
            background: linear-gradient(90deg, #667eea, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .about-hero p {
            font-size: 1.2rem;
            color: rgba(255,255,255,0.75);
            max-width: 720px;
            margin: 0 auto 2.5rem;
            line-height: 1.8;
        }
        .btn-cta {
            display: inline-block;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            padding: 0.9rem 2.5rem;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            box-shadow: 0 8px 25px rgba(102,126,234,0.35);
        }
        .btn-cta:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(102,126,234,0.5); }

        /* Divider */
        .divider {
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 2px;
            margin: 0 auto 3rem;
        }

        /* Sections */
        .section { padding: 4rem 5%; max-width: 1100px; margin: 0 auto; }

        /* What is CampusConnect */
        .what-is {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 3rem;
            backdrop-filter: blur(12px);
            margin-bottom: 3rem;
        }
        .what-is h2 { font-size: 2rem; color: #fff; margin-bottom: 1rem; }
        .what-is p { font-size: 1.05rem; color: rgba(255,255,255,0.75); line-height: 1.9; margin-bottom: 1rem; }

        /* Feature Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        .feat-card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 2rem;
            backdrop-filter: blur(12px);
            transition: all 0.3s;
        }
        .feat-card:hover {
            transform: translateY(-6px);
            background: rgba(255,255,255,0.1);
            border-color: rgba(102,126,234,0.5);
            box-shadow: 0 15px 35px rgba(0,0,0,0.25);
        }
        .feat-icon { font-size: 2.2rem; margin-bottom: 1rem; }
        .feat-card h3 { font-size: 1.2rem; color: #fff; margin-bottom: 0.5rem; }
        .feat-card p { font-size: 0.95rem; color: rgba(255,255,255,0.65); line-height: 1.6; }

        /* Who It's For */
        .roles-section h2 { font-size: 2rem; color: #fff; text-align: center; margin-bottom: 0.5rem; }
        .roles-section .sub { text-align: center; color: rgba(255,255,255,0.6); margin-bottom: 2.5rem; font-size: 1rem; }
        .roles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        .role-card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            backdrop-filter: blur(12px);
            transition: all 0.3s;
        }
        .role-card:hover { transform: translateY(-5px); background: rgba(255,255,255,0.1); }
        .role-card .role-icon { font-size: 2.8rem; margin-bottom: 1rem; }
        .role-card h3 { font-size: 1.2rem; color: #fff; margin-bottom: 0.5rem; }
        .role-card p { font-size: 0.9rem; color: rgba(255,255,255,0.6); line-height: 1.6; }

        /* Stats */
        .stats-bar {
            display: flex;
            justify-content: center;
            gap: 3rem;
            flex-wrap: wrap;
            background: rgba(102,126,234,0.12);
            border: 1px solid rgba(102,126,234,0.3);
            border-radius: 20px;
            padding: 2.5rem;
            margin-bottom: 3rem;
            text-align: center;
        }
        .stat-item .num { font-size: 2.5rem; font-weight: 800; color: #a5b4fc; }
        .stat-item .label { font-size: 0.9rem; color: rgba(255,255,255,0.6); margin-top: 0.3rem; }

        /* Mission */
        .mission {
            background: linear-gradient(135deg, rgba(102,126,234,0.15), rgba(118,75,162,0.15));
            border: 1px solid rgba(102,126,234,0.3);
            border-radius: 24px;
            padding: 3rem;
            text-align: center;
            margin-bottom: 3rem;
        }
        .mission h2 { font-size: 2rem; color: #fff; margin-bottom: 1rem; }
        .mission p { font-size: 1.1rem; color: rgba(255,255,255,0.8); max-width: 700px; margin: 0 auto; line-height: 1.9; }

        /* Footer */
        footer {
            text-align: center;
            padding: 2rem;
            color: rgba(255,255,255,0.4);
            font-size: 0.9rem;
            border-top: 1px solid var(--glass-border);
        }

        @media (max-width: 768px) {
            .about-hero h1 { font-size: 2.4rem; }
            .stats-bar { gap: 1.5rem; }
        }
    </style>
</head>
<body>

<nav>
    <a href="index.php?home=1" class="logo">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
        </svg>
        CampusConnect
    </a>
    <div class="nav-links">
        <a href="index.php?home=1">Home</a>
        <a href="login.php" class="btn-nav">Sign In</a>
    </div>
</nav>

<!-- Hero -->
<div class="about-hero">
    <div class="badge">📖 About the System</div>
    <h1>Built for the <span>Modern Campus</span></h1>
    <p>CampusConnect is a centralized academic communication platform designed to bridge the gap between administrators, lecturers, and students — keeping everyone informed, organized, and connected.</p>
    <a href="login.php" class="btn-cta">Get Started Free</a>
</div>

<div class="section">

    <!-- What Is It -->
    <div class="what-is">
        <h2>What is CampusConnect?</h2>
        <p>CampusConnect is a web-based student notice board and communication system built for academic institutions. It replaces scattered emails, physical bulletin boards, and missed announcements with a single, organized, and always-accessible platform.</p>
        <p>Whether it's an exam schedule change, a fee deadline reminder, or a campus event — CampusConnect ensures the right message reaches the right people at the right time, instantly and securely.</p>
    </div>

    <!-- Features -->
    <div class="features-grid">
        <div class="feat-card">
            <div class="feat-icon">📢</div>
            <h3>Real-Time Notices</h3>
            <p>Lecturers and admins can post notices instantly. Students receive live notifications on their dashboard the moment a new notice is published.</p>
        </div>
        <div class="feat-card">
            <div class="feat-icon">🎯</div>
            <h3>Targeted Delivery</h3>
            <p>Notices can be directed to specific departments or courses, ensuring students only see what's relevant to them — no noise, no clutter.</p>
        </div>
        <div class="feat-card">
            <div class="feat-icon">🔒</div>
            <h3>Role-Based Access</h3>
            <p>Three distinct roles — Admin, Lecturer, and Student — each with tailored permissions and dashboards to match their responsibilities.</p>
        </div>
        <div class="feat-card">
            <div class="feat-icon">🤖</div>
            <h3>AI-Powered Writing</h3>
            <p>Lecturers can use built-in AI tools to improve notice clarity, auto-categorize content, and generate professional academic announcements.</p>
        </div>
        <div class="feat-card">
            <div class="feat-icon">🏷️</div>
            <h3>Smart Categories</h3>
            <p>Notices are organized into Exams, Events, Fees, Timetable, and General — making it easy to filter and find exactly what you need.</p>
        </div>
        <div class="feat-card">
            <div class="feat-icon">📱</div>
            <h3>Responsive Design</h3>
            <p>Fully optimized for desktop, tablet, and mobile. Access your campus updates from any device, anywhere, at any time.</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-bar">
        <div class="stat-item">
            <div class="num">3</div>
            <div class="label">User Roles</div>
        </div>
        <div class="stat-item">
            <div class="num">5</div>
            <div class="label">Notice Categories</div>
        </div>
        <div class="stat-item">
            <div class="num">AI</div>
            <div class="label">Powered Writing</div>
        </div>
        <div class="stat-item">
            <div class="num">100%</div>
            <div class="label">Web-Based</div>
        </div>
    </div>

    <!-- Who It's For -->
    <div class="roles-section">
        <h2>Who Is It For?</h2>
        <p class="sub">CampusConnect serves every member of the academic community.</p>
        <div class="roles-grid">
            <div class="role-card">
                <div class="role-icon">🛡️</div>
                <h3>Administrators</h3>
                <p>Manage users, departments, courses, and oversee all notices and system activity from a central control panel.</p>
            </div>
            <div class="role-card">
                <div class="role-icon">👨‍🏫</div>
                <h3>Lecturers</h3>
                <p>Create and publish targeted notices to specific student groups, with AI assistance for professional, clear communication.</p>
            </div>
            <div class="role-card">
                <div class="role-icon">🎓</div>
                <h3>Students</h3>
                <p>Stay up to date with all academic notices relevant to your course and department, with instant notification alerts.</p>
            </div>
        </div>
    </div>

    <!-- Mission -->
    <div class="mission">
        <h2>Our Mission</h2>
        <p>To eliminate communication gaps in academic institutions by providing a fast, secure, and intelligent platform that keeps every student, lecturer, and administrator connected — so no important update ever goes unnoticed.</p>
    </div>

</div>

<footer>
    &copy; <?= date('Y') ?> CampusConnect &mdash; Modern Academic Communication Platform
</footer>

</body>
</html>
