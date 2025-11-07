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
    <title>Ajouter un Service</title>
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
                <h1>Ajouter un Service</h1>
                <p>Bienvenue <strong><?php echo $_SESSION["admin"]; ?></strong></p>
            </div>
            <a href="../dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </nav>

    <main class="form-container">
        <div class="form-card">
            <h2><i class="fas fa-plus-circle"></i> Nouveau Service</h2>
            <form method="POST" class="service-form">
                <div class="form-columns">
                    <div class="form-column">
                        <div class="form-group">
                            <label for="service_name">Nom du Service</label>
                            <input type="text" id="service_name" name="service_name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="category">Catégorie</label>
                            <select id="category" name="category" required>
                                <option value="domiciliation">Domiciliation</option>
                                <option value="courrier">Courrier</option>
                                <option value="administratif">Administratif</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="price">Prix (DH)</label>
                            <input type="number" step="0.01" id="price" name="price" required>
                        </div>
                    </div>
                    
                    <div class="form-column">
                        <div class="form-group">
                            <label for="duration">Durée</label>
                            <input type="text" id="duration" name="duration" placeholder="Ex: 1 mois, 1 an">
                        </div>
                        
                        <div class="form-group">
                            <label for="status">Statut</label>
                            <select id="status" name="status" required>
                                <option value="actif">Actif</option>
                                <option value="inactif">Inactif</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" rows="3"></textarea>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="save" class="submit-btn">
                        <i class="fas fa-save"></i> Enregistrer 
                    </button>
                </div>
            </form>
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

    .form-container {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 5px;
    }

    .form-card {
        background: rgba(30, 58, 95, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 25px;
        position: relative;
        width: 100%;
        max-width: 900px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        border: 1px solid #ffffffff;
    }

    .form-card h2 {
        text-align: left; 
        margin-bottom: 30px;
        font-size: 22px;
        color: #4dabf7;
        display: flex;
        align-items: center;
        gap: 10px;
        padding-right: 200px; 
    }

    .form-card h2 i {
        font-size: 26px;
    }

    .form-columns {
        display: flex;
        gap: 30px;
        margin-bottom: 30px;
    }

    .form-column {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .service-form {
        display: flex;
        flex-direction: column;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        margin-bottom: 8px;
        font-weight: 600;
        color: #cbd5e1;
        font-size: 14px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        padding: 12px 15px;
        border: 2px solid #2a4f85;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        font-size: 14px;
        transition: all 0.3s ease-in-out;
        font-family: "Poppins", sans-serif;
    }

    .form-group select {
        cursor: pointer;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #4dabf7;
        background: rgba(255, 255, 255, 0.15);
        box-shadow: 0 0 0 3px rgba(77, 171, 247, 0.2);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }

    .form-actions {
        display: flex;
        gap: 20px;
        justify-content: center;
        margin-top: 20px;
    }

    .submit-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #4dabf7;
        color: #fff;
        border: none;
        padding: 12px 85px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease-in-out;
        text-decoration: none;
        position: absolute;
        top: 30px;
        right: 30px;
    }

    .submit-btn:hover {
        background: #3b99e8;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    @media (max-width: 768px) {
        .form-columns {
            flex-direction: column;
        }
        
        .submit-btn {
            position: static;
            width: 100%;
            margin-top: 20px;
        }
    }
    </style>

</body>
</html>

<?php
if (isset($_POST['save'])) {
    $service_name = mysqli_real_escape_string($conn, $_POST['service_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "INSERT INTO services (service_name, category, price, duration, status, description) 
            VALUES ('$service_name', '$category', '$price', '$duration', '$status', '$description')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
            alert('Nouveau service ajouté avec succès!');
            setTimeout(() => {
                window.location.href = 'list_service.php';
            }, 500);
        </script>";
    } else {
        echo "<script>alert('Erreur: " . mysqli_error($conn) . "');</script>";
    }
}
?>