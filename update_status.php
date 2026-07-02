<?php
include "db.php";

$id = $_GET['id'];
$status = $_GET['status'];

$sql = "UPDATE applications SET status='$status' WHERE id=$id";

if ($conn->query($sql)) {
    header("Location: hr.php");
} else {
    echo "Error updating status";
}
?>