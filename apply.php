<?php
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];

$resume = $_FILES['resume']['name'];
move_uploaded_file($_FILES['resume']['tmp_name'], "uploads/" . $resume);

$sql = "INSERT INTO applications (name, email, resume)
        VALUES ('$name', '$email', '$resume')";

if ($conn->query($sql)) {
    echo "Application Submitted <br><a href='applicant.php'>Back</a>";
}
?>