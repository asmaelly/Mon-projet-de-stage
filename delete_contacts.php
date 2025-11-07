<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}
include "connexion.php";

$id = $_GET['id'];

$sql = "DELETE FROM services WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location: list_services.php");
    exit();
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>