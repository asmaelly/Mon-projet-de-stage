<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $adminUser = "Asmae";
    $adminPass = "1234";

    if ($username === $adminUser && $password === $adminPass) {
        $_SESSION["admin"] = $username;
        
        // Au lieu de rediriger directement, on affiche l'animation
        $showLoading = true;
    } else {
        $error = "Identifiants incorrects !";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php if (isset($showLoading) && $showLoading): ?>
        <!-- Animation de chargement après connexion réussie -->
        <div id="loading-screen">
            <div class="loading-container">
                <i class="fa-solid fa-spinner spinner"></i>
                <h2>Connexion réussie</h2>
                <p>Redirection vers le tableau de bord...</p>
                <div class="progress-bar">
                    <div class="progress"></div>
                </div>
            </div>
        </div>
        
        <script>
            // Redirection après 3 secondes
            setTimeout(() => {
                window.location.href = "dashboard.php";
            }, 3000);
        </script>
        
    <?php else: ?>
        <!-- Formulaire de connexion -->
        <form method="post" class="login-form">
            <h2>Connexion Admin</h2>
            <?php if ($error != "") echo "<p class='error'>$error</p>"; ?>
            
            <label>Nom d'utilisateur</label>
            <input type="text" name="username" required>

            <label>Mot de passe</label>
            <input type="password" name="password" required>

            <button type="submit">Se connecter</button>
        </form>
    <?php endif; ?>

    <style>
    /* RESET */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #0d1b2a, #1b263b, #1d3557);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    /* Animation de chargement */
    #loading-screen {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #0d1b2a, #1b263b, #1d3557);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    .loading-container {
        text-align: center;
        background: rgba(30, 58, 95, 0.9);
        padding: 50px;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        border: 1px solid #ffffffff;
    }

    .spinner {
        font-size: 50px;
        color: #4dabf7;
        margin-bottom: 20px;
        animation: spin 1.5s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .loading-container h2 {
        color: #4dabf7;
        margin-bottom: 10px;
        font-size: 24px;
    }

    .loading-container p {
        color: #cbd5e1;
        margin-bottom: 20px;
    }

    .progress-bar {
        width: 100%;
        height: 4px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 2px;
        overflow: hidden;
    }

    .progress {
        width: 0%;
        height: 100%;
        background: #4dabf7;
        border-radius: 2px;
        animation: progress 3s ease-in-out forwards;
    }

    @keyframes progress {
        0% { width: 0%; }
        100% { width: 100%; }
    }

    /* Login Form */
    .login-form {
        background: #ffffff;
        padding: 40px 35px;
        border-radius: 12px;
        width: 350px;
        text-align: center;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }

    .login-form h2 {
        margin-bottom: 25px;
        color: #1d3557;
        font-size: 24px;
        font-weight: 600;
    }

    .login-form label {
        display: block;
        text-align: left;
        margin: 15px 0 5px;
        font-size: 14px;
        color: #333;
        font-weight: 500;
    }

    .login-form input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        margin-bottom: 10px;
        transition: 0.3s;
    }

    .login-form input:focus {
        border-color: #1d3557;
        outline: none;
        box-shadow: 0 0 6px rgba(29, 53, 87, 0.3);
    }

    .login-form button {
        width: 100%;
        padding: 12px;
        margin-top: 15px;
        border: none;
        border-radius: 8px;
        background: #1d3557;
        color: #fff;
        font-size: 16px;
        font-family: 'Poppins', sans-serif;
        font-weight: 200;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .login-form button:hover {
        background: #0d1b2a;
        transform: translateY(-2px);
    }

    .error {
        background: #ffe5e5;            
        color: #b00020;                 
        border: 1px solid #e63946;       
        padding: 10px 15px;
        border-radius: 6px;
        font-size: 14px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
        animation: fadeIn 0.4s ease-in-out;
    }

    .error::before {
        font-weight: 900;
        color: #e63946;
    }

    /* Simple fade animation */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    </style>
</body>
</html>