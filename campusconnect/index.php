<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

// Allow viewing home page even if logged in
if (isset($_GET['home'])) {
    // Just show the home page, don't redirect
} elseif (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') header("Location: ../dashboard/admin.php");
    elseif ($_SESSION['role'] === 'lecturer') header("Location: ../dashboard/lecturer.php");
    else header("Location: ../dashboard/student.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusConnect | Modern Student Notice Board</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
        <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --text-light: #f3f4f6;
            --text-dark: #1f2937;
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.6) 0%, rgba(0, 0, 0, 0.8) 100%), url('images/campus_bg_black.png') center/cover no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
            color: var(--text-light);
            overflow-x: hidden;
            position: relative;
        }

        /* Animated Background Shapes */
        .shape {
            position: absolute;
            background: var(--glass-bg);
            border-radius: 50%;
            filter: blur(8px);
            animation: float 20s infinite ease-in-out;
            z-index: 0;
        }

        .shape:nth-child(1) { width: 300px; height: 300px; top: -10%; left: -10%; animation-delay: 0s; }
        .shape:nth-child(2) { width: 400px; height: 400px; bottom: -20%; right: -10%; animation-delay: -5s; }
        .shape:nth-child(3) { width: 200px; height: 200px; top: 40%; left: 60%; animation-delay: -10s; }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg) scale(1); }
            50% { transform: translateY(-50px) rotate(180deg) scale(1.1); }
        }

        /* Navigation */
        nav {
            position: relative;
            z-index: 10;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 2rem 5%;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--glass-border);
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 800;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #ffffff;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            color: var(--text-light);
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .nav-links a:hover {
            color: #fff;
            text-shadow: 0 0 10px rgba(255,255,255,0.5);
            transform: translateY(-2px);
        }

        .btn-login {
            background: rgba(255, 255, 255, 0.2);
            padding: 0.7rem 1.8rem;
            border-radius: 30px;
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(5px);
        }

        .btn-login:hover {
            background: #fff;
            color: var(--secondary) !important;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        /* Hero Section */
        .hero {
            position: relative;
            z-index: 10;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            min-height: calc(100vh - 90px);
            padding: 0 5%;
        }

        .hero h1 {
            font-size: 4.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.1;
            color: #ffffff;
            text-shadow: 0 4px 20px rgba(0,0,0,0.5);
            animation: slideUp 1s ease-out;
            margin-top: 4rem;
        }

        .hero p {
            font-size: 1.5rem;
            font-weight: 300;
            max-width: 800px;
            margin-bottom: 3rem;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.6;
            animation: slideUp 1s ease-out 0.2s both;
        }

        .cta-buttons {
            display: flex;
            gap: 1.5rem;
            animation: slideUp 1s ease-out 0.4s both;
        }

        .btn {
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
        }

        .btn-primary {
            background: #fff;
            color: var(--secondary);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .btn-primary:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        }

        .btn-secondary {
            background: var(--glass-bg);
            color: #fff;
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-5px);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Features Glass Cards */
        .features {
            position: relative;
            z-index: 10;
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 4rem;
            padding-bottom: 4rem;
            flex-wrap: wrap;
            animation: slideUp 1s ease-out 0.6s both;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 2rem;
            width: 300px;
            text-align: left;
            transition: all 0.4s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px) scale(1.02);
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.4);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            display: inline-block;
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: #ffffff;
        }

        .feature-card p {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.5;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 { font-size: 3rem; }
            .hero p { font-size: 1.2rem; }
            .cta-buttons { flex-direction: column; width: 100%; max-width: 300px; }
            .feature-card { width: 100%; max-width: 350px; }
            .nav-links a:not(.btn-login) { display: none; }
        }
    </style>
</head>
<body>

    <!-- Background Animation Shapes -->
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>

    <nav>
        <div class="logo">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
            </svg>
            CampusConnect
        </div>
        <div class="nav-links">
            <a href="about.php">About</a>
            <a href="#features">Features</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="../dashboard/<?= $_SESSION['role'] ?>.php" class="btn-login">Dashboard</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">Sign In</a>
            <?php endif; ?>
        </div>
    </nav>

    <header class="hero">
        <h1>One Platform.<br>One Academic Community.</h1>
        <p>A centralized, highly secure student notice board system. Stay connected with your campus, receive instant academic updates, and never miss an important event again.</p>
        
        <div class="cta-buttons">
            <a href="login.php" class="btn btn-primary">Get Started</a>
            <a href="about.php" class="btn btn-secondary">Learn More</a>
        </div>

        <div class="features" id="features">
            <div class="feature-card">
                <div class="feature-icon">📢</div>
                <h3 style="color: #ffffff;">Instant Notices</h3>
                <p>Receive real-time notifications about important academic and administrative updates directly to your dashboard.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3 style="color: #ffffff;">Secure Platform</h3>
                <p>Role-based access ensures that sensitive information is only visible to the intended academic audiences.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <h3 style="color: #ffffff;">Always Connected</h3>
                <p>Access your campus updates from anywhere, on any device, with our modern and responsive platform.</p>
            </div>
        </div>
    </header>

</body>
</html>
