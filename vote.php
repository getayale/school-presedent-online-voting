<?php
session_start();
$conn = new mysqli("localhost", "root", "", "Student_voting");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit;
}

$student_id = $_SESSION['student_id'];
$student = $conn->query("SELECT * FROM students WHERE id='$student_id'")->fetch_assoc();
if ($student['status'] !== 'approved') {
    die("❌ You are not approved yet.");
}

// Get deadline
$deadline = null;
$res = $conn->query("SELECT deadline FROM voting_deadline ORDER BY id DESC LIMIT 1");
if ($res->num_rows > 0) {
    $deadline = $res->fetch_assoc()['deadline'];
}

// Get votes already cast
$cast = [];
$res = $conn->query("SELECT candidate_id FROM votes WHERE student_id='$student_id'");
while ($row = $res->fetch_assoc()) {
    $cast[] = $row['candidate_id'];
}

$message = "";
if (isset($_POST['vote'])) {
    $cid = $_POST['candidate_id'];
    $now = date("Y-m-d H:i:s");

    if ($deadline && $now > $deadline) {
        $message = "❌ Voting deadline reached.";
    } elseif (in_array($cid, $cast)) {
        $message = "❌ You already voted for this candidate.";
    } elseif (count($cast) >= 3) {
        $message = "❌ Already voted 3 candidates.";
    } else {
        $conn->query("UPDATE candidates SET votes = votes + 1 WHERE id='$cid'");
        $conn->query("INSERT INTO votes (student_id, candidate_id) VALUES ('$student_id','$cid')");
        $cast[] = $cid;
        $message = "✅ Vote submitted.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Voting</title>
<style>
body { margin:0; font-family:Arial; background:#f4f6f9; }
.sidebar {
    width:220px; background:#343a40; color:#fff;
    height:100vh; position:fixed; padding-top:20px;
}
.sidebar .profile {
    text-align:center; padding:10px;
}
.sidebar .profile img {
    border-radius:50%; width:80px; height:80px; object-fit:cover;
}
.sidebar .profile p {
    margin:8px 0 0; font-weight:bold;
}
.sidebar a {
    display:block; color:#fff; padding:12px;
    text-decoration:none; cursor:pointer;
}
.sidebar a:hover { background:#495057; }
.main {
    margin-left:220px; padding:20px;
}
.candidate-card {
    border:1px solid #ddd; padding:15px; margin:15px 0;
    border-radius:10px; background:#fff;
    box-shadow:0 4px 8px rgba(0,0,0,0.1);
}
button {
    padding:8px 12px; border:none; border-radius:5px;
    background:#28a745; color:#fff; cursor:pointer;
}
button:hover { background:#1e7e34; }
.message {
    font-weight:bold; margin-bottom:15px;
    color:<?= strpos($message,'✅')!==false ? 'green' : 'red' ?>;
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
    ["candidates","results"].forEach(s=>{
        document.getElementById(s).style.display = (s===section)?"block":"none";
    });
}
</script>
</head>
<body>

<div class="sidebar">
    <div class="profile">
        <img src="<?= $student['photo'] ?>" alt="Student Photo">
        <p><?= $student['name'] ?></p>
    </div>
    <a onclick="show('candidates')">Candidates</a>
    <a onclick="show('results')">Results</a>
    <a href="index.php?logout=true">Logout</a>
</div>

<div class="main">
    <?php if ($message): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <div id="candidates" style="display:block;">
        <h2>Choose Your Candidates (Max 3)</h2>
        <?php
        $res = $conn->query("SELECT * FROM candidates");
        while($c = $res->fetch_assoc()){
            echo "<div class='candidate-card'>
                    <img src='{$c['photo']}' width='100'><br>
                    <strong>{$c['name']} ({$c['age']} yrs)</strong><br>
                    Grade: {$c['grade']} | Section: {$c['section']}<br>
                    Party: {$c['party_name']}<br>
                    <img src='{$c['party_logo']}' width='60'><br>
                    <p>{$c['vision']}</p>";

            $now = date("Y-m-d H:i:s");
            $expired = ($deadline && $now > $deadline);
            $alreadyVoted = in_array($c['id'], $cast);
            $maxed = (count($cast) >= 3);

            if ($expired) {
                echo "<button style='background:red;' onclick='alert(\"Voting deadline reached.\")'>Vote</button>";
            } elseif ($alreadyVoted) {
                echo "<button onclick='alert(\"You already voted for this candidate.\")'>Vote</button>";
            } elseif ($maxed) {
                echo "<button onclick='alert(\"Already voted 3 candidates.\")'>Vote</button>";
            } else {
                echo "<form method='POST'>
                        <input type='hidden' name='candidate_id' value='{$c['id']}'>
                        <button type='submit' name='vote'>Vote</button>
                      </form>";
            }

            echo "</div>";
        }
        ?>
    </div>

    <div id="results" style="display:none;">
        <h2>Live Results</h2>
        <?php
        $res = $conn->query("SELECT * FROM candidates ORDER BY votes DESC");
        echo "<table><tr><th>Name</th><th>Party</th><th>Votes</th></tr>";
        while($c = $res->fetch_assoc()){
            echo "<tr><td>{$c['name']}</td><td>{$c['party_name']}</td><td>{$c['votes']}</td></tr>";
        }
        echo "</table>";
        ?>
    </div>
</div>

</body>
</html>
