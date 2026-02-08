<?php
include 'db.php';
session_start();

// Ensure the user is logged in
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $survey_id = intval($_POST['survey_id']);
    
    // Check if answers were actually submitted
    if (isset($_POST['answers']) && is_array($_POST['answers'])) {
        $answers = $_POST['answers'];

        foreach ($answers as $question_id => $val) {
            $question_id = intval($question_id);
            
            // Handle checkbox arrays by joining them into a string
            if (is_array($val)) {
                $final_answer = implode(', ', $val);
            } else {
                $final_answer = $val;
            }

            // Prepare the insert statement
            $stmt = $conn->prepare("INSERT INTO survey_responses (survey_id, user_id, question_id, answer_text) VALUES (?, ?, ?, ?)");
            
            if ($stmt) {
                $stmt->bind_param("iiis", $survey_id, $user_id, $question_id, $final_answer);
                $stmt->execute();
            } else {
                // This will display the exact error if columns are still missing
                die("Database Error: " . $conn->error);
            }
        }

        // Reward the user with 10 Points
        $conn->query("UPDATE users SET points = points + 10 WHERE id = $user_id");

        echo "<script>
                alert('Success! Survey submitted and 10 points added to your wallet.');
                window.location.href = 'citizen_surveys.php';
              </script>";
    } else {
        echo "<script>alert('Error: No answers received.'); window.history.back();</script>";
    }
} else {
    header("Location: citizen_surveys.php");
    exit();
}
?>