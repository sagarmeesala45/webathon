<?php
// FIX: Start session at the very top, before any HTML
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Pulse - Official Portal</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- THEME MATCHING 'image.png' COLORS --- */
        :root {
            --primary: #0b1120;       /* Deep Navy Background */
            --secondary: #1e293b;     /* Slate */
            --neon-cyan: #00f2ff;     /* Bright Cyan Glow */
            --neon-gold: #ffaa00;     /* Gold Glow */
            --text-main: #334155;
            --light-bg: #f8fafc;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--light-bg);
            color: var(--text-main);
        }

        /* --- HEADER STYLES --- */
        .top-glow-line {
            height: 4px;
            width: 100%;
            /* Gradient matching the logo ring */
            background: linear-gradient(90deg, var(--neon-cyan), var(--neon-gold), var(--neon-cyan));
            box-shadow: 0 0 15px rgba(0, 242, 255, 0.4);
        }

        .gov-header {
            background: #ffffff;
            padding: 20px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .gov-logo {
            height: 110px; width: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid white;
            /* Outer Glow to make image.png pop */
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.15); 
            transition: transform 0.3s;
        }
        .gov-logo:hover { transform: scale(1.05); }

        .gov-title h2 {
            font-size: 14px; letter-spacing: 3px;
            color: #64748b; font-weight: 700;
            text-transform: uppercase; margin: 0;
        }
        
        .gov-title h1 {
            font-size: 44px; font-weight: 800;
            text-transform: uppercase; line-height: 1;
            color: var(--primary);
            margin: 5px 0;
        }

        .gov-sub {
            color: var(--neon-gold); /* Gold Slogan */
            font-weight: 600; font-size: 16px;
            letter-spacing: 0.5px;
        }

        /* --- NAVIGATION --- */
        .navbar-custom {
            background: var(--primary); /* Dark Navy Navbar */
            box-shadow: 0 10px 30px rgba(11, 17, 32, 0.3);
            padding: 0;
            border-top: 2px solid var(--neon-cyan);
        }

        .nav-link {
            color: #cbd5e1 !important;
            font-weight: 500;
            padding: 20px 25px !important;
            border-bottom: 4px solid transparent;
            transition: all 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: white !important;
            background: rgba(255,255,255,0.05);
            border-bottom-color: var(--neon-cyan); /* Cyan underline on hover */
        }
        
        .nav-link i { margin-right: 8px; color: var(--neon-cyan); }
    </style>
</head>
<body>

<div class="top-glow-line"></div>

<div class="gov-header container-fluid">
    <div class="container d-flex align-items-center justify-content-center">
        <img src="image.png" class="gov-logo me-4" alt="Official Logo" onerror="this.src='https://via.placeholder.com/150?text=image.png+Missing'">
        
        <div class="gov-title text-start">
            <h2>GOVERNMENT</h2>
            <h1>PUBLIC PULSE</h1>
            <div class="gov-sub">"Voice of the People. Vision of the Future."</div>
        </div>
    </div>
</div>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-home"></i> Home</a></li>
                
                <?php if(isset($_SESSION['user_id'])) { ?>
                    <li class="nav-item"><a class="nav-link" href="problem_intimator.php"><i class="fas fa-bullhorn"></i> Report</a></li>
                    <li class="nav-item"><a class="nav-link" href="citizen_surveys.php"><i class="fas fa-poll"></i> Surveys</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                <?php } else { ?>
                    <li class="nav-item"><a class="nav-link text-info" href="login.php"><i class="fas fa-user-circle"></i> Citizen Login</a></li>
                    <li class="nav-item"><a class="nav-link text-warning" href="gov_admin.php"><i class="fas fa-shield-alt"></i> Admin</a></li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>