<?php include 'header.php'; include 'db.php'; ?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">Active Data Streams</h2>
        <div style="height: 4px; width: 60px; background: var(--neon-cyan); margin: 15px auto;"></div>
    </div>

    <div class="row g-4">
        <?php
        $uid = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

        $res = $conn->query("SELECT gov_surveys.id, gov_surveys.title, sectors.name 
                             FROM gov_surveys 
                             JOIN sectors ON gov_surveys.sector_id = sectors.id 
                             ORDER BY gov_surveys.created_at DESC");

        if($res->num_rows > 0){
            while($row = $res->fetch_assoc()){
                $sid = $row['id'];
                
                // CHECK IF USER ALREADY TOOK THIS SURVEY
                $check = $conn->query("SELECT * FROM survey_responses WHERE survey_id=$sid AND user_id=$uid");
                $is_completed = ($check->num_rows > 0);

                echo '
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100 p-4 rounded-4" style="border-left: 5px solid var(--neon-cyan);">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h4 class="fw-bold mb-1">'.$row['title'].'</h4>
                                <span class="badge bg-info bg-opacity-10 text-info mb-3">'.$row['name'].'</span>
                            </div>
                            '.($is_completed ? '<i class="fas fa-check-circle text-success fa-2x"></i>' : '<i class="fas fa-poll text-muted fa-2x opacity-25"></i>').'
                        </div>';

                // --- NEW: DISPLAY OPTIONS PREVIEW ---
                $q_res = $conn->query("SELECT question_text, question_options FROM survey_questions WHERE survey_id=$sid");
                if($q_res->num_rows > 0) {
                    echo '<div class="mb-3"><small class="text-muted fw-bold d-block mb-1">SURVEY PREVIEW:</small>';
                    while($q = $q_res->fetch_assoc()) {
                        echo '<div class="mb-2">
                                <small class="d-block text-dark fw-bold" style="font-size: 0.85rem;">• '.$q['question_text'].'</small>';
                        
                        // If there are comma-separated options, show them as pills
                        if(!empty($q['question_options'])) {
                            $opts = explode(',', $q['question_options']);
                            echo '<div class="d-flex flex-wrap gap-1 mt-1">';
                            foreach($opts as $o) {
                                echo '<span class="badge rounded-pill bg-light text-dark border" style="font-size: 0.7rem;">'.trim($o).'</span>';
                            }
                            echo '</div>';
                        }
                        echo '</div>';
                    }
                    echo '</div>';
                }
                // --- END PREVIEW SECTION ---

                echo '
                        <div class="mt-auto">';
                
                if ($is_completed) {
                    echo '<button class="btn btn-secondary w-100 rounded-pill fw-bold" disabled>
                            <i class="fas fa-check me-2"></i> COMPLETED
                          </button>';
                } else {
                    echo '<a href="take_survey.php?id='.$sid.'" class="btn btn-outline-dark w-100 rounded-pill fw-bold" style="border-color: var(--neon-cyan); color: var(--primary);">
                            Participate (+10 Pts) <i class="fas fa-arrow-right ms-2"></i>
                          </a>';
                }

                echo '  </div>
                    </div>
                </div>';
            }
        } else { 
            echo '<div class="col-12 text-center text-muted"><h4>No active surveys found.</h4></div>'; 
        }
        ?>
    </div>
</div>
</body>
</html>