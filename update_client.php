<?php 
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}
include "../connexion.php"; 

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM clients WHERE id=$id");
$client = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $full_name = $_POST['full_name'];
    $company_name = $_POST['company_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $sql = "UPDATE clients SET full_name='$full_name', company_name='$company_name', phone='$phone', email='$email' WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: list_clients.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Client</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
        max-width: 1400px;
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
        max-width: 1400px;
        margin: 0 auto;
        justify-content: center;
        align-items: center;
        padding: 25px;
    }

    .table-card {
        background: rgba(30, 58, 95, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        border: 1px solid #ffffffff;
        max-width: 1400px;
        margin: 0 auto;
    }

    .form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 15px;
    }

    h2 {
        font-size: 24px;
        color: #4dabf7;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .update-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #4dabf7;
    color: #fff;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    margin: 10px auto;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease-in-out;
    text-decoration: none;
    width: fit-content;
    }

    .update-btn:hover {
        background: #3b99e8;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(77, 171, 247, 0.4);
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }

    input[type="text"],
    input[type="email"] {
        padding: 12px 15px;
        border: 2px solid #2a4f85;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        font-size: 14px;
        transition: all 0.3s ease-in-out;
        width: 100%;
    }

    input[type="text"]:focus,
    input[type="email"]:focus {
        outline: none;
        border-color: #4dabf7;
        background: rgba(255, 255, 255, 0.15);
        box-shadow: 0 0 0 3px rgba(77, 171, 247, 0.2);
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group label {
        font-weight: 600;
        color: #cbd5e1;
        font-size: 14px;
    }
    </style>
</head>
<body>
    <nav class="top-nav">
        <div class="nav-content">
            <div class="logo">
                <i class="fas fa-building"></i> MA DOMICILIATION
            </div>
            <div class="nav-info">
                <h1>Modifier l'Entreprise</h1>
                <p>Bienvenue <strong><?php echo $_SESSION["admin"]; ?></strong></p>
            </div>
            <a href="list_clients.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </nav>

    <main class="container">
        <div class="table-card">
            <div class="form-header">
                <h2><i class="fas fa-user-edit"></i> Modifier l'Entreprise</h2>
            </div>
            
            <form method="POST" id="update-form">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nom Complet:</label>
                        <input type="text" name="full_name" value="<?php echo $client['full_name']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Nom de l'Entreprise:</label>
                        <input type="text" name="company_name" value="<?php echo $client['company_name']; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Téléphone:</label>
                        <input type="text" name="phone" value="<?php echo $client['phone']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" value="<?php echo $client['email']; ?>">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="update" class="update-btn">
                        <i class="fas fa-save"></i> Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>