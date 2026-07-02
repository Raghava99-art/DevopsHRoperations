<?php
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO users (name, email, password, role) 
        VALUES ('$name', '$email', '$password', 'Applicant')";

if ($conn->query($sql)) {
    echo "Registered Successfully <br><a href='index.php'>Login</a>";
} else {
    echo "Error";
}
?>