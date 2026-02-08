<?php
session_start();
include 'db.php';

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Secure database check
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Verify Password (assuming plain text for simplicity based on previous requests, 
        // but password_verify() is better for production)
        if ($pass == $row['password']) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['full_name'];
            header("Location: index.php"); // Redirect to Dashboard
            exit;
        } else {
            $error = "Invalid Email or Password";
        }
    } else {
        $error = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Citizen Login - Public Pulse</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #0b1120 0%, #1e293b 100%); /* Cyber Theme Background */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-card {
            background: white;
            width: 400px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            text-align: center;
            border-top: 5px solid #00f2ff; /* Cyan Accent matching theme */
        }

        .gov-logo {
            height: 90px; width: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e2e8f0;
            margin-bottom: 20px;
        }

        .form-control {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 15px;
        }
        .form-control:focus {
            border-color: #00f2ff;
            box-shadow: 0 0 0 3px rgba(0, 242, 255, 0.1);
        }

        .btn-secure {
            background: #0b1120; /* Dark Navy Button */
            color: white;
            width: 100%;
            padding: 12px;
            border-radius: 30px;
            font-weight: 700;
            letter-spacing: 1px;
            border: none;
            transition: 0.3s;
        }
        .btn-secure:hover {
            background: #00f2ff; /* Cyan Hover */
            color: #0b1120;
            box-shadow: 0 5px 15px rgba(0, 242, 255, 0.3);
        }

        .error-msg {
            color: #ef4444; /* Red Error */
            font-weight: 600;
            font-size: 14px;
            margin-top: 15px;
        }

        .register-link {
            display: block;
            margin-top: 20px;
            color: #10b981; /* Green Register Link */
            font-weight: 700;
            text-decoration: none;
        }
        .register-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="login-card">
    <img src="image.png" class="gov-logo" alt="Logo" onerror="this.src='https://via.placeholder.com/100'">
    
    <h3 class="fw-bold mb-4" style="color: #334155;">Citizen Login</h3>

    <form method="POST">
        <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        
        <button type="submit" class="btn-secure">SECURE LOGIN</button>
        
        <?php if($error) { echo '<div class="error-msg"><i class="fas fa-times-circle me-1"></i> '.$error.'</div>'; } ?>
        
        <a href="register.php" class="register-link">New User? Register Here</a>
    </form>
</div>

</body>
</html>