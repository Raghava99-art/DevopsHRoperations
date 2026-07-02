<?php
session_start();
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>HR Dashboard</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: url('https://images.unsplash.com/photo-1557682250-33bd709cbe85') no-repeat center/cover;
}

/* OVERLAY */
.overlay {
    background: rgba(0,0,0,0.6);
    min-height: 100vh;
    padding: 20px;
}

/* HEADER */
header {
    color: white;
    text-align: center;
    font-size: 24px;
    margin-bottom: 20px;
    animation: slideDown 1s ease;
}

@keyframes slideDown {
    from {transform: translateY(-50px); opacity:0;}
    to {transform: translateY(0); opacity:1;}
}

/* CARD */
.card {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    padding: 20px;
    border-radius: 15px;
    color: white;
    margin: auto;
    width: 90%;
    animation: fadeIn 1s ease;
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
    transition: 0.3s;
}

/* BUTTON */
.logout {
    position: absolute;
    right: 20px;
    top: 20px;
    padding: 8px 12px;
    background: red;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.logout:hover {
    background: darkred;
}

/* ANIMATION */
@keyframes fadeIn {
    from {opacity: 0;}
    to {opacity: 1;}
}
</style>

</head>

<body>
<table>
<tr>
<th>Name</th>
<th>Email</th>
<th>Resume</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM applications");

while ($row = $res->fetch_assoc()) {
    echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>

        <td>
            <a href='uploads/{$row['resume']}' target='_blank'>View</a>
        </td>

        <td>{$row['status']}</td>

        <td>
            <a href='update_status.php?id={$row['id']}&status=Accepted'>
                <button style='background:green;color:white;'>Accept</button>
            </a>

            <a href='update_status.php?id={$row['id']}&status=Rejected'>
                <button style='background:red;color:white;'>Reject</button>
            </a>
        </td>
    </tr>";
}
?>
</table>

<div class="overlay">

<header>
    HR Dashboard
    <a href="logout.php"><button class="logout">Logout</button></a>
</header>

<div class="card">

<h2>📄 Applications</h2>

<table>
<tr>
<th>Name</th>
<th>Email</th>
<th>Resume</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM applications");

while ($row = $res->fetch_assoc()) {
    echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>

        <td>
            <a href='uploads/{$row['resume']}' target='_blank'>View</a>
        </td>

        <td>{$row['status']}</td>

        <td>
            <a href='update_status.php?id={$row['id']}&status=Accepted'>
                <button style='background:green;color:white;'>Accept</button>
            </a>

            <a href='update_status.php?id={$row['id']}&status=Rejected'>
                <button style='background:red;color:white;'>Reject</button>
            </a>
        </td>
    </tr>";
}
?>
</table>
</div>

</div>

</body>
</html>