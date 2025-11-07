<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}
include "connexion.php";

$id = $_GET['id'];

$sql = "DELETE FROM contacts WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location: list_contacts.php");
    exit();
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>