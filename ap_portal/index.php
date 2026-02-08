<?php include 'header.php'; include 'db.php'; ?>

<?php
// GREETING & POINTS LOGIC
$hero_msg = "Welcome to the";
$hero_highlight = "Pulse.";
$user_points = 0;

if (isset($_SESSION['user_name'])) {
    $full_name = $_SESSION['user_name'];
    $parts = explode(' ', trim($full_name));
    $first_name = $parts[0];
    
    $hero_msg = "Hello,";
    $hero_highlight = $first_name . ".";
    
    // Fetch live points if logged in
    if(isset($_SESSION['user_id'])) {
        $uid = $_SESSION['user_id'];
        $res = $conn->query("SELECT points FROM users WHERE id=$uid");
        if($res->num_rows > 0) {
            $user_points = $res->fetch_assoc()['points'];
        }
    }
}
?>

<style>
    /* THEME STYLES */
    .hero-section {
        background: linear-gradient(135deg, #0b1120 0%, #1a2332 100%);
        padding: 60px 0;
        color: white;
        text-align: center;
        border-bottom: 4px solid var(--neon-gold);
    }
    .hero-title span { color: var(--neon-cyan); text-shadow: 0 0 15px rgba(0, 242, 255, 0.3); }
    
    /* POINTS BADGE */
    .points-badge {
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid var(--neon-gold);
        color: var(--neon-gold);
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 800;
        display: inline-block;
        margin-top: 15px;
        box-shadow: 0 0 15px rgba(255, 170, 0, 0.2);
    }

    /* CARDS */
    .feature-card {
        background: white; padding: 40px 30px; border-radius: 12px;
        border: 1px solid #e2e8f0; border-top-width: 6px; border-top-style: solid;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02); transition: 0.2s; height: 100%;
    }
    .feature-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
    
    .card-report { border-top-color: #ffaa00; } 
    .card-report .icon-box { background: #fff8e1; color: #ffaa00; }
    .card-report .btn-custom { border: 2px solid #ffaa00; color: #ffaa00; }
    .card-report .btn-custom:hover { background: #ffaa00; color: white; }

    .card-survey { border-top-color: #00f2ff; }
    .card-survey .icon-box { background: #e0faff; color: #008c94; }
    .card-survey .btn-custom { border: 2px solid #00f2ff; color: #00aeb8; }
    .card-survey .btn-custom:hover { background: #00f2ff; color: #0b1120; }

    .icon-box { width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 20px; }
    .btn-custom { background: transparent; border-radius: 50px; padding: 12px 30px; font-weight: 700; transition: 0.3s; width: 100%; display: block; }
    
    .sector-item { background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; transition: 0.2s; text-align: center; }
    .sector-item:hover { border-color: var(--neon-cyan); background: #f0fdff; }
    .sector-item i { color: #64748b; margin-bottom: 10px; transition: 0.2s; }
    .sector-item:hover i { color: var(--neon-cyan); transform: scale(1.1); }
</style>

<div class="hero-section">
    <div class="container">
        <h1 class="display-4 fw-bold hero-title"><?php echo $hero_msg; ?> <span><?php echo $hero_highlight; ?></span></h1>
        
        <?php if(isset($_SESSION['user_id'])) { ?>
            <div class="points-badge">
                <i class="fas fa-medal me-2"></i> CITIZEN SCORE: <?php echo $user_points; ?>
            </div>
        <?php } else { ?>
            <p class="hero-text mt-3 text-muted">Seamless interaction between you and your government.</p>
        <?php } ?>
    </div>
</div>

<div class="container" style="margin-top: -50px;">
    <div class="row justify-content-center g-4">
        <div class="col-md-5">
            <div class="feature-card card-report">
                <div class="icon-box"><i class="fas fa-bullhorn"></i></div>
                <h3 class="fw-bold text-center">Report Issue</h3>
                <p class="text-muted text-center mb-4">Found a broken road or streetlight? Report it instantly.</p>
                <a href="problem_intimator.php" class="btn btn-custom text-decoration-none">FILE COMPLAINT (+10 Pts)</a>
            </div>
        </div>

        <div class="col-md-5">
            <div class="feature-card card-survey">
                <div class="icon-box"><i class="fas fa-poll-h"></i></div>
                <h3 class="fw-bold text-center">Digital Consensus</h3>
                <p class="text-muted text-center mb-4">Participate in government decision making. Earn rewards.</p>
                <a href="citizen_surveys.php" class="btn btn-custom text-decoration-none">START SURVEY (+10 Pts)</a>
            </div>
        </div>
    </div>
</div>

<div class="container my-5 pb-5">
    <div class="text-center mb-5">
        <h6 class="text-uppercase fw-bold text-muted ls-2">Infrastructure Nodes</h6>
        <h2 class="fw-bold text-dark">Department Services</h2>
        <div style="height: 4px; width: 60px; background: var(--neon-cyan); margin: 15px auto;"></div>
    </div>

    <div class="row g-3">
        <?php
        $icons = ['Health'=>'fa-heart-pulse', 'Transport'=>'fa-truck-fast', 'Education'=>'fa-graduation-cap', 'Energy'=>'fa-bolt', 'Agriculture'=>'fa-leaf', 'Police'=>'fa-shield-halved', 'Sanitation'=>'fa-broom'];
        $sql = "SELECT * FROM sectors";
        $result = $conn->query($sql);
        if($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $name = $row['name'];
                $icon = 'fa-building';
                foreach($icons as $key => $val) { if(stripos($name, $key) !== false) $icon = $val; }
                echo '<div class="col-6 col-md-3"><a href="problem_intimator.php?sector='.$row['id'].'" class="text-decoration-none text-dark"><div class="sector-item"><i class="fas '.$icon.' fa-2x"></i><h6 class="fw-bold mb-0" style="font-size: 0.9rem;">'.$name.'</h6></div></a></div>';
            }
        }
        ?>
    </div>
</div>
</body>
</html>