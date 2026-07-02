<?php
session_start();
include "db.php";

$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Applicant Portal</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: linear-gradient(135deg, #667eea, #764ba2);
}

/* WATERMARK */
body::before {
    content: "HR SYSTEM";
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 80px;
    color: rgba(255,255,255,0.05);
}

/* HEADER */
header {
    background: rgba(0,0,0,0.5);
    color: white;
    padding: 15px;
    text-align: center;
    position: relative;
    backdrop-filter: blur(10px);
}

/* LOGOUT */
.logout {
    position: absolute;
    right: 20px;
    top: 15px;
    background: #e74c3c;
    border: none;
    padding: 6px 10px;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}

/* CONTAINER */
.container {
    padding: 20px;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    padding: 20px;
    margin: 20px auto;
    border-radius: 15px;
    width: 90%;
    color: white;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    animation: fadeUp 0.8s ease;
}

.card:hover {
    transform: translateY(-5px);
    transition: 0.3s;
}

/* INPUT */
input {
    width: 95%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 8px;
    border: none;
}

/* BUTTON */
button {
    padding: 10px 15px;
    background: #00c9a7;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

button:hover {
    background: #00a78e;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: rgba(0,0,0,0.6);
    padding: 10px;
}

td {
    padding: 10px;
    text-align: center;
}

tr:hover {
    background: rgba(255,255,255,0.2);
}

/* STATUS COLORS */
.status-pending { color: orange; font-weight: bold; }
.status-accepted { color: lightgreen; font-weight: bold; }
.status-rejected { color: red; font-weight: bold; }

/* ANIMATION */
@keyframes fadeUp {
    from { transform: translateY(40px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

img {
    width: 70px;
    display: block;
    margin: 10px auto;
}
</style>

</head>

<body>

<header>
    Applicant Portal
    <a href="logout.php"><button class="logout">Logout</button></a>
</header>

<div class="container">

<!-- APPLY CARD -->
<div class="card">
<h2>📝 Apply for Job</h2>
<img src="https://cdn-icons-png.flaticon.com/512/942/942748.png">

<form method="POST" action="apply.php" enctype="multipart/form-data">
<input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" value="<?php echo $email; ?>" readonly>
<input type="file" name="resume" required>

<button type="submit">Submit Application</button>
</form>
</div>

<!-- STATUS CARD -->
<div class="card">
<h2>📄 Your Applications</h2>

<table>
<tr>
<th>Name</th>
<th>Resume</th>
<th>Status</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM applications WHERE email='$email'");

while ($row = $res->fetch_assoc()) {

    $statusClass = strtolower($row['status']);

    echo "<tr>
        <td>{$row['name']}</td>
        <td><a href='uploads/{$row['resume']}' target='_blank'>View</a></td>
        <td class='status-$statusClass'>{$row['status']}</td>
    </tr>";
}
?>
</table>
</div>

<!-- TIPS CARD -->
<div class="card">
<h2>💡 Tips</h2>
<img src="https://cdn-icons-png.flaticon.com/512/1828/1828884.png">

<ul>
<li>Use updated resume</li>
<li>Prepare for interviews</li>
<li>Check emails regularly</li>
</ul>
</div>

</div>

</body>
</html>