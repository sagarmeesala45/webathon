<?php
session_start();
include 'db.php';

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $pass = $_POST['password'];

    // Check if email exists
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        $msg = "<span class='text-danger'>Email already registered!</span>";
    } else {
        // Insert User
        $sql = "INSERT INTO users (full_name, email, mobile, password) VALUES ('$name', '$email', '$mobile', '$pass')";
        if ($conn->query($sql)) {
            $msg = "<span class='text-success'>Registration Successful! <a href='login.php'>Login Now</a></span>";
        } else {
            $msg = "<span class='text-danger'>Error! Try again.</span>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register - Public Pulse</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #0b1120 0%, #1e293b 100%);
            height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
        .login-card {
            background: white; width: 400px; padding: 40px; border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3); text-align: center;
            border-top: 5px solid #ffaa00; /* Gold for Register */
        }
        .form-control { background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px 15px; margin-bottom: 10px; border-radius: 8px; }
        .btn-secure { background: #0b1120; color: white; width: 100%; padding: 12px; border-radius: 30px; font-weight: 700; border: none; transition: 0.3s; }
        .btn-secure:hover { background: #ffaa00; color: white; }
    </style>
</head>
<body>

<div class="login-card">
    <h3 class="fw-bold mb-4">New Registration</h3>
    <form method="POST">
        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        <input type="text" name="mobile" class="form-control" placeholder="Mobile Number" required>
        <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        <input type="password" name="password" class="form-control" placeholder="Create Password" required>
        
        <button type="submit" class="btn-secure mt-3">CREATE ACCOUNT</button>
        
        <div class="mt-3 fw-bold"><?php echo $msg; ?></div>
        <a href="login.php" class="d-block mt-3 text-muted text-decoration-none">Already have an account? Login</a>
    </form>
</div>

</body>
</html>