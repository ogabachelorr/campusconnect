<?php
require_once __DIR__ . "/../config/db.php";

require_once "../includes/auth.php";
session_start();
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CampusConnect | Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>CampusConnect</h1>
    <p>A Centralized Student Notice Board System</p>
</header>

<nav>
    <a href="login.html">Login</a>
</nav>

<section class="hero">
    <h2>One Platform. One Community.</h2>
    <p>Receive academic, event, and official notices securely and instantly.</p>
</section>

<footer>
    <p>&copy; 2026 CampusConnect</p>
</footer>

</body>
</html>
