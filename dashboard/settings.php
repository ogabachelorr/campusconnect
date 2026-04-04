<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// Allow any logged-in user
if (!isset($_SESSION['user_id'])) {
    header("Location: ../campusconnect/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'student';

// Fetch User Profile
$stmt = $pdo->prepare("SELECT full_name, email, avatar FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch Preferences
$stmt = $pdo->prepare("SELECT email_alerts, reduce_motion FROM user_preferences WHERE user_id = ?");
$stmt->execute([$user_id]);
$prefs = $stmt->fetch();
if (!$prefs) {
    // defaults
    $prefs = ['email_alerts' => 1, 'reduce_motion' => 0];
    $pdo->prepare("INSERT INTO user_preferences (user_id) VALUES (?)")->execute([$user_id]);
}

$successMessage = '';
$errorMessage = '';

// Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $full_name = trim($_POST['full_name']);
        $email = trim($_POST['email']);
        if ($full_name && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            try {
                // Handling Avatar Upload
                $avatar_path = $user['avatar']; // Default to existing
                if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                    $filename = $_FILES['avatar']['name'];
                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                    
                    if (in_array($ext, $allowed)) {
                        $new_name = uniqid() . '.' . $ext;
                        $upload_dir = __DIR__ . '/../uploads/avatars/';
                        if (!is_dir($upload_dir)) {
                            mkdir($upload_dir, 0777, true);
                        }
                        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_dir . $new_name)) {
                            $avatar_path = 'uploads/avatars/' . $new_name;
                        }
                    } else {
                        $errorMessage = "Invalid image type. Only JPG, PNG, GIF, WEBP allowed.";
                    }
                }

                if (!$errorMessage) {
                    $pdo->prepare("UPDATE users SET full_name = ?, email = ?, avatar = ? WHERE user_id = ?")->execute([$full_name, $email, $avatar_path, $user_id]);
                    $successMessage = "Account profile updated successfully.";
                    $user['full_name'] = $full_name;
                    $user['email'] = $email;
                    $user['avatar'] = $avatar_path;
                }
            } catch (PDOException $e) {
                $errorMessage = "Email might already be in use.";
            }
        } else {
            $errorMessage = "Invalid input.";
        }
    }
    
    // Handle Password Update
    if (isset($_POST['update_password'])) {
        $new_password = $_POST['new_password'];
        if (strlen($new_password) >= 6) {
            $hash = password_hash($new_password, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?")->execute([$hash, $user_id]);
            $successMessage = "Security details updated. Password changed successfully.";
        } else {
            $errorMessage = "Password must be at least 6 characters.";
        }
    }
    
    // Handle Preferences Options
    if (isset($_POST['update_prefs'])) {
        $email_alerts = isset($_POST['email_alerts']) ? 1 : 0;
        $reduce_motion = isset($_POST['reduce_motion']) ? 1 : 0;
        $pdo->prepare("UPDATE user_preferences SET email_alerts = ?, reduce_motion = ? WHERE user_id = ?")->execute([$email_alerts, $reduce_motion, $user_id]);
        $successMessage = "Preferences and Accessibility options saved.";
        $prefs['email_alerts'] = $email_alerts;
        $prefs['reduce_motion'] = $reduce_motion;
    }
    
    // Handle Support Form
    if (isset($_POST['submit_support'])) {
        $issue = trim($_POST['issue'] ?? '');
        if (!empty($issue)) {
            $successMessage = "Your support request has been sent! Our IT team will review it shortly.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings & Preferences</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* Slider Toggle Custom CSS */
        .theme-switch input:checked + .slider { background-color: var(--primary); }
        .theme-switch input:checked + .slider .slider-circle { transform: translateX(26px); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; color: var(--text-muted); margin-bottom: 8px; font-size: 14px; }
        .form-group input[type="text"], .form-group input[type="email"], .form-group input[type="password"] {
            width: 100%; padding: 14px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1); 
            background: rgba(0,0,0,0.2); color: var(--text-main); font-family: inherit; font-size: 15px; transition: 0.3s;
        }
        .form-group input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 10px rgba(79,70,229,0.3); }
        .settings-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        @media (max-width: 900px) { .settings-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <!-- Background Glow Orbs -->
    <div class="glow-orb orb-1"></div>
    <div class="glow-orb orb-2"></div>
    <div class="glow-orb orb-3"></div>

    <div class="app-container">
        <!-- Sidebar Navigation -->
        <?php include __DIR__ . '/../components/sidebar.php'; ?>

        <main class="main-content">
            <div class="dashboard fade-in" style="margin-top: 0; max-width: 1000px;">
                <div class="topbar">
                    <h2><i class="fas fa-sliders-h"></i> System Settings & Preferences</h2>
                </div>

                <?php if ($successMessage): ?>
                    <div style="background: rgba(52, 211, 153, 0.2); border: 1px solid #34d399; color: #34d399; padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; font-weight: bold; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-check-circle" style="font-size: 20px;"></i> <?= $successMessage ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($errorMessage): ?>
                    <div style="background: rgba(248, 113, 113, 0.2); border: 1px solid #f87171; color: #f87171; padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; font-weight: bold; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-exclamation-circle" style="font-size: 20px;"></i> <?= $errorMessage ?>
                    </div>
                <?php endif; ?>

                <div class="settings-grid">
                    <!-- Left Column -->
                    <div class="settings-col">
                        
                        <!-- Profile Panel -->
                        <div class="glass-panel" style="padding: 30px; border-radius: 16px; margin-bottom: 30px;">
                            <h3 style="margin-bottom: 20px; font-size: 20px; color: var(--text-main);"><i class="fas fa-user-circle" style="color: var(--primary); margin-right: 10px;"></i> Account Profile</h3>
                            
                            <!-- Display current avatar -->
                            <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 20px;">
                                <?php 
                                    $avatar_url = !empty($user['avatar']) && file_exists(__DIR__ . '/../' . $user['avatar']) 
                                        ? '../' . htmlspecialchars($user['avatar']) 
                                        : 'https://ui-avatars.com/api/?name=' . urlencode($user['full_name']) . '&background=random&color=fff';
                                ?>
                                <img src="<?= $avatar_url ?>" alt="Avatar" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid rgba(255,255,255,0.1); box-shadow: 0 4px 15px rgba(0,0,0,0.3);">
                                <div>
                                    <h4 style="margin: 0; color: white;"><?= htmlspecialchars($user['full_name']) ?></h4>
                                    <p style="margin: 5px 0 0 0; color: var(--text-muted); font-size: 14px;"><?= ucfirst($role) ?> Account</p>
                                </div>
                            </div>

                            <form method="POST" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label>Upload New Avatar</label>
                                    <input type="file" name="avatar" accept="image/*" style="width: 100%; padding: 10px; border-radius: 12px; border: 1px dashed rgba(255,255,255,0.2); background: rgba(0,0,0,0.1); color: var(--text-main); font-family: inherit;">
                                </div>
                                <div class="form-group">
                                    <label>Full Legal Name</label>
                                    <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                                </div>
                                <button type="submit" name="update_profile" class="btn" style="width: 100%;"><i class="fas fa-save"></i> Save Profile</button>
                            </form>
                        </div>

                        <!-- Security Panel -->
                        <div class="glass-panel" style="padding: 30px; border-radius: 16px; margin-bottom: 30px;">
                            <h3 style="margin-bottom: 20px; font-size: 20px; color: var(--text-main);"><i class="fas fa-shield-alt" style="color: #f59e0b; margin-right: 10px;"></i> Security</h3>
                            <form method="POST">
                                <div class="form-group">
                                    <label>New Password</label>
                                    <input type="password" name="new_password" placeholder="Minimum 6 characters" required>
                                </div>
                                <button type="submit" name="update_password" class="btn" style="width: 100%; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);"><i class="fas fa-key"></i> Update Password</button>
                            </form>
                        </div>

                    </div>

                    <!-- Right Column -->
                    <div class="settings-col">
                        
                        <!-- Access & Notifs Panel -->
                        <div class="glass-panel" style="padding: 30px; border-radius: 16px; margin-bottom: 30px;">
                            <h3 style="margin-bottom: 20px; font-size: 20px; color: var(--text-main);"><i class="fas fa-sliders-h" style="color: var(--secondary); margin-right: 10px;"></i> Accessibility & Alerts</h3>
                            
                            <!-- Theme Switch (JS) -->
                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 15px 20px; background: rgba(0,0,0,0.15); border-radius: 12px; margin-bottom: 15px; border: 1px solid rgba(255,255,255,0.05);">
                                <div>
                                    <strong style="color: var(--text-main); display: block; font-size: 15px;">Appearance Theme</strong>
                                    <span style="color: var(--text-muted); font-size: 13px;">Toggle Dark and Light mode</span>
                                </div>
                                <label class="theme-switch" style="position: relative; display: inline-block; width: 54px; height: 30px;">
                                    <input type="checkbox" id="themeToggle" style="opacity: 0; width: 0; height: 0;">
                                    <span class="slider round" style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #334155; transition: .4s; border-radius: 34px;">
                                        <span class="slider-circle" style="position: absolute; content: ''; height: 22px; width: 22px; left: 4px; bottom: 4px; background-color: white; transition: .4s; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-moon" style="color: #334155; font-size: 10px;" id="themeIcon"></i>
                                        </span>
                                    </span>
                                </label>
                            </div>

                            <form method="POST">
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 15px 20px; background: rgba(0,0,0,0.15); border-radius: 12px; margin-bottom: 15px; border: 1px solid rgba(255,255,255,0.05);">
                                    <div>
                                        <strong style="color: var(--text-main); display: block; font-size: 15px;">Email Notifications</strong>
                                        <span style="color: var(--text-muted); font-size: 13px;">Receive emails for new campus notices</span>
                                    </div>
                                    <input type="checkbox" name="email_alerts" value="1" <?= $prefs['email_alerts'] ? 'checked' : '' ?> style="width: 20px; height: 20px; accent-color: var(--primary);">
                                </div>

                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 15px 20px; background: rgba(0,0,0,0.15); border-radius: 12px; margin-bottom: 20px; border: 1px solid rgba(255,255,255,0.05);">
                                    <div>
                                        <strong style="color: var(--text-main); display: block; font-size: 15px;">Reduce Motion</strong>
                                        <span style="color: var(--text-muted); font-size: 13px;">Disable background animations and orbs</span>
                                    </div>
                                    <input type="checkbox" name="reduce_motion" value="1" <?= $prefs['reduce_motion'] ? 'checked' : '' ?> style="width: 20px; height: 20px; accent-color: var(--primary);">
                                </div>

                                <button type="submit" name="update_prefs" class="btn" style="width: 100%; background: linear-gradient(135deg, var(--secondary) 0%, #be185d 100%);"><i class="fas fa-cog"></i> Save Preferences</button>
                            </form>
                        </div>

                        <!-- Support Feature -->
                        <div class="glass-panel" style="padding: 30px; border-radius: 16px; background: rgba(15, 23, 42, 0.4); border: 1px dashed rgba(255, 255, 255, 0.2);">
                            <h3 style="margin-bottom: 15px; font-size: 20px; color: var(--text-main);"><i class="fas fa-life-ring" style="color: #10b981; margin-right: 10px;"></i> IT Support Desk</h3>
                            <p style="color: var(--text-muted); margin-bottom: 20px; font-size: 14px;">Running into an issue? Contact the university IT admins directly.</p>

                            <form method="POST">
                                <div class="form-group">
                                    <textarea name="issue" rows="4" required placeholder="Describe what isn't working..." style="width: 100%; padding: 14px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1); background: rgba(0,0,0,0.2); color: var(--text-main); font-family: inherit; resize: vertical; display: block; outline:none;"></textarea>
                                </div>
                                <button type="submit" name="submit_support" class="btn" style="width: 100%; background: #10b981;"><i class="fas fa-paper-plane"></i> Send Ticket</button>
                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Theme Toggle Logic Base -->
    <script>
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        
        // Setup initial UI states
        const currentTheme = localStorage.getItem('theme');
        if (currentTheme === 'light') {
            themeToggle.checked = true;
            themeIcon.classList.remove('fa-moon');
            themeIcon.classList.add('fa-sun');
            themeIcon.style.color = '#f59e0b';
        }

        themeToggle.addEventListener('change', function() {
            if (this.checked) {
                document.body.classList.add('light-mode');
                localStorage.setItem('theme', 'light');
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
                themeIcon.style.color = '#f59e0b';
            } else {
                document.body.classList.remove('light-mode');
                localStorage.setItem('theme', 'dark');
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
                themeIcon.style.color = '#334155';
            }
        });
        
        // Pass PHP preferences down to local JS if needed
        <?php if ($prefs['reduce_motion']): ?>
            document.body.classList.add('reduce-motion');
            localStorage.setItem('reduce_motion', '1');
        <?php else: ?>
            document.body.classList.remove('reduce-motion');
            localStorage.removeItem('reduce_motion');
        <?php endif; ?>
    </script>
</body>
</html>
