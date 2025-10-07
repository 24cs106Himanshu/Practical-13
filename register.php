<?php
session_start();
include("db_connect.php");

$message = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Basic validation & sanitization
    $username = trim($_POST['username']);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $captcha = $_POST['captcha'];

    // CAPTCHA check
    if ($captcha !== $_SESSION['captcha_text']) {
        $message = "Incorrect CAPTCHA.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email address.";
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters.";
    } else {
            $checkStmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
            if ($checkStmt) {
                $checkStmt->bind_param("ss", $username, $email);
                $checkStmt->execute();
                $checkStmt->store_result();

                if ($checkStmt->num_rows > 0) {
                    $message = "Username or email already taken.";
                    $checkStmt->close();
                } else {
                    $checkStmt->close();
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                    if ($stmt) {
                        $stmt->bind_param("sss", $username, $email, $hashed_password);

                        if ($stmt->execute()) {
                            $message = "Registration successful. You can now login.";
                        } else {
                            // Handle possible duplicate entry race or other errors
                            if ($conn->errno === 1062) {
                                $message = "Username or email already taken.";
                            } else {
                                $message = "Error: " . $stmt->error;
                            }
                        }

                        $stmt->close();
                    } else {
                        $message = "Failed to prepare statement: " . $conn->error;
                    }
                }
            } else {
                $message = "Failed to check existing users: " . $conn->error;
            }
    }
}

// Generate simple CAPTCHA
$captcha_text = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 5);
$_SESSION['captcha_text'] = $captcha_text;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Register</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <label>Enter CAPTCHA: <?php echo $_SESSION['captcha_text']; ?></label><br>
        <input type="text" name="captcha" placeholder="Enter CAPTCHA" required><br>
        <button type="submit">Register</button>
    </form>
    <p style="color:red;"><?php echo $message; ?></p>
    <a href="login.php">Already have an account? Login</a>
</div>
</body>
</html>
