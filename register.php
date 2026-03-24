<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $grade    = trim($_POST['grade']);
    $section  = trim($_POST['section']);
    $password = $_POST['password'];

    // Validate required fields
    if (empty($name) || empty($email) || empty($grade) || empty($section) || empty($password) || empty($_FILES['photo']['name'])) {
        $message = "❌ All fields are required, including photo.";
    } elseif (strlen($password) < 6) {
        $message = "❌ Password must be at least 6 characters long.";
    } else {
        // Handle photo upload
        $target_dir = "uploads/students/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $photo_path = $target_dir . time() . "_" . basename($_FILES["photo"]["name"]);

        if (!move_uploaded_file($_FILES["photo"]["tmp_name"], $photo_path)) {
            $message = "❌ Error uploading photo.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert into database with status = pending
            $sql = "INSERT INTO students (name, email, grade, section, photo, password, status) 
                    VALUES ('$name','$email','$grade','$section','$photo_path','$hashed_password','pending')";

            if ($conn->query($sql) === TRUE) {
                $message = "✅ Registration successful! Please wait for admin approval before logging in.";
            } else {
                $message = "❌ Error: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Registration</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(to right, #e3f2fd, #f4f6f9);
        text-align: center;
        margin: 0;
        padding: 0;
    }
    .container {
        width: 400px;
        margin: 80px auto;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }
    h2 { margin-bottom: 20px; color: #007bff; }
    input {
        width: 90%;
        padding: 10px;
        margin: 8px 0;
        border-radius: 5px;
        border: 1px solid #ccc;
    }
    button {
        width: 95%;
        padding: 10px;
        margin-top: 10px;
        border: none;
        background: #28a745;
        color: white;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
    }
    button:hover { background: #1e7e34; }
    a {
        display: block;
        margin-top: 10px;
        color: #007bff;
        text-decoration: none;
    }
    .message { margin-top: 15px; font-weight: bold; }
    .success { color: #28a745; }
    .error { color: #d9534f; }
</style>
</head>
<body>

<div class="container">
    <h2>Student Registration</h2>

    <form action="register.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="grade" placeholder="Grade (e.g. 10)" required>
        <input type="text" name="section" placeholder="Section (e.g. A)" required>
        <input type="file" name="photo" accept="image/*" required>
        <input type="password" name="password" placeholder="Password (min 6 chars)" minlength="6" required>
        <button type="submit" name="register">Register</button>
    </form>

    <?php if (!empty($message)): ?>
        <div class="message <?php echo strpos($message, '✅') !== false ? 'success' : 'error'; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <a href="index.php">Back to Home</a>
</div>

</body>
</html>
