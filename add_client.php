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
    <title>Ajouter une Entreprise</title>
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
                <h1>Ajouter une Entreprise</h1>
                <p>Bienvenue <strong><?php echo $_SESSION["admin"]; ?></strong></p>
            </div>
            <a href="../dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </nav>

    <main class="form-container">
        <div class="form-card">
            <h2><i class="fas fa-plus-circle"></i> Nouvelle Entreprise</h2>
            <form method="POST" class="client-form">
                <div class="form-columns">
                    <div class="form-column">
                        <div class="form-group">
                            <label for="full_name">Nom Complet </label>
                            <input type="text" id="full_name" name="full_name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="company_name">Nom de l'Entreprise</label>
                            <input type="text" id="company_name" name="company_name"required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Téléphone</label>
                            <input type="text" id="phone" name="phone" required>
                        </div>
                    </div>
                    
                    <div class="form-column">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Adresse</label>
                            <input id="address" name="address" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="contract_start">Début du Contrat</label>
                            <input type="date" id="contract_start" name="contract_start" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="contract_end">Fin du Contrat</label>
                            <input type="date" id="contract_end" name="contract_end" required>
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
        max-height: 487px;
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
        gap: 10px;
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

    .client-form {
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
    .form-group textarea {
        padding: 12px 15px;
        border: 2px solid #2a4f85;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        font-size: 14px;
        transition: all 0.3s ease-in-out;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #4dabf7;
        background: rgba(255, 255, 255, 0.15);
        box-shadow: 0 0 0 3px rgba(77, 171, 247, 0.2);
    }

    .form-group input::placeholder,
    .form-group textarea::placeholder {
        color: #a0aec0;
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

    </style>

</body>
</html>

<?php
if (isset($_POST['save'])) {
    $full_name = $_POST['full_name'];
    $company_name = $_POST['company_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $contract_start = $_POST['contract_start'];
    $contract_end = $_POST['contract_end'];

    $sql = "INSERT INTO clients (full_name, company_name, phone, email, address, contract_start, contract_end) 
            VALUES ('$full_name', '$company_name', '$phone', '$email', '$address', '$contract_start', '$contract_end')";

if (mysqli_query($conn, $sql)) {
    echo "<script>
        alert('Nouvelle entreprise ajoutée avec succès!');
        setTimeout(() => {
            window.location.href = 'list_clients.php';
        }, 500);
    </script>";
} else {
    echo "<script>alert('Erreur: " . mysqli_error($conn) . "');</script>";
}
}
?>