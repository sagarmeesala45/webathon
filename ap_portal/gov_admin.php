<?php include 'db.php'; ?>

<?php
// --- DELETE SURVEY LOGIC ---
if(isset($_GET['delete_survey'])) {
    $del_id = intval($_GET['delete_survey']);
    $sec_id = $_GET['sector'];
    $sec_name = $_GET['name'];
    
    // Deletes the survey; database cascading should handle related questions/responses
    $conn->query("DELETE FROM gov_surveys WHERE id=$del_id");
    
    echo "<script>alert('Survey Deleted Successfully.'); window.location.href='gov_admin.php?sector=$sec_id&name=$sec_name';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --admin-dark: #0b1120; --admin-cyan: #00f2ff; }
        body { background-color: #f1f5f9; font-family: 'Outfit', sans-serif; overflow-x: hidden; }
        .sidebar { background: var(--admin-dark); min-height: 100vh; color: white; padding-top: 20px; position: fixed; width: 16.666667%; }
        .main-content { margin-left: 16.666667%; padding: 40px; }
        .nav-link { color: #94a3b8; padding: 15px 20px; transition: 0.3s; display: block; text-decoration: none; }
        .nav-link:hover, .nav-link.active { color: white; background: rgba(0, 242, 255, 0.1); border-left: 4px solid var(--admin-cyan); }
        .stat-card { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .q-row-card { border: 1px solid #e2e8f0 !important; margin-bottom: 12px; border-radius: 8px; background: #fff; }
    </style>
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-md-2 sidebar p-0">
            <h4 class="text-center text-white fw-bold mb-4 mt-2" style="letter-spacing: 2px;">ADMIN</h4>
            <nav>
                <a class="nav-link <?php echo !isset($_GET['view']) && !isset($_GET['sector']) ? 'active' : ''; ?>" href="gov_admin.php">
                    <i class="fas fa-th-large me-2"></i> Dashboard
                </a>
                <a class="nav-link <?php echo (isset($_GET['view']) && $_GET['view'] == 'complaints') ? 'active' : ''; ?>" href="?view=complaints">
                    <i class="fas fa-exclamation-circle me-2"></i> Complaints
                </a>
                <a class="nav-link <?php echo (isset($_GET['view']) && $_GET['view'] == 'responses') ? 'active' : ''; ?>" href="?view=responses">
                    <i class="fas fa-poll me-2"></i> Responses
                </a>
            </nav>
        </div>

        <div class="col-md-10 main-content">

            <?php if (!isset($_GET['view']) && !isset($_GET['sector'])) { ?>
                <h2 class="fw-bold mb-4">Department Overview</h2>
                <div class="row g-4">
                    <?php 
                    $s = $conn->query("SELECT * FROM sectors");
                    while($r = $s->fetch_assoc()) {
                        $count_query = $conn->query("SELECT COUNT(*) as c FROM problem_reports WHERE sector_id=".$r['id']);
                        $c = $count_query->fetch_assoc()['c'];
                        echo '<div class="col-md-3">
                            <a href="?sector='.$r['id'].'&name='.urlencode($r['name']).'" class="text-decoration-none text-dark">
                                <div class="stat-card border-start border-4 border-info">
                                    <h5>'.$r['name'].'</h5>
                                    <h2 class="fw-bold">'.$c.'</h2>
                                    <small class="text-muted">Active Issues</small>
                                </div>
                            </a>
                        </div>';
                    } ?>
                </div>

            <?php } elseif (isset($_GET['sector'])) { 
                $sid = intval($_GET['sector']);
                $sname = htmlspecialchars($_GET['name']);
            ?>
                <a href="gov_admin.php" class="btn btn-outline-dark mb-4"><i class="fas fa-arrow-left me-2"></i> Back to Dashboard</a>
                <h2 class="fw-bold text-primary mb-4">Managing: <?php echo $sname; ?></h2>

                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="card p-4 border-0 shadow-sm">
                            <h4 class="mb-4"><i class="fas fa-plus-circle text-success me-2"></i> Create Smart Survey</h4>
                            <form method="POST">
                                <div class="mb-4">
                                    <label class="fw-bold mb-2">Survey Title</label>
                                    <input type="text" name="new_survey" class="form-control" placeholder="e.g. <?php echo $sname; ?> Feedback" required>
                                </div>

                                <div id="questionContainer">
                                    <div class="card p-3 bg-light q-row-card">
                                        <div class="input-group mb-2">
                                            <input type="text" name="questions[]" class="form-control" placeholder="Question Text" required>
                                            <select name="types[]" class="form-select" style="max-width: 150px;" onchange="toggleOpt(this)">
                                                <option value="text">Text Input</option>
                                                <option value="radio">Multiple Choice</option>
                                                <option value="checkbox">Checkboxes</option>
                                            </select>
                                            <button type="button" class="btn btn-outline-danger" onclick="removeQ(this)"><i class="fas fa-times"></i></button>
                                        </div>
                                        <div class="opt-container" style="display:none;">
                                            <input type="text" name="options[]" class="form-control form-control-sm" placeholder="Choice 1, Choice 2, Choice 3">
                                        </div>
                                    </div>
                                </div>

                                <button type="button" class="btn btn-sm btn-outline-primary mb-4" onclick="addQ()"><i class="fas fa-plus me-1"></i> Add Question</button>
                                <button type="submit" name="save_survey" class="btn btn-dark w-100 fw-bold py-2">🚀 Launch Survey</button>
                            </form>

                            <?php 
                            if(isset($_POST['save_survey'])) { 
                                $title = $_POST['new_survey']; 
                                $qs = $_POST['questions']; 
                                $ts = $_POST['types']; 
                                $os = $_POST['options'];
                                
                                $stmt = $conn->prepare("INSERT INTO gov_surveys (sector_id, title) VALUES (?, ?)");
                                if($stmt) {
                                    $stmt->bind_param("is", $sid, $title);
                                    if($stmt->execute()) {
                                        $survey_id = $conn->insert_id;
                                        $q_stmt = $conn->prepare("INSERT INTO survey_questions (survey_id, question_text, question_type, question_options) VALUES (?, ?, ?, ?)");
                                        if($q_stmt) {
                                            foreach($qs as $i => $q_text) {
                                                $type = $ts[$i]; 
                                                $opt = ($type != 'text') ? ($os[$i] ?? '') : '';
                                                $q_stmt->bind_param("isss", $survey_id, $q_text, $type, $opt);
                                                $q_stmt->execute();
                                            }
                                            echo "<div class='alert alert-success mt-3'>Survey launched successfully!</div>";
                                        }
                                    }
                                }
                            } ?>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="card p-4 border-0 shadow-sm h-100">
                            <h4 class="mb-3"><i class="fas fa-tasks text-primary me-2"></i> Active Surveys</h4>
                            <ul class="list-group list-group-flush">
                                <?php
                                $surveys = $conn->query("SELECT * FROM gov_surveys WHERE sector_id=$sid ORDER BY id DESC");
                                while($sv = $surveys->fetch_assoc()) {
                                    echo "<li class='list-group-item d-flex justify-content-between align-items-center bg-transparent border-bottom px-0'>
                                            <span>{$sv['title']}</span>
                                            <a href='gov_admin.php?sector=$sid&name=".urlencode($sname)."&delete_survey={$sv['id']}' class='text-danger' onclick='return confirm(\"Delete survey?\")'><i class='fas fa-trash'></i></a>
                                          </li>";
                                } ?>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    <h3 class="fw-bold mb-3">Recent Reports: <?php echo $sname; ?></h3>
                    <div class="card border-0 shadow-sm p-3">
                        <table class="table table-hover align-middle">
                            <thead class="table-light"><tr><th>ID</th><th>Problem Title</th><th>Citizen</th><th>Severity</th></tr></thead>
                            <tbody>
                                <?php 
                                $d = $conn->query("SELECT * FROM problem_reports WHERE sector_id=$sid ORDER BY id DESC LIMIT 5");
                                while($r = $d->fetch_assoc()){ 
                                    $sev = ($r['severity'] == 'Critical') ? 'text-danger fw-bold' : '';
                                    echo "<tr><td>#{$r['id']}</td><td>".htmlspecialchars($r['problem_title'])."</td><td>".htmlspecialchars($r['citizen_name'])."</td><td class='$sev'>{$r['severity']}</td></tr>"; 
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php } elseif (isset($_GET['view']) && $_GET['view'] == 'complaints') { ?>
                <h2 class="fw-bold mb-4">All Complaints</h2>
                <div class="card border-0 shadow-sm p-4">
                    <table class="table table-hover">
                        <thead class="table-light"><tr><th>ID</th><th>Title</th><th>Citizen</th><th>Severity</th></tr></thead>
                        <tbody>
                            <?php $d = $conn->query("SELECT * FROM problem_reports ORDER BY id DESC");
                            while($r = $d->fetch_assoc()){ 
                                $sev = ($r['severity'] == 'Critical') ? 'text-danger fw-bold' : '';
                                echo "<tr><td>#{$r['id']}</td><td>".htmlspecialchars($r['problem_title'])."</td><td>".htmlspecialchars($r['citizen_name'])."</td><td class='$sev'>{$r['severity']}</td></tr>"; 
                            } ?>
                        </tbody>
                    </table>
                </div>

            <?php } elseif (isset($_GET['view']) && $_GET['view'] == 'responses') { ?>
                <h2 class="fw-bold mb-4">Survey Participation Records</h2>
                <div class="card border-0 shadow-sm p-4">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr><th>Survey</th><th>Citizen Name</th><th>Question ID</th><th>Answer</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            // Query joins with 'users' table to fetch the real name
                            $sql = "SELECT r.*, s.title, u.name as user_real_name 
                                    FROM survey_responses r 
                                    JOIN gov_surveys s ON r.survey_id = s.id 
                                    JOIN users u ON r.user_id = u.id 
                                    ORDER BY r.submitted_at DESC";
                            
                            $d = $conn->query($sql);
                            if($d && $d->num_rows > 0) {
                                while($r = $d->fetch_assoc()){ 
                                    echo "<tr>
                                            <td class='fw-bold'>".htmlspecialchars($r['title'])."</td>
                                            <td>".htmlspecialchars($r['user_real_name'])."</td>
                                            <td>#{$r['question_id']}</td>
                                            <td><span class='badge bg-success bg-opacity-10 text-success border border-success border-opacity-25'>".htmlspecialchars($r['answer_text'])."</span></td>
                                            <td><small class='text-muted'>".date('M d, H:i', strtotime($r['submitted_at']))."</small></td>
                                          </tr>"; 
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center py-5 text-muted'>No survey responses found yet.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script>
// Logic to show/hide the options box based on type
function toggleOpt(select) {
    const container = select.closest('.q-row-card').querySelector('.opt-container');
    container.style.display = (select.value === 'radio' || select.value === 'checkbox') ? 'block' : 'none';
}

function addQ() {
    const container = document.getElementById('questionContainer');
    const div = document.createElement('div');
    div.className = 'card p-3 bg-light q-row-card';
    div.innerHTML = `
        <div class="input-group mb-2">
            <input type="text" name="questions[]" class="form-control" placeholder="Question Text" required>
            <select name="types[]" class="form-select" style="max-width: 150px;" onchange="toggleOpt(this)">
                <option value="text">Text Input</option>
                <option value="radio">Multiple Choice</option>
                <option value="checkbox">Checkboxes</option>
            </select>
            <button type="button" class="btn btn-outline-danger" onclick="removeQ(this)"><i class="fas fa-times"></i></button>
        </div>
        <div class="opt-container" style="display:none;">
            <input type="text" name="options[]" class="form-control form-control-sm" placeholder="Choice 1, Choice 2, Choice 3">
        </div>`;
    container.appendChild(div);
}

function removeQ(btn) {
    if(document.querySelectorAll('.q-row-card').length > 1) btn.closest('.q-row-card').remove();
}
</script>
</body>
</html>