<?php 
include 'header.php'; 
include 'db.php'; 

$survey_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch Survey Title
$survey_res = $conn->query("SELECT * FROM gov_surveys WHERE id = $survey_id");
$survey = $survey_res->fetch_assoc();

if (!$survey) {
    die("<div class='container mt-5 alert alert-danger text-center'><h4>Survey not found.</h4></div>");
}

// Fetch Questions
$questions = $conn->query("SELECT * FROM survey_questions WHERE survey_id = $survey_id");
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="p-4 text-white" style="background: #0b1120;">
                    <h3 class="fw-bold mb-0"><?php echo $survey['title']; ?></h3>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form action="submit_survey.php" method="POST">
                        <input type="hidden" name="survey_id" value="<?php echo $survey_id; ?>">

                        <?php while($q = $questions->fetch_assoc()): ?>
                            <div class="mb-5">
                                <label class="h5 fw-bold text-dark mb-3 d-block">
                                    <?php echo $q['question_text']; ?>
                                </label>

                                <?php 
                                // THE LOGIC THAT FIXES YOUR PROBLEM:
                                if($q['question_type'] == 'radio'): 
                                    $options = explode(',', $q['question_options']);
                                    foreach($options as $opt): 
                                        $val = trim($opt); 
                                ?>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" 
                                               name="answers[<?php echo $q['id']; ?>]" 
                                               value="<?php echo $val; ?>" required>
                                        <label class="form-check-label px-2"><?php echo $val; ?></label>
                                    </div>
                                <?php endforeach; ?>

                                <?php elseif($q['question_type'] == 'checkbox'): 
                                    $options = explode(',', $q['question_options']);
                                    foreach($options as $opt): 
                                        $val = trim($opt); 
                                ?>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" 
                                               name="answers[<?php echo $q['id']; ?>][]" 
                                               value="<?php echo $val; ?>">
                                        <label class="form-check-label px-2"><?php echo $val; ?></label>
                                    </div>
                                <?php endforeach; ?>

                                <?php else: // Default to text if not radio/checkbox ?>
                                    <input type="text" name="answers[<?php echo $q['id']; ?>]" 
                                           class="form-control form-control-lg bg-light" required>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold">
                                Submit Survey & Earn 10 Points 🚀
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>