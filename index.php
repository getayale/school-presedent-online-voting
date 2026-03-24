<?php
session_start();
$conn = new mysqli("localhost", "root", "", "Student_voting");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$message = "";

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// Login
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($email === "admin@gmail.com" && $password === "admin123") {
        $_SESSION['admin'] = true;
        header("Location: admin.php");
        exit;
    }

    $res = $conn->query("SELECT * FROM students WHERE email='$email'");
    if ($res->num_rows > 0) {
        $student = $res->fetch_assoc();
        if ($student['status'] !== 'approved') {
            $message = "❌ Not approved yet.";
        } elseif (password_verify($password, $student['password'])) {
            $_SESSION['student_id'] = $student['id'];
            header("Location: vote.php");
            exit;
        } else {
            $message = "❌ Wrong password.";
        }
    } else {
        $message = "❌ Email not found.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Presdent  Voting System</title>
<link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
<style>
body { font-family: Arial; margin:0; background:#f4f6f9; }
nav {
    background:#007bff; padding:15px;
    display:flex; justify-content:flex-end; gap:30px;
}
nav a {
    color:white; text-decoration:none; font-weight:bold;
}
nav a:hover { text-decoration:underline; }
section {
    padding:40px 20px; text-align:center;
}
.container {
    max-width:400px; margin:20px auto; background:#fff;
    padding:25px; border-radius:10px;
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
    text-align:left;
}
input {
    width:100%; padding:10px; margin:8px 0;
    border-radius:5px; border:1px solid #ccc;
}
button {
    padding:10px 20px; border:none;
    background:#28a745; color:white;
    border-radius:5px; cursor:pointer;
}
button:hover { background:#1e7e34; }
.message {
    text-align:center; margin-top:10px; font-weight:bold; color:red;
}
h2 { margin-top:40px; }
footer {
    text-align:center; padding:20px;
    background:#343a40; color:#fff;
}
footer img {
    margin:0 10px; vertical-align:middle;
}
</style>
</head>
<body>

<nav>
    <a href="#home">Home</a>
    <a href="#login">Login</a>
    <a href="register.php">Register</a>
    <a href="#about">About</a>
    <a href="#contact">Contact Us</a>
</nav>

<section id="home">
    <h1>
      
      Student Presdent Voting System
    </h1>
    <p>Students register, get approved by admin, and then cast their votes securely.</p>
</section>

<section id="login">
    <h2>Login</h2>
    <div class="container">
        <form method="POST">
            <label>Email</label>
            <input type="email" name="email" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <div style="display:flex; justify-content:flex-start;">
                <button type="submit" name="login">Login</button>
            </div>
        </form>
        <div style="text-align:center; margin-top:10px;">
            <a href="register.php" style="color:#007bff; font-weight:bold;">Not registered? Click here</a>
        </div>
    </div>
</section>

<?php if (!empty($message)) echo "<div class='message'>$message</div>"; ?>

<section id="about">
    <h2>About</h2>
    <div class="container">
        <p>This system empowers students to choose their representatives in a secure, transparent, and fair way. Admins approve registrations, candidates present their vision, and students cast up to 3 votes before the deadline.</p>
    </div>
</section>

<section id="contact">
    <h2>Contact Us</h2>
    <div class="container">
        <p>For support or feedback, reach out to:</p>
        <p>Email: support@studentvote.edu</p>
        <p>Phone: +251 912 345678</p>
        <p>Office: Room 204, IT Block, Addis Ababa</p>
    </div>
</section>

<footer>
    <p>Connect with us:</p>
    <a href="https://facebook.com" target="_blank">
        <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" width="30">
    </a>
    <a href="https://twitter.com" target="_blank">
        <img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" width="30">
    </a>
    <a href="https://instagram.com" target="_blank">
        <img src="https://cdn-icons-png.flaticon.com/512/733/733558.png" width="30">
    </a>
</footer>

</body>
</html>
