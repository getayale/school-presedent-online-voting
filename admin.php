<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "Student_voting");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$alert = "";

// Approve student
if (isset($_POST['approve'])) {
    $id = $_POST['id'];
    if ($conn->query("UPDATE students SET status='approved' WHERE id='$id'")) {
        $alert = "✅ Student approved.";
    }
}

// Reject student
if (isset($_POST['reject'])) {
    $id = $_POST['id'];
    if ($conn->query("UPDATE students SET status='rejected' WHERE id='$id'")) {
        $alert = "❌ Student rejected.";
    }
}

// Add candidate
if (isset($_POST['add_candidate'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $grade = $_POST['grade'];
    $section = $_POST['section'];
    $party = $_POST['party_name'];
    $vision = $_POST['vision'];

    $folder = "uploads/candidates/";
    if (!is_dir($folder)) mkdir($folder, 0777, true);

    $photo = $folder . time() . "_" . basename($_FILES['photo']['name']);
    $logo  = $folder . time() . "_" . basename($_FILES['party_logo']['name']);

    if (move_uploaded_file($_FILES['photo']['tmp_name'], $photo) &&
        move_uploaded_file($_FILES['party_logo']['tmp_name'], $logo)) {
        $sql = "INSERT INTO candidates (name, age, grade, section, party_name, photo, party_logo, vision)
                VALUES ('$name','$age','$grade','$section','$party','$photo','$logo','$vision')";
        if ($conn->query($sql)) {
            $alert = "✅ Candidate added.";
        } else {
            $alert = "❌ SQL error: " . $conn->error;
        }
    } else {
        $alert = "❌ Upload failed.";
    }
}

// Set deadline
if (isset($_POST['set_deadline'])) {
    $date = $_POST['deadline'];
    $conn->query("DELETE FROM voting_deadline");
    $conn->query("INSERT INTO voting_deadline (deadline) VALUES ('$date')");
    $alert = "✅ Deadline set: $date";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<style>
body { margin:0; font-family:Arial; background:#f4f6f9; }
.sidebar {
    width:220px; background:#343a40; color:#fff;
    height:100vh; position:fixed; padding-top:20px;
}
.sidebar h2 { text-align:center; }
.sidebar a {
    display:block; color:#fff; padding:12px;
    text-decoration:none; cursor:pointer;
}
.sidebar a:hover { background:#495057; }
.main {
    margin-left:220px; padding:20px;
}
.box {
    background:#fff; padding:20px; margin-bottom:20px;
    border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1);
}
input, textarea {
    width:100%; padding:8px; margin:8px 0;
    border-radius:5px; border:1px solid #ccc;
}
button {
    padding:8px 12px; border:none; border-radius:5px;
    cursor:pointer; margin-top:10px;
}
.approve { background:green; color:#fff; }
.reject { background:red; color:#fff; }
.add { background:#007bff; color:#fff; }
.alert {
    padding:10px; margin-bottom:15px;
    border-radius:5px; font-weight:bold;
    background:#ffeeba; color:#856404;
}
table {
    width:100%; border-collapse:collapse;
}
th, td {
    padding:10px; border:1px solid #ccc;
    text-align:left;
}
th { background:#007bff; color:#fff; }
</style>
<script>
function show(section){
    ["students","candidates","add","results","deadline"].forEach(s=>{
        document.getElementById(s).style.display = (s===section)?"block":"none";
    });
}
</script>
</head>
<body>

<div class="sidebar">
    <h2>Admin</h2>
    <a onclick="show('students')">Students</a>
    <a onclick="show('candidates')">Candidates</a>
    <a onclick="show('add')">Add Candidate</a>
    <a onclick="show('results')">Results</a>
    <a onclick="show('deadline')">Set Deadline</a>
    <a href="index.php?logout=true">Logout</a>
</div>

<div class="main">
    <?php if ($alert): ?>
        <div class="alert"><?= $alert ?></div>
    <?php endif; ?>

    <div id="students" class="box">
        <h3>Student Approval</h3>
        <?php
        $res = $conn->query("SELECT * FROM students ORDER BY status DESC");
        while($s = $res->fetch_assoc()){
            echo "<div>{$s['name']} ({$s['grade']}-{$s['section']}) - {$s['status']}";
            if($s['status']=="pending"){
                echo "<form method='POST' style='display:inline'>
                        <input type='hidden' name='id' value='{$s['id']}'>
                        <button class='approve' name='approve'>Approve</button>
                      </form>
                      <form method='POST' style='display:inline'>
                        <input type='hidden' name='id' value='{$s['id']}'>
                        <button class='reject' name='reject'>Reject</button>
                      </form>";
            }
            echo "</div>";
        }
        ?>
    </div>

    <div id="candidates" class="box" style="display:none;">
        <h3>Candidate List</h3>
        <?php
        $res = $conn->query("SELECT * FROM candidates ORDER BY votes DESC");
        echo "<table><tr><th>Name</th><th>Party</th><th>Votes</th></tr>";
        while($c = $res->fetch_assoc()){
            echo "<tr><td>{$c['name']}</td><td>{$c['party_name']}</td><td>{$c['votes']}</td></tr>";
        }
        echo "</table>";
        ?>
    </div>

    <div id="add" class="box" style="display:none;">
        <h3>Add Candidate</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Name" required>
            <input type="number" name="age" placeholder="Age" required>
            <input type="text" name="grade" placeholder="Grade" required>
            <input type="text" name="section" placeholder="Section" required>
            <input type="text" name="party_name" placeholder="Party Name" required>
            <label>Candidate Photo:</label>
            <input type="file" name="photo" accept="image/*" required>
            <label>Party Logo:</label>
            <input type="file" name="party_logo" accept="image/*" required>
            <textarea name="vision" placeholder="Vision" required></textarea>
            <button class="add" name="add_candidate">Add Candidate</button>
        </form>
    </div>

    <div id="results" class="box" style="display:none;">
        <h3>Live Results</h3>
        <?php
        $res = $conn->query("SELECT * FROM candidates ORDER BY votes DESC");
        $rank = 1;
        while($c = $res->fetch_assoc()){
            echo "<p>Rank {$rank}: {$c['name']} ({$c['party_name']}) - Votes: {$c['votes']}</p>";
            $rank++;
        }
        ?>
    </div>

    <div id="deadline" class="box" style="display:none;">
        <h3>Set Voting Deadline</h3>
        <form method="POST">
            <label>Voting Deadline:</label>
            <input type="datetime-local" name="deadline" required>
            <button name="set_deadline">Set Deadline</button>
        </form>
        <?php
        $res = $conn->query("SELECT * FROM voting_deadline ORDER BY id DESC LIMIT 1");
        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            echo "<p><strong>Current Deadline:</strong> {$row['deadline']}</p>";
        }
        ?>
    </div>
</div>

</body>
</html>
