<?php
// Connexion à la base de données
$mysqli = new mysqli("localhost", "root", "", "nom_de_la_base");

// Vérifier la connexion
if ($mysqli->connect_error) {
    die("Erreur de connexion: " . $mysqli->connect_error);
}

// Requête pour récupérer la liste des entreprises
$sql = "SELECT id, nom, adresse, telephone, email FROM clients";
$result = $mysqli->query($sql);

// Préparer l'export CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=entreprises.csv');

$output = fopen('php://output', 'w');
fputcsv($output, array('ID', 'Nom', 'Adresse', 'Téléphone', 'Email'));

if ($result) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
}

fclose($output);
$mysqli->close();
exit;
?>