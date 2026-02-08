<?php include 'header.php'; include 'db.php'; ?>

<?php
// 1. HANDLE FORM SUBMISSION FIRST (To update points before showing them)
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name']; 
    $mobile = $_POST['mobile']; 
    $sector = $_POST['sector'];
    $title = $_POST['title']; 
    $desc = $_POST['desc']; 
    $severity = $_POST['severity'];
    
    // Insert the Report
    $stmt = $conn->prepare("INSERT INTO problem_reports (citizen_name, mobile, sector_id, problem_title, description, severity) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisss", $name, $mobile, $sector, $title, $desc, $severity);
    
    if($stmt->execute()){
        // ADD 10 POINTS (If Logged In)
        $points_added = "";
        if(isset($_SESSION['user_id'])) {
            $uid = $_SESSION['user_id'];
            $conn->query("UPDATE users SET points = points + 10 WHERE id = $uid");
            $points_added = "<br><span class='badge bg-warning text-dark mt-2'><i class='fas fa-star'></i> +10 POINTS ADDED TO SCORE!</span>";
        }

        $success_msg = '<div class="alert alert-success border-0 shadow-sm text-center rounded-4 p-4 mb-4">
                            <i class="fas fa-check-circle fa-3x mb-3 text-success"></i><br>
                            <h4 class="fw-bold">Grievance Submitted!</h4>
                            Reference ID: #'.rand(1000,9999).
                            $points_added . '
                          </div>';
    }
}

// 2. FETCH USER DATA & CURRENT SCORE (After update)
$u_name = "";
$u_mobile = "";
$current_points = 0;

if(isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    // Re-fetch user data to get the UPDATED points total
    $udata = $conn->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc();
    $u_name = $udata['full_name'];
    $u_mobile = $udata['mobile'];
    $current_points = $udata['points'];
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <?php echo $success_msg; ?>

            <div class="card border-0 shadow-lg rounded-4 p-5" style="border-top: 5px solid var(--neon-gold);">
                
                <div class="text-center mb-4">
                    <?php if(isset($_SESSION['user_id'])) { ?>
                        <div class="d-inline-block bg-dark text-white px-3 py-1 rounded-pill mb-2 fw-bold" style="border: 1px solid var(--neon-gold);">
                            <i class="fas fa-medal text-warning"></i> YOUR SCORE: <?php echo $current_points; ?>
                        </div>
                        <br>
                    <?php } ?>
                    
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-2">
                        <i class="fas fa-coins me-1"></i> REWARD: 10 POINTS
                    </span>
                    <h3 class="fw-bold text-primary">Submit Grievance</h3>
                    <p class="text-muted">We will route your issue to the correct department.</p>
                </div>

                <form method="POST">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="fw-bold small text-muted">YOUR NAME</label>
                            <input type="text" name="name" class="form-control" placeholder="Full Name" value="<?php echo $u_name; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold small text-muted">CONTACT NO</label>
                            <input type="text" name="mobile" class="form-control" placeholder="Mobile Number" value="<?php echo $u_mobile; ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold small text-muted">DEPARTMENT</label>
                        <select name="sector" class="form-select" required>
                            <option value="">Select Department...</option>
                            <?php 
                            $selected_sector = isset($_GET['sector']) ? $_GET['sector'] : '';
                            $s = $conn->query("SELECT * FROM sectors"); 
                            while($r = $s->fetch_assoc()) { 
                                $sel = ($r['id'] == $selected_sector) ? 'selected' : '';
                                echo "<option value='{$r['id']}' $sel>{$r['name']}</option>"; 
                            } 
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold small text-muted">ISSUE TITLE</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Street Light Not Working" required>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold small text-muted">DETAILED DESCRIPTION</label>
                        <textarea name="desc" class="form-control" rows="4" placeholder="Describe location and details..." required></textarea>
                    </div>

                    <div class="mb-4 text-center p-3 rounded bg-light">
                        <label class="me-3 fw-bold">SEVERITY LEVEL:</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="severity" value="Normal" checked>
                            <label class="form-check-label text-success fw-bold">Normal</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="severity" value="Urgent">
                            <label class="form-check-label text-warning fw-bold">Urgent</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="severity" value="Critical">
                            <label class="form-check-label text-danger fw-bold">Critical</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 py-3 rounded-pill fw-bold" style="background: var(--primary);">
                        <i class="fas fa-paper-plane me-2"></i> TRANSMIT DATA (+10 Pts)
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>