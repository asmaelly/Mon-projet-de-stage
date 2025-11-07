<?php 
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}
include "../connexion.php"; 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Services</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="top-nav">
        <div class="nav-content">
            <div class="logo">
                <i class="fas fa-building"></i> MA DOMICILIATION
            </div>
            <div class="nav-info">
                <h1>Liste des Services</h1>
                <p>Bienvenue <strong><?php echo $_SESSION["admin"]; ?></strong></p>
            </div>
            <a href="../dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </nav>

    <main class="container">
        <div class="table-card">
            <table class="services-table">
                <thead>
                    <tr>
                        <th width="50">ID</th>
                        <th width="200">Nom du Service</th>
                        <th width="120">Catégorie</th>
                        <th width="100">Prix (DH)</th>
                        <th width="100">Durée</th>
                        <th width="100">Statut</th>
                        <th width="250">Description</th>
                        <th width="100">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM services ORDER BY id DESC");
                    while ($row = mysqli_fetch_assoc($result)) {
                        $status_class = $row['status'] == 'actif' ? 'status-active' : 'status-inactive';
                        $category_badge = '';
                        
                        switch($row['category']) {
                            case 'domiciliation':
                                $category_badge = '<span class="badge badge-blue">Domiciliation</span>';
                                break;
                            case 'courrier':
                                $category_badge = '<span class="badge badge-green">Courrier</span>';
                                break;
                            case 'administratif':
                                $category_badge = '<span class="badge badge-orange">Administratif</span>';
                                break;
                            default:
                                $category_badge = '<span class="badge badge-gray">Autre</span>';
                        }
                        
                        echo "<tr>";
                        echo "<td>".$row['id']."</td>";
                        echo "<td class='service-name'>".$row['service_name']."</td>";
                        echo "<td>".$category_badge."</td>";
                        echo "<td class='price'>".number_format($row['price'], 2)." DH</td>";
                        echo "<td>".$row['duration']."</td>";
                        echo "<td><span class='status-badge $status_class'>".ucfirst($row['status'])."</span></td>";
                        echo "<td class='description-cell'>".substr($row['description'], 0, 50)."...</td>";
                        echo "<td class='actions'>
                                <a href='delete_service.php?id=".$row['id']."' class='delete-btn' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer ce service ?\")' title='Supprimer'>
                                    <i class='fas fa-trash'></i> 
                                </a>
                              </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
   
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: linear-gradient(135deg, #71849fff, #1d3557);
        color: #fff;
        min-height: 100vh;
        padding: 100px 20px 40px;
    }

    .top-nav {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        background: rgba(30, 58, 95, 0.95);
        backdrop-filter: blur(10px);
        border-bottom: 2px solid #ffffffff;
        padding: 15px 20px;
        z-index: 1000;
        box-shadow: 0 2px 15px rgba(0,0,0,0.3);
    }

    .nav-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 18px;
        font-weight: 600;
        color: #ffffffff;
    }

    .logo i {
        font-size: 24px;
    }

    .nav-info {
        text-align: center;
        flex: 1;
    }

    .nav-info h1 {
        font-size: 20px;
        margin-bottom: 5px;
        font-weight: 600;
    }

    .nav-info p {
        font-size: 14px;
        color: #cbd5e1;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #4dabf7;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.3s ease-in-out;
    }

    .back-btn:hover {
        background: #3b99e8;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    .container {
        max-width: 1300px;
        margin: 0 auto;
        padding: 25px;
    }

    .table-card {
        background: rgba(30, 58, 95, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        border: 1px solid #ffffffff;
        overflow-x: auto;
    }

    .services-table {
        width: 100%;
        border-collapse: collapse;
        color: #fff;
        font-size: 13px;
        table-layout: fixed;
    }

    .services-table th {
        background: rgba(77, 171, 247, 0.3);
        padding: 12px 8px;
        text-align: left;
        font-weight: 600;
        color: #4dabf7;
        border-bottom: 2px solid #4dabf7;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .services-table td {
        padding: 10px 8px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        background: rgba(255,255,255,0.05);
        vertical-align: middle;
        word-wrap: break-word;
    }

    .services-table tr:hover td {
        background: rgba(255,255,255,0.1);
        transform: scale(1.01);
        transition: all 0.2s ease;
    }

    .services-table tr:last-child td {
        border-bottom: none;
    }

    .service-name {
        font-weight: 600;
        color: #4dabf7;
    }

    .price {
        font-weight: 600;
        color: #5deb8b;
    }

    .description-cell {
        font-size: 12px;
        color: #cbd5e1;
    }

    .badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-blue {
        background: rgba(77, 171, 247, 0.3);
        color: #4dabf7;
        border: 1px solid #4dabf7;
    }

    .badge-green {
        background: rgba(93, 235, 139, 0.3);
        color: #5deb8b;
        border: 1px solid #5deb8b;
    }

    .badge-orange {
        background: rgba(255, 159, 64, 0.3);
        color: #ff9f40;
        border: 1px solid #ff9f40;
    }

    .badge-gray {
        background: rgba(203, 213, 225, 0.3);
        color: #cbd5e1;
        border: 1px solid #cbd5e1;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-active {
        background: rgba(93, 235, 139, 0.3);
        color: #5deb8b;
        border: 1px solid #5deb8b;
    }

    .status-inactive {
        background: rgba(230, 57, 70, 0.3);
        color: #e63946;
        border: 1px solid #e63946;
    }

    .actions {
        display: flex;
        gap: 6px;
        justify-content: center;
        align-items: center;
        padding: 0;
    }

    .edit-btn, .delete-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 6px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 12px;
        transition: all 0.3s ease-in-out;
        width: 30px;
        height: 30px;
        min-width: 30px;
        border: none;
        cursor: pointer;
    }

    .edit-btn {
        background: #4dabf7;
        color: #fff;
    }

    .edit-btn:hover {
        background: #3b99e8;
        transform: translateY(-2px) scale(1.1);
        box-shadow: 0 4px 8px rgba(77, 171, 247, 0.4);
    }

    .delete-btn {
        background: #e63946;
        color: #fff;
    }

    .delete-btn:hover {
        background: #d62839;
        transform: translateY(-2px) scale(1.1);
        box-shadow: 0 4px 8px rgba(230, 57, 70, 0.4);
    }

    @media (max-width: 768px) {
        .container {
            padding: 15px;
        }
        
        .table-card {
            padding: 15px;
        }
        
        .services-table {
            font-size: 12px;
        }
    }

    .table-card::-webkit-scrollbar {
        height: 8px;
    }

    .table-card::-webkit-scrollbar-track {
        background: rgba(255,255,255,0.1);
        border-radius: 4px;
    }

    .table-card::-webkit-scrollbar-thumb {
        background: #4dabf7;
        border-radius: 4px;
    }

    .table-card::-webkit-scrollbar-thumb:hover {
        background: #3b99e8;
    }
    </style>

</body>
</html>